<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RawMaterial;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Menampilkan halaman kasir dan daftar riwayat atau antrean pesanan

    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.menu.category'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $categories = Category::whereIn('name', Category::ALLOWED_NAMES)->orderBy('name')->get();
        $menus = Menu::with('category')->where('is_available', true)->orderBy('name')->get();

        return view('orders.create', compact('categories', 'menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', 'in:tunai,qris'],
            'cash_received' => ['nullable', 'integer', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.cup_size' => ['nullable', 'in:Regular,Jumbo'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Pilih minimal 1 menu sebelum memproses pesanan.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
        ]);

        $menuIds = collect($validated['items'])->pluck('menu_id')->unique()->all();
        $menusById = Menu::with(['category', 'rawMaterials'])->whereIn('id', $menuIds)->get()->keyBy('id');

        $totalAmount = 0;
        $preparedItems = [];

        foreach ($validated['items'] as $item) {
            $menu = $menusById->get($item['menu_id']) ?? abort(404);
            $cupSize = $menu->isDrink()
                ? (($item['cup_size'] ?? 'Regular') === 'Jumbo' ? 'Jumbo' : 'Regular')
                : null;
            $unitPrice = $menu->priceForSize($cupSize);
            $subtotal = $unitPrice * $item['quantity'];
            $totalAmount += $subtotal;
            $preparedItems[] = [
                'menu_id' => $menu->id,
                'cup_size' => $cupSize,
                'quantity' => $item['quantity'],
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ];
        }

        $isQris = $validated['payment_method'] === 'qris';
        $cashReceived = $isQris ? $totalAmount : (int) ($validated['cash_received'] ?? 0);

        if (!$isQris && $cashReceived < $totalAmount) {
            return back()
                ->withInput()
                ->with('error', 'Uang tunai kurang dari total pembayaran (Rp ' . number_format($totalAmount, 0, ',', '.') . ').');
        }

        $changeAmount = $isQris ? 0 : ($cashReceived - $totalAmount);
        $requiredMaterials = $this->collectRequiredMaterials($preparedItems, $menusById);
        $insufficientError = null;

        DB::transaction(function () use ($request, $validated, $isQris, $totalAmount, $cashReceived, $changeAmount, $preparedItems, $requiredMaterials, &$insufficientError) {
            $lockedMaterials = collect();
            if (!empty($requiredMaterials)) {
                $lockedMaterials = RawMaterial::whereIn('id', array_keys($requiredMaterials))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($requiredMaterials as $materialId => $needed) {
                    $material = $lockedMaterials->get($materialId);
                    if (!$material || $material->stock < $needed) {
                        $available = $material?->stock ?? 0;
                        $unit = $material?->unit ?? '';
                        $name = $material?->name ?? 'Bahan baku';
                        $insufficientError = "Stok '{$name}' tidak mencukupi (tersedia: {$available} {$unit}, dibutuhkan: {$needed} {$unit}).";
                        return;
                    }
                }
            }

            $countToday = Order::whereDate('created_at', now()->toDateString())->count() + 1;
            $invoiceCode = 'CLT-' . now()->format('Ymd') . '-' . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT);

            $order = Order::create([
                'invoice_code' => $invoiceCode,
                'user_id' => $request->user()->id,
                'customer_name' => $validated['customer_name'] ?: 'Pelanggan Umum',
                'payment_method' => $validated['payment_method'],
                'total_amount' => $totalAmount,
                'cash_received' => $cashReceived,
                'change_amount' => $changeAmount,
                'status' => $isQris ? 'menunggu_konfirmasi' : 'diproses',
            ]);

            foreach ($preparedItems as $row) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $row['menu_id'],
                    'cup_size' => $row['cup_size'],
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal' => $row['subtotal'],
                ]);
            }

            $this->deductStockForOrder($requiredMaterials, $lockedMaterials, $order->invoice_code, $request->user()->id);
        });

        if ($insufficientError) {
            return back()->withInput()->with('error', $insufficientError);
        }

        $message = $isQris
            ? 'Pesanan QRIS berhasil disimpan dan menunggu konfirmasi pembayaran.'
            : 'Pesanan berhasil disimpan. Kembalian: Rp ' . number_format($changeAmount, 0, ',', '.');

        return redirect()->route('orders.index')->with('success', $message);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $nextStatusMap = [
            'menunggu_konfirmasi' => 'diproses',
            'diproses' => 'selesai',
        ];

        $validated = $request->validate([
            'action' => ['nullable', 'in:advance,cancel'],
            'status' => ['nullable', 'in:menunggu_konfirmasi,diproses,selesai,dibatalkan'],
        ]);

        $action = $validated['action'] ?? null;
        $requestedStatus = $validated['status'] ?? null;

        if ($action === 'cancel' || $requestedStatus === 'dibatalkan') {
            $cancelled = false;

            DB::transaction(function () use ($order, $nextStatusMap, $request, &$cancelled) {
                $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                if (!array_key_exists($lockedOrder->status, $nextStatusMap)) {
                    return;
                }

                $lockedOrder->update(['status' => 'dibatalkan']);
                $this->restoreStockForOrder($lockedOrder->invoice_code, $request->user()->id);
                $cancelled = true;
            });

            if (!$cancelled) {
                return redirect()->route('orders.index')
                    ->with('error', "Pesanan {$order->invoice_code} sudah final dan tidak dapat dibatalkan.");
            }

            return redirect()->route('orders.index')
                ->with('success', "Pesanan {$order->invoice_code} berhasil dibatalkan.");
        }

        $nextStatus = $nextStatusMap[$order->status] ?? null;

        if (!$nextStatus || ($requestedStatus && $requestedStatus !== $nextStatus)) {
            return redirect()->route('orders.index')
                ->with('error', "Status pesanan {$order->invoice_code} tidak dapat diubah mundur atau sudah final.");
        }

        $order->update(['status' => $nextStatus]);

        return redirect()->route('orders.index')
            ->with('success', "Status pesanan {$order->invoice_code} diperbarui menjadi " . str_replace('_', ' ', $nextStatus) . '.');
    }

    /**
     * Menghitung kebutuhan total bahan baku per item pesanan (termasuk ukuran cup minuman).
     */
    private function collectRequiredMaterials(array $preparedItems, Collection $menusById): array
    {
        $required = [];
        $cupMaterials = RawMaterial::whereIn('name', ['Cup Regular', 'Cup Jumbo'])->get()->keyBy('name');

        foreach ($preparedItems as $item) {
            $menu = $menusById->get($item['menu_id']);
            if (!$menu) {
                continue;
            }

            $qty = (int) $item['quantity'];

            foreach ($menu->rawMaterials as $material) {
                if ($menu->isDrink() && in_array($material->name, ['Cup Regular', 'Cup Jumbo'], true)) {
                    continue;
                }
                $required[$material->id] = ($required[$material->id] ?? 0) + ((int) $material->pivot->quantity * $qty);
            }

            if ($menu->isDrink() && $item['cup_size']) {
                $cupMaterial = $cupMaterials->get('Cup ' . $item['cup_size']);
                if ($cupMaterial) {
                    $required[$cupMaterial->id] = ($required[$cupMaterial->id] ?? 0) + $qty;
                }
            }
        }

        return $required;
    }

    /**
     * Memotong stok bahan baku dan mencatat mutasi keluar untuk transaksi penjualan.
     */
    private function deductStockForOrder(array $requiredMaterials, Collection $lockedMaterials, string $invoiceCode, int $userId): void
    {
        foreach ($requiredMaterials as $materialId => $needed) {
            $material = $lockedMaterials->get($materialId);
            if (!$material || $needed <= 0) {
                continue;
            }

            $material->decrement('stock', $needed);

            StockMovement::create([
                'raw_material_id' => $material->id,
                'user_id' => $userId,
                'type' => 'out',
                'quantity' => $needed,
                'notes' => "Penjualan order {$invoiceCode}",
            ]);
        }
    }

    /**
     * Mengembalikan stok bahan baku ketika order yang sudah memotong stok dibatalkan.
     */
    private function restoreStockForOrder(string $invoiceCode, int $userId): void
    {
        $cancelNote = "Pembatalan order {$invoiceCode}";
        if (StockMovement::where('notes', $cancelNote)->exists()) {
            return;
        }

        $deductions = StockMovement::where('notes', "Penjualan order {$invoiceCode}")
            ->where('type', 'out')
            ->get();

        foreach ($deductions as $movement) {
            $material = RawMaterial::whereKey($movement->raw_material_id)->lockForUpdate()->first();
            if (!$material) {
                continue;
            }

            $material->increment('stock', $movement->quantity);

            StockMovement::create([
                'raw_material_id' => $material->id,
                'user_id' => $userId,
                'type' => 'in',
                'quantity' => $movement->quantity,
                'notes' => $cancelNote,
            ]);
        }
    }
}

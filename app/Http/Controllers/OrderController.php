<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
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

        $totalAmount = 0;
        $preparedItems = [];

        foreach ($validated['items'] as $item) {
            $menu = Menu::with('category')->findOrFail($item['menu_id']);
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

        DB::transaction(function () use ($request, $validated, $isQris, $totalAmount, $cashReceived, $changeAmount, $preparedItems) {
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
        });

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
            if (!array_key_exists($order->status, $nextStatusMap)) {
                return redirect()->route('orders.index')
                    ->with('error', "Pesanan {$order->invoice_code} sudah final dan tidak dapat dibatalkan.");
            }

            $order->update(['status' => 'dibatalkan']);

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
}

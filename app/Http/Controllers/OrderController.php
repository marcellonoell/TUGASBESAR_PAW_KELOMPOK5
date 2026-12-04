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
        $query = Order::with(['user', 'items.menu'])->latest();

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
        $categories = Category::orderBy('name')->get();
        $menus = Menu::with('category')->where('is_available', true)->orderBy('name')->get();

        return view('orders.create', compact('categories', 'menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'cash_received' => ['required', 'integer', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Pilih minimal 1 menu sebelum memproses pesanan.',
            'cash_received.required' => 'Uang tunai diterima wajib diisi.',
        ]);

        $totalAmount = 0;
        $preparedItems = [];

        foreach ($validated['items'] as $item) {
            $menu = Menu::findOrFail($item['menu_id']);
            $subtotal = $menu->price * $item['quantity'];
            $totalAmount += $subtotal;
            $preparedItems[] = [
                'menu_id' => $menu->id,
                'quantity' => $item['quantity'],
                'unit_price' => $menu->price,
                'subtotal' => $subtotal,
            ];
        }

        if ($validated['cash_received'] < $totalAmount) {
            return back()
                ->withInput()
                ->with('error', 'Uang tunai kurang dari total pembayaran (Rp ' . number_format($totalAmount, 0, ',', '.') . ').');
        }

        $changeAmount = $validated['cash_received'] - $totalAmount;

        DB::transaction(function () use ($request, $validated, $totalAmount, $changeAmount, $preparedItems) {
            $countToday = Order::whereDate('created_at', now()->toDateString())->count() + 1;
            $invoiceCode = 'CLT-' . now()->format('Ymd') . '-' . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT);

            $order = Order::create([
                'invoice_code' => $invoiceCode,
                'user_id' => $request->user()->id,
                'customer_name' => $validated['customer_name'] ?: 'Pelanggan Umum',
                'total_amount' => $totalAmount,
                'cash_received' => $validated['cash_received'],
                'change_amount' => $changeAmount,
                'status' => 'diproses',
            ]);

            foreach ($preparedItems as $row) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $row['menu_id'],
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal' => $row['subtotal'],
                ]);
            }
        });

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil disimpan. Kembalian: Rp ' . number_format($changeAmount, 0, ',', '.'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu_konfirmasi,diproses,selesai,dibatalkan'],
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->route('orders.index')->with('success', "Status pesanan {$order->invoice_code} diperbarui.");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function getFilteredOrders(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $orders = Order::with(['user', 'items.menu.category'])
            ->where('status', 'selesai')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->get();

        return [$orders, $startDate, $endDate];
    }

    private function summarizeOrders($orders): array
    {
        $totalRevenue = $orders->sum('total_amount');
        $items = $orders->flatMap->items;
        $totalCups = $items->sum('quantity');

        $drinkItems = $items->filter(fn ($i) => ($i->menu->category->name ?? 'Minuman') === 'Minuman');
        $foodItems = $items->filter(fn ($i) => ($i->menu->category->name ?? '') === 'Makanan');

        $categorySummary = [
            'Minuman' => [
                'qty' => (int) $drinkItems->sum('quantity'),
                'revenue' => (int) $drinkItems->sum('subtotal'),
            ],
            'Makanan' => [
                'qty' => (int) $foodItems->sum('quantity'),
                'revenue' => (int) $foodItems->sum('subtotal'),
            ],
        ];

        $cupsBySize = [
            'Regular' => (int) $drinkItems->filter(fn ($i) => ($i->cup_size ?? 'Regular') === 'Regular')->sum('quantity'),
            'Jumbo' => (int) $drinkItems->where('cup_size', 'Jumbo')->sum('quantity'),
        ];

        $bestSellers = $items->groupBy('menu_id')
            ->map(function ($group) {
                $first = $group->first();
                return [
                    'name' => $first->menu->name ?? '-',
                    'category' => $first->menu->category->name ?? '-',
                    'total_qty' => (int) $group->sum('quantity'),
                    'total_revenue' => (int) $group->sum('subtotal'),
                ];
            })
            ->sortByDesc('total_qty')
            ->values();

        return compact('totalRevenue', 'totalCups', 'cupsBySize', 'categorySummary', 'bestSellers');
    }

    public function index(Request $request)
    {
        [$orders, $startDate, $endDate] = $this->getFilteredOrders($request);
        $summary = $this->summarizeOrders($orders);

        return view('reports.index', array_merge(
            compact('orders', 'startDate', 'endDate'),
            $summary
        ));
    }

    public function exportCsv(Request $request)
    {
        [$orders, $startDate, $endDate] = $this->getFilteredOrders($request);
        $summary = $this->summarizeOrders($orders);
        $filename = "laporan-celoteh-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($orders, $summary) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Kode Invoice', 'Pelanggan', 'Kasir', 'Metode Bayar', 'Item Terjual', 'Total Cup', 'Total Bayar (Rp)']);

            foreach ($orders as $order) {
                $itemText = $order->items->map(function ($i) {
                    $name = $i->menu->name ?? '-';
                    $cat = $i->menu->category->name ?? '-';
                    $sizeSuffix = $cat === 'Minuman' && $i->cup_size ? " ({$i->cup_size})" : '';
                    return "{$i->quantity}x {$name} [{$cat}]{$sizeSuffix}";
                })->implode(', ');

                fputcsv($handle, [
                    $order->created_at->format('Y-m-d H:i'),
                    $order->invoice_code,
                    $order->customer_name,
                    $order->user->name ?? '-',
                    strtoupper($order->payment_method ?? 'tunai'),
                    $itemText,
                    $order->items->sum('quantity'),
                    $order->total_amount,
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['REKAP PENJUALAN PER KATEGORI']);
            fputcsv($handle, ['Kategori', 'Jumlah Terjual', 'Total Pendapatan (Rp)']);
            foreach ($summary['categorySummary'] as $catName => $catData) {
                fputcsv($handle, [$catName, $catData['qty'], $catData['revenue']]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['REKAP CUP TERJUAL PER UKURAN']);
            fputcsv($handle, ['Ukuran Cup', 'Jumlah Terjual']);
            foreach ($summary['cupsBySize'] as $size => $qty) {
                fputcsv($handle, [$size, $qty]);
            }
            fputcsv($handle, ['Total Item', $summary['totalCups']]);

            fputcsv($handle, []);
            fputcsv($handle, ['LAPORAN MENU BEST SELLER']);
            fputcsv($handle, ['Peringkat', 'Nama Menu', 'Kategori', 'Total Terjual', 'Total Pendapatan (Rp)']);
            foreach ($summary['bestSellers'] as $idx => $menu) {
                fputcsv($handle, [$idx + 1, $menu['name'], $menu['category'], $menu['total_qty'], $menu['total_revenue']]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function exportPdf(Request $request)
    {
        [$orders, $startDate, $endDate] = $this->getFilteredOrders($request);
        $summary = $this->summarizeOrders($orders);

        return view('reports.print', array_merge(
            compact('orders', 'startDate', 'endDate'),
            $summary
        ));
    }
}

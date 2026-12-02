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

        $orders = Order::with(['user', 'items.menu'])
            ->where('status', 'selesai')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->get();

        return [$orders, $startDate, $endDate];
    }

    public function index(Request $request)
    {
        [$orders, $startDate, $endDate] = $this->getFilteredOrders($request);

        $totalRevenue = $orders->sum('total_amount');
        $totalCups = $orders->sum(fn ($o) => $o->items->sum('quantity'));

        return view('reports.index', compact('orders', 'startDate', 'endDate', 'totalRevenue', 'totalCups'));
    }

    public function exportCsv(Request $request)
    {
        [$orders, $startDate, $endDate] = $this->getFilteredOrders($request);
        $filename = "laporan-celoteh-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Kode Invoice', 'Pelanggan', 'Kasir', 'Item Terjual', 'Total Cup', 'Total Bayar (Rp)']);

            foreach ($orders as $order) {
                $itemText = $order->items->map(fn ($i) => "{$i->quantity}x {$i->menu->name}")->implode(', ');
                fputcsv($handle, [
                    $order->created_at->format('Y-m-d H:i'),
                    $order->invoice_code,
                    $order->customer_name,
                    $order->user->name ?? '-',
                    $itemText,
                    $order->items->sum('quantity'),
                    $order->total_amount,
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function exportPdf(Request $request)
    {
        [$orders, $startDate, $endDate] = $this->getFilteredOrders($request);
        $totalRevenue = $orders->sum('total_amount');
        $totalCups = $orders->sum(fn ($o) => $o->items->sum('quantity'));

        return view('reports.print', compact('orders', 'startDate', 'endDate', 'totalRevenue', 'totalCups'));
    }
}

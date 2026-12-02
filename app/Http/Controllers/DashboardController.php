<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RawMaterial;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $todayOrdersCount = Order::whereDate('created_at', $today)
            ->where('status', '!=', 'dibatalkan')
            ->count();

        $todayRevenue = Order::whereDate('created_at', $today)
            ->where('status', 'selesai')
            ->sum('total_amount');

        $todayCupsSold = OrderItem::whereHas('order', function ($q) use ($today) {
            $q->whereDate('created_at', $today)->where('status', 'selesai');
        })->sum('quantity');

        $topMenus = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->whereHas('order', fn ($q) => $q->where('status', 'selesai'))
            ->with('menu')
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $lowStocks = RawMaterial::whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->get();

        $recentOrders = Order::with(['user', 'items.menu'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'todayOrdersCount',
            'todayRevenue',
            'todayCupsSold',
            'topMenus',
            'lowStocks',
            'recentOrders'
        ));
    }
}

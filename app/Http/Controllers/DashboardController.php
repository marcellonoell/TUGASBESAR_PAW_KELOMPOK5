<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RawMaterial;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Label singkat nama hari dalam bahasa Indonesia (dimulai dari Minggu).
     *
     * @var array<int, string>
     */
    private const DAY_NAMES = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    /**
     * Menampilkan halaman dashboard ringkasan KPI, grafik penjualan cup,
     * daftar menu terlaris, dan peringatan stok bahan baku menipis.
     */
    public function index(Request $request): View
    {
        $range = (string) $request->get('range', 'today'); // today | 7d | 30d
        $now = Carbon::now();

        [$startDate, $prevStart, $prevEnd, $compareLabel] = $this->resolveDateRange($range, $now);

        // 1. KPI Periode Aktif
        $ordersCount = Order::where('created_at', '>=', $startDate)
            ->where('status', '!=', 'dibatalkan')
            ->count();

        $revenue = Order::where('created_at', '>=', $startDate)
            ->where('status', 'selesai')
            ->sum('total_amount');

        $cupsSold = OrderItem::whereHas('order', function ($q) use ($startDate) {
            $q->where('created_at', '>=', $startDate)->where('status', 'selesai');
        })->whereHas('menu.category', function ($q) {
            $q->where('name', 'Minuman');
        })->sum('quantity');

        $cupSizeCounts = OrderItem::select('cup_size', DB::raw('SUM(quantity) as total'))
            ->whereHas('order', function ($q) use ($startDate) {
                $q->where('created_at', '>=', $startDate)->where('status', 'selesai');
            })
            ->whereHas('menu.category', function ($q) {
                $q->where('name', 'Minuman');
            })
            ->groupBy('cup_size')
            ->pluck('total', 'cup_size');

        $cupsBySize = [
            'Regular' => (int) ($cupSizeCounts['Regular'] ?? 0),
            'Jumbo' => (int) ($cupSizeCounts['Jumbo'] ?? 0),
        ];

        $pendingOrdersCount = Order::whereIn('status', ['menunggu_konfirmasi', 'diproses'])->count();

        // 2. KPI Periode Pembanding (untuk persentase pertumbuhan)
        $prevOrdersCount = Order::whereBetween('created_at', [$prevStart, $prevEnd])
            ->where('status', '!=', 'dibatalkan')
            ->count();

        $prevRevenue = Order::whereBetween('created_at', [$prevStart, $prevEnd])
            ->where('status', 'selesai')
            ->sum('total_amount');

        $prevCupsSold = OrderItem::whereHas('order', function ($q) use ($prevStart, $prevEnd) {
            $q->whereBetween('created_at', [$prevStart, $prevEnd])->where('status', 'selesai');
        })->whereHas('menu.category', function ($q) {
            $q->where('name', 'Minuman');
        })->sum('quantity');

        $ordersGrowth = $this->calculateGrowth($ordersCount, $prevOrdersCount);
        $cupsGrowth = $this->calculateGrowth($cupsSold, $prevCupsSold);
        $revenueGrowth = $this->calculateGrowth($revenue, $prevRevenue);

        // 3. Grafik Batang: Cup terjual per hari (7 hari terakhir)
        [$dailyCups, $maxDailyCups] = $this->buildDailyCupsChart($now);

        // 4. Menu Terlaris
        $topMenus = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', function ($q) use ($startDate) {
                $q->where('created_at', '>=', $startDate)->where('status', 'selesai');
            })
            ->with('menu.category')
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $maxMenuQty = max(1, (int) ($topMenus->max('total_qty') ?? 1));

        // 5. Bahan Hampir Habis
        $lowStocks = RawMaterial::whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->get();

        return view('dashboard.index', compact(
            'range',
            'compareLabel',
            'ordersCount',
            'cupsSold',
            'cupsBySize',
            'revenue',
            'pendingOrdersCount',
            'ordersGrowth',
            'cupsGrowth',
            'revenueGrowth',
            'dailyCups',
            'maxDailyCups',
            'topMenus',
            'maxMenuQty',
            'lowStocks'
        ));
    }

    /**
     * Menentukan rentang tanggal periode aktif dan periode pembanding.
     *
     * @return array{0: Carbon, 1: Carbon, 2: Carbon, 3: string}
     */
    private function resolveDateRange(string $range, Carbon $now): array
    {
        return match ($range) {
            '7d' => [
                $now->copy()->subDays(6)->startOfDay(),
                $now->copy()->subDays(13)->startOfDay(),
                $now->copy()->subDays(7)->endOfDay(),
                'dari 7 hari lalu',
            ],
            '30d' => [
                $now->copy()->subDays(29)->startOfDay(),
                $now->copy()->subDays(59)->startOfDay(),
                $now->copy()->subDays(30)->endOfDay(),
                'dari 30 hari lalu',
            ],
            default => [
                $now->copy()->startOfDay(),
                $now->copy()->subDay()->startOfDay(),
                $now->copy()->subDay()->endOfDay(),
                'dari kemarin',
            ],
        };
    }

    /**
     * Menghitung persentase pertumbuhan antara nilai saat ini dan periode sebelumnya.
     */
    private function calculateGrowth(int|float $current, int|float $previous): int
    {
        if ($previous <= 0) {
            return $current > 0 ? 100 : 0;
        }

        return (int) round((($current - $previous) / $previous) * 100);
    }

    /**
     * Menyusun data grafik jumlah cup minuman terjual per hari (7 hari terakhir).
     *
     * @return array{0: array<int, array{label: string, qty: int, is_today: bool}>, 1: int}
     */
    private function buildDailyCupsChart(Carbon $now): array
    {
        $dailyCups = [];
        $maxDailyCups = 1;

        for ($i = 6; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i);
            $qty = (int) OrderItem::whereHas('order', function ($q) use ($date) {
                $q->whereDate('created_at', $date->toDateString())->where('status', 'selesai');
            })->whereHas('menu.category', function ($q) {
                $q->where('name', 'Minuman');
            })->sum('quantity');

            if ($qty > $maxDailyCups) {
                $maxDailyCups = $qty;
            }

            $dailyCups[] = [
                'label' => self::DAY_NAMES[$date->dayOfWeek],
                'qty' => $qty,
                'is_today' => $i === 0,
            ];
        }

        return [$dailyCups, $maxDailyCups];
    }
}
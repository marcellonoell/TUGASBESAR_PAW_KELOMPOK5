@extends('layouts.app')

@section('title', 'Dashboard - Celoteh')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Dashboard Ringkas</h1>
        <p class="text-xs text-slate-500 mt-1">Ringkasan penjualan hari ini ({{ now()->format('d M Y') }}) dan kondisi stok</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Penjualan Hari Ini</p>
            <p class="mt-2 text-2xl font-bold text-[#14281D]">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $todayOrdersCount }} transaksi tercatat hari ini</p>
        </div>

        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Cup Terjual</p>
            <p class="mt-2 text-2xl font-bold text-[#16794F]">{{ $todayCupsSold }} Cup</p>
            <p class="mt-1 text-xs text-slate-500">Dari pesanan berstatus selesai</p>
        </div>

        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Stok Menipis</p>
            <p class="mt-2 text-2xl font-bold {{ $lowStocks->count() > 0 ? 'text-red-600' : 'text-[#16794F]' }}">
                {{ $lowStocks->count() }} Bahan
            </p>
            <p class="mt-1 text-xs text-slate-500">Perlu segera restok ulang</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm">
            <h2 class="font-serif-display text-lg font-bold text-[#14281D] mb-4">Menu Terlaris</h2>
            <div class="space-y-3">
                @forelse($topMenus as $item)
                    <div class="flex items-center justify-between text-sm border-b border-[#F3F0EA] pb-2.5">
                        <span class="font-medium text-slate-700">{{ $item->menu->name ?? '-' }}</span>
                        <span class="text-xs font-semibold text-[#16794F]">{{ $item->total_qty }} cup &middot; Rp {{ number_format($item->total_sales, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada data penjualan.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm">
            <h2 class="font-serif-display text-lg font-bold text-[#14281D] mb-4">Peringatan Bahan Baku Hampir Habis</h2>
            <div class="space-y-3">
                @forelse($lowStocks as $rm)
                    <div class="flex items-center justify-between rounded-xl bg-red-50 border border-red-100 px-4 py-2.5 text-xs">
                        <span class="font-semibold text-red-800">{{ $rm->name }}</span>
                        <span class="text-red-700">Sisa: <strong>{{ $rm->stock }} {{ $rm->unit }}</strong> (Min: {{ $rm->min_stock }})</span>
                    </div>
                @empty
                    <p class="text-xs text-emerald-700">Semua stok bahan baku dalam kondisi aman.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

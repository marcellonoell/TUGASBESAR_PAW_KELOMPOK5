@extends('layouts.app')

@section('title', 'Dashboard - Celoteh')

@section('content')
    {{-- Header & Filter Periode --}}
    @php
        $periodRanges = [
            'today' => 'Hari ini',
            '7d' => '7 hari',
            '30d' => '30 hari',
        ];
        $activeRange = array_key_exists($range, $periodRanges) ? $range : 'today';
    @endphp

    <div class="flex flex-col sm:flex-row md:flex-col lg:flex-row sm:items-center md:items-start lg:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Selamat datang kembali</h1>
            <p class="text-xs text-slate-500 mt-1">
                Ringkasan operasional Celoteh hari ini, {{ now()->translatedFormat('d F Y') }}
            </p>
        </div>

        <nav aria-label="Filter periode dashboard"
            class="w-full sm:w-auto md:w-full lg:w-auto grid grid-cols-3 sm:inline-flex md:grid lg:inline-flex items-center gap-1 rounded-xl bg-white border border-[#E7E3DA] p-1 shadow-sm shrink-0">
            @foreach($periodRanges as $key => $label)
                @php $isActive = $activeRange === $key; @endphp
                <a href="{{ route('dashboard', ['range' => $key]) }}"
                    @if($isActive) aria-current="page" @endif
                    data-range-tab
                    class="text-center whitespace-nowrap px-3 sm:px-3.5 py-2 sm:py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16794F]/40 {{ $isActive ? 'bg-[#173B2D] text-white shadow-sm' : 'text-slate-600 hover:text-[#14281D] hover:bg-[#F8F6F1]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Baris 1: 4 Kartu KPI --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
        {{-- Card 1: Jumlah Order --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Jumlah order</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">{{ $ordersCount }}</p>
                <p class="text-[11px] text-slate-400 mt-1.5 min-h-[1rem]">Periode aktif</p>
            </div>
            <div class="mt-auto pt-4">
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $ordersGrowth >= 0 ? 'bg-[#E8F3EC] text-[#266346]' : 'bg-red-50 text-red-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $ordersGrowth >= 0 ? 'bg-[#266346]' : 'bg-red-600' }}"></span>
                    {{ $ordersGrowth >= 0 ? '+' : '' }}{{ $ordersGrowth }}% {{ $compareLabel }}
                </span>
            </div>
        </div>

        {{-- Card 2: Cup Terjual --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Cup terjual</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">{{ $cupsSold }}</p>
                <p class="text-[11px] text-slate-500 mt-1.5 min-h-[1rem] tabular-nums">
                    Regular: <span class="font-semibold text-slate-700">{{ $cupsBySize['Regular'] }}</span> ·
                    Jumbo: <span class="font-semibold text-slate-700">{{ $cupsBySize['Jumbo'] }}</span>
                </p>
            </div>
            <div class="mt-auto pt-4">
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $cupsGrowth >= 0 ? 'bg-[#E8F3EC] text-[#266346]' : 'bg-red-50 text-red-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $cupsGrowth >= 0 ? 'bg-[#266346]' : 'bg-red-600' }}"></span>
                    {{ $cupsGrowth >= 0 ? '+' : '' }}{{ $cupsGrowth }}% {{ $compareLabel }}
                </span>
            </div>
        </div>

        {{-- Card 3: Total Penjualan --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Total penjualan</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">
                    Rp {{ number_format($revenue, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 mt-1.5 min-h-[1rem]">Pesanan selesai</p>
            </div>
            <div class="mt-auto pt-4">
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $revenueGrowth >= 0 ? 'bg-[#E8F3EC] text-[#266346]' : 'bg-red-50 text-red-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $revenueGrowth >= 0 ? 'bg-[#266346]' : 'bg-red-600' }}"></span>
                    {{ $revenueGrowth >= 0 ? '+' : '' }}{{ $revenueGrowth }}% {{ $compareLabel }}
                </span>
            </div>
        </div>

        {{-- Card 4: Order Menunggu --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Order menunggu</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">{{ $pendingOrdersCount }}</p>
                <p class="text-[11px] text-slate-400 mt-1.5 min-h-[1rem]">Antrean aktif</p>
            </div>
            <div class="mt-auto pt-4">
                <a href="{{ route('orders.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $pendingOrdersCount > 0 ? 'bg-[#FBF0D9] text-[#9A6700]' : 'bg-[#E8F3EC] text-[#266346]' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $pendingOrdersCount > 0 ? 'bg-[#B7791F]' : 'bg-[#266346]' }}"></span>
                    {{ $pendingOrdersCount > 0 ? 'Perlu diproses' : 'Semua selesai' }}
                </a>
            </div>
        </div>
    </div>

    {{-- Baris 2: 3 Panel (Grafik Cup, Menu Terlaris, Bahan Hampir Habis) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Panel 1: Cup terjual per hari --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm flex flex-col">
            <h2 class="font-serif-display text-lg font-bold text-[#14281D] mb-5">Cup terjual per hari</h2>

            <div class="flex-1 flex items-end justify-between gap-2.5 min-h-[12rem] pt-4">
                @foreach($dailyCups as $day)
                    @php
                        $heightPct = $day['qty'] > 0 ? max(18, (int) round(($day['qty'] / $maxDailyCups) * 100)) : 12;
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                        <span class="text-[10px] font-semibold text-slate-500 opacity-0 group-hover:opacity-100 transition">
                            {{ $day['qty'] }}
                        </span>
                        <div class="w-full rounded-t-lg transition-all {{ $day['is_today'] ? 'bg-[#3D6B52]' : 'bg-[#E5EFE9] hover:bg-[#CBE0D3]' }}"
                            style="height: {{ $heightPct }}%;"
                            title="{{ $day['label'] }}: {{ $day['qty'] }} cup">
                        </div>
                        <span class="text-[11px] font-medium {{ $day['is_today'] ? 'text-[#14281D] font-bold' : 'text-slate-400' }}">
                            {{ $day['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Panel 2: Menu terlaris --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm">
            <h2 class="font-serif-display text-lg font-bold text-[#14281D] mb-5">Menu terlaris</h2>

            <div class="space-y-4">
                @forelse($topMenus as $item)
                    @php
                        $barPct = max(8, (int) round(($item->total_qty / $maxMenuQty) * 100));
                        $isFood = ($item->menu?->category?->name ?? '') === 'Makanan';
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-semibold text-[#14281D]">{{ $item->menu->name ?? '-' }}</span>
                            <span class="font-semibold text-slate-700 tabular-nums">{{ $item->total_qty }} {{ $isFood ? 'porsi' : 'cup' }}</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-[#E5EFE9] overflow-hidden">
                            <div class="h-full rounded-full bg-[#3D6B52]" style="width: {{ $barPct }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada data penjualan pada periode ini.</p>
                @endforelse
            </div>
        </div>

        {{-- Panel 3: Bahan hampir habis --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-serif-display text-lg font-bold text-[#14281D]">Bahan hampir habis</h2>
                <a href="{{ route('stock-movements.index') }}" class="text-[11px] font-semibold text-[#16794F] hover:underline">
                    Restok
                </a>
            </div>

            <div class="space-y-3">
                @forelse($lowStocks as $rm)
                    <div class="flex items-center justify-between gap-3 py-2 border-b border-[#F3F0EA] last:border-0">
                        <span class="text-xs font-semibold text-[#14281D]">{{ $rm->name }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FDECEC] text-[#B91C1C] px-3 py-1 text-[11px] font-semibold shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#B91C1C]"></span>
                            {{ $rm->stock }} / {{ $rm->min_stock }} {{ $rm->unit }}
                        </span>
                    </div>
                @empty
                    <div class="rounded-xl bg-[#E8F3EC] px-4 py-3 text-xs font-medium text-[#266346]">
                        Semua stok bahan baku dalam kondisi aman.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Dashboard - Celoteh')

@section('content')
    {{-- Header & Filter Periode --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Selamat datang kembali</h1>
            <p class="text-xs text-slate-500 mt-1">
                Ringkasan operasional Celoteh hari ini, {{ now()->translatedFormat('d F Y') }}
            </p>
        </div>

        <div class="inline-flex items-center rounded-xl bg-white border border-[#E7E3DA] p-1 shadow-sm self-start">
            <a href="{{ route('dashboard', ['range' => 'today']) }}"
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $range === 'today' ? 'bg-[#173B2D] text-white' : 'text-slate-600 hover:text-[#14281D]' }}">
                Hari ini
            </a>
            <a href="{{ route('dashboard', ['range' => '7d']) }}"
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $range === '7d' ? 'bg-[#173B2D] text-white' : 'text-slate-600 hover:text-[#14281D]' }}">
                7 hari
            </a>
            <a href="{{ route('dashboard', ['range' => '30d']) }}"
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $range === '30d' ? 'bg-[#173B2D] text-white' : 'text-slate-600 hover:text-[#14281D]' }}">
                30 hari
            </a>
        </div>
    </div>

    {{-- Baris 1: 4 Kartu KPI --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
        {{-- Card 1: Jumlah Order --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Jumlah order</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">{{ $ordersCount }}</p>
                <p class="text-[11px] text-slate-400 mt-1.5 min-h-[1rem]">Periode aktif</p>
            </div>
            <div class="mt-auto pt-4">
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $ordersGrowth >= 0 ? 'bg-[#E8F3EC] text-[#266346]' : 'bg-red-50 text-red-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $ordersGrowth >= 0 ? 'bg-[#266346]' : 'bg-red-600' }}"></span>
                    {{ $ordersGrowth >= 0 ? '+' : '' }}{{ $ordersGrowth }}% {{ $compareLabel }}
                </span>
            </div>
        </div>

        {{-- Card 2: Cup Terjual --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Cup terjual</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">{{ $cupsSold }}</p>
                <p class="text-[11px] text-slate-500 mt-1.5 min-h-[1rem] tabular-nums">
                    Regular: <span class="font-semibold text-slate-700">{{ $cupsBySize['Regular'] }}</span> ·
                    Jumbo: <span class="font-semibold text-slate-700">{{ $cupsBySize['Jumbo'] }}</span>
                </p>
            </div>
            <div class="mt-auto pt-4">
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $cupsGrowth >= 0 ? 'bg-[#E8F3EC] text-[#266346]' : 'bg-red-50 text-red-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $cupsGrowth >= 0 ? 'bg-[#266346]' : 'bg-red-600' }}"></span>
                    {{ $cupsGrowth >= 0 ? '+' : '' }}{{ $cupsGrowth }}% {{ $compareLabel }}
                </span>
            </div>
        </div>

        {{-- Card 3: Total Penjualan --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Total penjualan</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">
                    Rp {{ number_format($revenue, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 mt-1.5 min-h-[1rem]">Pesanan selesai</p>
            </div>
            <div class="mt-auto pt-4">
                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $revenueGrowth >= 0 ? 'bg-[#E8F3EC] text-[#266346]' : 'bg-red-50 text-red-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $revenueGrowth >= 0 ? 'bg-[#266346]' : 'bg-red-600' }}"></span>
                    {{ $revenueGrowth >= 0 ? '+' : '' }}{{ $revenueGrowth }}% {{ $compareLabel }}
                </span>
            </div>
        </div>

        {{-- Card 4: Order Menunggu --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Order menunggu</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">{{ $pendingOrdersCount }}</p>
                <p class="text-[11px] text-slate-400 mt-1.5 min-h-[1rem]">Antrean aktif</p>
            </div>
            <div class="mt-auto pt-4">
                <a href="{{ route('orders.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $pendingOrdersCount > 0 ? 'bg-[#FBF0D9] text-[#9A6700]' : 'bg-[#E8F3EC] text-[#266346]' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $pendingOrdersCount > 0 ? 'bg-[#B7791F]' : 'bg-[#266346]' }}"></span>
                    {{ $pendingOrdersCount > 0 ? 'Perlu diproses' : 'Semua selesai' }}
                </a>
            </div>
        </div>
    </div>

    {{-- Baris 2: 3 Panel (Grafik Cup, Menu Terlaris, Bahan Hampir Habis) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Panel 1: Cup terjual per hari --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm flex flex-col">
            <h2 class="font-serif-display text-lg font-bold text-[#14281D] mb-5">Cup terjual per hari</h2>

            <div class="flex-1 flex items-end justify-between gap-2.5 min-h-[12rem] pt-4">
                @foreach($dailyCups as $day)
                    @php
                        $heightPct = $day['qty'] > 0 ? max(18, (int) round(($day['qty'] / $maxDailyCups) * 100)) : 12;
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                        <span class="text-[10px] font-semibold text-slate-500 opacity-0 group-hover:opacity-100 transition">
                            {{ $day['qty'] }}
                        </span>
                        <div class="w-full rounded-t-lg transition-all {{ $day['is_today'] ? 'bg-[#3D6B52]' : 'bg-[#E5EFE9] hover:bg-[#CBE0D3]' }}"
                            style="height: {{ $heightPct }}%;"
                            title="{{ $day['label'] }}: {{ $day['qty'] }} cup">
                        </div>
                        <span class="text-[11px] font-medium {{ $day['is_today'] ? 'text-[#14281D] font-bold' : 'text-slate-400' }}">
                            {{ $day['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Panel 2: Menu terlaris --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm">
            <h2 class="font-serif-display text-lg font-bold text-[#14281D] mb-5">Menu terlaris</h2>

            <div class="space-y-4">
                @forelse($topMenus as $item)
                    @php
                        $barPct = max(8, (int) round(($item->total_qty / $maxMenuQty) * 100));
                        $isFood = ($item->menu?->category?->name ?? '') === 'Makanan';
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-semibold text-[#14281D]">{{ $item->menu->name ?? '-' }}</span>
                            <span class="font-semibold text-slate-700 tabular-nums">{{ $item->total_qty }} {{ $isFood ? 'porsi' : 'cup' }}</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-[#E5EFE9] overflow-hidden">
                            <div class="h-full rounded-full bg-[#3D6B52]" style="width: {{ $barPct }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada data penjualan pada periode ini.</p>
                @endforelse
            </div>
        </div>

        {{-- Panel 3: Bahan hampir habis --}}
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-serif-display text-lg font-bold text-[#14281D]">Bahan hampir habis</h2>
                <a href="{{ route('stock-movements.index') }}" class="text-[11px] font-semibold text-[#16794F] hover:underline">
                    Restok
                </a>
            </div>

            <div class="space-y-3">
                @forelse($lowStocks as $rm)
                    <div class="flex items-center justify-between gap-3 py-2 border-b border-[#F3F0EA] last:border-0">
                        <span class="text-xs font-semibold text-[#14281D]">{{ $rm->name }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FDECEC] text-[#B91C1C] px-3 py-1 text-[11px] font-semibold shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#B91C1C]"></span>
                            {{ $rm->stock }} / {{ $rm->min_stock }} {{ $rm->unit }}
                        </span>
                    </div>
                @empty
                    <div class="rounded-xl bg-[#E8F3EC] px-4 py-3 text-xs font-medium text-[#266346]">
                        Semua stok bahan baku dalam kondisi aman.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-range-tab]').forEach((tab) => {
            tab.addEventListener('click', (event) => {
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                    return;
                }

                document.querySelectorAll('[data-range-tab]').forEach((item) => {
                    item.classList.remove('bg-[#173B2D]', 'text-white', 'shadow-sm');
                    item.classList.add('text-slate-600', 'hover:text-[#14281D]', 'hover:bg-[#F8F6F1]');
                });

                tab.classList.remove('text-slate-600', 'hover:text-[#14281D]', 'hover:bg-[#F8F6F1]');
                tab.classList.add('bg-[#173B2D]', 'text-white', 'shadow-sm');
            });
        });
    </script>
@endsection

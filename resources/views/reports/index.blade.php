@extends('layouts.app')

@section('title', 'Laporan Penjualan - Celoteh')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Laporan Penjualan</h1>
            <p class="text-xs text-slate-500 mt-1">Rekap transaksi selesai berdasarkan rentang tanggal</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('reports.csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                title="Unduh laporan format CSV" class="rounded-lg border border-[#16794F] text-[#16794F] hover:bg-emerald-50 text-xs font-semibold px-4 py-2">
                Export CSV
            </a>
            <a href="{{ route('reports.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank"
                title="Buka tampilan cetak PDF" class="rounded-lg bg-[#16794F] hover:bg-[#126240] text-white text-xs font-semibold px-4 py-2">
                Cetak / Export PDF
            </a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap items-end gap-3 mb-6 bg-white p-5 rounded-2xl border border-[#E7E3DA] shadow-sm">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" aria-label="Dari Tanggal" class="rounded-lg border border-slate-200 px-3 py-2 text-xs">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" aria-label="Sampai Tanggal" class="rounded-lg border border-slate-200 px-3 py-2 text-xs">
        </div>
        <button type="submit" class="rounded-lg bg-slate-800 text-white text-xs font-semibold px-4 py-2 cursor-pointer">Tampilkan</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Total pendapatan</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <p class="text-[11px] text-slate-500 mt-auto pt-4">{{ $orders->count() }} transaksi selesai</p>
        </div>

        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Total item terjual</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">{{ $totalCups }} Item</p>
            </div>
            <p class="text-[11px] text-slate-500 mt-auto pt-4 tabular-nums">
                Regular: <span class="font-semibold text-slate-700">{{ $cupsBySize['Regular'] }}</span> ·
                Jumbo: <span class="font-semibold text-slate-700">{{ $cupsBySize['Jumbo'] }}</span>
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#E8F3EC] text-[#2F6B4F] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Penjualan Minuman</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">{{ $categorySummary['Minuman']['qty'] }} Cup</p>
            </div>
            <p class="text-[11px] text-slate-500 mt-auto pt-4 tabular-nums">
                Omzet: <span class="font-semibold text-slate-700">Rp {{ number_format($categorySummary['Minuman']['revenue'], 0, ',', '.') }}</span>
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5 shadow-sm flex flex-col">
            <div class="w-9 h-9 rounded-xl bg-[#FBF0D9] text-[#9A6700] flex items-center justify-center mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Penjualan Makanan</p>
                <p class="text-2xl font-bold text-[#14281D] mt-1 tabular-nums">{{ $categorySummary['Makanan']['qty'] }} Porsi</p>
            </div>
            <p class="text-[11px] text-slate-500 mt-auto pt-4 tabular-nums">
                Omzet: <span class="font-semibold text-slate-700">Rp {{ number_format($categorySummary['Makanan']['revenue'], 0, ',', '.') }}</span>
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E3DA] shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#EFECE5] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-6">Tanggal</th>
                    <th class="py-4 px-6">Invoice</th>
                    <th class="py-4 px-6">Kasir</th>
                    <th class="py-4 px-6">Item Terjual</th>
                    <th class="py-4 px-6 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3F0EA] text-xs">
                @forelse($orders as $order)
                    <tr>
                        <td class="py-3.5 px-6 text-slate-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="py-3.5 px-6 font-semibold text-slate-800 tabular-nums">{{ $order->invoice_code }}</td>
                        <td class="py-3.5 px-6">{{ $order->user->name ?? '-' }}</td>
                        <td class="py-3.5 px-6">{{ $order->items->map(function ($i) {
                            $cat = $i->menu->category->name ?? 'Minuman';
                            $sizeText = ($cat === 'Minuman' && $i->cup_size) ? ' (' . $i->cup_size . ')' : '';
                            return $i->quantity . 'x ' . ($i->menu->name ?? '-') . $sizeText;
                        })->implode(', ') }}</td>
                        <td class="py-3.5 px-6 text-right font-semibold">
                            <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            <span class="ml-1.5 text-[10px] font-semibold uppercase px-1.5 py-0.5 rounded {{ ($order->payment_method ?? 'tunai') === 'qris' ? 'bg-sky-50 text-sky-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ strtoupper($order->payment_method ?? 'tunai') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-slate-400">Tidak ada transaksi selesai pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

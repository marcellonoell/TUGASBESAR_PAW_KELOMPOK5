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
                class="rounded-lg border border-[#16794F] text-[#16794F] hover:bg-emerald-50 text-xs font-semibold px-4 py-2">
                Export CSV
            </a>
            <a href="{{ route('reports.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank"
                class="rounded-lg bg-[#16794F] hover:bg-[#126240] text-white text-xs font-semibold px-4 py-2">
                Cetak / Export PDF
            </a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap items-end gap-3 mb-6 bg-white p-4 rounded-2xl border border-[#E7E3DA]">
        <div>
            <label class="block text-[11px] font-semibold text-slate-500 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs">
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-slate-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs">
        </div>
        <button type="submit" class="rounded-lg bg-slate-800 text-white text-xs font-semibold px-4 py-2 cursor-pointer">Tampilkan</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5">
            <p class="text-xs text-slate-400 font-semibold uppercase">Total Pendapatan</p>
            <p class="text-2xl font-bold text-[#14281D] mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-5">
            <p class="text-xs text-slate-400 font-semibold uppercase">Total Cup Terjual</p>
            <p class="text-2xl font-bold text-[#16794F] mt-1">{{ $totalCups }} Cup</p>
            <p class="text-xs text-slate-500 mt-2">
                Large: <span class="font-semibold text-slate-700">{{ $cupsBySize['Large'] }}</span> ·
                Reguler: <span class="font-semibold text-slate-700">{{ $cupsBySize['Reguler'] }}</span> ·
                Small: <span class="font-semibold text-slate-700">{{ $cupsBySize['Small'] }}</span>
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
                        <td class="py-3.5 px-6 font-mono font-semibold">{{ $order->invoice_code }}</td>
                        <td class="py-3.5 px-6">{{ $order->user->name ?? '-' }}</td>
                        <td class="py-3.5 px-6">{{ $order->items->map(fn ($i) => $i->quantity . 'x ' . ($i->menu->name ?? '-') . ' (' . ($i->cup_size ?? 'Reguler') . ')')->implode(', ') }}</td>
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

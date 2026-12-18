@extends('layouts.app')

@section('title', 'Antrean Order - Celoteh')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Antrean Order</h1>
            <p class="text-xs text-slate-500 mt-1">Pantau dan perbarui status pesanan pelanggan</p>
        </div>
        <a href="{{ route('orders.create') }}" class="rounded-lg bg-[#16794F] text-white text-xs font-semibold px-4 py-2.5">
            + Input Order Baru
        </a>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice / pelanggan..." class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs w-56 focus:border-[#16794F] focus:outline-none">
        <select name="status" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs">
            <option value="">Semua Status</option>
            <option value="menunggu_konfirmasi" @selected(request('status') === 'menunggu_konfirmasi')>Menunggu Konfirmasi</option>
            <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
            <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
            <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 text-white text-xs font-semibold px-4 py-2 cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-[#E7E3DA] shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#EFECE5] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-6">Invoice &amp; Waktu</th>
                    <th class="py-4 px-6">Pelanggan</th>
                    <th class="py-4 px-6">Detail Item</th>
                    <th class="py-4 px-6">Total</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6 text-right">Ubah Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3F0EA] text-xs">
                @forelse($orders as $order)
                    <tr>
                        <td class="py-3.5 px-6">
                            <p class="font-semibold text-slate-800 tabular-nums">{{ $order->invoice_code }}</p>
                            <p class="text-[11px] text-slate-400 tabular-nums">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </td>
                        <td class="py-3.5 px-6 font-medium text-slate-700">{{ $order->customer_name }}</td>
                        <td class="py-3.5 px-6">
                            @foreach($order->items as $it)
                                <p>
                                    {{ $it->quantity }}x {{ $it->menu->name ?? '-' }}
                                    @if(($it->menu?->category?->name ?? '') === 'Minuman' && $it->cup_size)
                                        <span class="text-[11px] text-slate-400">({{ $it->cup_size }})</span>
                                    @endif
                                </p>
                            @endforeach
                        </td>
                        <td class="py-3.5 px-6 font-semibold text-slate-800 tabular-nums">
                            <p>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <span class="inline-block mt-0.5 text-[10px] font-semibold uppercase px-1.5 py-0.5 rounded {{ ($order->payment_method ?? 'tunai') === 'qris' ? 'bg-sky-50 text-sky-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ strtoupper($order->payment_method ?? 'tunai') }}
                            </span>
                        </td>
                        <td class="py-3.5 px-6 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full font-semibold capitalize
                                {{ $order->status === 'selesai' ? 'bg-emerald-50 text-emerald-700' : ($order->status === 'dibatalkan' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                {{ str_replace('_', ' ', $order->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap">
                            @php
                                $nextStatusTitle = match ($order->status) {
                                    'menunggu_konfirmasi' => 'Lanjut ke Diproses',
                                    'diproses' => 'Lanjut ke Selesai',
                                    default => null,
                                };
                            @endphp

                            @if($nextStatusTitle)
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <form action="{{ route('orders.status', $order) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="advance">
                                        <button type="submit" title="{{ $nextStatusTitle }}"
                                            class="rounded-lg bg-[#16794F] hover:bg-[#126240] text-white font-semibold px-3 py-1.5 text-xs transition active:scale-[0.98] cursor-pointer">
                                            Update
                                        </button>
                                    </form>
                                    <form action="{{ route('orders.status', $order) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Batalkan pesanan {{ $order->invoice_code }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="cancel">
                                        <button type="submit"
                                            class="rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 font-semibold px-3 py-1.5 text-xs transition active:scale-[0.98] cursor-pointer">
                                            Batalkan
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs font-medium text-slate-400">
                                    {{ $order->status === 'selesai' ? 'Selesai' : 'Dibatalkan' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-slate-400">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

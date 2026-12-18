@extends('layouts.app')

@section('title', 'Mutasi Stok - Celoteh')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Mutasi Stok Harian</h1>
        <p class="text-xs text-slate-500 mt-1">Catat barang masuk dan keluar; stok bahan baku diperbarui otomatis</p>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm mb-6">
        <form action="{{ route('stock-movements.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Bahan Baku</label>
                <select name="raw_material_id" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
                    @foreach($materials as $m)
                        <option value="{{ $m->id }}">{{ $m->name }} (Sisa: {{ $m->stock }} {{ $m->unit }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis</label>
                <select name="type" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
                    <option value="in">Barang Masuk (+)</option>
                    <option value="out">Barang Keluar (-)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah</label>
                <input type="number" name="quantity" required min="1" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
            </div>
            <div>
                <button type="submit" class="w-full rounded-lg bg-[#16794F] hover:bg-[#126240] text-white text-xs font-semibold py-2.5 cursor-pointer">
                    Catat Mutasi
                </button>
            </div>
            <div class="md:col-span-5">
                <input type="text" name="notes" placeholder="Catatan opsional (misal: Belanja supplier / Pemakaian shift sore)" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E3DA] shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#EFECE5] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-6">Waktu</th>
                    <th class="py-4 px-6">Bahan Baku</th>
                    <th class="py-4 px-6">Jenis</th>
                    <th class="py-4 px-6">Jumlah</th>
                    <th class="py-4 px-6">Catatan</th>
                    <th class="py-4 px-6">Dicatat Oleh</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3F0EA] text-xs">
                @forelse($movements as $mv)
                    <tr>
                        <td class="py-3.5 px-6 text-slate-500 tabular-nums">{{ $mv->created_at->format('d/m/Y H:i') }}</td>
                        <td class="py-3.5 px-6 font-medium text-slate-800">{{ $mv->rawMaterial->name ?? '-' }}</td>
                        <td class="py-3.5 px-6">
                            <span class="px-2 py-0.5 rounded-full font-semibold {{ $mv->type === 'in' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $mv->type === 'in' ? 'Masuk' : 'Keluar' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-6 font-semibold tabular-nums">{{ $mv->quantity }} {{ $mv->rawMaterial->unit ?? '' }}</td>
                        <td class="py-3.5 px-6 text-slate-500">{{ $mv->notes ?: '-' }}</td>
                        <td class="py-3.5 px-6 text-slate-600">{{ $mv->user->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-slate-400">Belum ada riwayat mutasi stok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

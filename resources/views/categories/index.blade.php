@extends('layouts.app')

@section('title', 'Kategori Menu - Celoteh')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Kategori Menu</h1>
            <p class="text-xs text-slate-500 mt-1">Kategori menu ditetapkan khusus untuk Makanan dan Minuman</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E3DA] shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#EFECE5] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-6 w-16">No</th>
                    <th class="py-4 px-6">Nama Kategori</th>
                    <th class="py-4 px-6">Deskripsi</th>
                    <th class="py-4 px-6 text-center">Jumlah Menu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3F0EA] text-xs">
                @forelse($categories as $index => $category)
                    <tr class="hover:bg-[#FAF9F6] transition">
                        <td class="py-3.5 px-6 text-slate-400 tabular-nums">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-6 font-medium text-slate-800">
                            {{ $category->name }}
                        </td>
                        <td class="py-3.5 px-6 text-slate-500">{{ $category->description ?: '-' }}</td>
                        <td class="py-3.5 px-6 text-center font-medium text-slate-700 tabular-nums">{{ $category->menus_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-8 text-center text-xs text-slate-400">Belum ada data kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

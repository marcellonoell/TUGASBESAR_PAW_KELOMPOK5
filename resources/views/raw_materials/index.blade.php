@extends('layouts.app')

@section('title', 'Bahan Baku - Celoteh')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Data Bahan Baku</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola master bahan baku dan batas stok minimum</p>
        </div>
        <button onclick="openRmModal('create')" class="rounded-lg bg-[#16794F] text-white text-xs font-semibold px-4 py-2.5 cursor-pointer">
            + Tambah Bahan Baku
        </button>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari bahan baku..." class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs w-56 focus:border-[#16794F] focus:outline-none">
        <select name="status" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs">
            <option value="">Semua Status</option>
            <option value="low" @selected(request('status') === 'low')>Hanya Stok Menipis</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 text-white text-xs font-semibold px-4 py-2 cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-[#E7E3DA] shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#EFECE5] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-6">Nama Bahan</th>
                    <th class="py-4 px-6">Stok Saat Ini</th>
                    <th class="py-4 px-6">Batas Minimum</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3F0EA] text-xs">
                @forelse($materials as $rm)
                    @php $isLow = $rm->stock <= $rm->min_stock; @endphp
                    <tr class="hover:bg-[#FAF9F6] transition">
                        <td class="py-3.5 px-6 font-medium text-slate-800">{{ $rm->name }}</td>
                        <td class="py-3.5 px-6 font-semibold tabular-nums">{{ $rm->stock }} {{ $rm->unit }}</td>
                        <td class="py-3.5 px-6 text-slate-500 tabular-nums">{{ $rm->min_stock }} {{ $rm->unit }}</td>
                        <td class="py-3.5 px-6">
                            <span class="px-2.5 py-1 rounded-full font-medium {{ $isLow ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700' }}">
                                {{ $isLow ? 'Menipis' : 'Aman' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <button type="button" onclick="openRmModal('edit', {{ $rm->id }}, @js($rm->name), @js($rm->unit), {{ $rm->stock }}, {{ $rm->min_stock }})"
                                    title="Edit bahan baku" class="text-xs font-medium text-slate-600 hover:text-[#16794F] px-2 py-1 cursor-pointer">Edit</button>
                                <form action="{{ route('raw-materials.destroy', $rm) }}" method="POST" onsubmit="return confirm('Hapus bahan baku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus bahan baku" class="text-xs font-medium text-red-600 px-2 py-1 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-xs text-slate-400">Belum ada bahan baku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="rmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <h3 id="rmTitle" class="font-serif-display text-xl font-bold text-[#14281D] mb-4">Tambah Bahan Baku</h3>
            <form id="rmForm" method="POST" action="{{ route('raw-materials.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="rmMethod" value="POST">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Bahan</label>
                    <input type="text" name="name" id="rmName" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan (gram / ml / pcs)</label>
                    <input type="text" name="unit" id="rmUnit" required placeholder="Contoh: gram, ml, pcs" autocomplete="off" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Stok Awal</label>
                        <input type="number" name="stock" id="rmStock" required min="0" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Minimum</label>
                        <input type="number" name="min_stock" id="rmMin" required min="0" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeRmModal()" class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#16794F] px-4 py-2 text-xs font-semibold text-white cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const rmModal = document.getElementById('rmModal');
        function openRmModal(mode, id = null, name = '', unit = '', stock = 0, min = 10) {
            rmModal.classList.remove('hidden'); rmModal.classList.add('flex');
            const form = document.getElementById('rmForm');
            if (mode === 'edit') {
                document.getElementById('rmTitle').textContent = 'Edit Bahan Baku';
                form.action = `/raw-materials/${id}`;
                document.getElementById('rmMethod').value = 'PUT';
            } else {
                document.getElementById('rmTitle').textContent = 'Tambah Bahan Baku';
                form.action = "{{ route('raw-materials.store') }}";
                document.getElementById('rmMethod').value = 'POST';
            }
            document.getElementById('rmName').value = name;
            document.getElementById('rmUnit').value = unit;
            document.getElementById('rmStock').value = stock;
            document.getElementById('rmMin').value = min;
        }
        function closeRmModal() { rmModal.classList.add('hidden'); rmModal.classList.remove('flex'); }
    </script>
@endsection

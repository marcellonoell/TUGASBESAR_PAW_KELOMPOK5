@extends('layouts.app')

@section('title', 'Kategori Menu - Celoteh')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Kategori Menu</h1>
            <p class="text-xs text-slate-500 mt-1">Kelompokkan menu agar mudah dicari</p>
        </div>
        <button onclick="openModal('create')"
            class="inline-flex items-center gap-1.5 rounded-lg bg-[#16794F] hover:bg-[#126240] text-white text-xs font-semibold px-4 py-2.5 transition cursor-pointer">
            <span>+ Tambah Kategori</span>
        </button>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..."
            class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs w-60 focus:border-[#16794F] focus:outline-none">
        <select name="sort" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs">
            <option value="name_asc" @selected($sort === 'name_asc')>Urutkan: Nama A-Z</option>
            <option value="name_desc" @selected($sort === 'name_desc')>Urutkan: Nama Z-A</option>
            <option value="menus_desc" @selected($sort === 'menus_desc')>Urutkan: Menu Terbanyak</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 text-white text-xs px-4 py-2 cursor-pointer">Cari</button>
    </form>

    <div class="bg-white rounded-2xl border border-[#E7E3DA] shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#EFECE5] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-6 w-16">No</th>
                    <th class="py-4 px-6">Nama Kategori</th>
                    <th class="py-4 px-6">Deskripsi</th>
                    <th class="py-4 px-6 text-center">Jumlah Menu</th>
                    <th class="py-4 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3F0EA] text-sm">
                @forelse($categories as $index => $category)
                    <tr class="hover:bg-[#FAF9F6] transition">
                        <td class="py-4 px-6 text-slate-400 text-xs">{{ $index + 1 }}</td>
                        <td class="py-4 px-6 font-medium text-slate-800">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-[#16794F] flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr($category->name, 0, 1)) }}
                                </span>
                                <span>{{ $category->name }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-slate-500 text-xs">{{ $category->description ?: '-' }}</td>
                        <td class="py-4 px-6 text-center text-xs font-medium text-slate-700">{{ $category->menus_count }}</td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <button type="button"
                                    onclick="openModal('edit', {{ $category->id }}, @js($category->name), @js($category->description ?? ''))"
                                    class="text-xs font-medium text-slate-600 hover:text-[#16794F] px-2 py-1 rounded hover:bg-slate-100 cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-700 px-2 py-1 rounded hover:bg-red-50 cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-xs text-slate-400">Belum ada data kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="categoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <h3 id="modalTitle" class="font-serif-display text-xl font-bold text-[#14281D] mb-4">Tambah Kategori</h3>
            <form id="categoryForm" method="POST" action="{{ route('categories.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Kategori</label>
                    <input type="text" name="name" id="catName" required class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea name="description" id="catDesc" rows="3" class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal()" class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#16794F] px-4 py-2 text-xs font-semibold text-white cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('categoryModal');
        const form = document.getElementById('categoryForm');
        function openModal(mode, id = null, name = '', desc = '') {
            modal.classList.remove('hidden'); modal.classList.add('flex');
            if (mode === 'edit') {
                document.getElementById('modalTitle').textContent = 'Edit Kategori';
                form.action = `/categories/${id}`;
                document.getElementById('formMethod').value = 'PUT';
                document.getElementById('catName').value = name;
                document.getElementById('catDesc').value = desc;
            } else {
                document.getElementById('modalTitle').textContent = 'Tambah Kategori';
                form.action = "{{ route('categories.store') }}";
                document.getElementById('formMethod').value = 'POST';
                document.getElementById('catName').value = '';
                document.getElementById('catDesc').value = '';
            }
        }
        function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }
    </script>
@endsection

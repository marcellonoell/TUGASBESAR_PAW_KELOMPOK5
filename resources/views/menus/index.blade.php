@extends('layouts.app')

@section('title', 'Menu & Takaran - Celoteh')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Menu &amp; Takaran Racikan</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola daftar produk beserta panduan takaran standar agar rasa konsisten</p>
        </div>
        <button onclick="openMenuModal('create')"
            class="rounded-lg bg-[#16794F] hover:bg-[#126240] text-white text-xs font-semibold px-4 py-2.5 cursor-pointer">
            + Tambah Menu
        </button>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama menu..."
            class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs w-56">
        <select name="category_id" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="sort" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs">
            <option value="name_asc" @selected($sort === 'name_asc')>Nama A-Z</option>
            <option value="price_asc" @selected($sort === 'price_asc')>Harga Termurah</option>
            <option value="price_desc" @selected($sort === 'price_desc')>Harga Termahal</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 text-white text-xs px-4 py-2 cursor-pointer">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-[#E7E3DA] shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#EFECE5] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-6">Nama Menu</th>
                    <th class="py-4 px-6">Kategori</th>
                    <th class="py-4 px-6">Harga</th>
                    <th class="py-4 px-6">Takaran Standar</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3F0EA] text-sm">
                @forelse($menus as $menu)
                    <tr class="hover:bg-[#FAF9F6]">
                        <td class="py-4 px-6 font-medium text-slate-800">{{ $menu->name }}</td>
                        <td class="py-4 px-6 text-xs text-slate-500">{{ $menu->category->name ?? '-' }}</td>
                        <td class="py-4 px-6 text-xs font-semibold text-slate-800">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td class="py-4 px-6 text-xs text-slate-600 font-mono">{{ $menu->recipe_note ?: '-' }}</td>
                        <td class="py-4 px-6 text-xs">
                            <span class="px-2.5 py-1 rounded-full font-medium {{ $menu->is_available ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <button type="button"
                                    onclick="openMenuModal('edit', {{ $menu->id }}, {{ $menu->category_id }}, @js($menu->name), {{ $menu->price }}, @js($menu->recipe_note ?? ''), {{ $menu->is_available ? 'true' : 'false' }})"
                                    class="text-xs font-medium text-slate-600 hover:text-[#16794F] px-2 py-1 cursor-pointer">Edit</button>
                                <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-600 px-2 py-1 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-xs text-slate-400">Belum ada data menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="menuModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <h3 id="menuModalTitle" class="font-serif-display text-xl font-bold text-[#14281D] mb-4">Tambah Menu</h3>
            <form id="menuForm" method="POST" action="{{ route('menus.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="menuMethod" value="POST">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                    <select name="category_id" id="menuCat" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Menu</label>
                    <input type="text" name="name" id="menuName" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" id="menuPrice" required min="500" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Takaran Standar Racikan</label>
                    <textarea name="recipe_note" id="menuRecipe" rows="2" placeholder="Contoh: Teh 150ml + Gula cair 30ml + Es penuh" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"></textarea>
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="is_available" id="menuAvail" value="1" checked>
                    <span>Menu tersedia untuk dipesan</span>
                </label>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeMenuModal()" class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#16794F] px-4 py-2 text-xs font-semibold text-white cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const menuModal = document.getElementById('menuModal');
        function openMenuModal(mode, id = null, catId = '', name = '', price = '', recipe = '', avail = true) {
            menuModal.classList.remove('hidden'); menuModal.classList.add('flex');
            const form = document.getElementById('menuForm');
            if (mode === 'edit') {
                document.getElementById('menuModalTitle').textContent = 'Edit Menu';
                form.action = `/menus/${id}`;
                document.getElementById('menuMethod').value = 'PUT';
                document.getElementById('menuCat').value = catId;
                document.getElementById('menuName').value = name;
                document.getElementById('menuPrice').value = price;
                document.getElementById('menuRecipe').value = recipe;
                document.getElementById('menuAvail').checked = avail;
            } else {
                document.getElementById('menuModalTitle').textContent = 'Tambah Menu';
                form.action = "{{ route('menus.store') }}";
                document.getElementById('menuMethod').value = 'POST';
                document.getElementById('menuName').value = '';
                document.getElementById('menuPrice').value = '';
                document.getElementById('menuRecipe').value = '';
                document.getElementById('menuAvail').checked = true;
            }
        }
        function closeMenuModal() { menuModal.classList.add('hidden'); menuModal.classList.remove('flex'); }
    </script>
@endsection

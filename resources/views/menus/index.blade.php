@extends('layouts.app')

@section('title', 'Menu - Celoteh')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Menu</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola daftar produk beserta panduan takaran standar agar rasa konsisten</p>
        </div>
        <button onclick="openMenuModal('create')"
            class="rounded-lg bg-[#16794F] hover:bg-[#126240] text-white text-xs font-semibold px-4 py-2.5 cursor-pointer">
            + Tambah Menu
        </button>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama menu..." aria-label="Cari nama menu"
            class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs w-56 focus:border-[#16794F] focus:outline-none">
        <select name="category_id" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="sort" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs">
            <option value="name_asc" @selected($sort === 'name_asc')>Nama A-Z</option>
            <option value="price_asc" @selected($sort === 'price_asc')>Harga Termurah</option>
            <option value="price_desc" @selected($sort === 'price_desc')>Harga Termahal</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 text-white text-xs font-semibold px-4 py-2 cursor-pointer">Filter</button>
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
            <tbody class="divide-y divide-[#F3F0EA] text-xs">
                @forelse($menus as $menu)
                    <tr class="hover:bg-[#FAF9F6] transition">
                        <td class="py-3.5 px-6 font-medium text-slate-800">
                            <div class="flex items-center gap-3">
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" loading="lazy"
                                        class="w-11 h-11 rounded-xl object-cover border border-[#E7E3DA] shrink-0">
                                @else
                                    <div class="w-11 h-11 rounded-xl bg-[#F8F6F1] border border-[#E7E3DA] flex items-center justify-center text-slate-400 shrink-0" title="Belum ada foto">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                    </div>
                                @endif
                                <span>{{ $menu->name }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-6 text-slate-500">{{ $menu->category->name ?? '-' }}</td>
                        <td class="py-3.5 px-6 font-semibold text-slate-800 tabular-nums">
                            <div>Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                            @if(($menu->category->name ?? '') === 'Minuman')
                                <div class="text-[11px] font-normal text-slate-400">Jumbo: Rp {{ number_format($menu->price + \App\Models\Menu::JUMBO_EXTRA_PRICE, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-6 text-slate-600">
                            <div>{{ $menu->recipe_note ?: '-' }}</div>
                            @if($menu->rawMaterials->isNotEmpty() || ($menu->category->name ?? '') === 'Minuman')
                                <div class="mt-1.5 flex flex-wrap gap-1">
                                    @foreach($menu->rawMaterials as $rm)
                                        <span class="inline-flex items-center rounded bg-[#F8F6F1] border border-[#E7E3DA] px-1.5 py-0.5 text-[10px] font-medium text-slate-600">
                                            {{ $rm->name }}: {{ $rm->pivot->quantity }} {{ $rm->unit }}
                                        </span>
                                    @endforeach
                                    @if(($menu->category->name ?? '') === 'Minuman')
                                        <span class="inline-flex items-center rounded bg-emerald-50 border border-emerald-200/70 px-1.5 py-0.5 text-[10px] font-medium text-emerald-700">
                                            Cup Regular/Jumbo: 1 pcs
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="py-3.5 px-6">
                            <span class="px-2.5 py-1 rounded-full font-medium {{ $menu->is_available ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                <button type="button"
                                    onclick="openMenuModal('edit', {{ $menu->id }}, {{ $menu->category_id }}, @js($menu->name), {{ $menu->price }}, @js($menu->description ?? ''), @js($menu->recipe_note ?? ''), {{ $menu->is_available ? 'true' : 'false' }}, @js($menu->image ? asset('storage/' . $menu->image) : ''), @js($menu->rawMaterials->map(fn ($rm) => ['raw_material_id' => $rm->id, 'quantity' => $rm->pivot->quantity])->values()))"
                                    title="Edit menu" class="text-xs font-medium text-slate-600 hover:text-[#16794F] px-2 py-1 cursor-pointer">Edit</button>
                                <form action="{{ route('menus.destroy', $menu) }}" method="POST" data-confirm="Hapus menu '{{ $menu->name }}'?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus menu" class="text-xs font-medium text-red-600 px-2 py-1 cursor-pointer">Hapus</button>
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

    <div id="menuModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4 backdrop-blur-[1px]">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E7E3DA] max-h-[90vh] overflow-y-auto">
            <h3 id="menuModalTitle" class="font-serif-display text-xl font-bold text-[#14281D] mb-4">Tambah Menu</h3>
            <form id="menuForm" method="POST" action="{{ route('menus.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="menuMethod" value="POST">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Makanan / Minuman (Opsional)</label>
                    <div class="flex items-center gap-3">
                        <div id="menuImagePreviewBox" class="w-16 h-16 rounded-xl bg-[#F8F6F1] border border-[#E7E3DA] flex items-center justify-center overflow-hidden shrink-0 text-slate-400">
                            <img id="menuImagePreview" src="" alt="Preview" class="hidden w-full h-full object-cover">
                            <svg id="menuImagePlaceholder" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <input type="file" name="image" id="menuImage" accept="image/jpeg,image/png,image/webp" onchange="previewMenuImage(this)"
                                class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#16794F] hover:file:bg-emerald-100 cursor-pointer">
                            <p class="text-[11px] text-slate-400 mt-1">JPG, PNG, WEBP maks. 2MB</p>
                        </div>
                    </div>
                    <label id="removeImageWrapper" class="hidden items-center gap-2 text-xs text-red-600 mt-2 cursor-pointer">
                        <input type="checkbox" name="remove_image" id="removeImageCheckbox" value="1">
                        <span>Hapus foto saat ini</span>
                    </label>
                </div>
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
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Menu</label>
                    <textarea name="description" id="menuDesc" rows="2" placeholder="Jelaskan menu ini dan isiannya (tampil di detail POS)" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Takaran Standar Racikan</label>
                    <textarea name="recipe_note" id="menuRecipe" rows="2" placeholder="Contoh: Teh 150ml + Gula cair 30ml + Es penuh" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="rounded-xl border border-[#E7E3DA] bg-[#FAF9F6] p-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold text-slate-700">Komposisi Bahan Baku (Potong Stok)</label>
                        <button type="button" onclick="addIngredientRow()"
                            class="text-[11px] font-semibold text-[#16794F] hover:underline cursor-pointer">
                            + Tambah Bahan
                        </button>
                    </div>
                    <div id="menuIngredientsList" class="space-y-2"></div>
                    <p class="text-[11px] text-slate-400">Untuk kategori Minuman, Cup Regular / Cup Jumbo otomatis dipotong 1 pcs sesuai ukuran cup saat order.</p>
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
        const availableRawMaterials = @json($rawMaterials->map(fn ($rm) => ['id' => $rm->id, 'name' => $rm->name, 'unit' => $rm->unit])->values());
        let ingredientRowIndex = 0;

        function addIngredientRow(selectedId = '', quantity = '') {
            const list = document.getElementById('menuIngredientsList');
            const idx = ingredientRowIndex++;
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2';

            const select = document.createElement('select');
            select.name = `ingredients[${idx}][raw_material_id]`;
            select.className = 'flex-1 min-w-0 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs';
            select.appendChild(new Option('-- Pilih Bahan --', ''));
            availableRawMaterials.forEach((rm) => {
                const option = new Option(`${rm.name} (${rm.unit})`, rm.id, false, String(rm.id) === String(selectedId));
                select.appendChild(option);
            });

            const qtyInput = document.createElement('input');
            qtyInput.type = 'number';
            qtyInput.name = `ingredients[${idx}][quantity]`;
            qtyInput.value = quantity;
            qtyInput.min = '1';
            qtyInput.placeholder = 'Qty';
            qtyInput.className = 'w-20 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.title = 'Hapus bahan';
            removeBtn.textContent = '×';
            removeBtn.className = 'px-2 py-1 text-xs font-semibold text-red-600 hover:bg-red-50 rounded cursor-pointer';
            removeBtn.onclick = () => row.remove();

            row.append(select, qtyInput, removeBtn);
            list.appendChild(row);
        }

        function renderIngredientRows(ingredients = []) {
            const list = document.getElementById('menuIngredientsList');
            list.innerHTML = '';
            ingredientRowIndex = 0;
            if (Array.isArray(ingredients) && ingredients.length > 0) {
                ingredients.forEach((item) => addIngredientRow(item.raw_material_id, item.quantity));
            }
        }

        function setPreviewImage(url) {
            const img = document.getElementById('menuImagePreview');
            const placeholder = document.getElementById('menuImagePlaceholder');
            if (url) {
                img.src = url;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                img.src = '';
                img.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        }
        function previewMenuImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => setPreviewImage(e.target.result);
                reader.readAsDataURL(input.files[0]);
                document.getElementById('removeImageCheckbox').checked = false;
            }
        }
        function openMenuModal(mode, id = null, catId = '', name = '', price = '', desc = '', recipe = '', avail = true, imageUrl = '', ingredients = []) {
            menuModal.classList.remove('hidden'); menuModal.classList.add('flex');
            const form = document.getElementById('menuForm');
            const removeWrapper = document.getElementById('removeImageWrapper');
            document.getElementById('menuImage').value = '';
            document.getElementById('removeImageCheckbox').checked = false;
            if (mode === 'edit') {
                document.getElementById('menuModalTitle').textContent = 'Edit Menu';
                form.action = `/menus/${id}`;
                document.getElementById('menuMethod').value = 'PUT';
                document.getElementById('menuCat').value = catId;
                document.getElementById('menuName').value = name;
                document.getElementById('menuPrice').value = price;
                document.getElementById('menuDesc').value = desc;
                document.getElementById('menuRecipe').value = recipe;
                document.getElementById('menuAvail').checked = avail;
                setPreviewImage(imageUrl);
                renderIngredientRows(ingredients);
                if (imageUrl) {
                    removeWrapper.classList.remove('hidden'); removeWrapper.classList.add('flex');
                } else {
                    removeWrapper.classList.add('hidden'); removeWrapper.classList.remove('flex');
                }
            } else {
                document.getElementById('menuModalTitle').textContent = 'Tambah Menu';
                form.action = "{{ route('menus.store') }}";
                document.getElementById('menuMethod').value = 'POST';
                document.getElementById('menuName').value = '';
                document.getElementById('menuPrice').value = '';
                document.getElementById('menuDesc').value = '';
                document.getElementById('menuRecipe').value = '';
                document.getElementById('menuAvail').checked = true;
                setPreviewImage('');
                renderIngredientRows([]);
                removeWrapper.classList.add('hidden'); removeWrapper.classList.remove('flex');
            }
        }
        function closeMenuModal() { menuModal.classList.add('hidden'); menuModal.classList.remove('flex'); }
    </script>
@endsection

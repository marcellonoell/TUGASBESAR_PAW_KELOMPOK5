@extends('layouts.app')

@section('title', 'Input Order (POS) - Celoteh')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Input Order (POS Kasir)</h1>
        <p class="text-xs text-slate-500 mt-1">Pilih menu, tekan gambar untuk melihat deskripsi, dan hitung kembalian otomatis</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text" id="posSearch" placeholder="Cari menu..." oninput="filterPosMenus()"
                    class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs sm:w-56 focus:border-[#16794F] focus:outline-none">
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1">
                    <button type="button" data-cat-btn="" onclick="selectPosCategory('')"
                        class="pos-cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#12372A] text-white whitespace-nowrap cursor-pointer">
                        Semua
                    </button>
                    @foreach($categories as $cat)
                        <button type="button" data-cat-btn="{{ $cat->id }}" onclick="selectPosCategory('{{ $cat->id }}')"
                            class="pos-cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-[#E7E3DA] text-slate-600 hover:text-[#14281D] whitespace-nowrap cursor-pointer">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div id="posMenuGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($menus as $menu)
                    @php
                        $imageUrl = $menu->image ? asset('storage/' . $menu->image) : '';
                        $isDrink = ($menu->category->name ?? '') === 'Minuman';
                        $jumboPrice = $menu->price + \App\Models\Menu::JUMBO_EXTRA_PRICE;
                    @endphp
                    <div data-pos-card data-name="{{ strtolower($menu->name) }}" data-category="{{ $menu->category_id }}"
                        class="bg-white rounded-2xl border border-[#E7E3DA] p-5 flex flex-col justify-between shadow-sm hover:border-[#16794F]/40 hover:shadow transition-all">
                        <div>
                            <button type="button"
                                onclick="openMenuDetailModal(@js($menu->name), @js($menu->category->name ?? '-'), {{ $menu->price }}, {{ $isDrink ? $jumboPrice : 'null' }}, @js($menu->description ?? ''), @js($imageUrl))"
                                title="Lihat deskripsi {{ $menu->name }}"
                                class="group relative w-full aspect-square rounded-xl mb-3.5 overflow-hidden bg-[#F8F6F1] border border-[#E7E3DA] block cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#16794F]/40">
                                @if($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $menu->name }}" loading="lazy"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300 group-hover:text-[#16794F]/60 transition-colors">
                                        <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                    </div>
                                @endif
                                <span class="absolute bottom-2 right-2 inline-flex items-center gap-1 rounded-full bg-white/90 backdrop-blur-xs px-2.5 py-1 text-[10px] font-semibold text-[#14281D] shadow-sm border border-[#E7E3DA] opacity-85 group-hover:opacity-100 transition">
                                    <svg class="w-3 h-3 text-[#16794F]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Detail
                                </span>
                            </button>

                            <span class="inline-block text-[10px] font-semibold uppercase tracking-wide text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
                                {{ $menu->category->name ?? '-' }}
                            </span>
                            <h3 class="mt-2 font-semibold text-slate-800 text-sm leading-snug line-clamp-1">{{ $menu->name }}</h3>
                            <p id="menuPriceDisplay-{{ $menu->id }}" class="text-sm font-bold text-[#16794F] mt-1 tabular-nums">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </p>

                            @if($isDrink)
                                <div class="mt-3.5">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Ukuran Cup</p>
                                    <div class="grid grid-cols-2 gap-1.5" data-size-group="{{ $menu->id }}">
                                        <button type="button"
                                            onclick="selectCupSize({{ $menu->id }}, 'Regular', {{ $menu->price }}, this)"
                                            class="size-btn py-1.5 px-2 rounded-lg text-[11px] font-semibold border transition cursor-pointer bg-[#12372A] text-white border-[#12372A]">
                                            Regular
                                        </button>
                                        <button type="button"
                                            onclick="selectCupSize({{ $menu->id }}, 'Jumbo', {{ $jumboPrice }}, this)"
                                            class="size-btn py-1.5 px-2 rounded-lg text-[11px] font-semibold border transition cursor-pointer bg-white text-slate-600 border-[#E7E3DA] hover:border-[#16794F]">
                                            Jumbo
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button type="button"
                            onclick="addToCart({{ $menu->id }}, @js($menu->name), {{ $menu->price }}, {{ $isDrink ? 'true' : 'false' }})"
                            class="mt-4 w-full rounded-lg bg-[#16794F] hover:bg-[#126240] text-white text-xs font-semibold py-2.5 transition cursor-pointer">
                            + Tambah ke Keranjang
                        </button>
                    </div>
                @endforeach
            </div>
            <p id="posEmptyState" class="hidden py-10 text-center text-xs text-slate-400 bg-white rounded-2xl border border-[#E7E3DA] shadow-sm">
                Menu tidak ditemukan untuk filter ini.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm h-fit lg:sticky lg:top-8">
            <h2 class="font-serif-display text-lg font-bold text-[#14281D] mb-4">Keranjang Pesanan</h2>
            <form action="{{ route('orders.store') }}" method="POST" id="posForm" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelanggan</label>
                    <input type="text" name="customer_name" placeholder="Pelanggan Umum" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
                </div>

                <div id="cartItems" class="space-y-3 border-y border-[#EFECE5] py-3 min-h-[80px] text-xs">
                    <p class="text-slate-400 text-center py-4">Belum ada menu dipilih.</p>
                </div>

                <div id="hiddenInputs"></div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between font-bold text-[#14281D]">
                        <span>Total Bayar</span>
                        <span id="totalDisplay" class="tabular-nums">Rp 0</span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Metode Pembayaran</label>
                        <input type="hidden" name="payment_method" id="paymentMethodInput" value="tunai">
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" id="payBtnTunai" onclick="setPaymentMethod('tunai')"
                                class="py-2 rounded-lg text-xs font-semibold border bg-[#12372A] text-white border-[#12372A] cursor-pointer">
                                Tunai
                            </button>
                            <button type="button" id="payBtnQris" onclick="setPaymentMethod('qris')"
                                class="py-2 rounded-lg text-xs font-semibold border bg-white text-slate-600 border-[#E7E3DA] hover:border-[#16794F] cursor-pointer">
                                QRIS
                            </button>
                        </div>
                    </div>

                    <div id="tunaiFields" class="space-y-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Uang Tunai Diterima (Rp)</label>
                            <input type="number" name="cash_received" id="cashInput" required min="0" oninput="renderCart()"
                                class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold">
                        </div>
                        <div class="flex justify-between text-xs font-semibold text-[#16794F]">
                            <span>Kembalian (Otomatis)</span>
                            <span id="changeDisplay" class="tabular-nums">Rp 0</span>
                        </div>
                        <p id="cashWarning" class="hidden text-[11px] text-red-600 font-medium"></p>
                    </div>

                    <div id="qrisInfo" class="hidden rounded-xl border border-emerald-200 bg-emerald-50/70 p-3 text-xs text-emerald-900 space-y-1">
                        <p class="font-semibold">Pembayaran Non-Tunai (QRIS)</p>
                        <p class="text-[11px] text-emerald-700">Nominal otomatis sesuai Total Bayar (<span id="qrisTotalText" class="font-bold">Rp 0</span>). Pesanan akan masuk dengan status <span class="font-semibold">Menunggu Konfirmasi</span> sampai pembayaran dikonfirmasi.</p>
                    </div>
                </div>

                <button type="submit" id="posSubmitBtn" disabled
                    class="w-full rounded-lg bg-[#12372A] hover:bg-[#0d281e] disabled:opacity-45 disabled:cursor-not-allowed text-white text-xs font-semibold py-3 cursor-pointer">
                    Simpan &amp; Proses Order
                </button>
            </form>
        </div>
    </div>

    <div id="menuDetailModal" onclick="if (event.target === this) closeMenuDetailModal()"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4 backdrop-blur-[1px]">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-[#E7E3DA] space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span id="detailMenuCategory" class="inline-block text-[10px] font-semibold uppercase tracking-wide text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded"></span>
                    <h3 id="detailMenuName" class="font-serif-display text-xl font-bold text-[#14281D] mt-1.5"></h3>
                </div>
                <button type="button" onclick="closeMenuDetailModal()"
                    class="w-8 h-8 rounded-lg border border-[#E7E3DA] text-slate-500 hover:text-slate-800 hover:bg-slate-50 flex items-center justify-center text-sm cursor-pointer">
                    &times;
                </button>
            </div>

            <div class="w-full aspect-[4/3] rounded-xl overflow-hidden bg-[#F8F6F1] border border-[#E7E3DA] flex items-center justify-center">
                <img id="detailMenuImage" src="" alt="" class="hidden w-full h-full object-cover">
                <div id="detailMenuPlaceholder" class="text-slate-300 flex flex-col items-center gap-1.5">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span class="text-[11px] text-slate-400">Belum ada foto</span>
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <span class="text-xs font-medium text-slate-500">Harga</span>
                <span id="detailMenuPrice" class="text-base font-bold text-[#16794F] tabular-nums"></span>
            </div>

            <div class="rounded-xl bg-[#F8F6F1] border border-[#E7E3DA] p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Deskripsi Menu</p>
                <p id="detailMenuDesc" class="text-xs text-slate-700 leading-relaxed"></p>
            </div>

            <div class="flex justify-end pt-1">
                <button type="button" onclick="closeMenuDetailModal()"
                    class="rounded-lg bg-[#12372A] hover:bg-[#0d281e] text-white text-xs font-semibold px-5 py-2.5 cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        const JUMBO_EXTRA_PRICE = {{ \App\Models\Menu::JUMBO_EXTRA_PRICE }};
        let cart = {};
        let selectedCategory = '';
        let selectedSizes = {};
        let paymentMethod = 'tunai';

        function openMenuDetailModal(name, category, regularPrice, jumboPrice, desc, imageUrl) {
            const modal = document.getElementById('menuDetailModal');
            document.getElementById('detailMenuName').textContent = name;
            document.getElementById('detailMenuCategory').textContent = category;
            document.getElementById('detailMenuPrice').textContent = jumboPrice !== null
                ? `Regular ${formatRp(regularPrice)} · Jumbo ${formatRp(jumboPrice)}`
                : formatRp(regularPrice);
            document.getElementById('detailMenuDesc').textContent = desc && desc.trim() !== ''
                ? desc
                : 'Belum ada deskripsi untuk menu ini.';

            const img = document.getElementById('detailMenuImage');
            const placeholder = document.getElementById('detailMenuPlaceholder');
            if (imageUrl) {
                img.src = imageUrl;
                img.alt = name;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                img.src = '';
                img.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeMenuDetailModal() {
            const modal = document.getElementById('menuDetailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenuDetailModal();
        });

        function setPaymentMethod(method) {
            paymentMethod = method;
            document.getElementById('paymentMethodInput').value = method;

            const btnTunai = document.getElementById('payBtnTunai');
            const btnQris = document.getElementById('payBtnQris');
            const tunaiFields = document.getElementById('tunaiFields');
            const qrisInfo = document.getElementById('qrisInfo');
            const cashInput = document.getElementById('cashInput');

            const activeCls = 'py-2 rounded-lg text-xs font-semibold border bg-[#12372A] text-white border-[#12372A] cursor-pointer';
            const inactiveCls = 'py-2 rounded-lg text-xs font-semibold border bg-white text-slate-600 border-[#E7E3DA] hover:border-[#16794F] cursor-pointer';

            if (method === 'qris') {
                btnQris.className = activeCls;
                btnTunai.className = inactiveCls;
                tunaiFields.classList.add('hidden');
                qrisInfo.classList.remove('hidden');
                cashInput.required = false;
            } else {
                btnTunai.className = activeCls;
                btnQris.className = inactiveCls;
                tunaiFields.classList.remove('hidden');
                qrisInfo.classList.add('hidden');
                cashInput.required = true;
            }
            renderCart();
        }

        function selectCupSize(menuId, size, sizePrice, btn) {
            selectedSizes[menuId] = size;
            const priceEl = document.getElementById(`menuPriceDisplay-${menuId}`);
            if (priceEl) {
                priceEl.textContent = formatRp(sizePrice);
            }
            const group = btn.closest(`[data-size-group="${menuId}"]`);
            if (group) {
                group.querySelectorAll('.size-btn').forEach((el) => {
                    const active = el === btn;
                    el.className = active
                        ? 'size-btn py-1.5 px-2 rounded-lg text-[11px] font-semibold border transition cursor-pointer bg-[#12372A] text-white border-[#12372A]'
                        : 'size-btn py-1.5 px-2 rounded-lg text-[11px] font-semibold border transition cursor-pointer bg-white text-slate-600 border-[#E7E3DA] hover:border-[#16794F]';
                });
            }
        }

        function selectPosCategory(catId) {
            selectedCategory = catId;
            document.querySelectorAll('.pos-cat-btn').forEach((btn) => {
                const active = btn.dataset.catBtn === catId;
                btn.className = active
                    ? 'pos-cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#12372A] text-white whitespace-nowrap cursor-pointer'
                    : 'pos-cat-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-[#E7E3DA] text-slate-600 hover:text-[#14281D] whitespace-nowrap cursor-pointer';
            });
            filterPosMenus();
        }

        function filterPosMenus() {
            const q = (document.getElementById('posSearch').value || '').trim().toLowerCase();
            const cards = document.querySelectorAll('[data-pos-card]');
            let visibleCount = 0;
            cards.forEach((card) => {
                const matchName = !q || card.dataset.name.includes(q);
                const matchCat = !selectedCategory || card.dataset.category === selectedCategory;
                const show = matchName && matchCat;
                card.classList.toggle('hidden', !show);
                if (show) visibleCount++;
            });
            document.getElementById('posEmptyState').classList.toggle('hidden', visibleCount > 0);
        }

        function formatRp(num) { return 'Rp ' + Number(num).toLocaleString('id-ID'); }

        function addToCart(id, name, basePrice, isDrink) {
            const size = isDrink ? (selectedSizes[id] || 'Regular') : '';
            const unitPrice = isDrink && size === 'Jumbo' ? basePrice + JUMBO_EXTRA_PRICE : basePrice;
            const key = isDrink ? `${id}_${size}` : `${id}_food`;
            if (!cart[key]) cart[key] = { key, id, size, name, price: unitPrice, qty: 0 };
            cart[key].qty += 1;
            renderCart();
        }

        function updateQty(key, delta) {
            if (!cart[key]) return;
            cart[key].qty += delta;
            if (cart[key].qty <= 0) delete cart[key];
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cartItems');
            const hidden = document.getElementById('hiddenInputs');
            const submitBtn = document.getElementById('posSubmitBtn');
            const cashWarning = document.getElementById('cashWarning');
            const items = Object.values(cart);
            if (items.length === 0) {
                container.innerHTML = '<p class="text-slate-400 text-center py-4">Belum ada menu dipilih.</p>';
                hidden.innerHTML = '';
                document.getElementById('totalDisplay').textContent = 'Rp 0';
                document.getElementById('changeDisplay').textContent = 'Rp 0';
                cashWarning.classList.add('hidden');
                submitBtn.disabled = true;
                return;
            }

            let total = 0;
            let html = '';
            let inputs = '';
            items.forEach((item, idx) => {
                const sub = item.price * item.qty;
                total += sub;
                html += `<div class="flex justify-between items-start gap-2">
                    <div>
                        <p class="font-semibold text-slate-800">${item.name} ${item.size ? `<span class="text-[10px] font-medium px-1.5 py-0.5 rounded bg-emerald-50 text-[#16794F]">${item.size}</span>` : ''}</p>
                        <p class="text-[11px] text-[#16794F] tabular-nums">${formatRp(sub)}</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="updateQty('${item.key}', -1)" aria-label="Kurangi jumlah" class="w-6 h-6 rounded bg-slate-100 font-bold cursor-pointer">-</button>
                        <span class="w-5 text-center font-semibold">${item.qty}</span>
                        <button type="button" onclick="updateQty('${item.key}', 1)" aria-label="Tambah jumlah" class="w-6 h-6 rounded bg-slate-100 font-bold cursor-pointer">+</button>
                    </div>
                </div>`;
                inputs += `<input type="hidden" name="items[${idx}][menu_id]" value="${item.id}">
                           <input type="hidden" name="items[${idx}][cup_size]" value="${item.size}">
                           <input type="hidden" name="items[${idx}][quantity]" value="${item.qty}">`;
            });

            container.innerHTML = html;
            hidden.innerHTML = inputs;
            document.getElementById('totalDisplay').textContent = formatRp(total);
            document.getElementById('qrisTotalText').textContent = formatRp(total);

            if (paymentMethod === 'qris') {
                cashWarning.classList.add('hidden');
                submitBtn.disabled = false;
                return;
            }

            const cashRaw = document.getElementById('cashInput').value;
            const cash = parseInt(cashRaw || 0, 10);
            const change = Math.max(0, cash - total);
            document.getElementById('changeDisplay').textContent = formatRp(change);

            const insufficient = cash < total;
            submitBtn.disabled = insufficient;
            if (cashRaw !== '' && insufficient) {
                cashWarning.textContent = `Uang tunai masih kurang ${formatRp(total - cash)}.`;
                cashWarning.classList.remove('hidden');
            } else {
                cashWarning.classList.add('hidden');
            }
        }
    </script>
@endsection

@extends('layouts.app')

@section('title', 'Input Order (POS) - Celoteh')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Input Order (POS Kasir)</h1>
        <p class="text-xs text-slate-500 mt-1">Pilih menu, cek takaran standar racikan, dan hitung kembalian otomatis</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($menus as $menu)
                    <div class="bg-white rounded-2xl border border-[#E7E3DA] p-4 flex flex-col justify-between shadow-sm">
                        <div>
                            <span class="text-[10px] font-semibold uppercase text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
                                {{ $menu->category->name ?? '-' }}
                            </span>
                            <h3 class="mt-2 font-semibold text-slate-800 text-sm">{{ $menu->name }}</h3>
                            <p class="text-xs font-bold text-[#16794F] mt-0.5">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                            @if($menu->recipe_note)
                                <p class="mt-2 text-[11px] font-mono text-slate-500 bg-[#F8F6F1] rounded px-2 py-1">
                                    Takaran: {{ $menu->recipe_note }}
                                </p>
                            @endif
                        </div>
                        <button type="button"
                            onclick="addToCart({{ $menu->id }}, @js($menu->name), {{ $menu->price }}, @js($menu->recipe_note ?? ''))"
                            class="mt-4 w-full rounded-lg bg-[#16794F] hover:bg-[#126240] text-white text-xs font-semibold py-2 cursor-pointer">
                            + Tambah ke Keranjang
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm h-fit">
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

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between font-bold text-[#14281D]">
                        <span>Total Bayar</span>
                        <span id="totalDisplay">Rp 0</span>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Uang Tunai Diterima (Rp)</label>
                        <input type="number" name="cash_received" id="cashInput" required min="0" oninput="renderCart()"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold">
                    </div>
                    <div class="flex justify-between text-xs font-semibold text-[#16794F]">
                        <span>Kembalian (Otomatis)</span>
                        <span id="changeDisplay">Rp 0</span>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-lg bg-[#12372A] hover:bg-[#0d281e] text-white text-xs font-semibold py-3 cursor-pointer">
                    Simpan &amp; Proses Order
                </button>
            </form>
        </div>
    </div>

    <script>
        let cart = {};
        function formatRp(num) { return 'Rp ' + Number(num).toLocaleString('id-ID'); }

        function addToCart(id, name, price, recipe) {
            if (!cart[id]) cart[id] = { id, name, price, recipe, qty: 0 };
            cart[id].qty += 1;
            renderCart();
        }

        function updateQty(id, delta) {
            if (!cart[id]) return;
            cart[id].qty += delta;
            if (cart[id].qty <= 0) delete cart[id];
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cartItems');
            const hidden = document.getElementById('hiddenInputs');
            const items = Object.values(cart);
            if (items.length === 0) {
                container.innerHTML = '<p class="text-slate-400 text-center py-4">Belum ada menu dipilih.</p>';
                hidden.innerHTML = '';
                document.getElementById('totalDisplay').textContent = 'Rp 0';
                document.getElementById('changeDisplay').textContent = 'Rp 0';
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
                        <p class="font-semibold text-slate-800">${item.name}</p>
                        ${item.recipe ? `<p class="text-[10px] font-mono text-slate-500">${item.recipe}</p>` : ''}
                        <p class="text-[11px] text-[#16794F]">${formatRp(sub)}</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="updateQty(${item.id}, -1)" class="w-6 h-6 rounded bg-slate-100 font-bold cursor-pointer">-</button>
                        <span class="w-5 text-center font-semibold">${item.qty}</span>
                        <button type="button" onclick="updateQty(${item.id}, 1)" class="w-6 h-6 rounded bg-slate-100 font-bold cursor-pointer">+</button>
                    </div>
                </div>`;
                inputs += `<input type="hidden" name="items[${idx}][menu_id]" value="${item.id}">
                           <input type="hidden" name="items[${idx}][quantity]" value="${item.qty}">`;
            });

            container.innerHTML = html;
            hidden.innerHTML = inputs;
            document.getElementById('totalDisplay').textContent = formatRp(total);

            const cash = parseInt(document.getElementById('cashInput').value || 0, 10);
            const change = Math.max(0, cash - total);
            document.getElementById('changeDisplay').textContent = formatRp(change);
        }
    </script>
@endsection

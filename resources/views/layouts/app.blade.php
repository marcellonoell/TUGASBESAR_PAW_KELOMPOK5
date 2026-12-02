<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Celoteh')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif-display { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col md:flex-row bg-[#F8F6F1] text-slate-800">
    <aside class="w-full md:w-60 shrink-0 bg-[#12372A] text-emerald-100 flex flex-col justify-between md:min-h-screen">
        <div>
            <div class="px-6 py-5 flex items-center justify-between border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-[#F59E0B] flex items-center justify-center text-[#12372A] font-bold text-sm">C</div>
                    <span class="text-white font-semibold tracking-tight text-base">Celoteh</span>
                </div>
            </div>

            <nav class="px-3 py-4 space-y-5 text-sm">
                @if(auth()->user()->role === 'owner')
                <div>
                    <p class="px-3 mb-1.5 text-[10px] font-semibold tracking-wider text-emerald-300/60 uppercase">Utama</p>
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                        <span>Dashboard</span>
                    </a>
                </div>

                <div>
                    <p class="px-3 mb-1.5 text-[10px] font-semibold tracking-wider text-emerald-300/60 uppercase">Data Master</p>
                    <div class="space-y-1">
                        <a href="{{ route('categories.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('categories.*') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                            <span>Kategori</span>
                        </a>
                        <a href="{{ route('menus.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('menus.*') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                            <span>Menu &amp; Takaran</span>
                        </a>
                        <a href="{{ route('raw-materials.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('raw-materials.*') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                            <span>Bahan Baku</span>
                        </a>
                    </div>
                </div>
                @endif

                <div>
                    <p class="px-3 mb-1.5 text-[10px] font-semibold tracking-wider text-emerald-300/60 uppercase">Operasional</p>
                    <div class="space-y-1">
                        <a href="{{ route('orders.create') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('orders.create') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                            <span>+ Input Order (POS)</span>
                        </a>
                        <a href="{{ route('orders.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('orders.index') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                            <span>Antrean Order</span>
                        </a>
                        <a href="{{ route('stock-movements.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('stock-movements.*') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                            <span>Mutasi Stok</span>
                        </a>
                    </div>
                </div>

                @if(auth()->user()->role === 'owner')
                <div>
                    <p class="px-3 mb-1.5 text-[10px] font-semibold tracking-wider text-emerald-300/60 uppercase">Laporan &amp; Akun</p>
                    <div class="space-y-1">
                        <a href="{{ route('reports.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('reports.*') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                            <span>Laporan</span>
                        </a>
                        <a href="{{ route('users.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('users.*') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                            <span>Pengguna</span>
                        </a>
                    </div>
                </div>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t border-white/10">
            <div class="mb-2 px-2">
                <p class="text-xs font-semibold text-white">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-emerald-300/70 capitalize">{{ auth()->user()->role }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-xs text-red-200 hover:bg-red-500/20 transition cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-8 overflow-y-auto">
        @if(session('error'))
            <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                <span>&#9888;</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800">
                <span>&#10003;</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

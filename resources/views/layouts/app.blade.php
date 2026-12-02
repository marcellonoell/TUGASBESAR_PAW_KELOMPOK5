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
<body class="min-h-screen flex bg-[#F8F6F1] text-slate-800">
    <aside class="w-60 shrink-0 bg-[#12372A] text-emerald-100 flex flex-col justify-between min-h-screen">
        <div>
            <div class="px-6 py-6 flex items-center gap-3 border-b border-white/10">
                <div class="w-8 h-8 rounded-full bg-[#F59E0B] flex items-center justify-center text-[#12372A] font-bold text-sm">
                    C
                </div>
                <span class="text-white font-semibold tracking-tight text-base">Celoteh</span>
            </div>

            <nav class="px-3 py-5 space-y-6 text-sm">
                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold tracking-wider text-emerald-300/60 uppercase">Utama</p>
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                        <span>Dashboard</span>
                    </a>
                </div>

                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold tracking-wider text-emerald-300/60 uppercase">Data Master</p>
                    <div class="space-y-1">
                        <a href="{{ route('categories.index') }}"
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('categories.*') ? 'bg-white/15 text-white font-medium' : 'text-emerald-100/80 hover:bg-white/10' }}">
                            <span>Kategori</span>
                        </a>
                        <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-emerald-100/80 hover:bg-white/10">
                            <span>Menu</span>
                        </a>
                        <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-emerald-100/80 hover:bg-white/10">
                            <span>Bahan Baku</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold tracking-wider text-emerald-300/60 uppercase">Operasional</p>
                    <div class="space-y-1">
                        <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-emerald-100/80 hover:bg-white/10">
                            <span>Order</span>
                        </a>
                        <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-emerald-100/80 hover:bg-white/10">
                            <span>Stok</span>
                        </a>
                    </div>
                </div>

                @if(auth()->user()->role === 'owner')
                <div>
                    <p class="px-3 mb-2 text-[10px] font-semibold tracking-wider text-emerald-300/60 uppercase">Laporan &amp; Akun</p>
                    <div class="space-y-1">
                        <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-emerald-100/80 hover:bg-white/10">
                            <span>Laporan</span>
                        </a>
                        <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-emerald-100/80 hover:bg-white/10">
                            <span>Pengguna</span>
                        </a>
                    </div>
                </div>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t border-white/10">
            <div class="mb-3 px-2">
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

    <main class="flex-1 p-8 overflow-y-auto">
        @yield('content')
    </main>
</body>
</html>

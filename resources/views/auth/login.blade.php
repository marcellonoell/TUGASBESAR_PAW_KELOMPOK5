<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Celoteh</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; overscroll-behavior: none; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; overscroll-behavior: none; }
        .font-serif-display { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="min-h-screen lg:h-screen lg:overflow-hidden flex bg-[#F8F6F1] overscroll-none">
    <div class="hidden lg:flex lg:w-1/2 lg:h-screen flex-col justify-between p-12 text-white bg-gradient-to-br from-[#0F3528] via-[#134634] to-[#1A6349]">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-[#F59E0B] flex items-center justify-center text-[#0F3528] font-bold text-sm">C</div>
            <span class="text-lg font-semibold tracking-tight">Celoteh</span>
        </div>

        <div class="max-w-md space-y-6">
            <h1 class="font-serif-display text-4xl leading-tight font-semibold">
                Pesanan, stok, dan laporan dalam satu tempat.
            </h1>
            <ul class="space-y-2.5 text-sm text-emerald-100/80">
                <li>Catat order dan hitung kembalian otomatis</li>
                <li>Pantau stok bahan baku yang hampir habis</li>
            </ul>
        </div>

        <div class="text-xs text-emerald-200/60">&copy; {{ date('Y') }} Celoteh F&amp;B Management</div>
    </div>

    <div class="w-full lg:w-1/2 lg:overflow-y-auto flex items-center justify-center p-6 sm:p-10">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-[#E7E3DA] p-7 sm:p-9">
            <div class="mb-6">
                <h2 class="font-serif-display text-2xl font-bold text-[#14281D]">Selamat datang</h2>
                <p class="text-xs text-slate-500 mt-1">Masuk dengan akun Pemilik atau Kasir</p>
            </div>

            @if(session('auth_error'))
                <div class="mb-5 flex items-center gap-2.5 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700">
                    <span>&#9888;</span>
                    <span>{{ session('auth_error') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="owner@celoteh.test"
                        class="w-full rounded-lg border {{ $errors->has('email') ? 'border-red-400 bg-red-50/30' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-800 focus:border-[#16794F] focus:outline-none">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password"
                        class="w-full rounded-lg border {{ $errors->has('password') ? 'border-red-400 bg-red-50/30' : 'border-slate-200' }} px-3.5 py-2.5 text-sm text-slate-800 focus:border-[#16794F] focus:outline-none">
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-[#16794F] hover:bg-[#126240] text-white font-semibold text-sm py-2.5 transition cursor-pointer">
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-[#E7E3DA]">
                <div class="flex items-center justify-between mb-2.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Akun Demo</span>
                    <span class="text-[11px] text-slate-400">Klik untuk isi otomatis</span>
                </div>

                <div class="space-y-2">
                    <button type="button" onclick="fillDemoAccount('owner@celoteh.test', 'password123')"
                        class="w-full text-left rounded-xl border border-[#E7E3DA] bg-[#F8F6F1]/70 hover:border-[#16794F] hover:bg-[#16794F]/5 px-3.5 py-2.5 transition cursor-pointer">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[#14281D]">Owner Celoteh</span>
                            <span class="rounded-full bg-[#16794F]/10 text-[#16794F] px-2 py-0.5 text-[10px] font-semibold">Pemilik</span>
                        </div>
                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] text-slate-600">
                            <span>Email: <code class="font-mono text-slate-800">owner@celoteh.test</code></span>
                            <span>Password: <code class="font-mono text-slate-800">password123</code></span>
                        </div>
                    </button>

                    <button type="button" onclick="fillDemoAccount('kasir@celoteh.test', 'password123')"
                        class="w-full text-left rounded-xl border border-[#E7E3DA] bg-[#F8F6F1]/70 hover:border-[#16794F] hover:bg-[#16794F]/5 px-3.5 py-2.5 transition cursor-pointer">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[#14281D]">Rayen</span>
                            <span class="rounded-full bg-[#F59E0B]/15 text-[#9A5B00] px-2 py-0.5 text-[10px] font-semibold">Kasir</span>
                        </div>
                        <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] text-slate-600">
                            <span>Email: <code class="font-mono text-slate-800">kasir@celoteh.test</code></span>
                            <span>Password: <code class="font-mono text-slate-800">password123</code></span>
                        </div>
                    </button>
                </div>
            </div>

            <p class="mt-5 text-center text-[11px] text-slate-400">
                Pemilik masuk ke Dashboard, Kasir masuk ke halaman Order.
            </p>
        </div>
    </div>

    <script>
        function fillDemoAccount(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>

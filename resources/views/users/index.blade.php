@extends('layouts.app')

@section('title', 'Kelola Pengguna - Celoteh')

@section('content')
    <div class="mb-6">
        <h1 class="font-serif-display text-2xl font-bold text-[#14281D]">Kelola Pengguna</h1>
        <p class="text-xs text-slate-500 mt-1">Atur akun Pemilik dan Kasir yang berhak mengakses aplikasi</p>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E3DA] p-6 shadow-sm mb-6">
        <form action="{{ route('users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama</label>
                <input type="text" name="name" required placeholder="Nama lengkap" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" required placeholder="email@celoteh.test" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required minlength="6" placeholder="Min. 6 karakter" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Peran</label>
                <select name="role" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
                    <option value="kasir">Kasir</option>
                    <option value="owner">Owner</option>
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-[#16794F] text-white text-xs font-semibold py-2.5 cursor-pointer">+ Tambah Akun</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#E7E3DA] shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#EFECE5] text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-6">Nama</th>
                    <th class="py-4 px-6">Email</th>
                    <th class="py-4 px-6">Peran</th>
                    <th class="py-4 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3F0EA] text-xs">
                @foreach($users as $u)
                    <tr>
                        <td class="py-3.5 px-6 font-medium text-slate-800">{{ $u->name }}</td>
                        <td class="py-3.5 px-6 text-slate-500">{{ $u->email }}</td>
                        <td class="py-3.5 px-6 capitalize font-semibold text-[#16794F]">{{ $u->role }}</td>
                        <td class="py-3.5 px-6 text-right">
                            @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-medium cursor-pointer">Hapus</button>
                                </form>
                            @else
                                <span class="text-slate-400">Akun Aktif</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

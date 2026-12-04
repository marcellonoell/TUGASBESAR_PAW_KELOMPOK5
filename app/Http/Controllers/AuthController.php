<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman form login untuk Owner dan Kasir
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memvalidasi kredensial pengguna dan mengarahkan ke dashboard sesuai role
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $target = Auth::user()->role === 'owner' ? route('dashboard') : route('orders.index');
            return redirect()->intended($target);
        }

        return back()
            ->with('auth_error', 'Email atau password salah.')
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

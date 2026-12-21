<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman form login untuk Owner dan Kasir.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Memvalidasi kredensial pengguna dan mengarahkan ke halaman sesuai role.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Password wajib diisi.',
            ]
        );

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->with('auth_error', 'Email atau password salah.')
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $targetRoute = Auth::user()->role === 'owner'
            ? route('dashboard')
            : route('orders.index');

        return redirect()->intended($targetRoute);
    }

    /**
     * Mengakhiri sesi pengguna, meng-invalidate session, dan meregenerasi CSRF token.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
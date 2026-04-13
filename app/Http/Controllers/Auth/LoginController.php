<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan view form login.
     * Rute yang cocok: GET /login
     */
    public function create(): View
    {
        // Mengembalikan view login.blade.php
        return view('auth.login');
    }

    /**
     * Tangani permintaan otentikasi yang masuk (Proses Login).
     * Rute yang cocok: POST /login
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. Coba Otentikasi
        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        // 3. Jika otentikasi gagal
        return back()->withErrors([
            'email' => 'Username atau Password salah. Silakan coba lagi.',
        ])->onlyInput('email');
    }

    /**
     * Hancurkan sesi otentikasi pengguna (Logout).
     * Rute yang cocok: POST /logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Redirect ke halaman beranda atau login setelah logout
        return redirect('/');
    }
}

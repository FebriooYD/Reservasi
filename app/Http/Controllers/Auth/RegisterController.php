<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User; // Pastikan menggunakan model User Anda
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Tampilkan view form pendaftaran.
     * Rute yang cocok: GET /register
     */
    public function create(): View
    {
        // Mengembalikan view register.blade.php
        return view('auth.register');
    }

    /**
     * Tangani permintaan pendaftaran yang masuk (Proses Register).
     * Rute yang cocok: POST /register
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Data Input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Buat Pengguna Baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Enkripsi password
        ]);

        // 3. Login Pengguna Secara Otomatis
        Auth::login($user);

        // 4. Redirect ke Halaman Beranda/Dashboard setelah berhasil
        return redirect('/');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Asumsi Anda mungkin perlu model User untuk statistik

class AdminController extends Controller
{
    /**
     * Tampilkan halaman Admin Dashboard.
     * Route: GET /admin/dashboard (Nama Route: admin.dashboard)
     * Middleware 'auth' dan 'role:admin' harus sudah terpasang di route.
     */
    public function dashboard()
    {
        // 1. Pengecekan Keamanan (Optional, karena sudah ada di Route Middleware)
        // if (!Auth::user()->isAdmin()) {
        //     abort(403, 'Akses Ditolak. Anda bukan Admin.');
        // }

        // 2. Ambil Data Statistik (Contoh data)
        $totalUsers = User::count();
        // $totalReservations = Reservation::count(); // Jika Anda punya model Reservasi
        // $pendingReservations = Reservation::where('status', 'pending')->count();

        $stats = [
            'total_users' => $totalUsers,
            'total_reservations' => 120, // Data dummy
            'pending_reservations' => 5, // Data dummy
        ];

        // 3. Kembalikan View Admin/dashboard.blade.php
        return view('Admin.dashboard', compact('stats'));
    }

    /**
     * Metode lain (Contoh: untuk /admin/reservations)
     */
    public function reservations()
    {
        // return view('Admin.reservations');
    }

    /**
     * Metode lain (Contoh: untuk /admin/users)
     */
    public function users()
    {
        // return view('Admin.users');
    }
}

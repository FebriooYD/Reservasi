<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JadwalController extends Controller
{
        public function index()
    {
        // Ambil data dari database jika perlu
        // $jadwal = Jadwal::all();
        return view('jadwal.index');
    }
}

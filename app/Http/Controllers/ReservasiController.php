<?php

namespace App\Http\Controllers;

use App\Models\Reservasi; // Import Model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReservasiController extends Controller
{
    /**
     * Menampilkan Form Reservasi untuk User
     */
    public function index()
    {
        // AMBIL DATA DARI MODEL (Bukan dari tabel partais yang kosong)
        $partai = Reservasi::getListPartai();
        $pejabat = Reservasi::getListPejabat();

        // Kirim ke view
        return view('reservasi.index', compact('partai', 'pejabat'));
    }

public function show()
    {
        $user = auth()->user();
        
        // LOGIKA FILTER: Sama dengan getEloquentQuery di Filament
        if ($user->hasRole('super_admin')) {
            // Super admin bisa lihat semua riwayat
            $reservasis = Reservasi::latest()->get();
        } else {
            // User biasa/Admin Partai hanya lihat data sesuai Role mereka
            // Ingat: kita pakai kapital karena tadi Anda set Role di Shield kapital semua
            $userRoles = $user->getRoleNames()->toArray();
            
            $reservasis = Reservasi::whereIn('nama_partai', $userRoles)
                                    ->latest()
                                    ->get();
        }

        return view('reservasi.show', compact('reservasis'));
    }

    /**
     * Menyimpan data reservasi dari User
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nama_pemohon'      => 'required|string|max:100',
            'nomor_pemohon'     => 'required|string|max:20',
            'nama_partai'       => 'required|string',
            'tanggal_kunjungan' => 'required|date|after_or_equal:today',
            'jam_kunjungan'     => 'required|string|max:5',
            'ingin_bertemu'     => 'required|string',
            'topik_diskusi'     => 'required|string|max:255',
            'email_pemohon'     => 'required|email|max:100',
            'surat_izin'        => 'required|file|mimes:pdf,docx|max:2048',
        ], [
            'surat_izin.required' => 'Surat izin kunjungan wajib diunggah.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan tidak boleh hari yang sudah lewat.',
        ]);

        // 2. Proses Upload File
        $pathSuratIzin = null;
        if ($request->hasFile('surat_izin')) {
            $pathSuratIzin = $request->file('surat_izin')->store('surat_reservasi', 'public');
        }

        // 3. Simpan menggunakan Eloquent (Lebih aman & sinkron dengan Model)
        try {
            Reservasi::create([
                'user_id'           => Auth::id(),
                'nama_pemohon'      => $request->nama_pemohon,
                'nomor_pemohon'     => $request->nomor_pemohon,
                'nama_partai'       => $request->nama_partai, // Menyimpan key seperti 'pkb', 'golkar'
                'tanggal_kunjungan' => $request->tanggal_kunjungan,
                'jam_kunjungan'     => $request->jam_kunjungan,
                'ingin_bertemu'     => $request->ingin_bertemu,
                'topik_diskusi'     => $request->topik_diskusi,
                'email_pemohon'     => $request->email_pemohon,
                'surat_izin_path'   => $pathSuratIzin,
                'status'            => 'Pending',
                'warna_hex'         => '#3b82f6', // Default warna biru
            ]);

            return redirect()->back()->with('success', 'Reservasi berhasil diajukan! Admin akan meninjau permohonan Anda.');

        } catch (\Exception $e) {
            if ($pathSuratIzin) {
                Storage::disk('public')->delete($pathSuratIzin);
            }
            return redirect()->back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }
}
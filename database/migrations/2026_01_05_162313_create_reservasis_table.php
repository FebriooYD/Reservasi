<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            // Dibuat nullable agar Guest bisa isi tanpa login
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');

            $table->string('nama_pemohon', 100);
            $table->string('nomor_pemohon', 20);
            $table->string('nama_partai', 100);
            $table->date('tanggal_kunjungan');
            $table->string('jam_kunjungan', 5);
            $table->string('ingin_bertemu');
            $table->string('topik_diskusi');
            $table->string('email_pemohon', 100);
            $table->string('surat_izin_path')->nullable();

            // Tambahkan warna_hex di sini agar bisa tampil di kalender
            $table->string('warna_hex')->nullable()->default('#3788d8');

            // Status gunakan bahasa yang konsisten dengan tombol Filament sebelumnya
            $table->enum('status', ['Pending', 'Setuju', 'Tolak'])->default('Pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};

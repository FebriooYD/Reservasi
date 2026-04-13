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
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->string('nama_partai'); // Contoh: PKB, Gerindra, dll.
            $table->string('perwakilan');  // Nama orang yang berkunjung
            $table->date('tanggal_kunjungan'); // Tanggal untuk di kalender
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->string('warna_hex');   // Kode warna (Contoh: #ff5e5e)
            $table->text('keterangan')->nullable(); // Detail agenda
            $table->enum('status', ['pending', 'disetujui', 'selesai'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};

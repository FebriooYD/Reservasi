@extends('layouts.guest')

@section('title', 'Permintaan Reservasi')

@section('content')
<div class="container py-4" style="max-width: 1000px;">
    <h3 class="fw-bold mb-4" style="color: #495057;">Isi Data Pemohon (Perwakilan)</h3>

    <div class="alert py-3 mb-4 d-flex align-items-center" role="alert" style="background-color: #fffac8; border-color: #fce883;">
        <i class="fas fa-key me-3" style="font-size: 1.5rem; color: #ffc107;"></i>
        <div>
            <span class="fw-bold text-dark">Reservasi</span>
            <br>
            <small class="text-dark">Saat ini anda berada pada tahap awal sebelum melakukan kunjungan ke pusat pemerintahan Kota Tangerang. Silahkan isi formulir reservasi di bawah ini:</small>
        </div>
    </div>

    {{-- Form Reservasi --}}
    <div class="card shadow-sm border-0">
        <div class="card-header py-3" style="background-color: #d4edda; border-color: #c3e6cb;">
            <h5 class="mb-0 fw-bold text-success">Data Pemohon</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('reservasi.store') }}" method="POST" enctype="multipart/form-data" id="reservasi-form">
                @csrf
                <div class="row g-4">
                    {{-- Kolom Kiri --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_pemohon" class="form-label text-muted fw-bold">Nama Pemohon</label>
                            <input type="text" class="form-control @error('nama_pemohon') is-invalid @enderror" id="nama_pemohon" name="nama_pemohon" placeholder="Nama" value="{{ old('nama_pemohon') }}">
                            @error('nama_pemohon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nomor_pemohon" class="form-label text-muted fw-bold">Nomor Pemohon</label>
                            <input type="number" class="form-control @error('nama_pemohon') is-invalid @enderror" id="nomor_pemohon" name="nomor_pemohon" placeholder="Nomor Whatsapp" value="{{ old('nomor_pemohon') }}">
                            @error('nomor_pemohon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_partai" class="form-label text-muted fw-bold">Nama Partai</label>
                                <select name="nama_partai" class="form-select">
                                    @foreach($partai as $key => $label)
                                        <option value="{{ $key }}" {{ old('nama_partai') == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('nama_partai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_kunjungan" class="form-label text-muted fw-bold">Hari Kunjungan</label>
                            <div class="input-group">
                                <input type="date" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan') }}" placeholder="Tanggal Berkunjung">
                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                @error('tanggal_kunjungan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="jam_kunjungan" class="form-label text-muted fw-bold">Jam</label>
                            <select class="form-select @error('jam_kunjungan') is-invalid @enderror" id="jam_kunjungan" name="jam_kunjungan">
                                <option value="09:00" {{ old('jam_kunjungan') == '09:00' ? 'selected' : '' }}>09:00</option>
                                <option value="10:00" {{ old('jam_kunjungan') == '10:00' ? 'selected' : '' }}>10:00</option>
                                <option value="11:00" {{ old('jam_kunjungan') == '11:00' ? 'selected' : '' }}>11:00</option>
                                @php
                                    // Asumsi $pejabat datang dari controller
                                    $jam_options = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00'];
                                @endphp
                                @foreach (array_diff($jam_options, ['09:00', '10:00', '11:00']) as $jam)
                                    <option value="{{ $jam }}" {{ old('jam_kunjungan') == $jam ? 'selected' : '' }}>{{ $jam }}</option>
                                @endforeach
                            </select>
                            @error('jam_kunjungan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Kolom Kanan --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ingin_bertemu" class="form-label text-muted fw-bold">Pejabat Yang Dituju</label>
                            <select name="ingin_bertemu" class="form-select">
                                @foreach($pejabat as $key => $label)
                                    <option value="{{ $key }}" {{ old('ingin_bertemu') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('ingin_bertemu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="topik_diskusi" class="form-label text-muted fw-bold">Topik Diskusi (Terangkan Dengan Jelas)</label>
                            <input type="text" class="form-control @error('topik_diskusi') is-invalid @enderror" id="topik_diskusi" name="topik_diskusi" placeholder="Topik Acara yang dibahas" value="{{ old('topik_diskusi') }}">
                            @error('topik_diskusi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email_pemohon" class="form-label text-muted fw-bold">Email Pemohon</label>
                            <input type="email" class="form-control @error('email_pemohon') is-invalid @enderror" id="email_pemohon" name="email_pemohon" placeholder="Alamat Email" value="{{ old('email_pemohon') }}">
                            @error('email_pemohon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="surat_izin" class="form-label text-muted fw-bold">Surat Izin Kunjungan</label>
                            <input class="form-control @error('surat_izin') is-invalid @enderror" type="file" id="surat_izin" name="surat_izin" accept=".pdf,.docx">
                            <div class="form-text text-muted">
                                <small>Format file yang diizinkan: PDF, DOCX. Maksimal ukuran 2MB.</small>
                            </div>
                            @error('surat_izin')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary me-3 px-4 py-2 fw-bold shadow-sm" style="background-color: #0d6efd; border-color: #0d6efd;">Submit</button>
                    <button type="button" onclick="window.location='{{ url()->previous() }}'" class="btn btn-danger px-4 py-2 fw-bold shadow-sm" style="background-color: #dc3545; border-color: #dc3545;">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // --- 1. HANDLING PESAN SUKSES (setelah redirect dari Controller) ---
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Diajukan!',
                html: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 4000
            });
        @endif

        // --- 2. HANDLING PESAN KEGAGALAN VALIDASI (saat kembali dari Controller) ---
        @if ($errors->any())
            let errorMessages = '';

            @foreach ($errors->all() as $error)
                // Menggunakan addslashes untuk memastikan string HTML/JS tidak rusak
                errorMessages += '<li>{{ addslashes($error) }}</li>';
            @endforeach

            const errorListHtml = `
                <div style="text-align: left; max-width: 400px; margin: 0 auto;">
                    <ul style="padding-left: 20px;">
                        ${errorMessages}
                    </ul>
                </div>
            `;

            Swal.fire({
                icon: 'error',
                title: 'Pengajuan Gagal!',
                html: 'Harap perbaiki data yang error:<br>' + errorListHtml,
                confirmButtonText: 'Tutup',
            });
        @endif
    });
</script>
@endpush

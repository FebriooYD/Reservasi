@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')
<div class="container mx-auto text-center" style="max-width: 900px;">
    <div class="d-flex justify-content-center">
        <img src="{{ asset('images/bg.png') }}" alt="Ilustrasi Rapat/Kunjungan" class="img-fluid" style="height: 50vh">
    </div>

    <h6 class="fw-semibold text-light-blue">Selamat Datang di Layanan Reservasi Kunjungan Partai Politik</h6>

    <div class="my-4">
        <a href="{{ route('jadwal.index') }}" class="btn btn-outline-primary btn-sm px-4">
            <i class="bi bi-calendar-event"></i> Lihat Jadwal Kunjungan
        </a>
    </div>

    @guest
    <p class="fs-6 text-secondary">
        Anda Belum Login. Silakan
        <a href="/register" class="text-light-blue fw-bold text-decoration-underline">Registrasi</a>
        Terlebih Dahulu atau
        <a href="/login" class="text-light-blue fw-bold text-decoration-underline">Masuk</a>
        untuk membuat reservasi.
    </p>
    @endguest
</div>
@endsection

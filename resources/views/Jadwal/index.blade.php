@extends('layouts.guest')

@section('title', 'Jadwal')

@section('content')
<div class="container">
    <h1 class="text-center p-3 fs-1 fw-bold">JADWAL RESERVASI</h1>
    <p class="text-center text-secondary mb-5">
        Daftar Penerimaan Tamu Partai Politik Di Pemerintahan <br> Kota Tangerang
    </p>

    <div class="mx-auto mb-5" style="max-width: 900;">
        <h4 class="mb-4 fw-bold" style="color: #2c3e50;">Keterangan Warna</h4>
        <div class="row g-4">

            {{-- kolom kriri --}}
            <div class="col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <div class="color-box me-3" style="background-color: #ff5e5e;"></div>
                    <span class="fw-medium text-dark">Partai Kebangkitan Bangsa</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="color-box me-3" style="background-color: #5fbaff;"></div>
                    <span class="fw-medium text-dark">Partai Gerakan Indonesia Raya</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="color-box me-3" style="background-color: #6fff5f;"></div>
                    <span class="fw-medium text-dark">Partai Demokrasi Indonesia Perjuangan</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="color-box me-3" style="background-color: #ff5fdf;"></div>
                    <span class="fw-medium text-dark">Partai Golongan Karya </span>
                </div>
            </div>
            {{-- kolom kanan --}}
            <div class="col-md-6">
                 <div class="d-flex align-items-center mb-3">
                    <div class="color-box me-3" style="background-color: #ffcc6e;"></div>
                    <span class="fw-medium text-dark">Partai Kebangkitan Bangsa</span>
                </div>
                 <div class="d-flex align-items-center mb-3">
                    <div class="color-box me-3" style="background-color: #6ee9ff;"></div>
                    <span class="fw-medium text-dark">Partai Amanat Nasional</span>
                </div>
                 <div class="d-flex align-items-center mb-3">
                    <div class="color-box me-3" style="background-color: #e1ec14;"></div>
                    <span class="fw-medium text-dark">Partai Keadilan Sejahtera</span>
                </div>
                 <div class="d-flex align-items-center mb-3">
                    <div class="color-box me-3" style="background-color: #d314ec;"></div>
                    <span class="fw-medium text-dark">Partai Hati Nurani Rakyat</span>
                </div>
            </div>
    </div>

    <div class="mx-auto shadow-sm p-4 bg-white rounded-4 mb-5" style="max-width: 1100px;">
        <div id="calendar"></div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />

<style>
    .color-box {
        width: 32px; height: 32px; border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1); flex-shrink: 0;
    }
    /* Styling Kalender agar Mirip Gambar */
    #calendar {
        font-family: 'Inter', sans-serif;
    }
    .fc-header-toolbar {
        margin-bottom: 2rem !important;
    }
    .fc-toolbar-title {
        font-size: 1.8rem !important;
        font-weight: bold;
        color: #2c3e50;
    }
    .fc-daygrid-day-number {
        text-decoration: none;
        color: #6c757d;
        padding: 10px !important;
    }
    .fc-event {
        cursor: pointer;
        border: none !important;
        padding: 2px 5px;
        font-weight: 500;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id', // Bahasa Indonesia
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: '' // Anda bisa tambah 'dayGridMonth,timeGridWeek' jika perlu
            },
            // Contoh data jadwal yang ditandai sesuai warna partai
            events: [
                {
                    title: '7 Mei, Gerindra', // Keterangan yang muncul di kotak
                    start: '2025-05-07',      // Tanggal (format YYYY-MM-DD)
                    backgroundColor: '#5fbaff', // Warna kotak (sesuaikan dengan keterangan warna)
                    borderColor: '#5fbaff',
                    display: 'block'          // Memastikan teks terlihat jelas sebagai bar
                },
                {
                    title: 'PKB - Kunjungan',
                    start: '2025-05-12',
                    backgroundColor: '#ff5e5e',
                    borderColor: '#ff5e5e'
                }
            ],
            eventClick: function(info) {
                alert('Detail: ' + info.event.title);
            }
        });
        calendar.render();
    });
</script>
@endsection

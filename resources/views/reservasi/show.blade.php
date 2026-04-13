@extends('layouts.app')

@section('content')
<div class="container bg-white p-4 shadow-sm rounded-4" style="margin-top: 20px;">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Riwayat Reservasi</h2>
        <p class="text-muted">Daftar kunjungan partai Anda yang terdaftar di sistem</p>
    </div>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('reservasi.index') }}" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus me-2"></i> Tambah Reservasi
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pemohon</th> {{-- Tambah kolom ini --}}
                    <th>Nama Partai</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Tujuan</th>
                    <th>Topik</th>
                    <th>Perizinan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasis as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    {{-- Menampilkan Nama Pemohon --}}
                    <td class="fw-semibold text-capitalize">{{ $item->nama_pemohon }}</td>
                    
                    <td><span class="fw-bold text-primary">{{ strtoupper($item->nama_partai) }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d M Y') }}</td>
                    <td>{{ $item->jam_kunjungan }}</td>
                    <td>{{ $item->ingin_bertemu }}</td>
                    <td>{{ Str::limit($item->topik_diskusi, 20) }}</td>
                    <td>
                        <a href="{{ asset('storage/' . $item->surat_izin_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
                            <i class="fas fa-file-pdf me-1"></i> File
                        </a>
                    </td>
                    <td>
                        @php
                            $badgeColor = match($item->status) {
                                'Approve' => 'success',
                                'Pending' => 'warning',
                                'Reject'  => 'danger',
                                default   => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $badgeColor }} rounded-pill px-3">
                            {{ $item->status == 'Approve' ? 'Diterima' : ($item->status == 'Reject' ? 'Ditolak' : 'Menunggu') }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">Tidak ada data reservasi ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
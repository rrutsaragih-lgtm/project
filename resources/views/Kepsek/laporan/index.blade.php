@extends('layouts.app')

@section('title', 'Lihat Laporan Kehadiran')
@section('subtitle', 'Semua laporan kehadiran guru yang tersimpan')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div></div>
        <div>
            <a href="{{ route('kepsek.dashboard') }}" class="btn btn-custom-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-custom">
        <div class="card-body">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-file-alt text-primary me-2"></i>
                Daftar Laporan Kehadiran
            </h5>

            <div class="table-responsive">
                <table class="table table-hover table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Bulan</th>
                            <th>Tahun</th>
                            <th>Dibuat oleh</th>
                            <th>Jumlah Guru</th>
                            <th>Tanggal Dibuat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $key => $l)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ date('F', mktime(0,0,0,$l->bulan,1)) }}</strong></td>
                            <td>{{ $l->tahun }}</td>
                            <td>{{ $l->admin->name ?? '-' }}</td>
                            <td class="text-center">{{ $l->detailLaporans->count() }}</td>
                            <td>{{ $l->created_at->format('d-m-Y H:i') }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- Tombol Detail -->
                                    <a href="{{ route('kepsek.laporan.detail', $l->id) }}" 
                                       class="btn btn-info btn-sm" title="Detail Laporan">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <!-- Tombol Cetak PDF -->
                                    <a href="{{ route('kepsek.laporan.cetak-pdf', $l->id) }}" 
                                       class="btn btn-danger btn-sm" target="_blank" title="Cetak PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                Belum ada laporan yang tersimpan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($laporans->count() > 0)
                <div class="mt-3 text-muted small">
                    <i class="fas fa-info-circle me-1"></i>
                    Total laporan: {{ $laporans->count() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
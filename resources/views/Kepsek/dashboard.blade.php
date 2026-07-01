@extends('layouts.app')

@section('title', 'Dashboard Kepala Sekolah')
@section('subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
<div class="container-fluid px-0">

    <!-- ===== STATISTIK ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Total Guru</h6>
                        <h3 class="fw-bold mb-0">{{ \App\Models\Guru::count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Hadir Hari Ini</h6>
                        @php
                            $today = \Carbon\Carbon::now()->toDateString();
                            $hadirToday = \App\Models\Absensi::whereDate('tanggal', $today)->where('status', 'hadir')->count();
                        @endphp
                        <h3 class="fw-bold mb-0">{{ $hadirToday }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-file-alt fa-2x text-warning"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Total Laporan</h6>
                        <h3 class="fw-bold mb-0">{{ \App\Models\LaporanBulanan::count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-calendar-alt fa-2x text-info"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Absen Bulan Ini</h6>
                        @php
                            $bulanIni = \Carbon\Carbon::now()->format('m');
                            $tahunIni = \Carbon\Carbon::now()->format('Y');
                            $total = \App\Models\Absensi::whereMonth('tanggal', $bulanIni)->whereYear('tanggal', $tahunIni)->count();
                        @endphp
                        <h3 class="fw-bold mb-0">{{ $total }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== AKSES CEPAT ===== -->
    <div class="row g-3">
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('kepsek.laporan.index') }}" class="text-decoration-none">
                <div class="card card-custom text-center border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-file-alt fa-3x text-primary mb-2"></i>
                        <h6 class="fw-bold">Lihat Laporan</h6>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('kepsek.kedisiplinan.index') }}" class="text-decoration-none">
                <div class="card card-custom text-center border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-user-check fa-3x text-success mb-2"></i>
                        <h6 class="fw-bold">Pantau Kedisiplinan</h6>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
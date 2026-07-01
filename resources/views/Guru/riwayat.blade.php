@extends('layouts.app')

@section('title', 'Riwayat Absensi')
@section('subtitle', 'Daftar absensi Anda')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-3">
        <a href="{{ route('guru.dashboard') }}" class="btn btn-custom-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Filter -->
    <div class="card card-custom mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="bulan" class="form-label fw-semibold small">Bulan</label>
                    <select name="bulan" id="bulan" class="form-select form-select-sm">
                        @for($i=1; $i<=12; $i++)
                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                {{ date('F', mktime(0,0,0,$i,1)) }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="tahun" class="form-label fw-semibold small">Tahun</label>
                    <select name="tahun" id="tahun" class="form-select form-select-sm">
                        @for($i=date('Y'); $i>=2020; $i--)
                            <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-custom-primary btn-sm w-100">
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="card card-custom">
        <div class="card-body">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-history text-primary me-2"></i>
                Riwayat Absensi
            </h5>

            <div class="table-responsive">
                <table class="table table-hover table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($absensis as $key => $absen)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $absen->tanggal }}</td>
                                <td>{{ $absen->jam_masuk ?? '-' }}</td>
                                <td>{{ $absen->jam_keluar ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $absen->status == 'hadir' ? 'success' : ($absen->status == 'izin' ? 'warning' : 'info') }}">
                                        {{ ucfirst($absen->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    Tidak ada riwayat absensi untuk bulan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
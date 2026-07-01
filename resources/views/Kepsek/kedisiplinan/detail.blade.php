@extends('layouts.app')

@section('title', 'Detail Kehadiran Guru')
@section('subtitle', 'Data kehadiran ' . $guru->user->name)

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="{{ route('kepsek.kedisiplinan.index') }}" class="btn btn-custom-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Ranking
            </a>
        </div>
        <div>
            <a href="{{ route('kepsek.dashboard') }}" class="btn btn-custom-secondary btn-sm">
                <i class="fas fa-home me-1"></i> Dashboard
            </a>
        </div>
    </div>

    <!-- Informasi Guru -->
    <div class="card card-custom mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold">
                        <i class="fas fa-user-graduate text-primary me-2"></i>
                        {{ $guru->user->name }}
                    </h5>
                    <p class="text-muted mb-0">
                        <strong>NIP:</strong> {{ $guru->nip }} &nbsp;|&nbsp;
                        <strong>Username:</strong> {{ $guru->user->username }}
                    </p>
                </div>
                <div class="col-md-6">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label for="bulan" class="form-label fw-semibold small">Bulan</label>
                            <select name="bulan" id="bulan" class="form-select form-select-sm">
                                @for($i=1; $i<=12; $i++)
                                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                        {{ date('F', mktime(0,0,0,$i,1)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label for="tahun" class="form-label fw-semibold small">Tahun</label>
                            <select name="tahun" id="tahun" class="form-select form-select-sm">
                                @for($i=date('Y'); $i>=2020; $i--)
                                    <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-custom-primary btn-sm w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekap -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card card-custom h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Hadir</h6>
                        <h3 class="fw-bold mb-0">{{ $totalHadir }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-custom h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Izin</h6>
                        <h3 class="fw-bold mb-0">{{ $totalIzin }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-custom h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-thermometer-half fa-2x text-info"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Sakit</h6>
                        <h3 class="fw-bold mb-0">{{ $totalSakit }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card card-custom h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-secondary bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-calendar-alt fa-2x text-secondary"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Total Hari</h6>
                        <h3 class="fw-bold mb-0">{{ $totalKehadiran }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Kehadiran Harian -->
    <div class="card card-custom">
        <div class="card-body">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-list-alt text-primary me-2"></i>
                Daftar Kehadiran
                <small class="text-muted ms-2">
                    ({{ date('F', mktime(0,0,0,$bulan,1)) }} {{ $tahun }})
                </small>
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
                            <th>Keterangan</th>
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
                            <td>{{ $absen->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                Belum ada data absensi untuk periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($absensis->count() > 0)
                <div class="mt-3 text-muted small">
                    <i class="fas fa-info-circle me-1"></i>
                    Total data: {{ $absensis->count() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
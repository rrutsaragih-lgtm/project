@extends('layouts.app')

@section('title', 'Rekap Bulanan')
@section('subtitle', 'Rekapitulasi kehadiran guru per bulan')

@section('content')
<div class="container-fluid px-0">

    <!-- Tombol Navigasi -->
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-custom-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
        <div class="d-flex gap-2">
            <!-- Tombol Simpan sebagai Laporan (hanya jika belum ada laporan) -->
            @if(!$laporanExists)
                <form method="POST" action="{{ route('admin.rekap.simpan-laporan') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Simpan laporan untuk bulan ini?')">
                        <i class="fas fa-save me-1"></i> Simpan sebagai Laporan
                    </button>
                </form>
            @else
                <span class="badge bg-success d-flex align-items-center px-3 py-2">
                    <i class="fas fa-check-circle me-1"></i> Laporan sudah tersimpan
                </span>
            @endif

            <!-- Tombol Cetak PDF -->
            <a href="{{ route('admin.rekap.cetak-pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" 
               class="btn btn-danger btn-sm" target="_blank">
                <i class="fas fa-file-pdf me-1"></i> Cetak PDF
            </a>
        </div>
    </div>

    <!-- Alert Sukses / Error -->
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

    <!-- Tabel Rekap -->
    <div class="card card-custom">
        <div class="card-body">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-calendar-alt text-primary me-2"></i>
                Rekap Bulan {{ date('F', mktime(0,0,0,$bulan,1)) }} {{ $tahun }}
            </h5>

            <div class="table-responsive">
                <table class="table table-hover table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Guru</th>
                            <th>NIP</th>
                            <th class="text-center">Hadir</th>
                            <th class="text-center">Izin</th>
                            <th class="text-center">Sakit</th>
                            <th class="text-center">Terlambat</th>
                            <th class="text-center">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $item['nama'] }}</strong></td>
                                <td>{{ $item['nip'] }}</td>
                                <td class="text-center">{{ $item['hadir'] }}</td>
                                <td class="text-center">{{ $item['izin'] }}</td>
                                <td class="text-center">{{ $item['sakit'] }}</td>
                                <td class="text-center">{{ $item['terlambat'] }}</td>
                                <td class="text-center"><span class="badge bg-secondary">{{ $item['total'] }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    Belum ada data absensi untuk bulan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(count($data) > 0)
                <div class="mt-3 text-muted small">
                    <i class="fas fa-info-circle me-1"></i>
                    Total guru: {{ count($data) }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
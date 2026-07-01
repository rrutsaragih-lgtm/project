@extends('layouts.app')

@section('title', 'Semua Laporan Kehadiran')
@section('subtitle', 'Detail semua laporan kehadiran guru yang sudah tersimpan')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div></div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-custom-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-eye text-primary me-2"></i>
                Semua Laporan Kehadiran
            </h5>

            <div class="table-responsive">
                <table class="table table-hover table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Bulan</th>
                            <th>Tahun</th>
                            <th>Guru</th>
                            <th class="text-center">Hadir</th>
                            <th class="text-center">Izin</th>
                            <th class="text-center">Sakit</th>
                            <th class="text-center">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $l)
                            @foreach($l->detailLaporans as $detail)
                                <tr>
                                    <td>{{ $loop->parent->iteration }}</td>
                                    <td>{{ date('F', mktime(0,0,0,$l->bulan,1)) }}</td>
                                    <td>{{ $l->tahun }}</td>
                                    <td><strong>{{ $detail->guru->user->name ?? '-' }}</strong></td>
                                    <td class="text-center">{{ $detail->jumlah_hadir }}</td>
                                    <td class="text-center">{{ $detail->jumlah_izin }}</td>
                                    <td class="text-center">{{ $detail->jumlah_sakit }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $detail->persentase_kehadiran >= 75 ? 'success' : ($detail->persentase_kehadiran >= 50 ? 'warning' : 'danger') }}">
                                            {{ $detail->persentase_kehadiran }}%
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    Belum ada laporan yang tersimpan.
                                    <br>
                                    <small>Silakan buka menu Rekap Bulanan dan simpan laporan.</small>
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
@extends('layouts.app')

@section('title', 'Pantau Kedisiplinan')
@section('subtitle', 'Ranking kehadiran guru')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="{{ route('kepsek.dashboard') }}" class="btn btn-custom-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
        <div>
            <a href="{{ route('kepsek.kedisiplinan.cetak-pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
               class="btn btn-danger btn-sm" target="_blank">
                <i class="fas fa-file-pdf me-1"></i> Cetak PDF
            </a>
        </div>
    </div>

    <!-- Filter Bulan & Tahun -->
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

    <!-- Tabel Ranking -->
    <div class="card card-custom">
        <div class="card-body">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-trophy text-warning me-2"></i>
                Ranking Kedisiplinan Guru
                <small class="text-muted ms-2">
                    (Bulan {{ date('F', mktime(0,0,0,$bulan,1)) }} {{ $tahun }})
                </small>
            </h5>

            <div class="table-responsive">
                <table class="table table-hover table-custom">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Nama Guru</th>
                            <th>NIP</th>
                            <th class="text-center">Hadir</th>
                            <th class="text-center">Izin</th>
                            <th class="text-center">Sakit</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Persentase</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $index => $item)
                        <tr>
                            <td>
                                @if($index == 0)
                                    <span class="badge bg-warning text-dark" style="font-size:1.2rem;">🥇</span>
                                @elseif($index == 1)
                                    <span class="badge bg-secondary" style="font-size:1.2rem;">🥈</span>
                                @elseif($index == 2)
                                    <span class="badge bg-danger" style="font-size:1.2rem;">🥉</span>
                                @else
                                    <span class="badge bg-light text-dark">{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td><strong>{{ $item['nama'] }}</strong></td>
                            <td>{{ $item['nip'] }}</td>
                            <td class="text-center">{{ $item['hadir'] }}</td>
                            <td class="text-center">{{ $item['izin'] }}</td>
                            <td class="text-center">{{ $item['sakit'] }}</td>
                            <td class="text-center">{{ $item['total'] }}</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $item['persentase'] >= 75 ? 'success' : ($item['persentase'] >= 50 ? 'warning' : 'danger') }}">
                                    {{ $item['persentase'] }}%
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('kepsek.kedisiplinan.detail', ['id' => $item['id'], 'bulan' => $bulan, 'tahun' => $tahun]) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                Belum ada data absensi untuk periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(count($data) > 0)
                <div class="mt-3 text-muted small d-flex flex-wrap gap-3">
                    <span><i class="fas fa-info-circle me-1"></i> Total guru: {{ count($data) }}</span>
                    <span><span class="badge bg-success">🟢</span> ≥ 75% = Baik</span>
                    <span><span class="badge bg-warning">🟡</span> 50–74% = Cukup</span>
                    <span><span class="badge bg-danger">🔴</span> < 50% = Kurang</span>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
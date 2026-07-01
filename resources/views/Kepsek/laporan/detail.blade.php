@extends('layouts.app')

@section('title', 'Detail Laporan')
@section('subtitle', 'Laporan Kehadiran Bulan ' . date('F', mktime(0,0,0,$laporan->bulan,1)) . ' ' . $laporan->tahun)

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('kepsek.laporan.index') }}" class="btn btn-custom-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Laporan
        </a>
        <a href="{{ route('kepsek.laporan.cetak-pdf', $laporan->id) }}" class="btn btn-danger btn-sm" target="_blank">
            <i class="fas fa-file-pdf me-1"></i> Cetak PDF
        </a>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-file-alt text-primary me-2"></i>
                Detail Laporan Bulanan
                <small class="text-muted ms-2">
                    {{ date('F', mktime(0,0,0,$laporan->bulan,1)) }} {{ $laporan->tahun }}
                </small>
            </h5>
            <p class="text-muted small">
                Dibuat oleh: <strong>{{ $laporan->admin->name ?? '-' }}</strong> &nbsp;|&nbsp;
                Tanggal: {{ $laporan->created_at->format('d-m-Y H:i') }}
            </p>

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
                            <th class="text-center">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan->detailLaporans as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $detail->guru->user->name ?? '-' }}</strong></td>
                            <td>{{ $detail->guru->nip ?? '-' }}</td>
                            <td class="text-center">{{ $detail->jumlah_hadir }}</td>
                            <td class="text-center">{{ $detail->jumlah_izin }}</td>
                            <td class="text-center">{{ $detail->jumlah_sakit }}</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $detail->persentase_kehadiran >= 75 ? 'success' : ($detail->persentase_kehadiran >= 50 ? 'warning' : 'danger') }}">
                                    {{ $detail->persentase_kehadiran }}%
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                Tidak ada detail laporan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($laporan->detailLaporans->count() > 0)
                <div class="mt-3 text-muted small">
                    <i class="fas fa-info-circle me-1"></i>
                    Total guru: {{ $laporan->detailLaporans->count() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
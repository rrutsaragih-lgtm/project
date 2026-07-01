@extends('layouts.app')

@section('title', 'Dashboard Guru')
@section('subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
<div class="container-fluid px-0">

    <!-- Notifikasi Password -->
    @if(session('notif_password_updated'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle me-2"></i> {{ session('notif_password_updated') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- ===== STATUS ABSEN HARI INI ===== -->
    @php
        $today = \Carbon\Carbon::now()->toDateString();
        $absensi = \App\Models\Absensi::where('guru_id', auth()->user()->guru->id)
                                      ->whereDate('tanggal', $today)
                                      ->first();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card card-custom border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fas fa-check-circle text-success me-2"></i>Status Absen Hari Ini</h6>
                    @if($absensi)
                        @if($absensi->jam_masuk && !$absensi->jam_keluar)
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i> Sudah absen masuk pukul <strong>{{ $absensi->jam_masuk }}</strong>
                                <br><small>Status: <span class="badge bg-{{ $absensi->status == 'hadir' ? 'success' : 'warning' }}">{{ ucfirst($absensi->status) }}</span></small>
                                @if($absensi->keterangan)
                                    <br><small>Keterangan: {{ $absensi->keterangan }}</small>
                                @endif
                            </div>
                            <a href="{{ route('guru.absen.create') }}" class="btn btn-warning btn-sm">Absen Keluar</a>
                        @elseif($absensi->jam_masuk && $absensi->jam_keluar)
                            <div class="alert alert-primary">
                                <i class="fas fa-check-double me-2"></i> Absen lengkap!<br>
                                Masuk: {{ $absensi->jam_masuk }} | Keluar: {{ $absensi->jam_keluar }}
                                <br><small>Status: <span class="badge bg-success">{{ ucfirst($absensi->status) }}</span></small>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i> Anda belum absen hari ini.
                        </div>
                        <a href="{{ route('guru.absen.create') }}" class="btn btn-custom-primary btn-sm">Absen Sekarang</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- ===== INFORMASI AKUN ===== -->
        <div class="col-md-6">
            <div class="card card-custom border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fas fa-id-card text-primary me-2"></i>Informasi Akun</h6>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-user-circle fa-2x text-secondary me-3"></i>
                        <div>
                            <strong>{{ auth()->user()->name }}</strong><br>
                            <span class="text-muted small">@ {{ auth()->user()->username }}</span>
                        </div>
                    </div>
                    <hr>
                    <p><strong>NIP:</strong> {{ auth()->user()->guru->nip ?? '-' }}</p>
                    <p><strong>Status Akun:</strong> <span class="badge bg-success">Aktif</span></p>
                    <p><strong>Terakhir Login:</strong> {{ auth()->user()->updated_at->format('d-m-Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== RIWAYAT SINGKAT ===== -->
    <div class="card card-custom border-0 shadow-sm">
        <div class="card-body">
            <h6 class="fw-bold mb-3"><i class="fas fa-history text-primary me-2"></i>Riwayat Absensi Terakhir</h6>
            @php
                $riwayat = \App\Models\Absensi::where('guru_id', auth()->user()->guru->id)
                                              ->orderBy('tanggal', 'desc')
                                              ->limit(5)
                                              ->get();
            @endphp
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $r)
                        <tr>
                            <td>{{ $r->tanggal }}</td>
                            <td>{{ $r->jam_masuk ?? '-' }}</td>
                            <td>{{ $r->jam_keluar ?? '-' }}</td>
                            <td><span class="badge bg-{{ $r->status == 'hadir' ? 'success' : 'warning' }}">{{ ucfirst($r->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada riwayat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('guru.riwayat.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
    </div>
</div>
@endsection
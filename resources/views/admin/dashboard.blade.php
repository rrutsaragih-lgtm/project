@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
<div class="container-fluid px-0">

    <!-- ===== STATISTIK CARD ===== -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card card-custom h-100 border-0 shadow-sm">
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
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card card-custom h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-user-clock fa-2x text-warning"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Permintaan Password</h6>
                        <h3 class="fw-bold mb-0">{{ \App\Models\PasswordChangeRequest::where('status', 'pending')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card card-custom h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-file-alt fa-2x text-success"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Laporan Tersimpan</h6>
                        <h3 class="fw-bold mb-0">{{ \App\Models\LaporanBulanan::count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card card-custom h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="fas fa-user-graduate fa-2x text-info"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Akun Guru</h6>
                        <h3 class="fw-bold mb-0">{{ \App\Models\User::where('role', 'guru')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== GRAFIK SEDERHANA (Chart.js) ===== -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fas fa-chart-line text-primary me-2"></i>Statistik Absensi Bulan Ini</h6>
                    <canvas id="chartAbsensi" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fas fa-tasks text-success me-2"></i>Status Hari Ini</h6>
                    @php
                        $today = \Carbon\Carbon::now()->toDateString();
                        $total = \App\Models\Absensi::whereDate('tanggal', $today)->count();
                        $hadir = \App\Models\Absensi::whereDate('tanggal', $today)->where('status', 'hadir')->count();
                        $izin = \App\Models\Absensi::whereDate('tanggal', $today)->where('status', 'izin')->count();
                        $sakit = \App\Models\Absensi::whereDate('tanggal', $today)->where('status', 'sakit')->count();
                    @endphp
                    <div class="d-flex justify-content-between mb-2">
                        <span>Hadir</span>
                        <span class="badge bg-success">{{ $hadir }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Izin</span>
                        <span class="badge bg-warning">{{ $izin }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sakit</span>
                        <span class="badge bg-info">{{ $sakit }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Total</span>
                        <span class="badge bg-secondary">{{ $total }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== AKSES CEPAT (7 FITUR) ===== -->
    <h5 class="fw-bold mb-3"><i class="fas fa-th-large me-2"></i>Akses Cepat</h5>
    <div class="row g-3">
        @foreach([
            ['Data Guru', 'users', 'primary', 'admin.guru-data.index'],
            ['Akun Guru', 'user-plus', 'success', 'admin.guru-accounts.index'],
            ['Kelola Absensi', 'clipboard-list', 'info', 'admin.absensi.index'],
            ['Permintaan Password', 'key', 'warning', 'admin.password-requests.index'],
            ['Rekap Bulanan', 'chart-pie', 'danger', 'admin.rekap.index'],
            ['Semua Laporan', 'archive', 'secondary', 'admin.semua-laporan.index']
        ] as $menu)
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
            <a href="{{ route($menu[3]) }}" class="text-decoration-none">
                <div class="card card-custom text-center h-100 border-0 shadow-sm">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        <i class="fas fa-{{ $menu[1] }} fa-2x text-{{ $menu[2] }} mb-2"></i>
                        <h6 class="fw-bold mb-0 small">{{ $menu[0] }}</h6>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('chartAbsensi').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
                datasets: [{
                    label: 'Hadir',
                    data: [12, 19, 15, 22],
                    backgroundColor: '#2a5298',
                    borderRadius: 6
                }, {
                    label: 'Izin',
                    data: [2, 3, 1, 4],
                    backgroundColor: '#ffc107',
                    borderRadius: 6
                }, {
                    label: 'Sakit',
                    data: [1, 0, 2, 1],
                    backgroundColor: '#17a2b8',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });
</script>
@endsection
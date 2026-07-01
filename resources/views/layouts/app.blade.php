<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Absensi Guru')</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            background: #f4f6f9;
            min-height: 100vh;
            margin: 0;
            display: flex;
        }

        /* ===== SIDEBAR COMPACT ===== */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 15px 0 80px 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            flex-shrink: 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }
        .sidebar .brand {
            text-align: center;
            padding: 10px 0 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            flex-shrink: 0;
        }
        .sidebar .brand i {
            font-size: 32px;
            background: rgba(255,255,255,0.15);
            padding: 10px;
            border-radius: 50%;
            margin-bottom: 5px;
        }
        .sidebar .brand h4 {
            font-weight: 600;
            font-size: 1rem;
            margin: 0;
            color: #fff;
        }
        .sidebar .brand small {
            color: rgba(255,255,255,0.7);
            font-size: 0.65rem;
        }

        .sidebar .menu-wrapper {
            flex: 1;
            overflow-y: auto;
            padding: 5px 0 15px;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.75);
            padding: 7px 20px;
            transition: 0.3s;
            font-size: 0.82rem;
            border-left: 2px solid transparent;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.1);
            border-left-color: #fff;
        }
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.15);
            border-left-color: #ffc107;
        }
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }
        .sidebar .nav-link .badge-sidebar {
            margin-left: auto;
            background: rgba(255,255,255,0.2);
            color: #fff;
            padding: 1px 8px;
            border-radius: 20px;
            font-size: 0.65rem;
        }

        .sidebar .user-info {
            padding: 10px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.15);
            flex-shrink: 0;
            margin-top: auto;
            position: sticky;
            bottom: 0;
            width: 100%;
        }
        .sidebar .user-info .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #fff;
            flex-shrink: 0;
            font-size: 0.8rem;
        }
        .sidebar .user-info .user-name {
            font-weight: 500;
            font-size: 0.8rem;
            color: #fff;
        }
        .sidebar .user-info .user-role {
            font-size: 0.6rem;
            color: rgba(255,255,255,0.6);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            padding: 25px 30px 30px 30px;
            min-height: 100vh;
        }

        /* ===== NAVBAR ATAS ===== */
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            background: #fff;
            padding: 12px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }
        .top-nav .page-title h5 {
            font-weight: 600;
            margin: 0;
            color: #1e3c72;
            font-size: 1.1rem;
        }
        .top-nav .page-title p {
            margin: 0;
            font-size: 0.8rem;
            color: #6c757d;
        }
        .top-nav .logout-btn {
            background: #e74c3c;
            border: none;
            border-radius: 30px;
            padding: 6px 20px;
            color: #fff;
            font-weight: 500;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .top-nav .logout-btn:hover {
            background: #c0392b;
        }

        /* ===== CARDS & BUTTONS ===== */
        .card-custom {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            background: #fff;
            padding: 20px;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }
        .btn-custom-primary {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border: none;
            color: #fff;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-custom-primary:hover {
            background: linear-gradient(135deg, #16315e, #1e3c72);
            color: #fff;
            transform: scale(1.02);
        }
        .btn-custom-secondary {
            background: #e9ecef;
            border: none;
            color: #333;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-custom-secondary:hover {
            background: #dde1e5;
            color: #000;
        }

        .table-custom {
            border-radius: 12px;
            overflow: hidden;
        }
        .table-custom thead {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
        }
        .table-custom tbody tr:hover {
            background: #f8faff;
        }
        .badge-custom {
            padding: 5px 12px;
            border-radius: 50px;
            font-weight: 500;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar { width: 200px; }
            .sidebar .nav-link { padding: 5px 15px; font-size: 0.75rem; }
            .main-content { padding: 15px; }
        }
        @media (max-width: 576px) {
            .sidebar { width: 100%; height: auto; position: relative; min-height: auto; padding: 10px 0; }
            body { flex-direction: column; }
            .sidebar .user-info { position: sticky; bottom: 0; }
            .main-content { padding: 10px; }
        }

        /* tambahan untuk rapi */
        .container-fluid.px-0 { padding-left: 0 !important; padding-right: 0 !important; }
        .card-custom .card-body { padding: 1.25rem; }
        .card-custom.h-100 { height: 100%; }
        .sidebar::-webkit-scrollbar { width: 2px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.3); border-radius: 10px; }
    </style>
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar">
        <!-- Brand -->
        <div class="brand">
            <i class="fas fa-chalkboard-teacher"></i>
            <h4>Sistem Absensi Guru</h4>
            <small>&nbsp;</small>
        </div>

        @auth
            @php
                $currentRoute = Route::currentRouteName();
            @endphp

            <div class="menu-wrapper">
                @if(auth()->user()->isAdmin())
                    <!-- ===== MENU ADMIN (RAPI KE BAWAH) ===== -->
                    <a class="nav-link {{ str_starts_with($currentRoute, 'admin.dashboard') ? 'active' : '' }}"
                       href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'admin.guru-data') ? 'active' : '' }}"
                       href="{{ route('admin.guru-data.index') }}">
                        <i class="fas fa-chalkboard-teacher"></i> Data Guru
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'admin.guru-accounts') ? 'active' : '' }}"
                       href="{{ route('admin.guru-accounts.index') }}">
                        <i class="fas fa-user-cog"></i> Akun Guru
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'admin.absensi') ? 'active' : '' }}"
                       href="{{ route('admin.absensi.index') }}">
                        <i class="fas fa-calendar-check"></i> Kelola Absensi
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'admin.password-requests') ? 'active' : '' }}"
                       href="{{ route('admin.password-requests.index') }}">
                        <i class="fas fa-key"></i> Permintaan Password
                        @php
                            $pendingCount = \App\Models\PasswordChangeRequest::where('status', 'pending')->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="badge-sidebar">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'admin.rekap') ? 'active' : '' }}"
                       href="{{ route('admin.rekap.index') }}">
                        <i class="fas fa-chart-bar"></i> Rekap Bulanan
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'admin.semua-laporan') ? 'active' : '' }}"
                       href="{{ route('admin.semua-laporan.index') }}">
                        <i class="fas fa-archive"></i> Semua Laporan
                    </a>

                @elseif(auth()->user()->isGuru())
                    <!-- ===== MENU GURU ===== -->
                    <a class="nav-link {{ str_starts_with($currentRoute, 'guru.dashboard') ? 'active' : '' }}"
                       href="{{ route('guru.dashboard') }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'guru.absen') ? 'active' : '' }}"
                       href="{{ route('guru.absen.create') }}">
                        <i class="fas fa-check-circle"></i> Absen Harian
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'guru.riwayat') ? 'active' : '' }}"
                       href="{{ route('guru.riwayat.index') }}">
                        <i class="fas fa-history"></i> Riwayat Absensi
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'guru.password-change') ? 'active' : '' }}"
                       href="{{ route('guru.password-change.create') }}">
                        <i class="fas fa-key"></i> Ganti Password
                    </a>

                @elseif(auth()->user()->isKepsek())
                    <!-- ===== MENU KEPSEK ===== -->
                    <a class="nav-link {{ str_starts_with($currentRoute, 'kepsek.dashboard') ? 'active' : '' }}"
                       href="{{ route('kepsek.dashboard') }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'kepsek.laporan') ? 'active' : '' }}"
                       href="{{ route('kepsek.laporan.index') }}">
                        <i class="fas fa-file-alt"></i> Lihat Laporan
                    </a>
                    <a class="nav-link {{ str_starts_with($currentRoute, 'kepsek.kedisiplinan') ? 'active' : '' }}"
                       href="{{ route('kepsek.kedisiplinan.index') }}">
                        <i class="fas fa-user-check"></i> Pantau Kedisiplinan
                    </a>
                @endif
            </div>

            <!-- User Info -->
            <div class="user-info">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">
                            @if(auth()->user()->isAdmin()) Admin
                            @elseif(auth()->user()->isGuru()) Guru
                            @else Kepala Sekolah
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endauth
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">
        <!-- Top Nav -->
        <div class="top-nav">
            <div class="page-title">
                <h5>@yield('title', 'Dashboard')</h5>
                <p>@yield('subtitle', 'Sistem Absensi Guru')</p>
            </div>
            <div>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>

        <!-- Isi Konten -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Auto-hide alert & konfirmasi logout -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide alert setelah 5 detik
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.classList.remove('show');
                    alert.classList.add('fade');
                    setTimeout(function() {
                        alert.remove();
                    }, 300);
                }, 5000);
            });

            // Konfirmasi logout
            const logoutForms = document.querySelectorAll('form[action="{{ route('logout') }}"]');
            logoutForms.forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Yakin ingin logout?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
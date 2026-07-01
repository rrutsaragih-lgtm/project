@extends('layouts.app')

@section('title', 'Absen Harian')
@section('subtitle', 'Lakukan absen masuk dan keluar')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div></div>
        <div>
            <a href="{{ route('guru.dashboard') }}" class="btn btn-custom-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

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

    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-custom text-center">
                <div class="card-body">
                    @if($absensi)
                        <!-- Sudah absen -->
                        <div class="mb-3">
                            @if($absensi->jam_masuk && !$absensi->jam_keluar)
                                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                <h5 class="fw-bold text-success">Anda Sudah Absen Masuk</h5>
                                <p class="text-muted">Jam Masuk: <strong>{{ $absensi->jam_masuk }}</strong></p>
                                <p class="text-muted">Status: <span class="badge bg-{{ $absensi->status == 'hadir' ? 'success' : ($absensi->status == 'izin' ? 'warning' : 'info') }}">
                                    {{ ucfirst($absensi->status) }}
                                </span></p>
                                @if($absensi->keterangan)
                                    <p class="text-muted">Keterangan: <strong>{{ $absensi->keterangan }}</strong></p>
                                @endif
                            @elseif($absensi->jam_masuk && $absensi->jam_keluar)
                                <i class="fas fa-check-double fa-4x text-primary mb-3"></i>
                                <h5 class="fw-bold text-primary">Anda Sudah Absen Lengkap</h5>
                                <p class="text-muted">Jam Masuk: <strong>{{ $absensi->jam_masuk }}</strong></p>
                                <p class="text-muted">Jam Keluar: <strong>{{ $absensi->jam_keluar }}</strong></p>
                                <p class="text-muted">Status: <span class="badge bg-{{ $absensi->status == 'hadir' ? 'success' : ($absensi->status == 'izin' ? 'warning' : 'info') }}">
                                    {{ ucfirst($absensi->status) }}
                                </span></p>
                                @if($absensi->keterangan)
                                    <p class="text-muted">Keterangan: <strong>{{ $absensi->keterangan }}</strong></p>
                                @endif
                            @endif
                        </div>

                        <!-- Tombol Absen Keluar (jika belum keluar) -->
                        @if($absensi->jam_masuk && !$absensi->jam_keluar)
                            <form action="{{ route('guru.absen.keluar', $absensi->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-warning btn-lg">
                                    <i class="fas fa-sign-out-alt me-2"></i> Absen Keluar
                                </button>
                            </form>
                        @endif

                        <p class="text-muted">Status: 
    <span class="badge bg-{{ 
        $absensi->status == 'hadir' ? 'success' : 
        ($absensi->status == 'izin' ? 'warning' : 
        ($absensi->status == 'sakit' ? 'info' : 'danger')) 
    }}">
        {{ ucfirst($absensi->status) }}
    </span>
</p>
@if($absensi->keterangan && $absensi->status == 'terlambat')
    <p class="text-muted">Keterangan: <strong class="text-danger">{{ $absensi->keterangan }}</strong></p>
@endif

                        @if($absensi->jam_masuk && $absensi->jam_keluar)
                            <div class="mt-3">
                                <span class="badge bg-success badge-custom">Selesai</span>
                            </div>
                        @endif
                    @else
                        <!-- Belum absen -->
                        <div class="mb-3">
                            <i class="fas fa-clock fa-4x text-warning mb-3"></i>
                            <h5 class="fw-bold text-warning">Belum Absen Hari Ini</h5>
                            <p class="text-muted">Pilih status, lalu simpan.</p>
                            <p class="text-muted small">*Jika status <strong>Izin</strong>, wajib mengisi keterangan.</p>
                        </div>

                        <!-- Form Absen -->
                        <form action="{{ route('guru.absen.store') }}" method="POST" id="formAbsen">
                            @csrf

                            <!-- Pilihan Status -->
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Status Absen</label>
                                <select name="status" id="status" class="form-select form-select-lg" required>
                                    <option value="hadir">Hadir</option>
                                    <option value="izin">Izin</option>
                                    <option value="sakit">Sakit</option>
                                </select>
                            </div>

                            <!-- Field Keterangan (muncul HANYA jika status = izin) -->
                            <div class="mb-3" id="keteranganWrapper" style="display: none;">
                                <label for="keterangan" class="form-label fw-semibold">Keterangan Izin</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                          id="keterangan" name="keterangan" rows="3"
                                          placeholder="Contoh: Ada urusan keluarga, keperluan mendadak, dll.">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-custom-primary btn-lg w-100" id="btnSimpan">
                                <i class="fas fa-save me-2"></i> Simpan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk toggle keterangan (HANYA untuk IZIN) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const keteranganWrapper = document.getElementById('keteranganWrapper');
        const keteranganInput = document.getElementById('keterangan');

        function toggleKeterangan() {
            const status = statusSelect.value;
            if (status === 'izin') {
                keteranganWrapper.style.display = 'block';
                keteranganInput.setAttribute('required', 'required');
            } else {
                keteranganWrapper.style.display = 'none';
                keteranganInput.removeAttribute('required');
                keteranganInput.value = ''; // kosongkan jika tidak dipakai
            }
        }

        // Jalankan saat halaman dimuat
        toggleKeterangan();

        // Jalankan setiap kali status berubah
        statusSelect.addEventListener('change', toggleKeterangan);
    });
</script>
@endsection
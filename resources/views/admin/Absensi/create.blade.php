@extends('layouts.app')

@section('title', 'Tambah Absensi')
@section('subtitle', 'Isi data absensi baru')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold">Tambah Absensi</h5>
        <a href="{{ route('admin.absensi.index') }}" class="btn btn-custom-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <form action="{{ route('admin.absensi.store') }}" method="POST" id="formAbsensi">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="guru_id" class="form-label fw-semibold">Guru</label>
                            <select name="guru_id" id="guru_id" class="form-select @error('guru_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach($gurus as $guru)
                                    <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                        {{ $guru->user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                                   id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="hadir" {{ old('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="izin" {{ old('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="sakit" {{ old('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="jam_masuk" class="form-label fw-semibold">Jam Masuk</label>
                            <input type="time" class="form-control @error('jam_masuk') is-invalid @enderror" 
                                   id="jam_masuk" name="jam_masuk" value="{{ old('jam_masuk') }}">
                            @error('jam_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="jam_keluar" class="form-label fw-semibold">Jam Keluar</label>
                            <input type="time" class="form-control @error('jam_keluar') is-invalid @enderror" 
                                   id="jam_keluar" name="jam_keluar" value="{{ old('jam_keluar') }}">
                            @error('jam_keluar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                    <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                              id="keterangan" name="keterangan" rows="2">{{ old('keterangan') }}</textarea>
                    @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                    <a href="{{ route('admin.absensi.index') }}" class="btn btn-custom-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script untuk otomatis disable jam masuk/keluar jika status izin/sakit -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const jamMasuk = document.getElementById('jam_masuk');
        const jamKeluar = document.getElementById('jam_keluar');

        function toggleJam() {
            const status = statusSelect.value;
            if (status === 'izin' || status === 'sakit') {
                jamMasuk.disabled = true;
                jamMasuk.value = '';
                jamKeluar.disabled = true;
                jamKeluar.value = '';
            } else {
                jamMasuk.disabled = false;
                jamKeluar.disabled = false;
            }
        }

        // Jalankan saat halaman dimuat
        toggleJam();

        // Jalankan setiap kali status berubah
        statusSelect.addEventListener('change', toggleJam);
    });
</script>

@endsection
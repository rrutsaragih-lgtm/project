@extends('layouts.app')

@section('title', 'Ajukan Ganti Password')
@section('subtitle', 'Kirim permintaan ganti password ke admin')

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
        <div class="col-md-8 mx-auto">
            <div class="card card-custom">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-key text-primary me-2"></i>
                        Ajukan Ganti Password
                    </h5>

                    <p class="text-muted small mb-4">
                        Isi password baru yang Anda inginkan dan alasan. Admin akan memproses permintaan Anda.
                        Jika disetujui, password Anda akan diubah sesuai permintaan.
                    </p>

                    @if($hasPending)
                        <div class="alert alert-warning">
                            <i class="fas fa-clock me-2"></i>
                            Anda memiliki permintaan ganti password yang sedang diproses oleh admin.
                            Mohon tunggu hingga admin menyetujui atau menolak permintaan Anda.
                        </div>
                    @else
                        <form action="{{ route('guru.password-change.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="new_password" class="form-label fw-semibold">Password Baru yang Diinginkan</label>
                                <input type="text" class="form-control @error('new_password') is-invalid @enderror"
                                       id="new_password" name="new_password" placeholder="Minimal 6 karakter" required>
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Password harus terdiri dari minimal 6 karakter.</small>
                            </div>

                            <div class="mb-3">
                                <label for="alasan" class="form-label fw-semibold">Alasan</label>
                                <textarea class="form-control @error('alasan') is-invalid @enderror"
                                          id="alasan" name="alasan" rows="3"
                                          placeholder="Contoh: Lupa password, ingin mengganti ke password yang lebih aman, dll."
                                          required>{{ old('alasan') }}</textarea>
                                @error('alasan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-custom-primary">
                                <i class="fas fa-paper-plane me-1"></i> Kirim Permintaan
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="card card-custom mt-3">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="fas fa-info-circle text-info me-2"></i>Informasi</h6>
                    <ul class="text-muted small mb-0">
                        <li>Permintaan akan diproses oleh admin.</li>
                        <li>Password baru yang Anda minta harus minimal 6 karakter.</li>
                        <li>Jika disetujui, password Anda akan langsung diubah.</li>
                        <li>Jika ditolak, Anda bisa mengajukan ulang.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
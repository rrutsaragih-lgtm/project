@extends('layouts.app')

@section('title', 'Kelola Absensi')
@section('subtitle', 'Data absensi harian guru')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div></div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-custom-secondary btn-sm me-2">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('admin.absensi.create') }}" class="btn btn-custom-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Absensi
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-custom">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Guru</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($absensis as $a)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $a->guru->user->name ?? '-' }}</td>
                            <td>{{ $a->tanggal }}</td>
                            <td>
                                @if($a->status == 'hadir')
                                    {{ $a->jam_masuk ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($a->status == 'hadir')
                                    {{ $a->jam_keluar ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $a->status == 'hadir' ? 'success' : ($a->status == 'izin' ? 'warning' : 'info') }}">
                                    {{ ucfirst($a->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.absensi.edit', $a->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.absensi.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                Belum ada data absensi. Silakan tambahkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
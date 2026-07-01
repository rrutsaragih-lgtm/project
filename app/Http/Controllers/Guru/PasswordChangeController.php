<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\PasswordChangeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PasswordChangeController extends Controller
{
    /**
     * Tampilkan form ajukan ganti password
     */
    public function create()
    {
        $guru = auth()->user()->guru;

        // Cek apakah ada permintaan pending
        $hasPending = PasswordChangeRequest::where('guru_id', $guru->id)
                                           ->where('status', 'pending')
                                           ->exists();

        return view('guru.password-change', compact('hasPending'));
    }

    /**
     * Simpan permintaan ganti password
     */
    public function store(Request $request)
    {
        $guru = auth()->user()->guru;

        // Validasi
        $request->validate([
            'new_password' => 'required|string|min:6',
            'alasan' => 'required|string|min:5|max:500',
        ]);

        // Cek apakah ada permintaan pending
        $hasPending = PasswordChangeRequest::where('guru_id', $guru->id)
                                           ->where('status', 'pending')
                                           ->exists();

        if ($hasPending) {
            return redirect()->route('guru.password-change.create')
                             ->with('error', 'Anda masih memiliki permintaan yang sedang diproses.');
        }

        // Buat permintaan baru dengan password yang diminta
        PasswordChangeRequest::create([
            'guru_id' => $guru->id,
            'token' => Str::random(60),
            'new_password' => $request->new_password, // Password baru yang diminta guru
            'alasan' => $request->alasan,
            'status' => 'pending',
        ]);

        return redirect()->route('guru.password-change.create')
                         ->with('success', 'Permintaan ganti password berhasil dikirim ke admin.');
    }
}
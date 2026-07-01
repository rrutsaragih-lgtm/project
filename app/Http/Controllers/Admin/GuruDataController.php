<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruDataController extends Controller
{
    /**
     * Menampilkan daftar semua data guru.
     */
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $gurus = Guru::with('user')->get();
        return view('admin.guru-data.index', compact('gurus'));
    }

    /**
     * Menampilkan form tambah data guru.
     */
    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        return view('admin.guru-data.create');
    }

    /**
     * Menyimpan data guru baru ke database.
     * Otomatis membuat user dengan role 'guru'.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|string|unique:guru,nip|max:20',
        ]);

        // Buat username otomatis dari nama (huruf kecil, tanpa spasi)
        $username = strtolower(str_replace(' ', '', $request->name));
        while (User::where('username', $username)->exists()) {
            $username .= rand(1, 99);
        }

        // Buat user baru dengan role guru
        $user = User::create([
            'username' => $username,
            'name' => $request->name,
            'password' => Hash::make('password123'),
            'role' => 'guru',
        ]);

        // Buat data guru
        Guru::create([
            'user_id' => $user->id,
            'nip' => $request->nip,
        ]);

        return redirect()->route('admin.guru-data.index')
                         ->with('success', 'Data guru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit data guru.
     */
    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $guru = Guru::with('user')->findOrFail($id);
        return view('admin.guru-data.edit', compact('guru'));
    }

    /**
     * Mengupdate data guru.
     * Bisa mengubah nama dan NIP.
     */
    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $guru = Guru::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|string|unique:guru,nip,' . $guru->id . '|max:20',
        ]);

        // Update nama user
        $guru->user->update([
            'name' => $request->name
        ]);

        // Update NIP guru
        $guru->update([
            'nip' => $request->nip
        ]);

        return redirect()->route('admin.guru-data.index')
                         ->with('success', 'Data guru berhasil diupdate.');
    }

    /**
     * Menghapus data guru dan user terkait.
     */
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $guru = Guru::findOrFail($id);
        $user = $guru->user;

        // Hapus data guru, lalu hapus user (cascade akan menangani relasi)
        $guru->delete();
        $user->delete();

        return redirect()->route('admin.guru-data.index')
                         ->with('success', 'Data guru berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Guru;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    // Menampilkan daftar semua absensi
    public function index()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $absensis = Absensi::with('guru.user')->orderBy('tanggal', 'desc')->get();
        return view('admin.absensi.index', compact('absensis'));
    }

    // Form tambah absensi
    public function create()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $gurus = Guru::with('user')->get();
        return view('admin.absensi.create', compact('gurus'));
    }

    // Simpan absensi baru
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'guru_id'   => 'required|exists:guru,id',
            'tanggal'   => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar'=> 'nullable|date_format:H:i|after:jam_masuk',
            'status'    => 'required|in:hadir,izin,sakit',
            'keterangan'=> 'nullable|string',
        ]);

        $data = $request->all();

        // Jika status bukan 'hadir', maka jam masuk & keluar harus NULL
        if ($data['status'] !== 'hadir') {
            $data['jam_masuk'] = null;
            $data['jam_keluar'] = null;
        }

        Absensi::create($data);

        return redirect()->route('admin.absensi.index')
                         ->with('success', 'Absensi berhasil ditambahkan.');
    }

    // Form edit absensi
    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $absensi = Absensi::findOrFail($id);
        $gurus = Guru::with('user')->get();
        return view('admin.absensi.edit', compact('absensi', 'gurus'));
    }

    // Update absensi
    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $absensi = Absensi::findOrFail($id);

        $request->validate([
            'guru_id'   => 'required|exists:guru,id',
            'tanggal'   => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i',
            'jam_keluar'=> 'nullable|date_format:H:i|after:jam_masuk',
            'status'    => 'required|in:hadir,izin,sakit',
            'keterangan'=> 'nullable|string',
        ]);

        $data = $request->all();

        // Jika status bukan 'hadir', maka jam masuk & keluar harus NULL
        if ($data['status'] !== 'hadir') {
            $data['jam_masuk'] = null;
            $data['jam_keluar'] = null;
        }

        $absensi->update($data);

        return redirect()->route('admin.absensi.index')
                         ->with('success', 'Absensi berhasil diupdate.');
    }

    // Hapus absensi
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->route('admin.absensi.index')
                         ->with('success', 'Absensi berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function create()
    {
        $guru = auth()->user()->guru;
        $today = Carbon::now()->toDateString();

        $absensi = Absensi::where('guru_id', $guru->id)
                          ->whereDate('tanggal', $today)
                          ->first();

        return view('guru.absen', compact('absensi'));
    }

    public function store(Request $request)
    {
        $guru = auth()->user()->guru;
        $today = Carbon::now()->toDateString();

        // Validasi
        $rules = [
            'status' => 'required|in:hadir,izin,sakit',
        ];

        // Jika status izin, keterangan wajib diisi
        if ($request->status === 'izin') {
            $rules['keterangan'] = 'required|string|min:3|max:500';
        }

        $request->validate($rules);

        // Cek apakah sudah absen hari ini
        $exists = Absensi::where('guru_id', $guru->id)
                         ->whereDate('tanggal', $today)
                         ->exists();

        if ($exists) {
            return redirect()->route('guru.absen.create')
                             ->with('error', 'Anda sudah absen hari ini.');
        }

        // Ambil waktu sekarang
        $now = Carbon::now();
        $jamSekarang = $now->format('H:i:s');

        // Tentukan batas waktu 07:30 WIB
        $batasWaktu = Carbon::now()->setTime(7, 30, 0); // 07:30:00

        // Tentukan status berdasarkan waktu
        if ($request->status === 'hadir') {
            if ($now->gt($batasWaktu)) {
                // Jika lebih dari 07:30 → Terlambat
                $status = 'terlambat';
                $keterangan = 'Terlambat, absen setelah pukul 07.30 WIB';
            } else {
                $status = 'hadir';
                $keterangan = null;
            }
        } else {
            // Jika izin atau sakit, status tetap sesuai pilihan
            $status = $request->status;
            $keterangan = $request->keterangan;
        }

        // Simpan absensi
        Absensi::create([
            'guru_id' => $guru->id,
            'tanggal' => $today,
            'jam_masuk' => $jamSekarang,
            'jam_keluar' => null,
            'status' => $status,
            'keterangan' => $keterangan,
        ]);

        // Pesan notifikasi
        $message = 'Absen masuk berhasil! ';
        if ($status === 'terlambat') {
            $message .= '⚠️ Anda terlambat! (Jam ' . $jamSekarang . ' WIB)';
        } else {
            $message .= 'Status: ' . ucfirst($status);
        }

        return redirect()->route('guru.absen.create')
                         ->with('success', $message);
    }

    public function updateKeluar($id)
    {
        $guru = auth()->user()->guru;

        $absensi = Absensi::where('id', $id)
                          ->where('guru_id', $guru->id)
                          ->first();

        if (!$absensi) {
            return redirect()->route('guru.absen.create')
                             ->with('error', 'Data absensi tidak ditemukan.');
        }

        if ($absensi->jam_keluar) {
            return redirect()->route('guru.absen.create')
                             ->with('error', 'Anda sudah absen keluar.');
        }

        $absensi->update([
            'jam_keluar' => Carbon::now()->format('H:i:s'),
        ]);

        return redirect()->route('guru.absen.create')
                         ->with('success', 'Absen keluar berhasil!');
    }
}
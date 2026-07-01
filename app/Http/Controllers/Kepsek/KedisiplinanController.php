<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class KedisiplinanController extends Controller
{
    /**
     * Menampilkan ranking kedisiplinan guru berdasarkan persentase kehadiran.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Cek role, hanya kepala sekolah yang boleh akses
        if (auth()->user()->role !== 'kepala_sekolah') {
            abort(403, 'Akses ditolak.');
        }

        // Ambil bulan dan tahun dari request, atau gunakan bulan/tahun saat ini
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        // Ambil semua guru beserta data user-nya
        $gurus = Guru::with('user')->get();
        $data = [];

        // Loop setiap guru untuk menghitung rekap absensi
        foreach ($gurus as $guru) {
            $absensis = Absensi::where('guru_id', $guru->id)
                               ->whereMonth('tanggal', $bulan)
                               ->whereYear('tanggal', $tahun)
                               ->get();

            $hadir = $absensis->where('status', 'hadir')->count();
            $izin  = $absensis->where('status', 'izin')->count();
            $sakit = $absensis->where('status', 'sakit')->count();
            $total = $absensis->count();
            $persentase = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;

            $data[] = [
                'id'          => $guru->id,
                'nama'        => $guru->user->name,
                'nip'         => $guru->nip,
                'hadir'       => $hadir,
                'izin'        => $izin,
                'sakit'       => $sakit,
                'total'       => $total,
                'persentase'  => $persentase,
            ];
        }

        // Urutkan berdasarkan persentase tertinggi
        usort($data, function ($a, $b) {
            return $b['persentase'] <=> $a['persentase'];
        });

        return view('kepsek.kedisiplinan.index', compact('data', 'bulan', 'tahun'));
    }

    /**
     * Menampilkan detail kehadiran harian untuk satu guru.
     *
     * @param  int  $id  ID guru
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function detail($id, Request $request)
    {
        // Cek role, hanya kepala sekolah yang boleh akses
        if (auth()->user()->role !== 'kepala_sekolah') {
            abort(403, 'Akses ditolak.');
        }

        // Cari guru berdasarkan ID, jika tidak ada maka 404
        $guru = Guru::with('user')->findOrFail($id);

        // Ambil bulan dan tahun dari request, atau gunakan bulan/tahun saat ini
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        // Ambil semua absensi guru untuk bulan/tahun yang dipilih, urutkan dari yang terbaru
        $absensis = Absensi::where('guru_id', $guru->id)
                           ->whereMonth('tanggal', $bulan)
                           ->whereYear('tanggal', $tahun)
                           ->orderBy('tanggal', 'desc')
                           ->get();

        // Hitung total masing-masing status
        $totalHadir = $absensis->where('status', 'hadir')->count();
        $totalIzin  = $absensis->where('status', 'izin')->count();
        $totalSakit = $absensis->where('status', 'sakit')->count();
        $totalKehadiran = $absensis->count();

        return view('kepsek.kedisiplinan.detail', compact(
            'guru',
            'absensis',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalKehadiran',
            'bulan',
            'tahun'
        ));
    }

    /**
     * Cetak PDF ranking kedisiplinan.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function cetakPdf(Request $request)
    {
        // Cek role, hanya kepala sekolah yang boleh akses
        if (auth()->user()->role !== 'kepala_sekolah') {
            abort(403, 'Akses ditolak.');
        }

        // Ambil bulan dan tahun dari request, atau gunakan bulan/tahun saat ini
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        // Ambil semua guru beserta data user-nya
        $gurus = Guru::with('user')->get();
        $data = [];

        // Loop setiap guru untuk menghitung rekap absensi
        foreach ($gurus as $guru) {
            $absensis = Absensi::where('guru_id', $guru->id)
                               ->whereMonth('tanggal', $bulan)
                               ->whereYear('tanggal', $tahun)
                               ->get();

            $hadir = $absensis->where('status', 'hadir')->count();
            $izin  = $absensis->where('status', 'izin')->count();
            $sakit = $absensis->where('status', 'sakit')->count();
            $total = $absensis->count();
            $persentase = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;

            $data[] = [
                'nama'        => $guru->user->name,
                'nip'         => $guru->nip,
                'hadir'       => $hadir,
                'izin'        => $izin,
                'sakit'       => $sakit,
                'total'       => $total,
                'persentase'  => $persentase,
            ];
        }

        // Urutkan berdasarkan persentase tertinggi
        usort($data, function ($a, $b) {
            return $b['persentase'] <=> $a['persentase'];
        });

        // Generate PDF menggunakan DomPDF
        $pdf = Pdf::loadView('pdf.kedisiplinan', compact('data', 'bulan', 'tahun'));
        return $pdf->download("kedisiplinan-{$bulan}-{$tahun}.pdf");
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Absensi;
use App\Models\LaporanBulanan;
use App\Models\DetailLaporan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $gurus = Guru::with('user')->get();
        $data = [];

        foreach ($gurus as $guru) {
            $absensis = Absensi::where('guru_id', $guru->id)
                               ->whereMonth('tanggal', $bulan)
                               ->whereYear('tanggal', $tahun)
                               ->get();

            $data[] = [
                'nama'      => $guru->user->name,
                'nip'       => $guru->nip,
                'hadir'     => $absensis->where('status', 'hadir')->count(),
                'terlambat' => $absensis->where('status', 'terlambat')->count(),
                'izin'      => $absensis->where('status', 'izin')->count(),
                'sakit'     => $absensis->where('status', 'sakit')->count(),
                'total'     => $absensis->count(),
            ];
        }

        // Cek apakah laporan untuk bulan & tahun ini sudah tersimpan
        $laporanExists = LaporanBulanan::where('bulan', $bulan)
                                       ->where('tahun', $tahun)
                                       ->exists();

        return view('admin.rekap.index', compact('data', 'bulan', 'tahun', 'laporanExists'));
    }

    /**
     * Cetak PDF Rekap Bulanan
     */
    public function cetakPdf(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $gurus = Guru::with('user')->get();
        $data = [];

        foreach ($gurus as $guru) {
            $absensis = Absensi::where('guru_id', $guru->id)
                               ->whereMonth('tanggal', $bulan)
                               ->whereYear('tanggal', $tahun)
                               ->get();

            $data[] = [
                'nama'      => $guru->user->name,
                'nip'       => $guru->nip,
                'hadir'     => $absensis->where('status', 'hadir')->count(),
                'terlambat' => $absensis->where('status', 'terlambat')->count(),
                'izin'      => $absensis->where('status', 'izin')->count(),
                'sakit'     => $absensis->where('status', 'sakit')->count(),
                'total'     => $absensis->count(),
            ];
        }

        $pdf = Pdf::loadView('pdf.rekap-bulanan', compact('data', 'bulan', 'tahun'));
        return $pdf->download("rekap-bulanan-{$bulan}-{$tahun}.pdf");
    }

    /**
     * Simpan Rekap Bulanan sebagai Laporan
     */
    public function simpanLaporan(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        try {
            $request->merge([
                'bulan' => (int) $request->bulan,
                'tahun' => (int) $request->tahun,
            ]);

            $request->validate([
                'bulan' => 'required|integer|between:1,12',
                'tahun' => 'required|integer|min:2000',
            ]);

            $bulan = $request->bulan;
            $tahun = $request->tahun;

            $exists = LaporanBulanan::where('bulan', $bulan)
                                    ->where('tahun', $tahun)
                                    ->exists();
            if ($exists) {
                return redirect()->route('admin.rekap.index', ['bulan' => $bulan, 'tahun' => $tahun])
                                 ->with('error', 'Laporan untuk bulan ini sudah tersimpan.');
            }

            $this->buatLaporan($bulan, $tahun);

            return redirect()->route('admin.rekap.index', ['bulan' => $bulan, 'tahun' => $tahun])
                             ->with('success', 'Laporan berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->route('admin.rekap.index', [
                'bulan' => $request->bulan ?? date('m'),
                'tahun' => $request->tahun ?? date('Y')
            ])->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Fungsi private untuk membuat laporan (digunakan oleh simpanLaporan)
     */
    private function buatLaporan($bulan, $tahun)
    {
        $laporan = LaporanBulanan::create([
            'admin_id' => auth()->id(),
            'bulan'    => $bulan,
            'tahun'    => $tahun,
            'status'   => 'final',
        ]);

        $gurus = Guru::with('user')->get();
        foreach ($gurus as $guru) {
            $absensis = Absensi::where('guru_id', $guru->id)
                               ->whereMonth('tanggal', $bulan)
                               ->whereYear('tanggal', $tahun)
                               ->get();

            $hadir     = $absensis->where('status', 'hadir')->count();
            $terlambat = $absensis->where('status', 'terlambat')->count();
            $izin      = $absensis->where('status', 'izin')->count();
            $sakit     = $absensis->where('status', 'sakit')->count();
            $total     = $absensis->count();

            // Persentase kehadiran dihitung dari jumlah hadir + terlambat (dianggap hadir)
            $persentase = $total > 0 ? round((($hadir + $terlambat) / $total) * 100, 2) : 0;

            DetailLaporan::create([
                'laporan_bulanan_id'    => $laporan->id,
                'guru_id'               => $guru->id,
                'jumlah_hadir'          => $hadir,
                'jumlah_terlambat'      => $terlambat,
                'jumlah_izin'           => $izin,
                'jumlah_sakit'          => $sakit,
                'persentase_kehadiran'  => $persentase,
            ]);
        }
    }
}
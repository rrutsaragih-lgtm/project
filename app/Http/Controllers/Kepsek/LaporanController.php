<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\LaporanBulanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'kepala_sekolah') abort(403);

        $laporans = LaporanBulanan::with('admin', 'detailLaporans.guru')
                                  ->orderBy('tahun', 'desc')
                                  ->orderBy('bulan', 'desc')
                                  ->get();

        return view('kepsek.laporan.index', compact('laporans'));
    }

    /**
     * Menampilkan detail laporan (daftar per guru)
     */
    public function show($id)
    {
        if (auth()->user()->role !== 'kepala_sekolah') abort(403);

        $laporan = LaporanBulanan::with('detailLaporans.guru.user')->findOrFail($id);

        return view('kepsek.laporan.detail', compact('laporan'));
    }

    public function cetakPdf($id)
    {
        if (auth()->user()->role !== 'kepala_sekolah') abort(403);

        $laporan = LaporanBulanan::with('detailLaporans.guru.user')->findOrFail($id);
        $pdf = Pdf::loadView('pdf.laporan-bulanan', compact('laporan'));
        return $pdf->download("laporan-{$laporan->bulan}-{$laporan->tahun}.pdf");
    }
}
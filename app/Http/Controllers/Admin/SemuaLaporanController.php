<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanBulanan;
use Illuminate\Http\Request;

class SemuaLaporanController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $laporans = LaporanBulanan::with('admin', 'detailLaporans.guru')
                                  ->orderBy('tahun', 'desc')
                                  ->orderBy('bulan', 'desc')
                                  ->get();
        return view('admin.semua-laporan.index', compact('laporans'));
    }
}
<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $guru = Auth::user()->guru;
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $absensis = Absensi::where('guru_id', $guru->id)
                           ->whereMonth('tanggal', $bulan)
                           ->whereYear('tanggal', $tahun)
                           ->orderBy('tanggal', 'desc')
                           ->get();

        return view('guru.riwayat', compact('absensis', 'bulan', 'tahun'));
    }
}
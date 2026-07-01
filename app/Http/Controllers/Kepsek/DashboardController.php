<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    if (auth()->user()->role !== 'kepala_sekolah') {
        abort(403, 'Akses ditolak.');
    }
    return view('kepsek.dashboard');
}
}
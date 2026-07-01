<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    if (auth()->user()->role !== 'guru') {
        abort(403, 'Akses ditolak.');
    }
    return view('guru.dashboard');
}
}
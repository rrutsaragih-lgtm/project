<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PasswordChangeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordRequestController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $requests = PasswordChangeRequest::with('guru.user')
                                         ->orderBy('created_at', 'desc')
                                         ->get();

        return view('admin.password-requests.index', compact('requests'));
    }

    public function approve($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $req = PasswordChangeRequest::findOrFail($id);

        if ($req->status !== 'pending') {
            return back()->with('error', 'Permintaan sudah diproses.');
        }

        $req->status = 'approved';
        $req->save();

        // Reset password user
        $user = $req->guru->user;
        $newPassword = Str::random(10);
        $user->password = Hash::make($newPassword);
        $user->save();

        return redirect()->route('admin.password-requests.index')
                         ->with('success', "Permintaan disetujui. Password baru: {$newPassword}");
    }

    public function reject($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $req = PasswordChangeRequest::findOrFail($id);
        $req->status = 'rejected';
        $req->save();

        return redirect()->route('admin.password-requests.index')
                         ->with('success', 'Permintaan ditolak.');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruAccountController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $users = User::where('role', 'guru')->with('guru')->get();
        return view('admin.guru-accounts.index', compact('users'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('admin.guru-accounts.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
            'nip' => 'required|string|unique:guru,nip|max:20',
        ]);

        $user = User::create([
            'username' => $request->username,
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'role' => 'guru',
        ]);

        Guru::create([
            'user_id' => $user->id,
            'nip' => $request->nip,
        ]);

        return redirect()->route('admin.guru-accounts.index')
                         ->with('success', 'Akun guru berhasil dibuat.');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $user = User::with('guru')->findOrFail($id);
        return view('admin.guru-accounts.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $user = User::findOrFail($id);
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
            'nip' => 'required|string|unique:guru,nip,' . ($user->guru->id ?? 'NULL') . '|max:20',
        ]);

        $user->username = $request->username;
        $user->name = $request->name;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        if ($user->guru) {
            $user->guru->update(['nip' => $request->nip]);
        } else {
            Guru::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
            ]);
        }

        return redirect()->route('admin.guru-accounts.index')
                         ->with('success', 'Akun guru berhasil diupdate.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.guru-accounts.index')
                         ->with('success', 'Akun guru berhasil dihapus.');
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Guru;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // 1. Admin
        User::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 2. Guru (dengan relasi ke tabel guru)
        $guruUser = User::create([
            'username' => 'guru001',
            'name' => 'Guru Pertama',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
        ]);

        Guru::create([
            'user_id' => $guruUser->id,
            'nip' => '198001012010011001',
        ]);

        // 3. Kepala Sekolah
        User::create([
            'username' => 'kepsek',
            'name' => 'Kepala Sekolah',
            'password' => Hash::make('kepsek123'),
            'role' => 'kepala_sekolah',
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Guru;
use Illuminate\Support\Facades\Hash;

class GuruSeeder extends Seeder
{
    public function run()
    {
        // Buat 5 user dengan role guru dan data guru terkait
        $guruData = [
            ['username' => 'guru001', 'name' => 'Guru Satu', 'nip' => '198001012010011001'],
            ['username' => 'guru002', 'name' => 'Guru Dua', 'nip' => '198002022010022002'],
            ['username' => 'guru003', 'name' => 'Guru Tiga', 'nip' => '198003032010033003'],
            ['username' => 'guru004', 'name' => 'Guru Empat', 'nip' => '198004042010044004'],
            ['username' => 'guru005', 'name' => 'Guru Lima', 'nip' => '198005052010055005'],
        ];

        foreach ($guruData as $data) {
            $user = User::create([
                'username' => $data['username'],
                'name' => $data['name'],
                'password' => Hash::make('guru123'),
                'role' => 'guru',
            ]);

            Guru::create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
            ]);
        }
    }
}
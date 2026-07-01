<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';

    protected $fillable = [
        'user_id',
        'nip',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi one-to-many ke absensi
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordChangeRequest extends Model
{
    protected $table = 'password_change_requests';

    protected $fillable = [
        'guru_id',
        'token',
        'alasan',
        'new_password',
        'status',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
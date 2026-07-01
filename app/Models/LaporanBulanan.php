<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanBulanan extends Model
{
    protected $table = 'laporan_bulanans';

    protected $fillable = [
        'admin_id',
        'bulan',
        'tahun',
        'status',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function detailLaporans()
    {
        return $this->hasMany(DetailLaporan::class);
    }
}
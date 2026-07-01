<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailLaporan extends Model
{
    protected $table = 'detail_laporans';

    protected $fillable = [
    'laporan_bulanan_id',
    'guru_id',
    'jumlah_hadir',
    'jumlah_terlambat',
    'jumlah_izin',
    'jumlah_sakit',
    'persentase_kehadiran',
];

    public function laporanBulanan()
    {
        return $this->belongsTo(LaporanBulanan::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
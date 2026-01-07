<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'warga_user_id',
        'jenis_kejadian',
        'deskripsi_kejadian',
        'lokasi_kejadian',
        'bukti_path',
        'laporan_rt',
        'rt_user_id',
        'laporan_petugas',
        'petugas_user_id',
        'laporan_pihak_berwajib',
        'pihak_berwajib_user_id',
        'status',
    ];

    public function warga()
    {
        return $this->belongsTo(User::class, 'warga_user_id');
    }

    public function rt()
    {
        return $this->belongsTo(User::class, 'rt_user_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_user_id');
    }
}

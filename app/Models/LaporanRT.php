<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanRT extends Model
{
    use HasFactory;

    protected $table = 'laporan_rt';

    protected $fillable = [
        'laporan_id',
        'rt_id',
        'deskripsi_rt',
        'saran_rt',
        'status',
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    public function rt()
    {
        return $this->belongsTo(User::class, 'rt_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PetugasKeamanan extends Model
{
    use HasFactory;

    protected $table = 'petugas_keamanan';

    protected $fillable = [
        'user_id',
        'jabatan',
        'shift_jaga',
        'instansi',
        'umur',
    ];

    protected $casts = [
        'umur' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

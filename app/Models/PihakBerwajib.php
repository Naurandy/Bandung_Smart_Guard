<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PihakBerwajib extends Model
{
    use HasFactory;

    protected $table = 'pihak_berwajib';

    protected $fillable = [
    'user_id',
    'instansi',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RT extends Model
{
    use HasFactory;

    protected $table = 'rt';

    protected $fillable = [
        'user_id',
        'umur',
        'alamat',
    ];

    protected $casts = [
        'umur' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

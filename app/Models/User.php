<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

use App\Models\Warga;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_updated_at',
        'password_changed_at',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'profile_updated_at' => 'datetime',
        'password_changed_at' => 'datetime',
    ];

    // Relasi role
    public function warga() { return $this->hasOne(Warga::class); }
    public function rt() { return $this->hasOne(RT::class); }
    public function pihakBerwajib() { return $this->hasOne(PihakBerwajib::class); }

    // NOTE: nama relasi dibuat konsisten dengan role enum: pihak_keamanan
    public function pihakKeamanan() { return $this->hasOne(PetugasKeamanan::class); }

    // Helper role (lowercase sesuai DB enum)
    public function isWarga() { return $this->role === 'Warga'; }
    public function isRT() { return $this->role === 'RT'; }
    public function isPihakBerwajib() { return $this->role === 'Pihak Berwajib'; }
    public function isPihakKeamanan() { return $this->role === 'Petugas Keamanan'; }

    // Token creator: 1 bulan
    public function createMobileToken(int $months = 1): string
    {
        $token = $this->createToken('mobile');
        // Jika kamu pakai personal_access_tokens.expires_at
        $token->accessToken->update([
            'expires_at' => now()->addMonths($months),
        ]);

        return $token->plainTextToken;
    }
}

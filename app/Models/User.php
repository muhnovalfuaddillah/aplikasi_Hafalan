<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Atribut yang harus disembunyikan untuk serialisasi.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke profil Orang Tua.
     */
    public function orangTua(): HasOne
    {
        return $this->hasOne(OrangTua::class, 'user_id');
    }

    /**
     * Relasi ke profil Pengurus.
     */
    public function pengurus(): HasOne
    {
        return $this->hasOne(Pengurus::class, 'user_id');
    }

    /**
     * Fungsi pembantu untuk mengecek peran pengguna.
     */
    public function isAdmin(): bool 
    { 
        return $this->role === 'admin'; 
    }

    public function isPengurus(): bool 
    { 
        return $this->role === 'pengurus'; 
    }

    public function isOrangTua(): bool 
    { 
        return $this->role === 'orang_tua'; 
    }
    public function getHalaqahIdAttribute()
{
    return $this->pengurus->id_halaqah ?? null;
}
}
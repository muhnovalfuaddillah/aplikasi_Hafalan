<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrangTua extends Model
{
    protected $table = 'orang_tua';

    protected $fillable = [
        'user_id',
        'nama',
        'no_hp',
        'alamat'
    ];

    /**
     * Relasi balik ke akun User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Satu orang tua bisa memiliki banyak anak (santri).
     */
    public function anak(): HasMany
    {
        return $this->hasMany(Santri::class, 'id_orang_tua');
    }
    public function santri()
    {
        return $this->hasMany(Santri::class, 'id_orang_tua');
    }
}

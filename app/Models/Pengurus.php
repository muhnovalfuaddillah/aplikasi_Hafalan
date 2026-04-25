<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengurus extends Model
{
    protected $table = 'pengurus';

    protected $fillable = [
        'user_id',
        'nama',
        'no_hp'
    ];

    /**
     * Relasi ke user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Pengurus memiliki 1 halaqah
     */
    public function halaqah(): HasOne
    {
        return $this->hasOne(Halaqah::class, 'pengurus_id');
    }

    /**
     * Relasi ke setoran hafalan
     */
    public function setoranHafalan(): HasMany
    {
        return $this->hasMany(SetoranHafalan::class, 'id_pengurus');
    }
}
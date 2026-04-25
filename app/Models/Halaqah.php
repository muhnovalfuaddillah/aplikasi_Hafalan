<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Halaqah extends Model
{
    protected $table = 'halaqah';

    protected $fillable = [
        'nama_halaqah',
        'pengurus_id'
    ];

    /**
     * Relasi ke pengurus yang membimbing halaqah ini.
     */
   public function pengurus(): BelongsTo
    {
        return $this->belongsTo(Pengurus::class, 'pengurus_id');
    }

    /**
     * Relasi ke santri
     */
    public function santri(): HasMany
    {
        return $this->hasMany(Santri::class, 'id_halaqah');
    }

    /**
     * Relasi ke setoran hafalan
     */
    public function setoranHafalan(): HasMany
    {
        return $this->hasMany(SetoranHafalan::class, 'id_halaqah');
    }

    
}
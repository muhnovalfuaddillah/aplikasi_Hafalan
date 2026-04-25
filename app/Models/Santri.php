<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Santri extends Model
{
    protected $table = 'santri';

    protected $fillable = [
        'nis',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'id_halaqah',
        'id_orang_tua'
    ];

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class, 'id_orang_tua');
    }

    public function halaqah(): BelongsTo
    {
        return $this->belongsTo(Halaqah::class, 'id_halaqah');
    }

    public function setoranHafalan(): HasMany
    {
        return $this->hasMany(SetoranHafalan::class, 'id_santri');
    }

    public function laporanHafalan(): HasMany
    {
        return $this->hasMany(LaporanHafalan::class, 'id_santri');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Periode extends Model
{
    protected $table = 'periode';

    protected $fillable = [
        'nama_periode',
        'tahun_ajaran'
    ];

    /**
     * Laporan hafalan yang tercatat pada periode ini.
     */
    public function laporanHafalan(): HasMany
    {
        return $this->hasMany(LaporanHafalan::class, 'id_periode');
    }
}
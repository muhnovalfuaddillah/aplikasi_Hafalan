<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SetoranHafalan extends Model
{
    protected $table = 'setoran_hafalan';

    protected $fillable = [
        'id_santri',
        'id_pengurus',
        'juz',
        'surat',
        'ayat_mulai',
        'ayat_selesai',
        'tanggal_setoran'
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'id_santri');
    }

    public function pengurus(): BelongsTo
    {
        return $this->belongsTo(Pengurus::class, 'id_pengurus');
    }

    /**
     * Relasi ke evaluasi/penilaian detail untuk setoran ini.
     */
    public function evaluasi(): HasOne
    {
        return $this->hasOne(EvaluasiHafalan::class, 'id_setoran');
    }
}
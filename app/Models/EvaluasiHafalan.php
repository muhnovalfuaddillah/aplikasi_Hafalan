<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluasiHafalan extends Model
{
    protected $table = 'evaluasi_hafalan';

    protected $fillable = [
        'id_setoran',
        'kelancaran',
        'tajwid',
        'ketepatan',
        'catatan'
    ];

    /**
     * Relasi balik ke data setoran yang dinilai.
     */
    public function setoran(): BelongsTo
    {
        return $this->belongsTo(SetoranHafalan::class, 'id_setoran');
    }
}
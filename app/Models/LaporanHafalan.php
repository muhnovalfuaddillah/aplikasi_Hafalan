<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanHafalan extends Model
{
    protected $table = 'laporan_hafalan';

    protected $fillable = [
        'id_santri',
        'id_periode',
        'total_juz',
        'keterangan'
    ];

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'id_santri');
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
}
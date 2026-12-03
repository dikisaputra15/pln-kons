<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kontrak extends Model
{
    public const JENIS_KONTRAK = ['KHS', 'NON KHS'];

    protected $fillable = [
        'id_khs',
        'uraian_kontrak',
        'jenis_kontrak',
        'nilai_kontrak',
    ];

    public function khs(): BelongsTo
    {
        return $this->belongsTo(Khs::class, 'id_khs');
    }
}

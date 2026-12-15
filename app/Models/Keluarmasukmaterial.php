<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keluarmasukmaterial extends Model
{
    public const ARAH_PER_JENIS = [
        'PO' => 'masuk',
        'Return' => 'masuk',
        'STO' => 'keluar',
        'Reservasi' => 'keluar',
    ];

    protected $fillable = [
        'id_kontrak_material',
        'id_list_rab',
        'id_satuan',
        'jenis',
        'volume',
        'keluar_masuk',
        'tgl_keluar_masuk',
    ];

    public function kontrakMaterial(): BelongsTo
    {
        return $this->belongsTo(Kontrakmaterial::class, 'id_kontrak_material');
    }

    public function listRab(): BelongsTo
    {
        return $this->belongsTo(Listrab::class, 'id_list_rab');
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'id_satuan');
    }
}

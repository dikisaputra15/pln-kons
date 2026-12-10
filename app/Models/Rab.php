<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rab extends Model
{
    public const AMOUNT_FIELDS = [
        'volume_pagu_template',
        'volume_pagu_satuan',
        'volume_khs_template',
        'volume_khs_satuan',
        'total_volume_khs',
        'volume_kontrak_template',
        'volume_kontrak_satuan',
        'total_volume_kontrak',
        'volume_wo_template',
        'volume_wo_satuan',
        'total_volume_wo',
        'volume_realisasi_template',
        'volume_realisasi_satuan',
        'total_realisasi',
        'jumlah_harga',
    ];

    protected $fillable = [
        'id_list_rab',
        'id_item',
        'id_prk',
        'id_kontrak',
        ...self::AMOUNT_FIELDS,
    ];

    public function listRab(): BelongsTo
    {
        return $this->belongsTo(Listrab::class, 'id_list_rab');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'id_item');
    }

    public function prk(): BelongsTo
    {
        return $this->belongsTo(Prk::class, 'id_prk');
    }

    public function kontrak(): BelongsTo
    {
        return $this->belongsTo(Kontrak::class, 'id_kontrak');
    }
}

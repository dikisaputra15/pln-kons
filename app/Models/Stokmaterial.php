<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stokmaterial extends Model
{
    protected $fillable = [
        'id_satuan',
        'nama_material',
        'stok_sap',
        'stok_fisik',
        'kebutuhan_jangka_panjang',
        'kebutuhan_jangka_pendek',
    ];

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'id_satuan');
    }

    public function kontrakMaterial(): HasMany
    {
        return $this->hasMany(Kontrakmaterial::class, 'id_material');
    }
}

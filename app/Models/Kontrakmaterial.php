<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kontrakmaterial extends Model
{
    protected $fillable = [
        'id_material',
        'id_pelaksana',
        'id_satuan',
        'volume',
        'tgl_aktif',
        'tgl_berakhir',
    ];

    public function stokMaterial(): BelongsTo
    {
        return $this->belongsTo(Stokmaterial::class, 'id_material');
    }

    public function pelaksana(): BelongsTo
    {
        return $this->belongsTo(Pelaksana::class, 'id_pelaksana');
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'id_satuan');
    }

    public function transaksiTerakhir(): HasOne
    {
        return $this->keluarMasukMaterial()->one()->latestOfMany();
    }

    public function keluarMasukMaterial(): HasMany
    {
        return $this->hasMany(Keluarmasukmaterial::class, 'id_kontrak_material');
    }
}

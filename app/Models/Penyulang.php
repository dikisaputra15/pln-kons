<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyulang extends Model
{
    public const JENIS_PENYULANG = ['SUTM', 'SKTM', 'SKUTM', 'Campuran'];

    protected $fillable = [
        'id_trafo_gi',
        'nama_penyulang',
        'jenis_penyulang',
        'kapasitas_ampere',
        'beban_tertinggi_ampere',
        'beban_rata_ampere',
    ];

    protected static function booted(): void
    {
        static::saving(function (Penyulang $penyulang): void {
            $conversionFactor = 20 * sqrt(3) / 1000;

            $penyulang->kapasitas_mva = round($penyulang->kapasitas_ampere * $conversionFactor, 2);
            $penyulang->hasil_beban_tertinggi_ampere = round($penyulang->beban_tertinggi_ampere * $conversionFactor, 2);
            $penyulang->hasil_beban_rata_ampere = round($penyulang->beban_rata_ampere * $conversionFactor, 2);
        });
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'kapasitas_mva' => 'decimal:2',
            'hasil_beban_tertinggi_ampere' => 'decimal:2',
            'hasil_beban_rata_ampere' => 'decimal:2',
        ];
    }

    public function trafogi(): BelongsTo
    {
        return $this->belongsTo(Trafogi::class, 'id_trafo_gi');
    }

    public function garduDistribusi(): HasMany
    {
        return $this->hasMany(Gardudistribusi::class, 'id_penyulang');
    }

    public function listRab(): HasMany
    {
        return $this->hasMany(Listrab::class, 'id_penyulang');
    }
}

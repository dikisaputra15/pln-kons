<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trafogi extends Model
{
    protected $fillable = [
        'id_gi',
        'nama_trafo_gi',
        'kapasitas_ampere',
        'beban_tertinggi_ampere',
        'beban_rata_ampere',
    ];

    protected static function booted(): void
    {
        static::saving(function (Trafogi $trafogi): void {
            $conversionFactor = 20 * sqrt(3) / 1000;

            $trafogi->kapasitas_mva = round($trafogi->kapasitas_ampere * $conversionFactor, 2);
            $trafogi->hasil_beban_tertinggi_ampere = round($trafogi->beban_tertinggi_ampere * $conversionFactor, 2);
            $trafogi->hasil_beban_rata_ampere = round($trafogi->beban_rata_ampere * $conversionFactor, 2);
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

    public function gi(): BelongsTo
    {
        return $this->belongsTo(Gi::class, 'id_gi');
    }

    public function penyulang(): HasMany
    {
        return $this->hasMany(Penyulang::class, 'id_trafo_gi');
    }
}

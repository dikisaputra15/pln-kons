<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gardudistribusi extends Model
{
    protected $fillable = [
        'id_penyulang',
        'nama_gardu',
        'jenis',
        'kapasitas_kva',
        'beban_terakhir',
        'kapasitas_phbtr',
        'phbtr_terpakai',
    ];

    public const VOLTAGE = 380;

    public const JENIS_GARDU = [
        'Cantol',
        'Porta Konvensional',
        'Portal RMU',
        'Portal 4 Tiang',
        'Kios',
        'Beton Standard',
        'Beton Custom',
    ];

    protected static function booted(): void
    {
        static::saving(function (Gardudistribusi $gardudistribusi): void {
            $conversionFactor = 1000 / (sqrt(3) * self::VOLTAGE);

            $gardudistribusi->kapasitas_ampere = round($gardudistribusi->kapasitas_kva * $conversionFactor, 2);
            $gardudistribusi->hasil_beban_terakhir = round($gardudistribusi->beban_terakhir * $conversionFactor, 2);
        });
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'kapasitas_ampere' => 'decimal:2',
            'hasil_beban_terakhir' => 'decimal:2',
        ];
    }

    public function penyulang(): BelongsTo
    {
        return $this->belongsTo(Penyulang::class, 'id_penyulang');
    }
}

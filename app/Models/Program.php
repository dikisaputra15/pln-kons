<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    protected $fillable = [
        'id_unit',
        'nama_program',
        'id_unit_induk',
    ];

    protected $attributes = ['pagu' => 0];

    public function unitInduk(): BelongsTo
    {
        return $this->belongsTo(Uid::class, 'id_unit_induk');
    }

    public function prkDenganNilai(): HasMany
    {
        return $this->prk()->select(['id', 'id_program'])->withSum(Prk::TOTALS, 'jumlah_harga');
    }

    /** @return array{pagu: float, terkontrak: float, realisasi: float} */
    public function ringkasanAnggaran(): array
    {
        return [
            'pagu' => (float) $this->prkDenganNilai->sum('pagu_prk'),
            'terkontrak' => (float) $this->prkDenganNilai->sum('terkontrak'),
            'realisasi' => (float) $this->prkDenganNilai->sum('realisasi'),
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'id_unit');
    }

    public function prk(): HasMany
    {
        return $this->hasMany(Prk::class, 'id_program');
    }

    public function listRab(): HasMany
    {
        return $this->hasMany(Listrab::class, 'id_program');
    }
}

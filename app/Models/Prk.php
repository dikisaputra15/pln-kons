<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prk extends Model
{
    protected $fillable = [
        'id_program',
        'nama_prk',
        'id_unit_induk',
        'id_unit',
    ];

    protected $attributes = ['pagu' => 0];

    public function unitInduk(): BelongsTo
    {
        return $this->belongsTo(Uid::class, 'id_unit_induk');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'id_unit');
    }

    public function usulanDisetujui(): HasMany
    {
        return $this->rab()->whereHas('listRab', fn (Builder $query): Builder => $query
            ->where('jenis', 'Usulan Anggaran')->where('status_anggaran', 'Disetujui'));
    }

    public function rabKontrak(): HasMany
    {
        return $this->rab()->whereHas('listRab', fn (Builder $query): Builder => $query
            ->whereIn('jenis', ['Kontrak', 'Kontrak / KR']));
    }

    public function rabWo(): HasMany
    {
        return $this->rab()->whereRelation('listRab', 'jenis', 'WO');
    }

    public const TOTALS = ['usulanDisetujui as pagu_prk', 'rabKontrak as terkontrak', 'rabWo as realisasi'];

    public function persentase(float $nilai): ?float
    {
        return $this->pagu_prk > 0 ? $nilai / $this->pagu_prk * 100 : null;
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program');
    }

    public function rab(): HasMany
    {
        return $this->hasMany(Rab::class, 'id_prk');
    }
}

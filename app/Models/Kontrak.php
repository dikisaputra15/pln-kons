<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Kontrak extends Model
{
    public const JENIS_KONTRAK = ['KHS', 'NON KHS'];

    protected $fillable = [
        'id_khs',
        'no_kontrak',
        'nama_pelaksana',
        'uraian_kontrak',
        'jenis_kontrak',
        'id_program',
        'id_prk',
    ];

    protected $attributes = ['nilai_kontrak' => 0];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program');
    }

    public function prk(): BelongsTo
    {
        return $this->belongsTo(Prk::class, 'id_prk');
    }

    public function rincianKontrak(): HasManyThrough
    {
        return $this->hasManyThrough(Rab::class, Listrab::class, 'id_kontrak', 'id_list_rab')
            ->whereIn('listrabs.jenis', ['Kontrak', 'Kontrak / KR']);
    }

    public function khs(): BelongsTo
    {
        return $this->belongsTo(Khs::class, 'id_khs');
    }

    public function listRab(): HasMany
    {
        return $this->hasMany(Listrab::class, 'id_kontrak');
    }

    public function rab(): HasMany
    {
        return $this->hasMany(Rab::class, 'id_kontrak');
    }
}

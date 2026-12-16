<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Khs extends Model
{
    protected $table = 'khs';

    protected $fillable = [
        'id_pelaksana',
        'nama_khs',
        'no_kontrak',
        'pagu_khs',
    ];

    protected $attributes = ['total_nilai_kontrak' => 0];

    public function kontrakDenganNilai(): HasMany
    {
        return $this->kontrak()
            ->select(['id', 'id_khs', 'nilai_kontrak'])
            ->where('jenis_kontrak', 'KHS')
            ->withExists('listRab')
            ->withSum('rincianKontrak as total_kontrak', 'jumlah_harga');
    }

    public function totalNilaiKontrak(): float
    {
        return $this->kontrakDenganNilai->sum(
            fn (Kontrak $kontrak): float => $kontrak->list_rab_exists ? ($kontrak->total_kontrak ?? 0) : $kontrak->nilai_kontrak
        );
    }

    public function keteranganKontrak(): string
    {
        return implode(' — ', [$this->nama_khs, $this->no_kontrak ?? 'Nomor belum diisi', $this->pelaksana?->nama_pelaksana ?? 'Pelaksana belum diisi']);
    }

    public function pelaksana(): BelongsTo
    {
        return $this->belongsTo(Pelaksana::class, 'id_pelaksana');
    }

    public function kontrak(): HasMany
    {
        return $this->hasMany(Kontrak::class, 'id_khs');
    }

    public function item(): HasMany
    {
        return $this->hasMany(Item::class, 'id_khs');
    }

    public function listRab(): HasMany
    {
        return $this->hasMany(Listrab::class, 'id_khs');
    }
}

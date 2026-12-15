<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = [
        'uraian_item',
        'id_jenis',
        'id_satuan',
        'id_jenis_pekerjaan',
        'id_sub_jenis_pekerjaan',
        'id_jenis_pengadaan',
        'id_unit',
        'id_khs',
        'harga_satuan_analisa',
        'harga_satuan_kontrak',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'harga_satuan_analisa' => 'decimal:2',
            'harga_satuan_kontrak' => 'decimal:2',
        ];
    }

    /** @return Builder<Item> */
    public static function materialItems(): Builder
    {
        return static::query()
            ->whereRelation('jenis', 'nama_jenis', 'Material')
            ->where('uraian_item', '!=', '');
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(Jenis::class, 'id_jenis');
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'id_satuan');
    }

    public function jenisPekerjaan(): BelongsTo
    {
        return $this->belongsTo(Jenispekerjaan::class, 'id_jenis_pekerjaan');
    }

    public function subJenisPekerjaan(): BelongsTo
    {
        return $this->belongsTo(Subjenispekerjaan::class, 'id_sub_jenis_pekerjaan');
    }

    public function jenisPengadaan(): BelongsTo
    {
        return $this->belongsTo(Jenispengadaan::class, 'id_jenis_pengadaan');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'id_unit');
    }

    public function khs(): BelongsTo
    {
        return $this->belongsTo(Khs::class, 'id_khs');
    }

    public function template(): HasMany
    {
        return $this->hasMany(Template::class, 'id_item');
    }

    public function rab(): HasMany
    {
        return $this->hasMany(Rab::class, 'id_item');
    }
}

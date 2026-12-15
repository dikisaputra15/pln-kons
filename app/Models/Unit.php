<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $fillable = [
        'id_unit_induk',
        'kode_unit',
        'nama_unit',
    ];

    protected static function booted(): void
    {
        static::updated(function (Unit $unit): void {
            if ($unit->wasChanged('id_unit_induk')) {
                User::query()->where('id_unit', $unit->id)->update(['id_unit_induk' => $unit->id_unit_induk]);
            }
        });

        static::deleting(function (Unit $unit): void {
            User::query()->where('id_unit', $unit->id)->update(['id_unit_induk' => null]);
        });
    }

    public function unitInduk(): BelongsTo
    {
        return $this->belongsTo(Uid::class, 'id_unit_induk');
    }

    public function gi(): HasMany
    {
        return $this->hasMany(Gi::class, 'id_unit');
    }

    public function program(): HasMany
    {
        return $this->hasMany(Program::class, 'id_unit');
    }

    public function item(): HasMany
    {
        return $this->hasMany(Item::class, 'id_unit');
    }

    public function listRab(): HasMany
    {
        return $this->hasMany(Listrab::class, 'id_unit');
    }
}

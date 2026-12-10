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
        'pagu',
    ];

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

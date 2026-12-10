<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prk extends Model
{
    protected $fillable = [
        'id_program',
        'nama_prk',
        'pagu',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program');
    }

    public function rab(): HasMany
    {
        return $this->hasMany(Rab::class, 'id_prk');
    }
}

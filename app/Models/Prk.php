<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}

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
        'pagu_khs',
        'total_nilai_kontrak',
    ];

    public function pelaksana(): BelongsTo
    {
        return $this->belongsTo(Pelaksana::class, 'id_pelaksana');
    }

    public function kontrak(): HasMany
    {
        return $this->hasMany(Kontrak::class, 'id_khs');
    }
}

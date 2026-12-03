<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelaksana extends Model
{
    protected $fillable = [
        'nama_pelaksana',
    ];

    public function khs(): HasMany
    {
        return $this->hasMany(Khs::class, 'id_pelaksana');
    }
}

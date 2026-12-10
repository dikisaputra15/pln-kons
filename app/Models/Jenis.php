<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jenis extends Model
{
    protected $table = 'jenis';

    protected $fillable = [
        'nama_jenis',
    ];

    public function item(): HasMany
    {
        return $this->hasMany(Item::class, 'id_jenis');
    }
}

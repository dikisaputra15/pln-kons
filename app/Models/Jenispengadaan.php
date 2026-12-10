<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jenispengadaan extends Model
{
    protected $fillable = [
        'jenis_pengadaan',
    ];

    public function item(): HasMany
    {
        return $this->hasMany(Item::class, 'id_jenis_pengadaan');
    }
}

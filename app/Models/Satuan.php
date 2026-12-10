<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Satuan extends Model
{
    protected $fillable = [
        'nama_satuan',
    ];

    public function listTemplate(): HasMany
    {
        return $this->hasMany(Listtemplate::class, 'id_satuan');
    }

    public function item(): HasMany
    {
        return $this->hasMany(Item::class, 'id_satuan');
    }

    public function stokMaterial(): HasMany
    {
        return $this->hasMany(Stokmaterial::class, 'id_satuan');
    }
}

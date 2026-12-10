<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $fillable = [
        'kategori',
    ];

    public function jenisPekerjaan()
    {
        return $this->hasMany(jenispekerjaan::class);
    }

    public function listTemplate(): HasMany
    {
        return $this->hasMany(Listtemplate::class, 'id_kategori');
    }
}

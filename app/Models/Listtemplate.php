<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listtemplate extends Model
{
    protected $fillable = [
        'id_satuan',
        'id_kategori',
        'uraian_template',
    ];

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'id_satuan');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function template(): HasMany
    {
        return $this->hasMany(Template::class, 'id_list_template');
    }
}

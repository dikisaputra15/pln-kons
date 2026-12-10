<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Template extends Model
{
    protected $fillable = [
        'id_list_template',
        'id_item',
        'koefisien',
        'harga_satuan_item',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'koefisien' => 'decimal:2',
            'harga_satuan_item' => 'decimal:2',
        ];
    }

    public function listTemplate(): BelongsTo
    {
        return $this->belongsTo(Listtemplate::class, 'id_list_template');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'id_item');
    }
}

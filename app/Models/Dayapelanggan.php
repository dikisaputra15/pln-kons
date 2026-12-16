<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dayapelanggan extends Model
{
    protected $fillable = [
        'id_list_rab',
        'id_pelanggan',
        'jumlah_plg',
        'tarif_awal',
        'daya_awal',
        'tarif_akhir',
        'daya_akhir',
    ];

    public function listRab(): BelongsTo
    {
        return $this->belongsTo(Listrab::class, 'id_list_rab');
    }
}

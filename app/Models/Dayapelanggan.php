<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dayapelanggan extends Model
{
    protected $fillable = [
        'id_pelanggan',
        'tarif_awal',
        'daya_awal',
        'tarif_akhir',
        'daya_akhir',
    ];
}

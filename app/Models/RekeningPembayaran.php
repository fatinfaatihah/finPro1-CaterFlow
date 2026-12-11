<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekeningPembayaran extends Model
{
    protected $fillable = [
        'nama_bank',
        'nomor_rekening',
        'atas_nama',
        'aktif',
    ];
}
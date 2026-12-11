<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeranjangUser extends Model
{
    protected $table = 'keranjang_users';

    protected $fillable = [
        'user_id',
        'menu_id',
        'jumlah',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cashflow extends Model
{
    protected $fillable = [
    'type',
    'title',
    'description',
    'amount',
    'transaction_date',
   ];
}

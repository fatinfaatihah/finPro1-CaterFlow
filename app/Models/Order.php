<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'user_id',
    'order_code',
    'customer_name',
    'order_items',
    'address',
    'event_date',
    'event_time',
    'total_price',
    'shipping_cost',
    'status',
    'rejection_reason',
    'payment_proof',
];
   public function inquiries()
   {
    return $this->hasMany(Inquiry::class)->orderBy('id', 'asc');
   }
}

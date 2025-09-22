<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['customer_id','total','status'];
    public function items(){ return $this->hasOne(OrderItem::class); }
    public function customer(){ return $this->belongsTo(Customer::class); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItems extends Model
{
    protected $fillable = ['orderid', 'productid', 'qty', 'price_each'];
    public function product()
    {
        return $this->belongsTo(Products::class,"productid");
    }
    public function order()
    {
        return $this->belongsTo(Orders::class, 'orderid');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $fillable = ['ownerid', 'totalamount'];
    public function items()
    {
        return $this->hasMany(OrderItems::class,'orderid');
    }
    public function owner()
    {
        return $this->belongsTo(Users::class, 'ownerid');
    }
}

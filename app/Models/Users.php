<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    protected $table = "users";
    public $timestamps = false;
    public function orders()
    {
        return $this->hasMany(Orders::class, 'ownerid');
    }
    public function appointments()
    {
        return $this->hasMany(Appointments::class, 'ownerid');
    }
}

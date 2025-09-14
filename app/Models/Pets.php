<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pets extends Model
{
    public function appointments()
    {
        return $this->hasMany(Appointments::class, 'petid');
    }
    public function adoptions()
    {
        return $this->hasMany(Adoption::class, 'petid');
    }
}

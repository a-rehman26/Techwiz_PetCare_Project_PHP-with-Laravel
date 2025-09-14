<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adopters extends Model
{
    public $timestamps = false;
    public function adoption()
    {
        return $this->belongsTo(Adoption::class, 'petid');
    }
}

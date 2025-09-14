<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logs extends Model
{
    public function adoption()
    {
        return $this->belongsTo(Adoption::class, 'petid');
    }
}

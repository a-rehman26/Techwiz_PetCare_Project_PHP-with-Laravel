<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reports extends Model
{
    public function appointment()
    {
        return $this->belongsTo(Appointments::class, 'appointmentid');
    }
}

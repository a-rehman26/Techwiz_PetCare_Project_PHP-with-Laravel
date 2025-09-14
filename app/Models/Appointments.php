<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointments extends Model
{
    protected $fillable = [
        "petid",
        "ownerid",
        "vetid",
        "appointment_time"
    ];

    // Appointment.php
    public function pet()
    {
        return $this->belongsTo(Pets::class, 'petid');
    }

    public function owner()
    {
        return $this->belongsTo(Users::class, 'ownerid');
    }

    public function vet()
    {
        return $this->belongsTo(Users::class, 'vetid');
    }

    public function report()
    {
        return $this->hasOne(Reports::class, 'appointmentid');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adoption extends Model
{
    public function logs()
    {
        return $this->hasMany(Logs::class, 'petid');
    }

    public function pet()
    {
        return $this->belongsTo(Pets::class, 'petid'); // if adoption table stores petid
    }
    public function adopters()
    {
        return $this->hasMany(Adopters::class, 'petid');
    }
}

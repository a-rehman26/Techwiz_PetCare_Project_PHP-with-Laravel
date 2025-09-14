<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shelters extends Model
{
    protected $fillable = [
        "shelter_id",
        "contact_person",
        "phone",
        "address"
    ];
}

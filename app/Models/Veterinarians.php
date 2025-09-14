<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veterinarians extends Model
{
    protected $fillable = [
        'vetid',
        'specialization',
        'experience',
        'available_slots',
        'license_number',
        'bio',
        'specializations',
        'available_time_slots',
        'consultation_fee',
        'clinic_name',
        'clinic_address',
        'clinic_phone',
        'is_available',
        'years_experience',
        'education',
        'certifications'
    ];

    protected $casts = [
        'specializations' => 'array',
        'available_time_slots' => 'array',
        'certifications' => 'array',
        'consultation_fee' => 'decimal:2',
        'is_available' => 'boolean'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'vetid');
    }

    public function appointments()
    {
        return $this->hasMany(Appointments::class, 'vetid', 'vetid');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'vet_id', 'vetid');
    }
}

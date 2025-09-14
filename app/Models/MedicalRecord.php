<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = [
        'pet_id',
        'vet_id',
        'appointment_id',
        'visit_date',
        'symptoms',
        'diagnosis',
        'treatment_plan',
        'prescriptions',
        'lab_results',
        'follow_up_notes',
        'weight',
        'temperature',
        'heart_rate',
        'blood_pressure',
        'vital_signs',
        'status'
    ];

    protected $casts = [
        'visit_date' => 'date',
        'vital_signs' => 'array',
        'weight' => 'decimal:2',
        'temperature' => 'decimal:1'
    ];

    // Relationships
    public function pet()
    {
        return $this->belongsTo(Pets::class, 'pet_id');
    }

    public function vet()
    {
        return $this->belongsTo(User::class, 'vet_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointments::class, 'appointment_id');
    }

    public function treatmentLogs()
    {
        return $this->hasMany(TreatmentLog::class, 'medical_record_id');
    }
}

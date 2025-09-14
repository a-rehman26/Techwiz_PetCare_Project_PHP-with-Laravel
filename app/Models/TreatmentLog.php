<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TreatmentLog extends Model
{
    protected $fillable = [
        'medical_record_id',
        'vet_id',
        'treatment_type',
        'description',
        'instructions',
        'start_date',
        'end_date',
        'dosage',
        'frequency',
        'is_completed',
        'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_completed' => 'boolean'
    ];

    // Relationships
    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class, 'medical_record_id');
    }

    public function vet()
    {
        return $this->belongsTo(User::class, 'vet_id');
    }
}

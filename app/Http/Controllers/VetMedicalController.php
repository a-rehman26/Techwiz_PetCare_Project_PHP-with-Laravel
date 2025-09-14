<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicalRecord;
use App\Models\TreatmentLog;
use App\Models\Pets;
use App\Models\Appointments;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class VetMedicalController extends Controller
{
    /**
     * Display medical records for a specific pet
     */
    public function viewPetMedicalHistory($petId)
    {
        $vet = Auth::user();
        $pet = Pets::with('user')->findOrFail($petId);
        
        // Check if vet has access to this pet's records
        $hasAccess = Appointments::where('vet_id', $vet->id)
            ->where('pet_id', $petId)
            ->exists();
            
        if (!$hasAccess) {
            return redirect()->back()->with('error', 'You do not have access to this pet\'s medical records.');
        }
        
        $medicalRecords = MedicalRecord::where('pet_id', $petId)
            ->where('vet_id', $vet->id)
            ->with('treatmentLogs')
            ->orderBy('visit_date', 'desc')
            ->get();
            
        return view('Veterinator.medical-history', compact('pet', 'medicalRecords'));
    }
    
    /**
     * Create a new medical record
     */
    public function createMedicalRecord(Request $request)
    {
        $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'visit_date' => 'required|date',
            'symptoms' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'prescriptions' => 'nullable|string',
            'lab_results' => 'nullable|string',
            'follow_up_notes' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'temperature' => 'nullable|numeric',
            'heart_rate' => 'nullable|string',
            'blood_pressure' => 'nullable|string',
            'vital_signs' => 'nullable|array',
        ]);
        
        $vet = Auth::user();
        
        // Check if vet has access to this pet
        $hasAccess = Appointments::where('vet_id', $vet->id)
            ->where('pet_id', $request->pet_id)
            ->exists();
            
        if (!$hasAccess) {
            return redirect()->back()->with('error', 'You do not have access to this pet\'s records.');
        }
        
        $medicalRecord = MedicalRecord::create([
            'pet_id' => $request->pet_id,
            'vet_id' => $vet->id,
            'appointment_id' => $request->appointment_id,
            'visit_date' => $request->visit_date,
            'symptoms' => $request->symptoms,
            'diagnosis' => $request->diagnosis,
            'treatment_plan' => $request->treatment_plan,
            'prescriptions' => $request->prescriptions,
            'lab_results' => $request->lab_results,
            'follow_up_notes' => $request->follow_up_notes,
            'weight' => $request->weight,
            'temperature' => $request->temperature,
            'heart_rate' => $request->heart_rate,
            'blood_pressure' => $request->blood_pressure,
            'vital_signs' => $request->vital_signs,
        ]);
        
        return redirect()->back()->with('success', 'Medical record created successfully.');
    }
    
    /**
     * Update a medical record
     */
    public function updateMedicalRecord(Request $request, $id)
    {
        $request->validate([
            'symptoms' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'prescriptions' => 'nullable|string',
            'lab_results' => 'nullable|string',
            'follow_up_notes' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'temperature' => 'nullable|numeric',
            'heart_rate' => 'nullable|string',
            'blood_pressure' => 'nullable|string',
            'vital_signs' => 'nullable|array',
        ]);
        
        $vet = Auth::user();
        $medicalRecord = MedicalRecord::where('id', $id)
            ->where('vet_id', $vet->id)
            ->firstOrFail();
            
        $medicalRecord->update($request->all());
        
        return redirect()->back()->with('success', 'Medical record updated successfully.');
    }
    
    /**
     * Create a treatment log
     */
    public function createTreatmentLog(Request $request)
    {
        $request->validate([
            'medical_record_id' => 'required|exists:medical_records,id',
            'treatment_type' => 'required|string',
            'description' => 'required|string',
            'instructions' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'dosage' => 'nullable|string',
            'frequency' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);
        
        $vet = Auth::user();
        
        // Verify the medical record belongs to this vet
        $medicalRecord = MedicalRecord::where('id', $request->medical_record_id)
            ->where('vet_id', $vet->id)
            ->firstOrFail();
            
        $treatmentLog = TreatmentLog::create([
            'medical_record_id' => $request->medical_record_id,
            'vet_id' => $vet->id,
            'treatment_type' => $request->treatment_type,
            'description' => $request->description,
            'instructions' => $request->instructions,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'dosage' => $request->dosage,
            'frequency' => $request->frequency,
            'notes' => $request->notes,
        ]);
        
        return redirect()->back()->with('success', 'Treatment log created successfully.');
    }
    
    /**
     * Update a treatment log
     */
    public function updateTreatmentLog(Request $request, $id)
    {
        $request->validate([
            'treatment_type' => 'required|string',
            'description' => 'required|string',
            'instructions' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'dosage' => 'nullable|string',
            'frequency' => 'nullable|string',
            'is_completed' => 'boolean',
            'notes' => 'nullable|string',
        ]);
        
        $vet = Auth::user();
        $treatmentLog = TreatmentLog::where('id', $id)
            ->where('vet_id', $vet->id)
            ->firstOrFail();
            
        $treatmentLog->update($request->all());
        
        return redirect()->back()->with('success', 'Treatment log updated successfully.');
    }
    
    /**
     * Get pets that the vet has access to
     */
    public function getAccessiblePets()
    {
        $vet = Auth::user();
        
        $pets = Pets::whereHas('appointments', function($query) use ($vet) {
            $query->where('vet_id', $vet->id);
        })->with('user')->get();
        
        return response()->json($pets);
    }
}
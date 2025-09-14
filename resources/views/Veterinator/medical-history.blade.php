@extends('layouts.app')

@section('title', 'Pet Medical History')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="modern-hero-section">
                <div class="hero-content">
                    <h1 class="hero-title">
                        <i class="fas fa-stethoscope me-3"></i>
                        Pet Medical History
                    </h1>
                    <p class="hero-subtitle">Comprehensive medical records and treatment tracking</p>
                </div>
                <div class="hero-decoration">
                    <div class="floating-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div class="floating-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="floating-icon">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pet Information Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="modern-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-paw me-2"></i>
                        Pet Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-item">
                                <label>Pet Name:</label>
                                <span>{{ $pet->name }}</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-item">
                                <label>Species:</label>
                                <span>{{ $pet->species }}</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-item">
                                <label>Breed:</label>
                                <span>{{ $pet->breed }}</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-item">
                                <label>Owner:</label>
                                <span>{{ $pet->user->name }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add New Medical Record Button -->
    <div class="row mb-4">
        <div class="col-12">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMedicalRecordModal">
                <i class="fas fa-plus me-2"></i>
                Add New Medical Record
            </button>
        </div>
    </div>

    <!-- Medical Records -->
    <div class="row">
        @forelse($medicalRecords as $record)
        <div class="col-12 mb-4">
            <div class="modern-card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">
                            <i class="fas fa-file-medical me-2"></i>
                            Visit Date: {{ \Carbon\Carbon::parse($record->visit_date)->format('M d, Y') }}
                        </h4>
                        <div class="card-actions">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editMedicalRecordModal{{ $record->id }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#addTreatmentModal{{ $record->id }}">
                                <i class="fas fa-plus"></i> Treatment
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Symptoms & Diagnosis -->
                        <div class="col-md-6 mb-3">
                            <h6 class="section-title">Symptoms</h6>
                            <p class="medical-text">{{ $record->symptoms ?: 'No symptoms recorded' }}</p>
                            
                            <h6 class="section-title">Diagnosis</h6>
                            <p class="medical-text">{{ $record->diagnosis ?: 'No diagnosis recorded' }}</p>
                        </div>
                        
                        <!-- Treatment Plan & Prescriptions -->
                        <div class="col-md-6 mb-3">
                            <h6 class="section-title">Treatment Plan</h6>
                            <p class="medical-text">{{ $record->treatment_plan ?: 'No treatment plan recorded' }}</p>
                            
                            <h6 class="section-title">Prescriptions</h6>
                            <p class="medical-text">{{ $record->prescriptions ?: 'No prescriptions recorded' }}</p>
                        </div>
                    </div>
                    
                    <!-- Vital Signs -->
                    @if($record->weight || $record->temperature || $record->heart_rate || $record->blood_pressure)
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="section-title">Vital Signs</h6>
                            <div class="vital-signs-grid">
                                @if($record->weight)
                                <div class="vital-sign-item">
                                    <i class="fas fa-weight"></i>
                                    <span>Weight: {{ $record->weight }} kg</span>
                                </div>
                                @endif
                                @if($record->temperature)
                                <div class="vital-sign-item">
                                    <i class="fas fa-thermometer-half"></i>
                                    <span>Temperature: {{ $record->temperature }}°C</span>
                                </div>
                                @endif
                                @if($record->heart_rate)
                                <div class="vital-sign-item">
                                    <i class="fas fa-heartbeat"></i>
                                    <span>Heart Rate: {{ $record->heart_rate }} bpm</span>
                                </div>
                                @endif
                                @if($record->blood_pressure)
                                <div class="vital-sign-item">
                                    <i class="fas fa-tint"></i>
                                    <span>Blood Pressure: {{ $record->blood_pressure }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Lab Results -->
                    @if($record->lab_results)
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="section-title">Lab Results</h6>
                            <p class="medical-text">{{ $record->lab_results }}</p>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Follow-up Notes -->
                    @if($record->follow_up_notes)
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="section-title">Follow-up Notes</h6>
                            <p class="medical-text">{{ $record->follow_up_notes }}</p>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Treatment Logs -->
                    @if($record->treatmentLogs->count() > 0)
                    <div class="row">
                        <div class="col-12">
                            <h6 class="section-title">Treatment Logs</h6>
                            <div class="treatment-logs">
                                @foreach($record->treatmentLogs as $treatment)
                                <div class="treatment-log-item">
                                    <div class="treatment-header">
                                        <h6 class="treatment-type">{{ $treatment->treatment_type }}</h6>
                                        <span class="treatment-status {{ $treatment->is_completed ? 'completed' : 'pending' }}">
                                            {{ $treatment->is_completed ? 'Completed' : 'Pending' }}
                                        </span>
                                    </div>
                                    <p class="treatment-description">{{ $treatment->description }}</p>
                                    @if($treatment->instructions)
                                    <p class="treatment-instructions"><strong>Instructions:</strong> {{ $treatment->instructions }}</p>
                                    @endif
                                    @if($treatment->dosage || $treatment->frequency)
                                    <div class="treatment-details">
                                        @if($treatment->dosage)
                                        <span><strong>Dosage:</strong> {{ $treatment->dosage }}</span>
                                        @endif
                                        @if($treatment->frequency)
                                        <span><strong>Frequency:</strong> {{ $treatment->frequency }}</span>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="modern-card">
                <div class="card-body text-center">
                    <i class="fas fa-file-medical-alt fa-3x text-muted mb-3"></i>
                    <h5>No Medical Records Found</h5>
                    <p class="text-muted">No medical records have been created for this pet yet.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMedicalRecordModal">
                        <i class="fas fa-plus me-2"></i>
                        Create First Medical Record
                    </button>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Add Medical Record Modal -->
<div class="modal fade" id="addMedicalRecordModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Medical Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('vet.medical.create') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="pet_id" value="{{ $pet->id }}">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Visit Date</label>
                            <input type="date" class="form-control" name="visit_date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Weight (kg)</label>
                            <input type="number" step="0.1" class="form-control" name="weight">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Temperature (°C)</label>
                            <input type="number" step="0.1" class="form-control" name="temperature">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Heart Rate (bpm)</label>
                            <input type="text" class="form-control" name="heart_rate">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Blood Pressure</label>
                        <input type="text" class="form-control" name="blood_pressure" placeholder="e.g., 120/80">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Symptoms</label>
                        <textarea class="form-control" name="symptoms" rows="3" placeholder="Describe the symptoms observed"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Diagnosis</label>
                        <textarea class="form-control" name="diagnosis" rows="3" placeholder="Enter the diagnosis"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Treatment Plan</label>
                        <textarea class="form-control" name="treatment_plan" rows="3" placeholder="Describe the treatment plan"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Prescriptions</label>
                        <textarea class="form-control" name="prescriptions" rows="3" placeholder="List prescribed medications"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Lab Results</label>
                        <textarea class="form-control" name="lab_results" rows="3" placeholder="Enter lab results if any"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Follow-up Notes</label>
                        <textarea class="form-control" name="follow_up_notes" rows="3" placeholder="Any follow-up instructions or notes"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Medical Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
.modern-hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 3rem 2rem;
    border-radius: 20px;
    position: relative;
    overflow: hidden;
    color: white;
    margin-bottom: 2rem;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.hero-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
}

.hero-decoration {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1;
}

.floating-icon {
    position: absolute;
    font-size: 2rem;
    opacity: 0.1;
    animation: float 6s ease-in-out infinite;
}

.floating-icon:nth-child(1) {
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.floating-icon:nth-child(2) {
    top: 60%;
    right: 15%;
    animation-delay: 2s;
}

.floating-icon:nth-child(3) {
    bottom: 20%;
    left: 20%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.modern-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: none;
    margin-bottom: 2rem;
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 1px solid #dee2e6;
    padding: 1.5rem;
}

.card-title {
    margin: 0;
    color: #495057;
    font-weight: 600;
}

.card-actions {
    display: flex;
    gap: 0.5rem;
}

.info-item {
    margin-bottom: 1rem;
}

.info-item label {
    font-weight: 600;
    color: #6c757d;
    display: block;
    margin-bottom: 0.25rem;
}

.info-item span {
    color: #495057;
    font-size: 1.1rem;
}

.section-title {
    color: #495057;
    font-weight: 600;
    margin-bottom: 0.5rem;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 0.25rem;
}

.medical-text {
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 1rem;
}

.vital-signs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}

.vital-sign-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #007bff;
}

.vital-sign-item i {
    color: #007bff;
    font-size: 1.2rem;
}

.treatment-logs {
    margin-top: 1rem;
}

.treatment-log-item {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
    border-left: 4px solid #28a745;
}

.treatment-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.treatment-type {
    margin: 0;
    color: #495057;
    font-weight: 600;
}

.treatment-status {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.treatment-status.completed {
    background: #d4edda;
    color: #155724;
}

.treatment-status.pending {
    background: #fff3cd;
    color: #856404;
}

.treatment-description {
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.treatment-instructions {
    color: #495057;
    margin-bottom: 0.5rem;
}

.treatment-details {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.treatment-details span {
    font-size: 0.9rem;
    color: #6c757d;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-outline-primary {
    border-color: #667eea;
    color: #667eea;
    border-radius: 6px;
}

.btn-outline-primary:hover {
    background: #667eea;
    border-color: #667eea;
}

.btn-outline-success {
    border-color: #28a745;
    color: #28a745;
    border-radius: 6px;
}

.btn-outline-success:hover {
    background: #28a745;
    border-color: #28a745;
}

.modal-content {
    border-radius: 15px;
    border: none;
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
}

.modal-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 1px solid #dee2e6;
    border-radius: 15px 15px 0 0;
}

.form-control {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    padding: 0.75rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .vital-signs-grid {
        grid-template-columns: 1fr;
    }
    
    .treatment-details {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .card-actions {
        flex-direction: column;
        gap: 0.5rem;
    }
}
</style>
@endsection

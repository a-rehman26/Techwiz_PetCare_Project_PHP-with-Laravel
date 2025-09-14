@extends('veterinator.layouts.app')

@section('title', 'Veterinarian Dashboard')
@section('main')

<main class="main-content">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="dashboard-title">
                <i class="fas fa-stethoscope me-3"></i>
                Welcome, 
                @if (session("veterinatorname"))
                    {{ session("veterinatorname") }}
                @endif
            </h1>
            <p class="dashboard-subtitle">Manage your veterinary practice efficiently</p>
        </div>
        <div class="user-info">
            <div class="user-details">
                <span class="user-role">Veterinarian</span>
                <span class="user-name">
                    @if (session("veterinatorname"))
                        {{ session("veterinatorname") }}
                    @endif
                </span>
            </div>
            <div class="user-avatar">
                <i class="fas fa-stethoscope"></i>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">12</h3>
                <p class="stat-label">Today's Appointments</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">5</h3>
                <p class="stat-label">Pending Approvals</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-file-medical"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">28</h3>
                <p class="stat-label">Medical Records</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-pills"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">8</h3>
                <p class="stat-label">Active Treatments</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h2 class="section-title">
            <i class="fas fa-bolt me-2"></i>
            Quick Actions
        </h2>
        <div class="actions-grid">
            <a href="{{ url('/veterinator/appointments') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="action-content">
                    <h4>View Appointments</h4>
                    <p>Manage upcoming appointments</p>
                </div>
            </a>
            <a href="{{ url('/veterinator/accessible-pets') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-paw"></i>
                </div>
                <div class="action-content">
                    <h4>Pet Records</h4>
                    <p>Access medical histories</p>
                </div>
            </a>
            <a href="{{ url('/veterinator/profile') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="action-content">
                    <h4>Update Profile</h4>
                    <p>Manage your information</p>
                </div>
            </a>
            <a href="{{ url('/veterinator/reports') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="action-content">
                    <h4>Generate Reports</h4>
                    <p>Create medical reports</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Appointments -->
    <div class="recent-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-calendar-day me-2"></i>
                Today's Appointments
            </h2>
            <a href="{{ url('/veterinator/appointments') }}" class="view-all-btn">
                View All <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="appointments-list">
            <div class="appointment-item">
                <div class="appointment-time">
                    <span class="time">10:30 AM</span>
                    <span class="duration">30 min</span>
                </div>
                <div class="appointment-details">
                    <h4 class="pet-name">Bella</h4>
                    <p class="owner-name">John Doe</p>
                    <span class="appointment-type">Routine Checkup</span>
                </div>
                <div class="appointment-status">
                    <span class="status-badge confirmed">Confirmed</span>
                    <a href="{{ url('/veterinator/medical-history/1') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-file-medical me-1"></i>
                        Records
                    </a>
                </div>
            </div>
            <div class="appointment-item">
                <div class="appointment-time">
                    <span class="time">01:00 PM</span>
                    <span class="duration">45 min</span>
                </div>
                <div class="appointment-details">
                    <h4 class="pet-name">Max</h4>
                    <p class="owner-name">Sarah Lee</p>
                    <span class="appointment-type">Vaccination</span>
                </div>
                <div class="appointment-status">
                    <span class="status-badge pending">Pending</span>
                    <button class="btn btn-sm btn-success">
                        <i class="fas fa-check me-1"></i>
                        Confirm
                    </button>
                </div>
            </div>
            <div class="appointment-item">
                <div class="appointment-time">
                    <span class="time">03:15 PM</span>
                    <span class="duration">60 min</span>
                </div>
                <div class="appointment-details">
                    <h4 class="pet-name">Luna</h4>
                    <p class="owner-name">David Kim</p>
                    <span class="appointment-type">Surgery Consultation</span>
                </div>
                <div class="appointment-status">
                    <span class="status-badge confirmed">Confirmed</span>
                    <a href="{{ url('/veterinator/medical-history/3') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-file-medical me-1"></i>
                        Records
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Medical Alerts -->
    <div class="alerts-section">
        <h2 class="section-title">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Medical Alerts
        </h2>
        <div class="alerts-list">
            <div class="alert-item warning">
                <div class="alert-icon">
                    <i class="fas fa-syringe"></i>
                </div>
                <div class="alert-content">
                    <h5>Vaccination Due</h5>
                    <p>3 pets need vaccination this week</p>
                </div>
                <div class="alert-action">
                    <button class="btn btn-sm btn-warning">Review</button>
                </div>
            </div>
            <div class="alert-item info">
                <div class="alert-icon">
                    <i class="fas fa-pills"></i>
                </div>
                <div class="alert-content">
                    <h5>Prescription Refill</h5>
                    <p>2 medications need refill authorization</p>
                </div>
                <div class="alert-action">
                    <button class="btn btn-sm btn-info">Process</button>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection

@section('styles')
<style>
.main-content {
    padding: 2rem;
    background: #f8f9fa;
    min-height: 100vh;
}

.dashboard-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2rem;
    border-radius: 20px;
    margin-bottom: 2rem;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.dashboard-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

.header-content {
    position: relative;
    z-index: 2;
}

.dashboard-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.dashboard-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin: 0;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    position: relative;
    z-index: 2;
}

.user-details {
    text-align: right;
}

.user-role {
    display: block;
    font-size: 0.9rem;
    opacity: 0.8;
}

.user-name {
    display: block;
    font-size: 1.1rem;
    font-weight: 600;
}

.user-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border: 3px solid rgba(255,255,255,0.3);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stat-card:nth-child(1) .stat-icon { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.stat-card:nth-child(2) .stat-icon { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
.stat-card:nth-child(3) .stat-icon { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.stat-card:nth-child(4) .stat-icon { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}

.stat-label {
    color: #6c757d;
    margin: 0;
    font-size: 0.9rem;
}

.section-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
}

.quick-actions {
    margin-bottom: 2rem;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.action-card {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    text-decoration: none;
    color: inherit;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.action-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    border-color: #667eea;
    text-decoration: none;
    color: inherit;
}

.action-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.action-content h4 {
    margin: 0 0 0.25rem 0;
    color: #2c3e50;
    font-weight: 600;
}

.action-content p {
    margin: 0;
    color: #6c757d;
    font-size: 0.9rem;
}

.recent-section {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.view-all-btn {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    transition: color 0.3s ease;
}

.view-all-btn:hover {
    color: #764ba2;
    text-decoration: none;
}

.appointments-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.appointment-item {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 10px;
    border-left: 4px solid #667eea;
}

.appointment-time {
    text-align: center;
    min-width: 80px;
}

.time {
    display: block;
    font-weight: 600;
    color: #2c3e50;
    font-size: 1.1rem;
}

.duration {
    display: block;
    font-size: 0.8rem;
    color: #6c757d;
}

.appointment-details {
    flex: 1;
}

.pet-name {
    margin: 0 0 0.25rem 0;
    color: #2c3e50;
    font-weight: 600;
}

.owner-name {
    margin: 0 0 0.5rem 0;
    color: #6c757d;
    font-size: 0.9rem;
}

.appointment-type {
    background: #e9ecef;
    color: #495057;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.appointment-status {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 0.5rem;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-badge.confirmed {
    background: #d4edda;
    color: #155724;
}

.status-badge.pending {
    background: #fff3cd;
    color: #856404;
}

.alerts-section {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.alerts-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.alert-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border-radius: 10px;
    border-left: 4px solid;
}

.alert-item.warning {
    background: #fff3cd;
    border-left-color: #ffc107;
}

.alert-item.info {
    background: #d1ecf1;
    border-left-color: #17a2b8;
}

.alert-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
}

.alert-item.warning .alert-icon {
    background: #ffc107;
}

.alert-item.info .alert-icon {
    background: #17a2b8;
}

.alert-content {
    flex: 1;
}

.alert-content h5 {
    margin: 0 0 0.25rem 0;
    color: #2c3e50;
    font-weight: 600;
}

.alert-content p {
    margin: 0;
    color: #6c757d;
    font-size: 0.9rem;
}

.btn {
    padding: 0.5rem 1rem;
    border-radius: 6px;
    border: none;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #218838;
    color: white;
}

.btn-warning {
    background: #ffc107;
    color: #212529;
}

.btn-warning:hover {
    background: #e0a800;
    color: #212529;
}

.btn-info {
    background: #17a2b8;
    color: white;
}

.btn-info:hover {
    background: #138496;
    color: white;
}

.btn-sm {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

@media (max-width: 768px) {
    .main-content {
        padding: 1rem;
    }
    
    .dashboard-header {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .dashboard-title {
        font-size: 2rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .actions-grid {
        grid-template-columns: 1fr;
    }
    
    .appointment-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .appointment-status {
        align-items: flex-start;
        width: 100%;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
}
</style>
@endsection
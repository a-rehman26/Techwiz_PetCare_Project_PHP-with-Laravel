@extends('Shelter.layouts.app')

@section('title', 'Shelter Dashboard')

@section('main')
<main class="main-content">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="dashboard-title">
                <i class="fas fa-home me-3"></i>
                Welcome, 
                @if (session("sheltername"))
                    {{ session("sheltername") }}
                @endif
            </h1>
            <p class="dashboard-subtitle">Manage your shelter operations efficiently</p>
        </div>
        <div class="user-info">
            <div class="user-details">
                <span class="user-role">Shelter Manager</span>
                <span class="user-name">
                    @if (session("sheltername"))
                        {{ session("sheltername") }}
                    @endif
                </span>
            </div>
            <div class="user-avatar">
                <i class="fas fa-home"></i>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-paw"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $totalpets }}</h3>
                <p class="stat-label">Total Pets</p>
                <p class="stat-description">Active pets in shelter</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $totallogs }}</h3>
                <p class="stat-label">Care Logs</p>
                <p class="stat-description">Scheduled care activities</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $totaladopters }}</h3>
                <p class="stat-label">Adopters</p>
                <p class="stat-description">Interested adopters</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h2 class="section-title">Quick Actions</h2>
        <div class="actions-grid">
            <a href="{{ url('/shelter/addpets') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <div class="action-content">
                    <h3>Add New Pet</h3>
                    <p>Register a new pet in the shelter</p>
                </div>
            </a>
            <a href="{{ url('/shelter/addlogs') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div class="action-content">
                    <h3>Add Care Log</h3>
                    <p>Record pet care activities</p>
                </div>
            </a>
            <a href="{{ url('/shelter/adopter') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="action-content">
                    <h3>Track Adopters</h3>
                    <p>Manage adoption requests</p>
                </div>
            </a>
            <a href="{{ url('/shelter/pets') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-list"></i>
                </div>
                <div class="action-content">
                    <h3>View All Pets</h3>
                    <p>Browse all shelter pets</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="recent-activities">
        <h2 class="section-title">Recent Activities</h2>
        <div class="activities-card">
            <div class="table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pet Name</th>
                            <th>Activity Type</th>
                            <th>Details</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Staff</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $sno = 1 @endphp
                        @foreach ($pets as $pet)
                            <tr>
                                <td>{{ $sno }}</td>
                                <td>
                                    <div class="pet-info">
                                        <strong>{{ $pet->adoption->name }}</strong>
                                        <span class="pet-species">({{ $pet->adoption->species }})</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="activity-badge">{{ $pet->activity_type }}</span>
                                </td>
                                <td>{{ $pet->details }}</td>
                                <td>{{ $pet->date }}</td>
                                <td>{{ $pet->time }}</td>
                                <td>{{ $pet->staff_name }}</td>
                            </tr>
                            @php $sno++ @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
@endsection
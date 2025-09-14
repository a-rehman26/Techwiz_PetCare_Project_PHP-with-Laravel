@extends('Shelter.layouts.app')

@section('title', 'All Pets')

@section('main')
<main class="main-content">
    <!-- Page Header -->
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="dashboard-title">
                <i class="fas fa-paw me-3"></i>
                All Pets
            </h1>
            <p class="dashboard-subtitle">Manage all pets in your shelter</p>
        </div>
        <div class="header-actions">
            <a href="{{ url('/shelter/addpets') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                Add New Pet
            </a>
        </div>
    </div>

    <!-- Pets Table -->
    <div class="pets-table-section">
        <div class="table-card">
            <div class="table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Pet Name</th>
                            <th>Species</th>
                            <th>Breed</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Health Status</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $sno=1 @endphp
                        @foreach ($pets as $pet)
                            <tr>
                                <td>{{ $sno }}</td>
                                <td>
                                    <div class="pet-image">
                                        <img src="{{ asset($pet->image) }}" alt="{{ $pet->name }}" class="pet-img">
                                    </div>
                                </td>
                                <td>
                                    <div class="pet-name">
                                        <strong>{{ $pet->name }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <span class="species-badge">{{ $pet->species }}</span>
                                </td>
                                <td>{{ $pet->breed }}</td>
                                <td>{{ $pet->age }}</td>
                                <td>
                                    <span class="gender-badge {{ strtolower($pet->gender) }}">
                                        <i class="fas fa-{{ strtolower($pet->gender) == 'male' ? 'mars' : 'venus' }}"></i>
                                        {{ $pet->gender }}
                                    </span>
                                </td>
                                <td>
                                    <span class="health-status {{ strtolower($pet->health_status) }}">
                                        {{ $pet->health_status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="description-text">
                                        {{ Str::limit($pet->description, 50) }}
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge {{ strtolower($pet->status) }}">
                                        {{ $pet->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ url('/shelter/findpets',$pet->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                            Edit
                                        </a>
                                        <a href="{{ url('/shelter/deletepets',$pet->id) }}" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                            Delete
                                        </a>
                                    </div>
                                </td>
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
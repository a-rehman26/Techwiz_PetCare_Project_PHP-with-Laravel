@extends('Layouts.app')

@section('title', 'My Pets - PetCare')

@section('main')
    <main>
        <!-- Modern MyPets Hero Section -->
        <div class="modern-mypets-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-paw"></i>
                                <span>Pet Management</span>
                            </div>
                            <h1 class="hero-title">
                                My Beloved 
                                <span class="title-highlight">Companions</span>
                            </h1>
                            <p class="hero-description">
                                Manage and care for your pets with our comprehensive pet management system. 
                                Keep track of their health, appointments, and important information all in one place.
                            </p>
                            <div class="hero-stats">
                                <div class="stat-item">
                                    <div class="stat-number">{{ count($pets) }}</div>
                                    <div class="stat-label">Total Pets</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">24/7</div>
                                    <div class="stat-label">Care Support</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">100%</div>
                                    <div class="stat-label">Love & Care</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery2.png') }}" alt="My Pets">
                            </div>
                            <div class="floating-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="floating-icon icon-2">
                                    <i class="fas fa-stethoscope"></i>
                                </div>
                                <div class="floating-icon icon-3">
                                    <i class="fas fa-bone"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session("success"))
            <div class="alert alert-success auth-alert" id="successAlert">
                <i class="fas fa-check-circle"></i>
                {{ session("success") }}
                <button type="button" class="alert-close" onclick="closeAlert('successAlert')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if(session("reject"))
            <div class="alert alert-danger auth-alert" id="errorAlert">
                <i class="fas fa-exclamation-circle"></i>
                {{ session("reject") }}
                <button type="button" class="alert-close" onclick="closeAlert('errorAlert')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        <!-- Pet Management Section -->
        <div class="pet-management-section">
            <div class="container">
                <!-- Search and Add Pet Bar -->
                <div class="pet-actions-bar">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <form action="{{ url('/search/pets') }}" method="POST" class="search-form">
                                @csrf
                                <div class="search-wrapper">
                                    <i class="fas fa-search search-icon"></i>
                                    <input type="search" name="search" class="search-input" placeholder="Search your pets by name, breed, or species...">
                                    <button type="submit" class="search-btn">
                                        <i class="fas fa-search"></i>
                                        <span>Search</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-4 text-end">
                            <a href="{{ url('/addpet') }}" class="btn-add-pet">
                                <i class="fas fa-plus"></i>
                                <span>Add New Pet</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Pets Grid -->
                @if(count($pets) > 0)
                    <div class="pets-grid">
                        @foreach ($pets as $pet)
                            <div class="pet-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <div class="pet-image">
                                    <img src="{{ $pet->image }}" alt="{{ $pet->name }}">
                                    <div class="pet-overlay">
                                        <div class="pet-actions">
                                            <a href="{{ url('/find-pet', $pet->id) }}" class="action-btn edit-btn" title="Edit Pet">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ url('/delete-pet', $pet->id) }}" class="action-btn delete-btn" title="Delete Pet" onclick="return confirm('Are you sure you want to delete {{ $pet->name }}?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="pet-info">
                                    <h3 class="pet-name">{{ $pet->name }}</h3>
                                    <div class="pet-details">
                                        <div class="detail-item">
                                            <i class="fas fa-paw"></i>
                                            <span>{{ $pet->species }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fas fa-dna"></i>
                                            <span>{{ $pet->breed }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fas fa-birthday-cake"></i>
                                            <span>{{ $pet->age }} years old</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fas fa-venus-mars"></i>
                                            <span>{{ $pet->gender }}</span>
                                        </div>
                                    </div>
                                    <div class="pet-status">
                                        <span class="status-badge active">
                                            <i class="fas fa-heart"></i>
                                            Healthy & Happy
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-paw"></i>
                        </div>
                        <h3>No Pets Yet</h3>
                        <p>Start your pet care journey by adding your first beloved companion.</p>
                        <a href="{{ url('/addpet') }}" class="btn-add-first-pet">
                            <i class="fas fa-plus"></i>
                            <span>Add Your First Pet</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <script>
        function closeAlert(alertId) {
            const alert = document.getElementById(alertId);
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    alert.remove();
                }, 300);
            }
        }

        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.auth-alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert && alert.parentNode) {
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateY(-10px)';
                        setTimeout(() => {
                            alert.remove();
                        }, 300);
                    }
                }, 5000);
            });
        });
    </script>
@endsection
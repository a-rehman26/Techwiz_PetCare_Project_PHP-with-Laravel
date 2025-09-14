@extends('Layouts.app')

@section('title', 'Search Pets - PetCare')

@section('main')
    <main>
        <!-- Modern Search Pets Hero Section -->
        <div class="modern-searchpets-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-search"></i>
                                <span>Pet Search</span>
                            </div>
                            <h1 class="hero-title">
                                Find Your 
                                <span class="title-highlight">Beloved Pets</span>
                            </h1>
                            <p class="hero-description">
                                Search through your pet collection with our advanced search functionality. 
                                Find pets by name, breed, species, or any other details quickly and easily.
                            </p>
                            <div class="hero-stats">
                                <div class="stat-item">
                                    <div class="stat-number">{{ count($pets) }}</div>
                                    <div class="stat-label">Pets Found</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">100%</div>
                                    <div class="stat-label">Accurate Results</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">Fast</div>
                                    <div class="stat-label">Search Speed</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery4.png') }}" alt="Search Pets">
                            </div>
                            <div class="floating-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-search"></i>
                                </div>
                                <div class="floating-icon icon-2">
                                    <i class="fas fa-paw"></i>
                                </div>
                                <div class="floating-icon icon-3">
                                    <i class="fas fa-heart"></i>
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

        <!-- Search Results Section -->
        <div class="search-results-section">
            <div class="container">
                <!-- Search and Actions Bar -->
                <div class="search-actions-bar">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <form action="{{ url('/search/pets') }}" method="POST" class="search-form">
                                @csrf
                                <div class="search-wrapper">
                                    <i class="fas fa-search search-icon"></i>
                                    <input type="search" name="search" class="search-input" placeholder="Search your pets by name, breed, species, age, or gender..." value="{{ request('search') }}">
                                    <button type="submit" class="search-btn">
                                        <i class="fas fa-search"></i>
                                        <span>Search</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-4 text-end">
                            <div class="action-buttons">
                                <a href="{{ url('/mypets') }}" class="btn-back">
                                    <i class="fas fa-arrow-left"></i>
                                    <span>Back to My Pets</span>
                                </a>
                                <a href="{{ url('/addpet') }}" class="btn-add-pet">
                                    <i class="fas fa-plus"></i>
                                    <span>Add New Pet</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search Results -->
                <div class="search-results-header">
                    <h2 class="results-title">
                        <i class="fas fa-list"></i>
                        Search Results
                    </h2>
                    <p class="results-count">
                        Found {{ count($pets) }} pet{{ count($pets) !== 1 ? 's' : '' }} matching your search
                    </p>
                </div>

                <!-- Pets Grid -->
                @if(count($pets) > 0)
                    <div class="search-pets-grid">
                        @foreach ($pets as $pet)
                            <div class="search-pet-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <div class="pet-image">
                                    <img src="{{ asset($pet->image) }}" alt="{{ $pet->name }}">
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
                    <!-- No Results State -->
                    <div class="no-results-state">
                        <div class="no-results-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>No Pets Found</h3>
                        <p>We couldn't find any pets matching your search criteria. Try adjusting your search terms or browse all your pets.</p>
                        <div class="no-results-actions">
                            <a href="{{ url('/mypets') }}" class="btn-browse-all">
                                <i class="fas fa-list"></i>
                                <span>Browse All Pets</span>
                            </a>
                            <a href="{{ url('/addpet') }}" class="btn-add-first-pet">
                                <i class="fas fa-plus"></i>
                                <span>Add New Pet</span>
                            </a>
                        </div>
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
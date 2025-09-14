@extends('Layouts.app')

@section('title', 'Pet Adoption - PetCare')

@section('main')
    <main>
        <!-- Modern Pet Adoption Hero Section -->
        <div class="modern-adoption-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-heart"></i>
                                <span>Pet Adoption</span>
                            </div>
                            <h1 class="hero-title">
                                Find Your Perfect 
                                <span class="title-highlight">Furry Friend</span>
                            </h1>
                            <p class="hero-description">
                                Discover amazing pets waiting for their forever homes. 
                                Browse through our collection of loving animals ready to bring 
                                joy and companionship to your life.
                            </p>
                            <div class="hero-stats">
                                <div class="stat-item">
                                    <div class="stat-number">{{ count($products) }}</div>
                                    <div class="stat-label">Pets Available</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">100%</div>
                                    <div class="stat-label">Loved & Cared</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">24/7</div>
                                    <div class="stat-label">Support</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery1.png') }}" alt="Pet Adoption">
                            </div>
                            <div class="floating-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-paw"></i>
                                </div>
                                <div class="floating-icon icon-2">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="floating-icon icon-3">
                                    <i class="fas fa-home"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pet Adoption Section -->
        <div class="pet-adoption-section">
            <div class="container">
                <!-- Search Bar -->
                <div class="adoption-search-bar">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <form action="{{ url('/search/adopte') }}" method="POST" class="search-form">
                                @csrf
                                <div class="search-wrapper">
                                    <i class="fas fa-search search-icon"></i>
                                    <input type="search" name="search" class="search-input" placeholder="Search for your perfect pet by name, breed, or species...">
                                    <button type="submit" class="search-btn">
                                        <i class="fas fa-search"></i>
                                        <span>Search</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-4 text-end">
                            <div class="adoption-info">
                                <i class="fas fa-info-circle"></i>
                                <span>All pets are vaccinated and health-checked</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pets Grid -->
                @if(count($products) > 0)
                    <div class="adoption-pets-grid">
                        @foreach ($products as $product)
                            <div class="adoption-pet-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <div class="pet-image">
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                                    <div class="pet-overlay">
                                        <div class="pet-actions">
                                            <a href="{{ url('/adopter',$product->id) }}" class="action-btn adopt-btn" title="Adopt This Pet">
                                                <i class="fas fa-heart"></i>
                                                <span>Adopt</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="pet-status-badge">
                                        <span class="status-badge {{ strtolower($product->status) }}">
                                            {{ $product->status }}
                                        </span>
                                    </div>
                                </div>
                                <div class="pet-info">
                                    <h3 class="pet-name">{{ $product->name }}</h3>
                                    <p class="pet-species">{{ $product->species }}</p>
                                    <div class="pet-details">
                                        <div class="detail-item">
                                            <i class="fas fa-dna"></i>
                                            <span>{{ $product->breed }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fas fa-birthday-cake"></i>
                                            <span>{{ $product->age }} years old</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fas fa-venus-mars"></i>
                                            <span>{{ $product->gender }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fas fa-heartbeat"></i>
                                            <span>{{ $product->health_status }}</span>
                                        </div>
                                    </div>
                                    <div class="pet-description">
                                        <p>{{ Str::limit($product->description, 100) }}</p>
                                    </div>
                                    <div class="pet-actions-bottom">
                                        <a href="{{ url('/adopter',$product->id) }}" class="btn-adopt">
                                            <i class="fas fa-heart"></i>
                                            <span>Adopt {{ $product->name }}</span>
                                        </a>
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
                        <h3>No Pets Available</h3>
                        <p>We're currently updating our pet listings. Check back soon for amazing pets ready for adoption!</p>
                    </div>
                @endif
            </div>
        </div>
    </main>
@endsection
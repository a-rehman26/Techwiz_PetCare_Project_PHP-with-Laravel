@extends('Layouts.app')

@section('title', 'Book Appointment - PetCare')

@section('main')
    <main>
        <!-- Modern Appointments Hero Section -->
        <div class="modern-appointments-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-calendar-check"></i>
                                <span>Book Appointment</span>
                            </div>
                            <h1 class="hero-title">
                                Schedule Your Pet's 
                                <span class="title-highlight">Health Checkup</span>
                            </h1>
                            <p class="hero-description">
                                Book an appointment with our experienced veterinarians to ensure your pet receives the best possible care. 
                                Choose your preferred time and get expert medical attention for your furry friend.
                            </p>
                            <div class="hero-stats">
                                <div class="stat-item">
                                    <div class="stat-number">24/7</div>
                                    <div class="stat-label">Emergency Care</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">Expert</div>
                                    <div class="stat-label">Veterinarians</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">Quick</div>
                                    <div class="stat-label">Booking</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery2.png') }}" alt="Pet Appointment">
                            </div>
                            <div class="floating-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-stethoscope"></i>
                                </div>
                                <div class="floating-icon icon-2">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="floating-icon icon-3">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appointment Form Section -->
        <div class="appointment-form-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <!-- Alert Messages -->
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

                        @if ($errors->any())
                            <div class="alert alert-danger auth-alert" id="validationAlert">
                                <i class="fas fa-exclamation-triangle"></i>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="alert-close" onclick="closeAlert('validationAlert')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endif

                        <!-- Appointment Form Container -->
                        <div class="appointment-form-container">
                            <div class="form-header">
                                <h2 class="form-title">
                                    <i class="fas fa-calendar-plus"></i>
                                    Book Your Appointment
                                </h2>
                                <p class="form-subtitle">
                                    Fill in the details below to schedule your pet's appointment with our veterinary experts
                                </p>
                            </div>

                            <form class="modern-appointment-form" action="{{ url('/make-appointment') }}" method="POST">
                                @csrf
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="fas fa-paw"></i>
                                            Select Your Pet *
                                        </label>
                                        <select name="petid" class="form-select" required>
                                            <option value="">Choose your pet</option>
                                            @foreach ($pets as $pet)
                                                <option value="{{ $pet->id }}">{{ $pet->name . ' (' . $pet->species . ')' }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="fas fa-user-md"></i>
                                            Select Veterinarian *
                                        </label>
                                        <select name="vetid" class="form-select" required>
                                            <option value="">Choose a veterinarian</option>
                                            @foreach ($vets as $vet)
                                                <option value="{{ $vet->id }}">Dr. {{ $vet->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group full-width">
                                        <label class="form-label">
                                            <i class="fas fa-clock"></i>
                                            Appointment Time *
                                        </label>
                                        <input type="time" name="appointment_time" class="form-input" required>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-submit">
                                        <i class="fas fa-calendar-check"></i>
                                        <span>Book Appointment</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Information Cards -->
                        <div class="appointment-info-cards">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="info-card">
                                        <div class="card-icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <h3>Quick Booking</h3>
                                        <p>Easy and fast appointment scheduling process</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-card">
                                        <div class="card-icon">
                                            <i class="fas fa-stethoscope"></i>
                                        </div>
                                        <h3>Expert Care</h3>
                                        <p>Experienced veterinarians with advanced facilities</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-card">
                                        <div class="card-icon">
                                            <i class="fas fa-heart"></i>
                                        </div>
                                        <h3>Compassionate Service</h3>
                                        <p>Caring and gentle treatment for your beloved pets</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
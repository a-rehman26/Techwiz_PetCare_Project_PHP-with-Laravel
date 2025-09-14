@extends('Layouts.app')

@section('title', 'Edit Pet - PetCare')

@section('main')
    <main>
        <!-- Modern Edit Pet Hero Section -->
        <div class="modern-editpet-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-edit"></i>
                                <span>Edit Pet Information</span>
                            </div>
                            <h1 class="hero-title">
                                Update Your 
                                <span class="title-highlight">Pet Details</span>
                            </h1>
                            <p class="hero-description">
                                Keep your pet's information up-to-date with our easy-to-use edit form. 
                                Update pet details, change photos, and ensure all information is current.
                            </p>
                            <div class="current-pet-info">
                                <div class="pet-preview">
                                    <img src="{{ asset($pet->image) }}" alt="{{ $pet->name }}" class="current-pet-image">
                                    <div class="pet-details">
                                        <h3>{{ $pet->name }}</h3>
                                        <p>{{ $pet->species }} • {{ $pet->breed }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery4.png') }}" alt="Edit Pet">
                            </div>
                            <div class="floating-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div class="floating-icon icon-2">
                                    <i class="fas fa-paw"></i>
                                </div>
                                <div class="floating-icon icon-3">
                                    <i class="fas fa-camera"></i>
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

        <!-- Edit Pet Form Section -->
        <div class="edit-pet-section">
            <div class="container">
                <div class="edit-form-container">
                    <div class="form-header">
                        <h2 class="form-title">
                            <i class="fas fa-paw"></i>
                            Pet Information
                        </h2>
                        <p class="form-subtitle">Update your pet's details below</p>
                    </div>

                    <form action="{{ url('/edit-pet',$pet->id) }}" method="POST" enctype="multipart/form-data" class="modern-edit-pet-form">
                        @csrf
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name" class="form-label">
                                    <i class="fas fa-tag"></i>
                                    Pet Name
                                </label>
                                <input type="text" id="name" name="name" class="form-input" value="{{ $pet->name }}" required>
                            </div>

                            <div class="form-group">
                                <label for="species" class="form-label">
                                    <i class="fas fa-paw"></i>
                                    Species
                                </label>
                                <input type="text" id="species" name="species" class="form-input" value="{{ $pet->species }}" required>
                            </div>

                            <div class="form-group">
                                <label for="breed" class="form-label">
                                    <i class="fas fa-dna"></i>
                                    Breed
                                </label>
                                <input type="text" id="breed" name="breed" class="form-input" value="{{ $pet->breed }}" required>
                            </div>

                            <div class="form-group">
                                <label for="age" class="form-label">
                                    <i class="fas fa-birthday-cake"></i>
                                    Age (years)
                                </label>
                                <input type="number" id="age" name="age" class="form-input" value="{{ $pet->age }}" min="0" required>
                            </div>

                            <div class="form-group">
                                <label for="gender" class="form-label">
                                    <i class="fas fa-venus-mars"></i>
                                    Gender
                                </label>
                                <select id="gender" name="gender" class="form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ $pet->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ $pet->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>

                            <div class="form-group full-width">
                                <label for="image" class="form-label">
                                    <i class="fas fa-camera"></i>
                                    Pet Photo
                                </label>
                                <div class="file-upload-container">
                                    <input type="file" id="image" name="image" class="file-input" accept="image/*" onchange="previewImage(this)">
                                    <label for="image" class="file-upload-label">
                                        <i class="fas fa-upload upload-icon"></i>
                                        <span class="upload-text">Choose New Photo</span>
                                    </label>
                                    <div class="file-preview" id="filePreview">
                                        <img src="{{ asset($pet->image) }}" alt="Current Pet Image" class="current-image">
                                        <div class="image-info">Current Photo</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="{{ url('/mypets') }}" class="btn-cancel">
                                <i class="fas fa-arrow-left"></i>
                                <span>Back to My Pets</span>
                            </a>
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-save"></i>
                                <span>Update Pet Info</span>
                            </button>
                        </div>
                    </form>
                </div>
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

        function previewImage(input) {
            const preview = document.getElementById('filePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `
                        <img src="${e.target.result}" alt="New Pet Image" class="current-image">
                        <div class="image-info">New Photo Selected</div>
                    `;
                };
                reader.readAsDataURL(input.files[0]);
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
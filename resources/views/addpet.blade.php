@extends('Layouts.app')

@section('title', 'Add Pet - PetCare')

@section('main')
    <main>
        <!-- Modern AddPet Hero Section -->
        <div class="modern-addpet-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-paw"></i>
                                <span>Pet Registration</span>
                            </div>
                            <h1 class="hero-title">
                                Welcome Your New 
                                <span class="title-highlight">Family Member</span>
                            </h1>
                            <p class="hero-description">
                                Register your beloved pet with our comprehensive system. 
                                Keep track of their health, appointments, and important information 
                                to ensure they receive the best care possible.
                            </p>
                            <div class="hero-features">
                                <div class="feature-item">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Secure Registration</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-heart"></i>
                                    <span>Health Tracking</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-calendar-check"></i>
                                    <span>Appointment Management</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery3.png') }}" alt="Add Pet">
                            </div>
                            <div class="floating-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-paw"></i>
                                </div>
                                <div class="floating-icon icon-2">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="floating-icon icon-3">
                                    <i class="fas fa-star"></i>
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

        <!-- Pet Registration Form Section -->
        <div class="pet-registration-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="registration-form-container">
                            <div class="form-header">
                                <h2 class="form-title">
                                    <i class="fas fa-paw"></i>
                                    Pet Registration Form
                                </h2>
                                <p class="form-subtitle">
                                    Please fill in all the required information about your pet
                                </p>
                            </div>

                            <form class="modern-pet-form" action="{{ url('/addpet') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-grid">
                                    <!-- Pet Name -->
                                    <div class="form-group">
                                        <label for="name" class="form-label">
                                            <i class="fas fa-tag"></i>
                                            Pet Name *
                                        </label>
                                        <input type="text" id="name" name="name" class="form-input" 
                                               placeholder="Enter your pet's name" required 
                                               value="{{ old('name') }}">
                                    </div>

                                    <!-- Species -->
                                    <div class="form-group">
                                        <label for="species" class="form-label">
                                            <i class="fas fa-paw"></i>
                                            Species *
                                        </label>
                                        <select id="species" name="species" class="form-select" required>
                                            <option value="">Select Species</option>
                                            <option value="Dog" {{ old('species', 'Dog') == 'Dog' ? 'selected' : '' }}>Dog</option>
                                            <option value="Cat" {{ old('species') == 'Cat' ? 'selected' : '' }}>Cat</option>
                                            <option value="Bird" {{ old('species') == 'Bird' ? 'selected' : '' }}>Bird</option>
                                            <option value="Rabbit" {{ old('species') == 'Rabbit' ? 'selected' : '' }}>Rabbit</option>
                                            <option value="Hamster" {{ old('species') == 'Hamster' ? 'selected' : '' }}>Hamster</option>
                                            <option value="Fish" {{ old('species') == 'Fish' ? 'selected' : '' }}>Fish</option>
                                            <option value="Other" {{ old('species') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                    </div>

                                    <!-- Breed -->
                                    <div class="form-group">
                                        <label for="breed" class="form-label">
                                            <i class="fas fa-dna"></i>
                                            Breed *
                                        </label>
                                        <input type="text" id="breed" name="breed" class="form-input" 
                                               placeholder="Enter breed (e.g., Golden Retriever, Persian, Siamese)" required 
                                               value="{{ old('breed') }}">
                                    </div>

                                    <!-- Age -->
                                    <div class="form-group">
                                        <label for="age" class="form-label">
                                            <i class="fas fa-birthday-cake"></i>
                                            Age *
                                        </label>
                                        <input type="number" id="age" name="age" class="form-input" 
                                               placeholder="Age in years" min="0" max="30" required 
                                               value="{{ old('age', '1') }}">
                                    </div>

                                    <!-- Gender -->
                                    <div class="form-group">
                                        <label for="gender" class="form-label">
                                            <i class="fas fa-venus-mars"></i>
                                            Gender *
                                        </label>
                                        <select id="gender" name="gender" class="form-select" required>
                                            <option value="">Select Gender</option>
                                            <option value="Male" {{ old('gender', 'Male') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                    </div>

                                    <!-- Pet Image -->
                                    <div class="form-group full-width">
                                        <label for="image" class="form-label">
                                            <i class="fas fa-camera"></i>
                                            Pet Photo *
                                        </label>
                                        <div class="file-upload-container">
                                            <input type="file" id="image" name="image" class="file-input" 
                                                   accept="image/*" required>
                                            <label for="image" class="file-upload-label">
                                                <div class="upload-icon">
                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                </div>
                                                <div class="upload-text">
                                                    <span class="upload-title">Choose Pet Photo</span>
                                                    <span class="upload-subtitle">Click to browse or drag & drop</span>
                                                </div>
                                            </label>
                                            <div class="file-preview" id="filePreview" style="display: none;">
                                                <img id="previewImage" src="" alt="Preview">
                                                <button type="button" class="remove-file" onclick="removeFile()">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-submit">
                                        <i class="fas fa-paw"></i>
                                        <span>Register My Pet</span>
                                    </button>
                                    <a href="{{ url('/mypets') }}" class="btn-cancel">
                                        <i class="fas fa-arrow-left"></i>
                                        <span>Back to My Pets</span>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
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

            // File upload preview
            const fileInput = document.getElementById('image');
            const filePreview = document.getElementById('filePreview');
            const previewImage = document.getElementById('previewImage');

            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        filePreview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        });

        function removeFile() {
            const fileInput = document.getElementById('image');
            const filePreview = document.getElementById('filePreview');
            
            fileInput.value = '';
            filePreview.style.display = 'none';
        }
    </script>
@endsection
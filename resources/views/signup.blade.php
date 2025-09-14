@extends('Layouts.app')

@section('title', 'Sign Up - PetCare')

@section('styles')
<style>
/* ROLE SELECTION - SIMPLE DROPDOWN */
.role-selection-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    border: 2px solid #dee2e6;
}

.role-selection-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 1rem;
    text-align: center;
}

.form-select {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 3rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    background: white;
    color: #495057;
    transition: all 0.3s ease;
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.75rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
}

.form-select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-select option {
    padding: 0.5rem;
    font-size: 1rem;
}

/* Step Indicator for Form */
.step-indicator {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    gap: 0.5rem;
}

.step-number {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.9rem;
}

.step-text {
    font-weight: 600;
    color: #495057;
    font-size: 1rem;
}

.form-step-indicator {
    text-align: center;
    margin-bottom: 1.5rem;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .user-type-options {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
    
    .user-type-option {
        padding: 1rem;
    }
    
    .option-icon {
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
    }
    
    .option-content h5 {
        font-size: 1rem;
    }
    
    .option-content p {
        font-size: 0.8rem;
    }
}


/* Help Section */
.help-section {
    margin-top: 2rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    border: 1px solid #dee2e6;
}

.help-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1rem;
}

.help-item:last-child {
    margin-bottom: 0;
}

.help-item i {
    font-size: 1.5rem;
    color: #667eea;
    margin-top: 0.2rem;
    flex-shrink: 0;
}

.help-content h5 {
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.3rem;
}

.help-content p {
    font-size: 0.9rem;
    color: #6c757d;
    margin: 0;
    line-height: 1.4;
}

@media (max-width: 768px) {
    .role-selection-section {
        padding: 1rem;
    }
    
    .role-selection-title {
        font-size: 1.2rem;
    }
    
    .form-select {
        font-size: 0.9rem;
        padding: 0.6rem 0.8rem 0.6rem 2.5rem;
    }
    
    .help-section {
        padding: 1rem;
    }
    
    .help-item {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .help-item i {
        font-size: 1.2rem;
    }
}
</style>
@endsection

@section('main')
    <main>
        <!--? Modern Signup Hero Section Start -->
        <div class="modern-auth-hero signup-hero">
            <div class="container">
                <div class="row align-items-center min-vh-100">
                    <div class="col-lg-6">
                        <div class="auth-hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-heart"></i>
                                <span>Join Our Family</span>
                            </div>
                            <h1 class="hero-title">
                                Create Your 
                                <span class="title-highlight">PetCare Account</span>
                            </h1>
                            <p class="hero-description">
                                Join thousands of pet owners who trust us with their beloved companions' health and well-being. 
                                Get started with your free account today.
                            </p>
                            <div class="hero-benefits">
                                <div class="benefit-item">
                                    <i class="fas fa-calendar-check"></i>
                                    <div class="benefit-content">
                                        <h4>Easy Appointments</h4>
                                        <p>Schedule visits with just a few clicks</p>
                                    </div>
                                </div>
                                <div class="benefit-item">
                                    <i class="fas fa-file-medical"></i>
                                    <div class="benefit-content">
                                        <h4>Health Records</h4>
                                        <p>Keep track of your pet's medical history</p>
                                    </div>
                                </div>
                                <div class="benefit-item">
                                    <i class="fas fa-bell"></i>
                                    <div class="benefit-content">
                                        <h4>Reminders</h4>
                                        <p>Never miss important vaccinations or checkups</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="auth-form-container">
                            <div class="auth-form-wrapper">
                                <div class="form-header">
                                    <div class="form-icon">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <h2 class="form-title">Create Account</h2>
                                    <p class="form-subtitle">Fill in your details to get started</p>
                                </div>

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


                                <!-- Step 2: Fill Details -->
                                <div class="form-step-indicator mb-4">
                                    <div class="step-indicator">
                                        <span class="step-number">2</span>
                                        <span class="step-text">Fill Your Details</span>
                                    </div>
                                </div>

                                <form class="modern-auth-form" id="signupForm" action="{{ url('/signup') }}" method="POST">
                                    @csrf
                                    
                                    <!-- ROLE SELECTION - INSIDE FORM -->
                                    <div class="role-selection-section">
                                        <h3 class="role-selection-title">Choose Your Role</h3>
                                        <div class="form-group">
                                            <label for="user_role">I am a:</label>
                                            <div class="input-wrapper">
                                                <i class="fas fa-user-tag input-icon"></i>
                                                <select id="user_role" name="user_role" class="form-select" required>
                                                    <option value="">-- Select Your Role --</option>
                                                    <option value="owner">❤️ Pet Owner - I have pets and need vet services</option>
                                                    <option value="veterinarian">🩺 Veterinarian - I provide medical care for pets</option>
                                                    <option value="shelter">🏠 Shelter Manager - I manage a pet shelter</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">Full Name</label>
                                                <div class="input-wrapper">
                                                    <i class="fas fa-user input-icon"></i>
                                                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="contact">Contact Number</label>
                                                <div class="input-wrapper">
                                                    <i class="fas fa-phone input-icon"></i>
                                                    <input type="tel" id="contact" name="contact" placeholder="Enter your phone number" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="email">Email Address</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-envelope input-icon"></i>
                                            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-map-marker-alt input-icon"></i>
                                            <input type="text" id="address" name="address" placeholder="Enter your address" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="password">Password</label>
                                                <div class="input-wrapper">
                                                    <i class="fas fa-lock input-icon"></i>
                                                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                                                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="password_confirmation">Confirm Password</label>
                                                <div class="input-wrapper">
                                                    <i class="fas fa-lock input-icon"></i>
                                                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
                                                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <button type="submit" class="auth-submit-btn">
                                        <i class="fas fa-user-plus"></i>
                                        <span>Create Account</span>
                                    </button>
                                </form>


                                <div class="auth-footer">
                                    <p>Already have an account? 
                                        <a href="{{ url('/login') }}" class="auth-link">Sign In</a>
                                    </p>
                                    
                                    <!-- Help Section -->
                                    <div class="help-section">
                                        <div class="help-item">
                                            <i class="fas fa-info-circle"></i>
                                            <div class="help-content">
                                                <h5>Need Help?</h5>
                                                <p>Choose your role above, then fill out the form. All users register on the same page!</p>
                                            </div>
                                        </div>
                                        <div class="help-item">
                                            <i class="fas fa-shield-alt"></i>
                                            <div class="help-content">
                                                <h5>Secure & Free</h5>
                                                <p>Your information is safe with us. Registration is completely free.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modern Signup Hero Section End -->
    </main>

    <script>
        // Role Selection - Simple Dropdown
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('user_role');
            const signupForm = document.getElementById('signupForm');
            
            roleSelect.addEventListener('change', function() {
                const selectedRole = this.value;
                const selectedText = this.options[this.selectedIndex].text;
                
                console.log('Selected role:', selectedRole);
                
                // Show confirmation toast
                const feedback = document.createElement('div');
                feedback.className = 'role-selection-feedback';
                feedback.innerHTML = `✅ Selected: ${selectedText.split(' - ')[0]}`;
                feedback.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: #28a745;
                    color: white;
                    padding: 15px 25px;
                    border-radius: 25px;
                    font-weight: 600;
                    font-size: 1.1rem;
                    z-index: 1000;
                    animation: slideIn 0.3s ease;
                    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
                `;
                
                // Remove any existing feedback
                const existingFeedback = document.querySelector('.role-selection-feedback');
                if (existingFeedback) {
                    existingFeedback.remove();
                }
                
                document.body.appendChild(feedback);
                
                // Remove feedback after 3 seconds
                setTimeout(() => {
                    if (feedback.parentNode) {
                        feedback.remove();
                    }
                }, 3000);
            });
        });

        function togglePassword(inputId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = passwordInput.parentNode.querySelector('.password-toggle i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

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
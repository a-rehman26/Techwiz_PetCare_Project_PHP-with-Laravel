@extends('Layouts.app')

@section('title', 'Login - PetCare')

@section('styles')
<style>
/* User Type Info Styles */
.user-type-info {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: rgba(102, 126, 234, 0.05);
    border-radius: 10px;
    border: 1px solid rgba(102, 126, 234, 0.1);
}

.info-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    color: #6c757d;
    font-size: 0.9rem;
    font-weight: 500;
}

.info-item i {
    font-size: 1.2rem;
    color: #667eea;
}

.info-item span {
    font-size: 0.8rem;
    text-align: center;
}

/* Responsive Design */
@media (max-width: 768px) {
    .user-type-info {
        gap: 1rem;
        padding: 0.75rem;
    }
    
    .info-item {
        gap: 0.25rem;
    }
    
    .info-item i {
        font-size: 1rem;
    }
    
    .info-item span {
        font-size: 0.7rem;
    }
}
</style>
@endsection

@section('main')
    <main>
        <!--? Modern Login Hero Section Start -->
        <div class="modern-auth-hero">
            <div class="container">
                <div class="row align-items-center min-vh-100">
                    <div class="col-lg-6">
                        <div class="auth-hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-paw"></i>
                                <span>Welcome Back</span>
                            </div>
                            <h1 class="hero-title">
                                Login to Your 
                                <span class="title-highlight">PetCare Account</span>
                            </h1>
                            <p class="hero-description">
                                Access your pet's health records, schedule appointments, and manage your account 
                                with our secure and user-friendly platform.
                            </p>
                            <div class="hero-features">
                                <div class="feature-item">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Secure & Protected</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-clock"></i>
                                    <span>24/7 Access</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-mobile-alt"></i>
                                    <span>Mobile Friendly</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="auth-form-container">
                            <div class="auth-form-wrapper">
                                <div class="form-header">
                                    <div class="form-icon">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                    <h2 class="form-title">Sign In</h2>
                                    <p class="form-subtitle">Enter your credentials to access your account</p>
                                </div>

                                <!-- User Type Information -->
                                <div class="user-type-info">
                                    <div class="info-item">
                                        <i class="fas fa-heart"></i>
                                        <span>Pet Owners</span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-stethoscope"></i>
                                        <span>Veterinarians</span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-home"></i>
                                        <span>Shelter Managers</span>
                                    </div>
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

                                <form class="modern-auth-form" action="{{ url('/login') }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label for="email">Email Address</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-envelope input-icon"></i>
                                            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-lock input-icon"></i>
                                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="form-options">
                                        <a href="#" class="forgot-password">Forgot Password?</a>
                                    </div>

                                    <button type="submit" class="auth-submit-btn">
                                        <i class="fas fa-sign-in-alt"></i>
                                        <span>Sign In</span>
                                    </button>
                                </form>


                                <div class="auth-footer">
                                    <p>Don't have an account? 
                                        <a href="{{ url('/signup') }}" class="auth-link">Create Account</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modern Login Hero Section End -->
    </main>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle i');
            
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
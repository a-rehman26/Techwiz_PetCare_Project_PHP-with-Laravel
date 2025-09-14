@extends('Layouts.app')

@section('title', 'Contact Us - PetCare')

@section('main')
    <main>
        <!--? Modern Contact Hero Section Start -->
        <div class="modern-contact-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-envelope"></i>
                                <span>Get in Touch</span>
                            </div>
                            <h1 class="hero-title">
                                We're Here to 
                                <span class="title-highlight">Help Your Pet</span>
                            </h1>
                            <p class="hero-description">
                                Have questions about your pet's health? Need to schedule an appointment? 
                                Our friendly team is ready to assist you with expert care and personalized service.
                            </p>
                            <div class="hero-stats">
                                <div class="stat-item">
                                    <div class="stat-number">24/7</div>
                                    <div class="stat-label">Emergency Support</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">< 2hrs</div>
                                    <div class="stat-label">Response Time</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">100%</div>
                                    <div class="stat-label">Satisfaction</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery1.png') }}" alt="Contact PetCare">
                            </div>
                            <div class="floating-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="floating-icon icon-2">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="floating-icon icon-3">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modern Contact Hero Section End -->
        
        <!--? Contact Information Section Start -->
        <div class="contact-info-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="contact-info-card">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-content">
                                <h3>Visit Our Clinic</h3>
                                <p>123 Pet Care Avenue<br>Veterinary District, VC 12345</p>
                                <a href="#" class="info-link">Get Directions</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="contact-info-card">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="info-content">
                                <h3>Call Us</h3>
                                <p>Emergency: (555) 123-4567<br>Appointments: (555) 987-6543</p>
                                <a href="tel:+15551234567" class="info-link">Call Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="contact-info-card">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <h3>Email Us</h3>
                                <p>info@petcare.com<br>emergency@petcare.com</p>
                                <a href="mailto:info@petcare.com" class="info-link">Send Email</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact Information Section End -->

        <!--? Contact Form Section Start -->
        <div class="contact-form-section">
            <div class="container">
                <div class="row">
                        <div class="col-lg-8">
                        <div class="contact-form-wrapper">
                            <div class="form-header">
                                <div class="section-badge">
                                    <i class="fas fa-paper-plane"></i>
                                    <span>Send Message</span>
                                </div>
                                <h2 class="section-title">
                                    Get in Touch with 
                                    <span class="title-highlight">Our Team</span>
                                </h2>
                                <p class="section-description">
                                    Have questions about your pet's health? Need to schedule an appointment? 
                                    Fill out the form below and we'll get back to you within 2 hours.
                                </p>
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
                            
                            <form class="modern-contact-form" action="{{ url('/contact') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Full Name *</label>
                                            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email Address *</label>
                                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone">Phone Number</label>
                                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="subject">Subject *</label>
                                            <select id="subject" name="subject" required>
                                                <option value="">Select a subject</option>
                                                <option value="appointment" {{ old('subject') == 'appointment' ? 'selected' : '' }}>Schedule Appointment</option>
                                                <option value="emergency" {{ old('subject') == 'emergency' ? 'selected' : '' }}>Emergency Care</option>
                                                <option value="general" {{ old('subject') == 'general' ? 'selected' : '' }}>General Inquiry</option>
                                                <option value="grooming" {{ old('subject') == 'grooming' ? 'selected' : '' }}>Pet Grooming</option>
                                                <option value="boarding" {{ old('subject') == 'boarding' ? 'selected' : '' }}>Pet Boarding</option>
                                                <option value="adoption" {{ old('subject') == 'adoption' ? 'selected' : '' }}>Pet Adoption</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="message">Message *</label>
                                            <textarea id="message" name="message" rows="5" required placeholder="Please describe your pet's needs or your inquiry...">{{ old('message') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-actions">
                                            <button type="submit" class="btn-submit">
                                                <i class="fas fa-paper-plane"></i>
                                                <span>Send Message</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="contact-sidebar">
                            <div class="sidebar-card">
                                <div class="card-header">
                                    <h3>Office Hours</h3>
                                </div>
                                <div class="card-content">
                                    <div class="hours-item">
                                        <span class="day">Monday - Friday</span>
                                        <span class="time">8:00 AM - 6:00 PM</span>
                                    </div>
                                    <div class="hours-item">
                                        <span class="day">Saturday</span>
                                        <span class="time">9:00 AM - 4:00 PM</span>
                                    </div>
                                    <div class="hours-item">
                                        <span class="day">Sunday</span>
                                        <span class="time">Emergency Only</span>
                                    </div>
                                    <div class="hours-item emergency">
                                        <span class="day">24/7 Emergency</span>
                                        <span class="time">Always Available</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="sidebar-card">
                                <div class="card-header">
                                    <h3>Quick Links</h3>
                                </div>
                                <div class="card-content">
                                    <div class="quick-links">
                                        <a href="{{ url('/services') }}" class="quick-link">
                                            <i class="fas fa-stethoscope"></i>
                                            <span>Our Services</span>
                                        </a>
                                        <a href="{{ url('/about') }}" class="quick-link">
                                            <i class="fas fa-info-circle"></i>
                                            <span>About Us</span>
                                        </a>
                                        <a href="{{ url('/adoptepets') }}" class="quick-link">
                                            <i class="fas fa-heart"></i>
                                            <span>Adopt a Pet</span>
                                        </a>
                                        <a href="{{ url('/products') }}" class="quick-link">
                                            <i class="fas fa-shopping-cart"></i>
                                            <span>Pet Products</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="sidebar-card emergency-card">
                                <div class="card-header">
                                    <h3>Emergency Contact</h3>
                                </div>
                                <div class="card-content">
                                    <p>For urgent pet emergencies, call our 24/7 emergency line immediately.</p>
                                    <a href="tel:+15551234567" class="emergency-btn">
                                        <i class="fas fa-phone"></i>
                                        <span>Call Emergency Line</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact Form Section End -->

        <!--? Map Section Start -->
        <div class="map-section">
            <div class="container-fluid p-0">
                <div class="map-wrapper">
                    <div id="map" style="height: 400px; width: 100%;">
                    </div>
                </div>
            </div>
        </div>
        <!-- Map Section End -->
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
@extends('Layouts.app')

@section('title', 'Our Services - PetCare')

@section('main')
    <main> 
        <!--? Modern Services Hero Section Start -->
        <div class="modern-services-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-paw"></i>
                                <span>Our Services</span>
                            </div>
                            <h1 class="hero-title">
                                Comprehensive 
                                <span class="title-highlight">Pet Care Services</span>
                            </h1>
                            <p class="hero-description">
                                From routine checkups to emergency care, we provide complete veterinary services 
                                to keep your beloved pets healthy, happy, and thriving throughout their lives.
                            </p>
                            <div class="hero-stats">
                                <div class="stat-item">
                                    <div class="stat-number">15+</div>
                                    <div class="stat-label">Years Experience</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">500+</div>
                                    <div class="stat-label">Happy Pets</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">24/7</div>
                                    <div class="stat-label">Emergency Care</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery1.png') }}" alt="Pet Care Services">
                            </div>
                            <div class="floating-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="floating-icon icon-2">
                                    <i class="fas fa-stethoscope"></i>
                                </div>
                                <div class="floating-icon icon-3">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modern Services Hero Section End -->

        <!--? Comprehensive Services Section Start -->
        <div class="comprehensive-services-section">
            <div class="container">
                <!-- Section Header -->
                <div class="services-header text-center">
                    <div class="section-badge">
                        <i class="fas fa-cogs"></i>
                        <span>What We Offer</span>
                    </div>
                    <h2 class="section-title">
                        Complete 
                        <span class="title-highlight">Pet Care Solutions</span>
                    </h2>
                    <p class="section-description">
                        Our comprehensive range of services ensures your pets receive the best possible care 
                        at every stage of their lives, from wellness checkups to specialized treatments.
                    </p>
                </div>

                <!-- Services Grid -->
                <div class="services-grid">
                    <!-- Veterinary Care -->
                    <div class="service-card featured" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-icon">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Veterinary Care</h3>
                            <p class="service-description">
                                Comprehensive medical care including routine checkups, diagnostics, 
                                surgery, and specialized treatments by licensed veterinarians.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Routine Health Checkups</li>
                                <li><i class="fas fa-check"></i> Diagnostic Services</li>
                                <li><i class="fas fa-check"></i> Surgical Procedures</li>
                                <li><i class="fas fa-check"></i> Internal Medicine</li>
                            </ul>
                            <div class="service-price">
                                <span class="price-label">Starting from</span>
                                <span class="price-amount">$75</span>
                            </div>
                            <a href="{{ url('/contact') }}" class="service-btn">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Book Appointment</span>
                            </a>
                        </div>
                    </div>

                    <!-- Emergency Care -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-icon">
                            <i class="fas fa-ambulance"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Emergency Care</h3>
                            <p class="service-description">
                                24/7 emergency veterinary services for critical situations 
                                when your pet needs immediate medical attention.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> 24/7 Availability</li>
                                <li><i class="fas fa-check"></i> Critical Care Unit</li>
                                <li><i class="fas fa-check"></i> Emergency Surgery</li>
                                <li><i class="fas fa-check"></i> Trauma Treatment</li>
                            </ul>
                            <div class="service-price">
                                <span class="price-label">Emergency</span>
                                <span class="price-amount">$150+</span>
                            </div>
                            <a href="tel:+15551234567" class="service-btn emergency">
                                <i class="fas fa-phone"></i>
                                <span>Call Now</span>
                            </a>
                        </div>
                    </div>

                    <!-- Pet Grooming -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-icon">
                            <i class="fas fa-cut"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Pet Grooming</h3>
                            <p class="service-description">
                                Professional grooming services to keep your pets clean, 
                                healthy, and looking their absolute best.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Bathing & Drying</li>
                                <li><i class="fas fa-check"></i> Hair Cutting & Styling</li>
                                <li><i class="fas fa-check"></i> Nail Trimming</li>
                                <li><i class="fas fa-check"></i> Ear Cleaning</li>
                            </ul>
                            <div class="service-price">
                                <span class="price-label">Starting from</span>
                                <span class="price-amount">$45</span>
                            </div>
                            <a href="{{ url('/contact') }}" class="service-btn">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Schedule Grooming</span>
                            </a>
                        </div>
                    </div>

                    <!-- Pet Boarding -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="service-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Pet Boarding</h3>
                            <p class="service-description">
                                Safe and comfortable boarding facilities where your pets 
                                can stay while you're away, with 24/7 supervision.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Comfortable Accommodations</li>
                                <li><i class="fas fa-check"></i> Daily Exercise & Play</li>
                                <li><i class="fas fa-check"></i> Regular Feeding</li>
                                <li><i class="fas fa-check"></i> 24/7 Supervision</li>
                            </ul>
                            <div class="service-price">
                                <span class="price-label">Per Night</span>
                                <span class="price-amount">$35</span>
                            </div>
                            <a href="{{ url('/contact') }}" class="service-btn">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Book Boarding</span>
                            </a>
                        </div>
                    </div>

                    <!-- Pet Training -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="500">
                        <div class="service-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Pet Training</h3>
                            <p class="service-description">
                                Professional training programs to help your pets develop 
                                good behavior and strengthen your bond.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Basic Obedience</li>
                                <li><i class="fas fa-check"></i> Behavioral Modification</li>
                                <li><i class="fas fa-check"></i> Puppy Training</li>
                                <li><i class="fas fa-check"></i> Advanced Commands</li>
                            </ul>
                            <div class="service-price">
                                <span class="price-label">Per Session</span>
                                <span class="price-amount">$80</span>
                            </div>
                            <a href="{{ url('/contact') }}" class="service-btn">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Start Training</span>
                            </a>
                        </div>
                    </div>

                    <!-- Pet Adoption -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="600">
                        <div class="service-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Pet Adoption</h3>
                            <p class="service-description">
                                Find your perfect companion through our adoption program, 
                                connecting loving families with pets in need of homes.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Health Checked Pets</li>
                                <li><i class="fas fa-check"></i> Vaccination Included</li>
                                <li><i class="fas fa-check"></i> Spay/Neuter Services</li>
                                <li><i class="fas fa-check"></i> Adoption Support</li>
                            </ul>
                            <div class="service-price">
                                <span class="price-label">Adoption Fee</span>
                                <span class="price-amount">$150</span>
                            </div>
                            <a href="{{ url('/adoptepets') }}" class="service-btn">
                                <i class="fas fa-search"></i>
                                <span>View Pets</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Comprehensive Services Section End -->

        <!--? Why Choose Us Section Start -->
        <div class="why-choose-us-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="choose-content">
                            <div class="section-badge">
                                <i class="fas fa-star"></i>
                                <span>Why Choose Us</span>
                            </div>
                            <h2 class="section-title">
                                Your Pet's Health is 
                                <span class="title-highlight">Our Priority</span>
                            </h2>
                            <p class="section-description">
                                With years of experience and a passion for animal care, we provide 
                                exceptional veterinary services that prioritize your pet's well-being 
                                and your peace of mind.
                            </p>
                            
                            <div class="choose-features">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-award"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h4>Licensed Professionals</h4>
                                        <p>All our veterinarians are fully licensed and continuously trained</p>
                                    </div>
                                </div>
                                
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h4>24/7 Emergency Care</h4>
                                        <p>Round-the-clock emergency services for critical situations</p>
                                    </div>
                                </div>
                                
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-heart"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h4>Compassionate Care</h4>
                                        <p>We treat every pet with love, respect, and gentle care</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="choose-visual">
                            <div class="main-image">
                                <img src="{{ asset('assets/img/gallery/gallery2.png') }}" alt="Professional Pet Care">
                            </div>
                            <div class="floating-stats">
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-paw"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-number">1000+</div>
                                        <div class="stat-label">Pets Treated</div>
                                    </div>
                                </div>
                                
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-user-md"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-number">15+</div>
                                        <div class="stat-label">Expert Vets</div>
                                    </div>
                                </div>
                                
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-number">4.9</div>
                                        <div class="stat-label">Rating</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Why Choose Us Section End -->

        <!--? Services CTA Section Start -->
        <div class="services-cta-section">
            <div class="container">
                <div class="cta-content text-center">
                    <h3>Ready to Give Your Pet the Best Care?</h3>
                    <p>Schedule an appointment today and experience the difference professional pet care can make</p>
                    <div class="cta-buttons">
                        <a href="{{ url('/contact') }}" class="btn-primary">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Book Appointment</span>
                        </a>
                        <a href="tel:+15551234567" class="btn-outline">
                            <i class="fas fa-phone"></i>
                            <span>Call Now</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Services CTA Section End -->
    </main>
@endsection
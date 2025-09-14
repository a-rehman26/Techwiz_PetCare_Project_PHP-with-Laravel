@extends('Layouts.app')

@section('title', 'Home Page')

@section('main')
    <main>
        <!--? Creative Hero Slider Start-->
        <div class="creative-hero-slider">
            <div class="slider-container">
                <!-- Slide 1: Pet Care Services -->
                <div class="hero-slide active" data-slide="1">
                    <div class="slide-background" style="background: linear-gradient(135deg, rgba(255, 107, 107, 0.9) 0%, rgba(255, 165, 0, 0.9) 100%), url('{{ asset('assets/img/gallery/gallery1.png') }}'); background-size: cover; background-position: center;">
                    <div class="container">
                            <div class="row align-items-center min-vh-100">
                                <div class="col-lg-6">
                                    <div class="hero-content">
                                        <div class="content-badge">
                                            <i class="fas fa-paw"></i>
                                            <span>Professional Pet Care</span>
                                        </div>
                                        <h1 class="hero-title">
                                            Your Pet's Health is Our 
                                            <span class="text-highlight">Priority</span>
                                        </h1>
                                        <p class="hero-description">
                                            Experience world-class veterinary care with our team of expert professionals. 
                                            From routine checkups to emergency care, we're here 24/7 for your beloved companions.
                                        </p>
                                        <div class="action-buttons">
                                            <a href="{{ url('/services') }}" class="btn-main">
                                                <i class="fas fa-calendar-plus"></i>
                                                <span>Book Appointment</span>
                                            </a>
                                            <a href="{{ url('/contact') }}" class="btn-outline">
                                                <i class="fas fa-phone"></i>
                                                <span>Emergency Call</span>
                                    </a>
                                </div>
                                        <div class="trust-indicators">
                                            <div class="trust-item">
                                                <i class="fas fa-award"></i>
                                                <span>Certified Vets</span>
                                </div>
                                            <div class="trust-item">
                                                <i class="fas fa-clock"></i>
                                                <span>24/7 Available</span>
                            </div>
                                            <div class="trust-item">
                                                <i class="fas fa-heart"></i>
                                                <span>Loving Care</span>
                        </div>
                    </div>
                </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="hero-visual">
                                        <div class="pet-card">
                                            <div class="pet-image">
                                                <img src="{{ asset('assets/img/gallery/gallery2.png') }}" alt="Happy Pet">
                                            </div>
                                            <div class="pet-info">
                                                <h4>Dr. Sarah Johnson</h4>
                                                <p>Chief Veterinarian</p>
                                                <div class="rating">
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <span>5.0 (200+ reviews)</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="floating-stats">
                                            <div class="stat-bubble">
                                                <div class="stat-number">500+</div>
                                                <div class="stat-label">Happy Pets</div>
                                            </div>
                                            <div class="stat-bubble">
                                                <div class="stat-number">15+</div>
                                                <div class="stat-label">Years Experience</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2: Pet Adoption -->
                <div class="hero-slide" data-slide="2">
                    <div class="slide-background" style="background: linear-gradient(135deg, rgba(20, 157, 157, 0.9) 0%, rgba(34, 197, 94, 0.9) 100%), url('{{ asset('assets/img/gallery/gallery3.png') }}'); background-size: cover; background-position: center;">
                    <div class="container">
                            <div class="row align-items-center min-vh-100">
                                <div class="col-lg-6">
                                    <div class="hero-content">
                                        <div class="content-badge">
                                            <i class="fas fa-home"></i>
                                            <span>Pet Adoption Center</span>
                                        </div>
                                        <h1 class="hero-title">
                                            Find Your Perfect 
                                            <span class="text-highlight">Furry Family</span>
                                        </h1>
                                        <p class="hero-description">
                                            Give a loving home to a pet in need. Our adoption center has amazing animals 
                                            waiting for their forever families. Every adoption saves a life and brings joy to your home.
                                        </p>
                                        <div class="action-buttons">
                                            <a href="{{ url('/adoptepets') }}" class="btn-main">
                                                <i class="fas fa-search"></i>
                                                <span>Browse Pets</span>
                                            </a>
                                            <a href="{{ url('/about') }}" class="btn-outline">
                                                <i class="fas fa-info-circle"></i>
                                                <span>Learn More</span>
                                    </a>
                                </div>
                                        <div class="trust-indicators">
                                            <div class="trust-item">
                                                <i class="fas fa-shield-alt"></i>
                                                <span>Health Checked</span>
                                </div>
                                            <div class="trust-item">
                                                <i class="fas fa-heart"></i>
                                                <span>Loving Care</span>
                            </div>
                                            <div class="trust-item">
                                                <i class="fas fa-home"></i>
                                                <span>Forever Home</span>
                        </div>
                    </div>
                </div>
            </div>
                                <div class="col-lg-6">
                                    <div class="hero-visual">
                                        <div class="pet-card">
                                            <div class="pet-image">
                                                <img src="{{ asset('assets/img/gallery/gallery4.png') }}" alt="Adoptable Pet">
            </div>
                                            <div class="pet-info">
                                                <h4>Buddy</h4>
                                                <p>Golden Retriever • 2 years old</p>
                                                <div class="pet-traits">
                                                    <span class="trait">Friendly</span>
                                                    <span class="trait">Playful</span>
                                                    <span class="trait">House Trained</span>
        </div>
                                            </div>
                                        </div>
                                        <div class="floating-stats">
                                            <div class="stat-bubble">
                                                <div class="stat-number">200+</div>
                                                <div class="stat-label">Pets Available</div>
                                            </div>
                                            <div class="stat-bubble">
                                                <div class="stat-number">1000+</div>
                                                <div class="stat-label">Adoptions</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3: Pet Products -->
                <div class="hero-slide" data-slide="3">
                    <div class="slide-background" style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.9) 0%, rgba(236, 72, 153, 0.9) 100%), url('{{ asset('assets/img/gallery/gallery1.png') }}'); background-size: cover; background-position: center;">
            <div class="container">
                            <div class="row align-items-center min-vh-100">
                                <div class="col-lg-6">
                                    <div class="hero-content">
                                        <div class="content-badge">
                                            <i class="fas fa-shopping-bag"></i>
                                            <span>Premium Pet Products</span>
                                        </div>
                                        <h1 class="hero-title">
                                            Everything Your Pet 
                                            <span class="text-highlight">Needs & Loves</span>
                                        </h1>
                                        <p class="hero-description">
                                            Discover our curated collection of premium pet products. From nutritious food 
                                            to fun toys and essential accessories - we have everything to keep your pet happy and healthy.
                                        </p>
                                        <div class="action-buttons">
                                            <a href="{{ url('/products') }}" class="btn-main">
                                                <i class="fas fa-shopping-cart"></i>
                                                <span>Shop Now</span>
                                            </a>
                                            <a href="{{ url('/shoppingcart') }}" class="btn-outline">
                                                <i class="fas fa-bag-shopping"></i>
                                                <span>View Cart</span>
                                            </a>
                                        </div>
                                        <div class="trust-indicators">
                                            <div class="trust-item">
                                                <i class="fas fa-leaf"></i>
                                                <span>Natural Products</span>
                                            </div>
                                            <div class="trust-item">
                                                <i class="fas fa-shipping-fast"></i>
                                                <span>Fast Delivery</span>
                                            </div>
                                            <div class="trust-item">
                                                <i class="fas fa-medal"></i>
                                                <span>Premium Quality</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="hero-visual">
                                        <div class="product-showcase">
                                            <div class="product-item">
                                                <img src="{{ asset('assets/img/gallery/gallery2.png') }}" alt="Pet Food">
                                                <div class="product-label">Premium Food</div>
                                            </div>
                                            <div class="product-item">
                                                <img src="{{ asset('assets/img/gallery/gallery3.png') }}" alt="Pet Toys">
                                                <div class="product-label">Fun Toys</div>
                                            </div>
                                            <div class="product-item">
                                                <img src="{{ asset('assets/img/gallery/gallery4.png') }}" alt="Pet Accessories">
                                                <div class="product-label">Accessories</div>
                                            </div>
                                        </div>
                                        <div class="floating-stats">
                                            <div class="stat-bubble">
                                                <div class="stat-number">500+</div>
                                                <div class="stat-label">Products</div>
                                            </div>
                                            <div class="stat-bubble">
                                                <div class="stat-number">4.9★</div>
                                                <div class="stat-label">Rating</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Creative Navigation -->
            <div class="slider-navigation">
                <div class="nav-dots">
                    <button class="nav-dot active" data-slide="1">
                        <i class="fas fa-paw"></i>
                        <span>Care</span>
                    </button>
                    <button class="nav-dot" data-slide="2">
                        <i class="fas fa-heart"></i>
                        <span>Adopt</span>
                    </button>
                    <button class="nav-dot" data-slide="3">
                        <i class="fas fa-shopping-bag"></i>
                        <span>Shop</span>
                    </button>
                </div>
                <div class="nav-arrows">
                    <button class="nav-arrow prev" id="prevSlide">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="nav-arrow next" id="nextSlide">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="scroll-indicator">
                <div class="scroll-text">Discover More</div>
                <div class="scroll-arrow">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>
        <!-- Creative Hero Slider End -->
        <!--? Professional Services Start -->
        <div class="professional-services">
            <div class="container">
                <!-- Section Header -->
                <div class="services-header text-center">
                    <div class="section-badge">
                        <i class="fas fa-paw"></i>
                            <span>Our Professional Services</span>
                        </div>
                    <h2 class="section-title">
                        Best Pet Care 
                        <span class="title-highlight">Services</span>
                    </h2>
                    <p class="section-description">
                        Comprehensive pet care solutions designed to keep your beloved companions healthy, 
                        happy, and thriving. Our expert team provides world-class services with love and dedication.
                    </p>
                    </div>

                <!-- Services Grid -->
                <div class="services-grid">
                    <!-- Service 1: Pet Boarding -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-icon">
                            <i class="fas fa-home"></i>
                </div>
                        <div class="service-content">
                            <h3 class="service-title">Pet Boarding</h3>
                            <p class="service-description">
                                Safe and comfortable accommodation for your pets while you're away. 
                                Our facilities provide 24/7 care with spacious rooms and outdoor play areas.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> 24/7 Supervision</li>
                                <li><i class="fas fa-check"></i> Daily Exercise</li>
                                <li><i class="fas fa-check"></i> Medication Administered</li>
                            </ul>
                            <a href="{{ url('/services') }}" class="service-btn">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                            </div>
                            </div>

                    <!-- Service 2: Pet Treatment -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-icon">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <div class="service-content">
                            <h3 class="service-title">Pet Treatment</h3>
                            <p class="service-description">
                                Advanced medical care and treatment for all types of pets. 
                                Our experienced veterinarians provide comprehensive healthcare solutions.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Expert Veterinarians</li>
                                <li><i class="fas fa-check"></i> Modern Equipment</li>
                                <li><i class="fas fa-check"></i> Emergency Care</li>
                            </ul>
                            <a href="{{ url('/services') }}" class="service-btn">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                    </div>
                            </div>

                    <!-- Service 3: Vaccinations -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt"></i>
                            </div>
                        <div class="service-content">
                            <h3 class="service-title">Vaccinations</h3>
                            <p class="service-description">
                                Essential vaccinations to protect your pets from diseases. 
                                We provide comprehensive vaccination schedules tailored to your pet's needs.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Core Vaccines</li>
                                <li><i class="fas fa-check"></i> Annual Boosters</li>
                                <li><i class="fas fa-check"></i> Health Records</li>
                            </ul>
                            <a href="{{ url('/services') }}" class="service-btn">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Service 4: Pet Grooming -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="service-icon">
                            <i class="fas fa-cut"></i>
                            </div>
                        <div class="service-content">
                            <h3 class="service-title">Pet Grooming</h3>
                            <p class="service-description">
                                Professional grooming services to keep your pets looking and feeling their best. 
                                From baths to haircuts, we provide complete grooming care.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Bath & Dry</li>
                                <li><i class="fas fa-check"></i> Nail Trimming</li>
                                <li><i class="fas fa-check"></i> Hair Styling</li>
                            </ul>
                            <a href="{{ url('/services') }}" class="service-btn">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                            </div>
                        </div>

                    <!-- Service 5: Pet Training -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="500">
                        <div class="service-icon">
                            <i class="fas fa-graduation-cap"></i>
                    </div>
                        <div class="service-content">
                            <h3 class="service-title">Pet Training</h3>
                            <p class="service-description">
                                Professional training programs to help your pets develop good behavior and social skills. 
                                Our certified trainers use positive reinforcement methods.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Basic Commands</li>
                                <li><i class="fas fa-check"></i> Behavioral Training</li>
                                <li><i class="fas fa-check"></i> Socialization</li>
                            </ul>
                            <a href="{{ url('/services') }}" class="service-btn">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                </div>
            </div>

                    <!-- Service 6: Emergency Care -->
                    <div class="service-card" data-aos="fade-up" data-aos-delay="600">
                        <div class="service-icon">
                            <i class="fas fa-ambulance"></i>
        </div>
                        <div class="service-content">
                            <h3 class="service-title">Emergency Care</h3>
                            <p class="service-description">
                                24/7 emergency veterinary care for urgent situations. 
                                Our emergency team is always ready to provide immediate medical attention.
                            </p>
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> 24/7 Availability</li>
                                <li><i class="fas fa-check"></i> Emergency Surgery</li>
                                <li><i class="fas fa-check"></i> Critical Care</li>
                            </ul>
                            <a href="{{ url('/contact') }}" class="service-btn">
                                <span>Learn More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                    </div>
                </div>
                    </div>

                <!-- Call to Action -->
                <div class="services-cta text-center">
                    <div class="cta-content">
                        <h3>Ready to Give Your Pet the Best Care?</h3>
                        <p>Book an appointment today and experience our professional pet care services</p>
                        <div class="cta-buttons">
                            <a href="{{ url('/services') }}" class="btn-primary">
                                <i class="fas fa-calendar-plus"></i>
                                <span>Book Appointment</span>
                            </a>
                            <a href="{{ url('/contact') }}" class="btn-secondary">
                                <i class="fas fa-phone"></i>
                                <span>Call Now</span>
                            </a>
                </div>
            </div>
                    </div>
                    </div>
                </div>
        <!-- Professional Services End -->
        <!--? Modern About Section Start -->
        <div class="modern-about-section">
            <div class="container">
                <div class="row align-items-center">
                    <!-- About Content -->
                    <div class="col-lg-6">
                        <div class="about-content">
                            <!-- Section Badge -->
                            <div class="section-badge">
                                <i class="fas fa-heart"></i>
                                <span>About PetCare</span>
            </div>
                            
                            <!-- Section Title -->
                            <h2 class="section-title">
                                We Are Committed to 
                                <span class="title-highlight">Better Pet Care</span>
                            </h2>
                            
                            <!-- Section Description -->
                            <p class="section-description">
                                At PetCare, we believe every pet deserves the best care and attention. 
                                Our dedicated team of professionals works tirelessly to provide comprehensive 
                                veterinary services, adoption support, and premium pet products.
                            </p>
                            
                            <!-- About Features -->
                            <div class="about-features">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-award"></i>
        </div>
                                    <div class="feature-content">
                                        <h4>Certified Professionals</h4>
                                        <p>Licensed veterinarians with years of experience</p>
                        </div>
                    </div>
                                
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-clock"></i>
                </div>
                                    <div class="feature-content">
                                        <h4>24/7 Emergency Care</h4>
                                        <p>Round-the-clock support for your pet's emergencies</p>
                        </div>
                    </div>
                                
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-home"></i>
                        </div>
                                    <div class="feature-content">
                                        <h4>Loving Environment</h4>
                                        <p>Safe and comfortable spaces for all pets</p>
                    </div>
                        </div>
                    </div>
                            
                            <!-- Action Buttons -->
                            <div class="about-actions">
                                <a href="{{ url('/about') }}" class="btn-primary">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Learn More</span>
                                </a>
                                <a href="{{ url('/contact') }}" class="btn-outline">
                                    <i class="fas fa-phone"></i>
                                    <span>Contact Us</span>
                                </a>
                        </div>
                    </div>
                </div>
                    
                    <!-- About Visual -->
                    <div class="col-lg-6">
                        <div class="about-visual">
                            <!-- Main Image -->
                            <div class="main-image">
                                <img src="{{ asset('assets/img/gallery/gallery1.png') }}" alt="Happy Pet with Vet">
            </div>
                            
                            <!-- Floating Stats -->
                            <div class="floating-stats">
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-paw"></i>
        </div>
                                    <div class="stat-content">
                                        <div class="stat-number">500+</div>
                                        <div class="stat-label">Happy Pets</div>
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
                            
                            <!-- Decorative Elements -->
                            <div class="decorative-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="floating-icon icon-2">
                                    <i class="fas fa-paw"></i>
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
        <!-- Modern About Section End -->
        <!--? Modern Gallery Section Start -->
        <div class="modern-gallery-section">
            <div class="container">
                <!-- Section Header -->
                <div class="gallery-header text-center">
                    <div class="section-badge">
                        <i class="fas fa-camera"></i>
                        <span>Our Pet Gallery</span>
                                        </div>
                    <h2 class="section-title">
                        Capturing Happy 
                        <span class="title-highlight">Moments</span>
                    </h2>
                    <p class="section-description">
                        Take a look at our adorable pets and the loving care they receive. 
                        Every photo tells a story of happiness, health, and unconditional love.
                    </p>
                                    </div>

                <!-- Gallery Grid -->
                <div class="gallery-grid">
                    <!-- Gallery Item 1 - Large -->
                    <div class="gallery-item large" data-aos="fade-up" data-aos-delay="100">
                        <div class="gallery-image">
                            <img src="{{ asset('assets/img/gallery/gallery1.png') }}" alt="Happy Dog Playing">
                            <div class="gallery-overlay">
                                <div class="gallery-content">
                                    <h4>Playful Moments</h4>
                                    <p>Our furry friends enjoying their playtime</p>
                                    <div class="gallery-actions">
                                        <button class="gallery-btn" onclick="openLightbox('{{ asset('assets/img/gallery/gallery1.png') }}', 'Happy Dog Playing')">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                        <button class="gallery-btn" onclick="shareImage('{{ asset('assets/img/gallery/gallery1.png') }}')">
                                            <i class="fas fa-share"></i>
                                        </button>
                                </div>
                            </div>
                                        </div>
                                    </div>
                                        </div>

                    <!-- Gallery Item 2 - Medium -->
                    <div class="gallery-item medium" data-aos="fade-up" data-aos-delay="200">
                        <div class="gallery-image">
                            <img src="{{ asset('assets/img/gallery/gallery2.png') }}" alt="Cat Relaxing">
                            <div class="gallery-overlay">
                                <div class="gallery-content">
                                    <h4>Peaceful Rest</h4>
                                    <p>Comfortable and safe environment</p>
                                    <div class="gallery-actions">
                                        <button class="gallery-btn" onclick="openLightbox('{{ asset('assets/img/gallery/gallery2.png') }}', 'Cat Relaxing')">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                        <button class="gallery-btn" onclick="shareImage('{{ asset('assets/img/gallery/gallery2.png') }}')">
                                            <i class="fas fa-share"></i>
                                        </button>
                                    </div>
                                        </div>
                                    </div>
                                        </div>
                                    </div>

                    <!-- Gallery Item 3 - Small -->
                    <div class="gallery-item small" data-aos="fade-up" data-aos-delay="300">
                        <div class="gallery-image">
                            <img src="{{ asset('assets/img/gallery/gallery3.png') }}" alt="Puppy Learning">
                            <div class="gallery-overlay">
                                <div class="gallery-content">
                                    <h4>Learning & Growing</h4>
                                    <p>Young pets developing new skills</p>
                                    <div class="gallery-actions">
                                        <button class="gallery-btn" onclick="openLightbox('{{ asset('assets/img/gallery/gallery3.png') }}', 'Puppy Learning')">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                        <button class="gallery-btn" onclick="shareImage('{{ asset('assets/img/gallery/gallery3.png') }}')">
                                            <i class="fas fa-share"></i>
                                        </button>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                                </div>

                    <!-- Gallery Item 4 - Medium -->
                    <div class="gallery-item medium" data-aos="fade-up" data-aos-delay="400">
                        <div class="gallery-image">
                            <img src="{{ asset('assets/img/gallery/gallery4.png') }}" alt="Vet Care">
                            <div class="gallery-overlay">
                                <div class="gallery-content">
                                    <h4>Professional Care</h4>
                                    <p>Expert veterinary attention</p>
                                    <div class="gallery-actions">
                                        <button class="gallery-btn" onclick="openLightbox('{{ asset('assets/img/gallery/gallery4.png') }}', 'Vet Care')">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                        <button class="gallery-btn" onclick="shareImage('{{ asset('assets/img/gallery/gallery4.png') }}')">
                                            <i class="fas fa-share"></i>
                                        </button>
                        </div>
                    </div>
                </div>
            </div>
            </div>

                    <!-- Gallery Item 5 - Small -->
                    <div class="gallery-item small" data-aos="fade-up" data-aos-delay="500">
                        <div class="gallery-image">
                            <img src="{{ asset('assets/img/gallery/gallery1.png') }}" alt="Happy Family">
                            <div class="gallery-overlay">
                                <div class="gallery-content">
                                    <h4>Happy Families</h4>
                                    <p>Pets with their loving owners</p>
                                    <div class="gallery-actions">
                                        <button class="gallery-btn" onclick="openLightbox('{{ asset('assets/img/gallery/gallery1.png') }}', 'Happy Family')">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                        <button class="gallery-btn" onclick="shareImage('{{ asset('assets/img/gallery/gallery1.png') }}')">
                                            <i class="fas fa-share"></i>
                                        </button>
        </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gallery Item 6 - Large -->
                    <div class="gallery-item large" data-aos="fade-up" data-aos-delay="600">
                        <div class="gallery-image">
                            <img src="{{ asset('assets/img/gallery/gallery2.png') }}" alt="Adoption Success">
                            <div class="gallery-overlay">
                                <div class="gallery-content">
                                    <h4>Adoption Success</h4>
                                    <p>Finding forever homes for our pets</p>
                                    <div class="gallery-actions">
                                        <button class="gallery-btn" onclick="openLightbox('{{ asset('assets/img/gallery/gallery2.png') }}', 'Adoption Success')">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                        <button class="gallery-btn" onclick="shareImage('{{ asset('assets/img/gallery/gallery2.png') }}')">
                                            <i class="fas fa-share"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gallery CTA -->
                <div class="gallery-cta text-center">
                    <div class="cta-content">
                        <h3>Want to See More?</h3>
                        <p>Visit our adoption center to meet these amazing pets in person</p>
                        <div class="cta-buttons">
                            <a href="{{ url('/adoptepets') }}" class="btn-primary">
                                <i class="fas fa-heart"></i>
                                <span>View All Pets</span>
                            </a>
                            <a href="{{ url('/contact') }}" class="btn-outline">
                                <i class="fas fa-camera"></i>
                                <span>Schedule Visit</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modern Gallery Section End -->
        <!--? Modern Contact Section Start -->
        <div class="modern-contact-section">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Contact Content -->
                    <div class="col-lg-6">
                        <div class="contact-content">
                            <!-- Section Badge -->
                            <div class="section-badge">
                                <i class="fas fa-phone"></i>
                                <span>Get In Touch</span>
                        </div>
                            
                            <!-- Section Title -->
                            <h2 class="section-title">
                                Ready to Give Your Pet 
                                <span class="title-highlight">The Best Care?</span>
                            </h2>
                            
                            <!-- Section Description -->
                            <p class="section-description">
                                Contact our expert team for professional pet care services, 
                                adoption inquiries, or emergency assistance. We're here to help 
                                your beloved companions live their happiest, healthiest lives.
                            </p>
                            
                            <!-- Contact Info -->
                            <div class="contact-info">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-phone"></i>
                    </div>
                                    <div class="contact-details">
                                        <h4>Emergency Hotline</h4>
                                        <p>+1 (555) 123-4567</p>
                                        <span>24/7 Available</span>
                </div>
                            </div>
                                
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-envelope"></i>
                            </div>
                                    <div class="contact-details">
                                        <h4>Email Us</h4>
                                        <p>info@petcare.com</p>
                                        <span>Quick Response</span>
                        </div>
                    </div>
                                
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-map-marker-alt"></i>
                            </div>
                                    <div class="contact-details">
                                        <h4>Visit Us</h4>
                                        <p>123 Pet Care Street</p>
                                        <span>Open 8AM - 8PM</span>
                            </div>
                        </div>
                    </div>
                            </div>
                            </div>
                    
                    <!-- Contact Form -->
                    <div class="col-lg-6">
                        <div class="contact-form-wrapper">
                            <div class="form-header">
                                <h3>Send Us a Message</h3>
                                <p>Fill out the form below and we'll get back to you within 24 hours</p>
                        </div>
                            
                            <form id="contact-form" class="modern-contact-form" action="#" method="POST">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="name">Full Name *</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-user"></i>
                                            <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                    </div>
                </div>
                                    
                                    <div class="form-group">
                                        <label for="email">Email Address *</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-envelope"></i>
                                            <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
        </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-phone"></i>
                                            <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="service">Service Needed</label>
                                        <div class="input-wrapper">
                                            <i class="fas fa-paw"></i>
                                            <select id="service" name="service">
                                                <option value="">Select a service</option>
                                                <option value="veterinary">Veterinary Care</option>
                                                <option value="grooming">Pet Grooming</option>
                                                <option value="boarding">Pet Boarding</option>
                                                <option value="training">Pet Training</option>
                                                <option value="adoption">Pet Adoption</option>
                                                <option value="emergency">Emergency Care</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="pet-type">Pet Type</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-heart"></i>
                                        <select id="pet-type" name="pet_type">
                                            <option value="">Select pet type</option>
                                            <option value="dog">Dog</option>
                                            <option value="cat">Cat</option>
                                            <option value="bird">Bird</option>
                                            <option value="rabbit">Rabbit</option>
                                            <option value="fish">Fish</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="message">Message *</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-comment"></i>
                                        <textarea id="message" name="message" placeholder="Tell us about your pet's needs or any questions you have..." required></textarea>
                                    </div>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" class="btn-submit">
                                        <i class="fas fa-paper-plane"></i>
                                        <span>Send Message</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modern Contact Section End -->
        <!--? Modern Team Section Start -->
        <div class="modern-team-section">
            <div class="container">
                <!-- Section Header -->
                <div class="team-header text-center">
                    <div class="section-badge">
                        <i class="fas fa-users"></i>
                        <span>Our Expert Team</span>
                                        </div>
                    <h2 class="section-title">
                        Meet Our 
                        <span class="title-highlight">Professional Team</span>
                    </h2>
                    <p class="section-description">
                        Our dedicated team of veterinary professionals, pet care specialists, 
                        and support staff work together to provide the best possible care for your beloved pets.
                    </p>
                                    </div>

                <!-- Team Grid -->
                <div class="team-grid">
                    <!-- Team Member 1 -->
                    <div class="team-member" data-aos="fade-up" data-aos-delay="100">
                        <div class="member-card">
                            <div class="member-image">
                                <img src="{{ asset('assets/img/gallery/team1.png') }}" alt="Dr. Sarah Johnson">
                                <div class="member-overlay">
                                    <div class="member-social">
                                        <a href="#" class="social-link">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="member-info">
                                <h3 class="member-name">Dr. Sarah Johnson</h3>
                                <p class="member-role">Chief Veterinarian</p>
                                <p class="member-specialty">Surgery & Emergency Care</p>
                                <div class="member-experience">
                                    <i class="fas fa-award"></i>
                                    <span>15+ Years Experience</span>
                                        </div>
                                <div class="member-education">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>DVM, Cornell University</span>
                                    </div>
                                    </div>
                                </div>
                            </div>

                    <!-- Team Member 2 -->
                    <div class="team-member" data-aos="fade-up" data-aos-delay="200">
                        <div class="member-card">
                            <div class="member-image">
                                <img src="{{ asset('assets/img/gallery/team2.png') }}" alt="Dr. Michael Chen">
                                <div class="member-overlay">
                                    <div class="member-social">
                                        <a href="#" class="social-link">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                        </div>
                                    </div>
                                    </div>
                            <div class="member-info">
                                <h3 class="member-name">Dr. Michael Chen</h3>
                                <p class="member-role">Senior Veterinarian</p>
                                <p class="member-specialty">Internal Medicine & Diagnostics</p>
                                <div class="member-experience">
                                    <i class="fas fa-award"></i>
                                    <span>12+ Years Experience</span>
                                </div>
                                <div class="member-education">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>DVM, UC Davis</span>
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- Team Member 3 -->
                    <div class="team-member" data-aos="fade-up" data-aos-delay="300">
                        <div class="member-card">
                            <div class="member-image">
                                <img src="{{ asset('assets/img/gallery/team3.png') }}" alt="Dr. Emily Rodriguez">
                                <div class="member-overlay">
                                    <div class="member-social">
                                        <a href="#" class="social-link">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-instagram"></i>
                                        </a>
            </div>
        </div>
                            </div>
                            <div class="member-info">
                                <h3 class="member-name">Dr. Emily Rodriguez</h3>
                                <p class="member-role">Veterinarian</p>
                                <p class="member-specialty">Pet Wellness & Preventive Care</p>
                                <div class="member-experience">
                                    <i class="fas fa-award"></i>
                                    <span>8+ Years Experience</span>
                                </div>
                                <div class="member-education">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>DVM, Texas A&M</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Team Member 4 -->
                    <div class="team-member" data-aos="fade-up" data-aos-delay="400">
                        <div class="member-card">
                            <div class="member-image">
                                <img src="{{ asset('assets/img/gallery/team1.png') }}" alt="Lisa Thompson">
                                <div class="member-overlay">
                                    <div class="member-social">
                                        <a href="#" class="social-link">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="member-info">
                                <h3 class="member-name">Lisa Thompson</h3>
                                <p class="member-role">Pet Care Specialist</p>
                                <p class="member-specialty">Grooming & Pet Training</p>
                                <div class="member-experience">
                                    <i class="fas fa-award"></i>
                                    <span>10+ Years Experience</span>
                                </div>
                                <div class="member-education">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>Certified Pet Trainer</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Team Member 5 -->
                    <div class="team-member" data-aos="fade-up" data-aos-delay="500">
                        <div class="member-card">
                            <div class="member-image">
                                <img src="{{ asset('assets/img/gallery/team2.png') }}" alt="James Wilson">
                                <div class="member-overlay">
                                    <div class="member-social">
                                        <a href="#" class="social-link">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="member-info">
                                <h3 class="member-name">James Wilson</h3>
                                <p class="member-role">Adoption Coordinator</p>
                                <p class="member-specialty">Pet Adoption & Rescue</p>
                                <div class="member-experience">
                                    <i class="fas fa-award"></i>
                                    <span>6+ Years Experience</span>
                                </div>
                                <div class="member-education">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>Animal Behavior Specialist</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Team Member 6 -->
                    <div class="team-member" data-aos="fade-up" data-aos-delay="600">
                        <div class="member-card">
                            <div class="member-image">
                                <img src="{{ asset('assets/img/gallery/team3.png') }}" alt="Dr. David Park">
                                <div class="member-overlay">
                                    <div class="member-social">
                                        <a href="#" class="social-link">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#" class="social-link">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="member-info">
                                <h3 class="member-name">Dr. David Park</h3>
                                <p class="member-role">Emergency Veterinarian</p>
                                <p class="member-specialty">Critical Care & Trauma</p>
                                <div class="member-experience">
                                    <i class="fas fa-award"></i>
                                    <span>11+ Years Experience</span>
                                </div>
                                <div class="member-education">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>DVM, University of Pennsylvania</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Team CTA -->
                <div class="team-cta text-center">
                    <div class="cta-content">
                        <h3>Want to Join Our Team?</h3>
                        <p>We're always looking for passionate professionals to join our growing team</p>
                        <div class="cta-buttons">
                            <a href="{{ url('/contact') }}" class="btn-primary">
                                <i class="fas fa-briefcase"></i>
                                <span>View Openings</span>
                            </a>
                            <a href="{{ url('/contact') }}" class="btn-outline">
                                <i class="fas fa-envelope"></i>
                                <span>Send Resume</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modern Team Section End -->
        <!--? Modern Testimonial Section Start -->
        <div class="modern-testimonial-section">
            <div class="container">
                <!-- Section Header -->
                <div class="testimonial-header text-center">
                    <div class="section-badge">
                        <i class="fas fa-quote-left"></i>
                        <span>Happy Pet Parents</span>
                    </div>
                    <h2 class="section-title">
                        What Our Clients 
                        <span class="title-highlight">Say About Us</span>
                    </h2>
                    <p class="section-description">
                        Don't just take our word for it. Here's what our satisfied pet parents 
                        have to say about their experience with PetCare.
                    </p>
                </div>

                <!-- Testimonial Slider -->
                <div class="testimonial-slider">
                    <div class="testimonial-track">
                        <!-- Testimonial 1 -->
                        <div class="testimonial-slide active">
                            <div class="testimonial-card">
                                <div class="testimonial-content">
                                    <div class="quote-icon">
                                        <i class="fas fa-quote-left"></i>
                                    </div>
                                    <p class="testimonial-text">
                                        "PetCare has been absolutely amazing for our family. When our golden retriever 
                                        Max needed emergency surgery, Dr. Sarah and her team were there 24/7. The care 
                                        was exceptional, and Max is now healthier than ever!"
                                    </p>
                                    <div class="testimonial-rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <div class="testimonial-author">
                                    <div class="author-image">
                                        <img src="{{ asset('assets/img/gallery/team1.png') }}" alt="Jennifer Martinez">
                                    </div>
                                    <div class="author-info">
                                        <h4>Jennifer Martinez</h4>
                                        <p>Pet Parent of Max (Golden Retriever)</p>
                                        <span>Verified Customer</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 2 -->
                        <div class="testimonial-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-content">
                                    <div class="quote-icon">
                                        <i class="fas fa-quote-left"></i>
                                    </div>
                                    <p class="testimonial-text">
                                        "The adoption process was smooth and professional. James helped us find the 
                                        perfect match for our family. Our new cat Luna has been a wonderful addition, 
                                        and the follow-up care has been outstanding."
                                    </p>
                                    <div class="testimonial-rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <div class="testimonial-author">
                                    <div class="author-image">
                                        <img src="{{ asset('assets/img/gallery/team2.png') }}" alt="Robert Chen">
                                    </div>
                                    <div class="author-info">
                                        <h4>Robert Chen</h4>
                                        <p>Pet Parent of Luna (Rescue Cat)</p>
                                        <span>Verified Customer</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 3 -->
                        <div class="testimonial-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-content">
                                    <div class="quote-icon">
                                        <i class="fas fa-quote-left"></i>
                                    </div>
                                    <p class="testimonial-text">
                                        "Dr. Michael's expertise in internal medicine saved our dog's life. The 
                                        diagnostic process was thorough, and the treatment plan was clear. The entire 
                                        team showed genuine care and compassion throughout our journey."
                                    </p>
                                    <div class="testimonial-rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <div class="testimonial-author">
                                    <div class="author-image">
                                        <img src="{{ asset('assets/img/gallery/team3.png') }}" alt="Sarah Thompson">
                                    </div>
                                    <div class="author-info">
                                        <h4>Sarah Thompson</h4>
                                        <p>Pet Parent of Buddy (Mixed Breed)</p>
                                        <span>Verified Customer</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 4 -->
                        <div class="testimonial-slide">
                            <div class="testimonial-card">
                                <div class="testimonial-content">
                                    <div class="quote-icon">
                                        <i class="fas fa-quote-left"></i>
                                    </div>
                                    <p class="testimonial-text">
                                        "The grooming services are top-notch! Lisa transformed our scruffy terrier 
                                        into a beautiful, well-behaved dog. The training sessions have made such a 
                                        difference in our daily routine. Highly recommended!"
                                    </p>
                                    <div class="testimonial-rating">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <div class="testimonial-author">
                                    <div class="author-image">
                                        <img src="{{ asset('assets/img/gallery/team1.png') }}" alt="Michael Davis">
                                    </div>
                                    <div class="author-info">
                                        <h4>Michael Davis</h4>
                                        <p>Pet Parent of Charlie (Terrier)</p>
                                        <span>Verified Customer</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial Navigation -->
                    <div class="testimonial-navigation">
                        <button class="testimonial-nav prev" id="prevTestimonial">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <div class="testimonial-dots">
                            <button class="testimonial-dot active" data-slide="0"></button>
                            <button class="testimonial-dot" data-slide="1"></button>
                            <button class="testimonial-dot" data-slide="2"></button>
                            <button class="testimonial-dot" data-slide="3"></button>
                        </div>
                        <button class="testimonial-nav next" id="nextTestimonial">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Trust Indicators -->
                <div class="trust-indicators">
                    <div class="trust-item">
                        <div class="trust-number">500+</div>
                        <div class="trust-label">Happy Customers</div>
                    </div>
                    <div class="trust-item">
                        <div class="trust-number">4.9★</div>
                        <div class="trust-label">Average Rating</div>
                    </div>
                    <div class="trust-item">
                        <div class="trust-number">1000+</div>
                        <div class="trust-label">Pets Cared For</div>
                    </div>
                    <div class="trust-item">
                        <div class="trust-number">24/7</div>
                        <div class="trust-label">Emergency Support</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modern Testimonial Section End -->
        <!--? Blog start -->
        <div class="home_blog-area section-padding30">
            <div class="container">
                <div class="row justify-content-sm-center">
                    <div class="cl-xl-7 col-lg-8 col-md-10">
                        <!-- Section Tittle -->
                        <div class="section-tittle text-center mb-70">
                            <span>Oure recent news</span>
                            <h2>Our Recent Blog</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="single-blogs mb-30">
                            <div class="blog-img">
                                <img src="assets/img/gallery/blog1.png" alt="">
                            </div>
                            <div class="blogs-cap">
                                <div class="date-info">
                                    <span>Pet food</span>
                                    <p>Nov 30, 2020</p>
                                </div>
                                <h4>Amazing Places To Visit In Summer</h4>
                                <a href="blog_details.html" class="read-more1">Read more</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="single-blogs mb-30">
                            <div class="blog-img">
                                <img src="assets/img/gallery/blog2.png" alt="">
                            </div>
                            <div class="blogs-cap">
                                <div class="date-info">
                                    <span>Pet food</span>
                                    <p>Nov 30, 2020</p>
                                </div>
                                <h4>Developing Creativithout Losing Visual</h4>
                                <a href="blog_details.html" class="read-more1">Read more</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="single-blogs mb-30">
                            <div class="blog-img">
                                <img src="assets/img/gallery/blog3.png" alt="">
                            </div>
                            <div class="blogs-cap">
                                <div class="date-info">
                                    <span>Pet food</span>
                                    <p>Nov 30, 2020</p>
                                </div>
                                <h4>Winter Photography Tips from Glenn</h4>
                                <a href="blog_details.html" class="read-more1">Read more</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Blog End -->
        <!--? contact-animal-owner Start -->
        <div class="contact-animal-owner section-bg" data-background="assets/img/gallery/section_bg04.png">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="contact_text text-center">
                            <div class="section_title text-center">
                                <h3>Any time you can call us!</h3>
                                <p>Because we know that even the best technology is only as good as the people behind it.
                                    24/7 tech support.</p>
                            </div>
                            <div class="contact_btn d-flex align-items-center justify-content-center">
                                <a href="contact.html" class="btn white-btn">Contact Us</a>
                                <p>Or<a href="#"> +880 4664 216</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- contact-animal-owner End -->
    </main>
@endsection
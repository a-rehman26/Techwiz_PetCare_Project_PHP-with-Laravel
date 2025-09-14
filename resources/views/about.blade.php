@extends('Layouts.app')

@section('title', 'About Us - PetCare')

@section('main')
    <main> 
        <!--? Modern About Hero Section Start -->
        <div class="modern-about-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-heart"></i>
                                <span>About PetCare</span>
                            </div>
                            <h1 class="hero-title">
                                Your Trusted Partner in 
                                <span class="title-highlight">Pet Care Excellence</span>
                            </h1>
                            <p class="hero-description">
                                For over 15 years, PetCare has been dedicated to providing exceptional veterinary services, 
                                compassionate care, and innovative solutions to ensure the health and happiness of your beloved pets.
                            </p>
                            <div class="hero-stats">
                                <div class="stat-item">
                                    <div class="stat-number">15+</div>
                                    <div class="stat-label">Years of Excellence</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">1000+</div>
                                    <div class="stat-label">Happy Pets</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">500+</div>
                                    <div class="stat-label">Families Served</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery1.png') }}" alt="About PetCare">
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
        <!-- Modern About Hero Section End -->

        <!--? Mission & Vision Section Start -->
        <div class="mission-vision-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mission-card">
                            <div class="card-icon">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <div class="card-content">
                                <h3>Our Mission</h3>
                                <p>
                                    To provide comprehensive, compassionate, and cutting-edge veterinary care that enhances 
                                    the quality of life for pets and strengthens the bond between animals and their families. 
                                    We are committed to treating every pet as if they were our own, with the highest standards 
                                    of medical excellence and genuine care.
                                </p>
                                <ul class="mission-features">
                                    <li><i class="fas fa-check"></i> Compassionate Care for Every Pet</li>
                                    <li><i class="fas fa-check"></i> Advanced Medical Technology</li>
                                    <li><i class="fas fa-check"></i> Personalized Treatment Plans</li>
                                    <li><i class="fas fa-check"></i> 24/7 Emergency Support</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="vision-card">
                            <div class="card-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="card-content">
                                <h3>Our Vision</h3>
                                <p>
                                    To be the leading veterinary care provider in our community, recognized for our 
                                    innovative approach to pet health, exceptional service quality, and unwavering commitment 
                                    to animal welfare. We envision a future where every pet receives the care they deserve, 
                                    and every pet owner feels confident and supported.
                                </p>
                                <ul class="vision-features">
                                    <li><i class="fas fa-check"></i> Community Leadership in Pet Care</li>
                                    <li><i class="fas fa-check"></i> Innovation in Veterinary Medicine</li>
                                    <li><i class="fas fa-check"></i> Excellence in Customer Service</li>
                                    <li><i class="fas fa-check"></i> Advocacy for Animal Welfare</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Mission & Vision Section End -->

        <!--? Our Story Section Start -->
        <div class="our-story-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="story-content">
                            <div class="section-badge">
                                <i class="fas fa-book-open"></i>
                                <span>Our Story</span>
                            </div>
                            <h2 class="section-title">
                                A Journey of 
                                <span class="title-highlight">Dedication & Love</span>
                            </h2>
                            <p class="section-description">
                                Founded in 2008 by Dr. Sarah Johnson, PetCare began as a small veterinary clinic with a 
                                simple mission: to provide exceptional care for pets in our community. What started as a 
                                dream has grown into a comprehensive pet care facility that serves thousands of families 
                                and their beloved companions.
                            </p>
                            
                            <div class="story-timeline">
                                <div class="timeline-item">
                                    <div class="timeline-year">2008</div>
                                    <div class="timeline-content">
                                        <h4>Foundation</h4>
                                        <p>PetCare was established with a vision to provide exceptional veterinary care</p>
                                    </div>
                                </div>
                                
                                <div class="timeline-item">
                                    <div class="timeline-year">2012</div>
                                    <div class="timeline-content">
                                        <h4>Expansion</h4>
                                        <p>Added emergency services and expanded our team of veterinary professionals</p>
                                    </div>
                                </div>
                                
                                <div class="timeline-item">
                                    <div class="timeline-year">2018</div>
                                    <div class="timeline-content">
                                        <h4>Innovation</h4>
                                        <p>Introduced advanced diagnostic equipment and specialized treatment programs</p>
                                    </div>
                                </div>
                                
                                <div class="timeline-item">
                                    <div class="timeline-year">2023</div>
                                    <div class="timeline-content">
                                        <h4>Today</h4>
                                        <p>Leading the community in comprehensive pet care with 15+ years of excellence</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="story-visual">
                            <div class="main-image">
                                <img src="{{ asset('assets/img/gallery/gallery2.png') }}" alt="Our Story">
                            </div>
                            <div class="floating-stats">
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-number">15+</div>
                                        <div class="stat-label">Years Experience</div>
                                    </div>
                                </div>
                                
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-number">20+</div>
                                        <div class="stat-label">Team Members</div>
                                    </div>
                                </div>
                                
                                <div class="stat-card">
                                    <div class="stat-icon">
                                        <i class="fas fa-award"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-number">50+</div>
                                        <div class="stat-label">Awards Won</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Our Story Section End -->

        <!--? Values Section Start -->
        <div class="values-section">
            <div class="container">
                <!-- Section Header -->
                <div class="values-header text-center">
                    <div class="section-badge">
                        <i class="fas fa-gem"></i>
                        <span>Our Values</span>
                    </div>
                    <h2 class="section-title">
                        What Drives Us 
                        <span class="title-highlight">Every Day</span>
                    </h2>
                    <p class="section-description">
                        Our core values guide every decision we make and every interaction we have. 
                        They are the foundation of our commitment to excellence in pet care.
                    </p>
                </div>

                <!-- Values Grid -->
                <div class="values-grid">
                    <div class="value-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="value-content">
                            <h3>Compassion</h3>
                            <p>We treat every pet with the same love and care we would give our own, understanding that each animal is a cherished family member.</p>
                        </div>
                    </div>

                    <div class="value-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="value-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="value-content">
                            <h3>Excellence</h3>
                            <p>We maintain the highest standards of veterinary medicine through continuous education, advanced technology, and best practices.</p>
                        </div>
                    </div>

                    <div class="value-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="value-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="value-content">
                            <h3>Integrity</h3>
                            <p>We build trust through honest communication, transparent pricing, and ethical practices in all our interactions.</p>
                        </div>
                    </div>

                    <div class="value-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="value-content">
                            <h3>Innovation</h3>
                            <p>We embrace new technologies and treatment methods to provide the most advanced care available for your pets.</p>
                        </div>
                    </div>

                    <div class="value-card" data-aos="fade-up" data-aos-delay="500">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="value-content">
                            <h3>Community</h3>
                            <p>We are proud to be part of our local community and actively support animal welfare initiatives and pet adoption programs.</p>
                        </div>
                    </div>

                    <div class="value-card" data-aos="fade-up" data-aos-delay="600">
                        <div class="value-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="value-content">
                            <h3>Safety</h3>
                            <p>We prioritize the safety and well-being of every pet in our care, maintaining the highest standards of facility hygiene and security.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Values Section End -->

        <!--? Team Preview Section Start -->
        <div class="team-preview-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="team-preview-content">
                            <div class="section-badge">
                                <i class="fas fa-user-md"></i>
                                <span>Meet Our Team</span>
                            </div>
                            <h2 class="section-title">
                                Expert Professionals 
                                <span class="title-highlight">Dedicated to Your Pet</span>
                            </h2>
                            <p class="section-description">
                                Our team of licensed veterinarians, certified technicians, and compassionate support staff 
                                work together to provide the highest quality care for your pets. Each team member brings 
                                years of experience and a genuine passion for animal welfare.
                            </p>
                            
                            <div class="team-highlights">
                                <div class="highlight-item">
                                    <div class="highlight-icon">
                                        <i class="fas fa-certificate"></i>
                                    </div>
                                    <div class="highlight-content">
                                        <h4>Licensed Veterinarians</h4>
                                        <p>All our veterinarians are fully licensed and continuously trained in the latest medical advances</p>
                                    </div>
                                </div>
                                
                                <div class="highlight-item">
                                    <div class="highlight-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="highlight-content">
                                        <h4>24/7 Availability</h4>
                                        <p>Our emergency team is always ready to provide critical care when your pet needs it most</p>
                                    </div>
                                </div>
                                
                                <div class="highlight-item">
                                    <div class="highlight-icon">
                                        <i class="fas fa-heart"></i>
                                    </div>
                                    <div class="highlight-content">
                                        <h4>Compassionate Care</h4>
                                        <p>Every team member is selected for their genuine love of animals and commitment to pet welfare</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="team-actions">
                                <a href="{{ url('/services') }}" class="btn-primary">
                                    <i class="fas fa-users"></i>
                                    <span>Meet Our Team</span>
                                </a>
                                <a href="{{ url('/contact') }}" class="btn-outline">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Schedule Visit</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="team-preview-visual">
                            <div class="team-grid-preview">
                                <div class="team-member-preview">
                                    <img src="{{ asset('assets/img/gallery/team1.png') }}" alt="Dr. Sarah Johnson">
                                    <div class="member-info">
                                        <h4>Dr. Sarah Johnson</h4>
                                        <p>Chief Veterinarian</p>
                                    </div>
                                </div>
                                
                                <div class="team-member-preview">
                                    <img src="{{ asset('assets/img/gallery/team2.png') }}" alt="Dr. Michael Chen">
                                    <div class="member-info">
                                        <h4>Dr. Michael Chen</h4>
                                        <p>Senior Veterinarian</p>
                                    </div>
                                </div>
                                
                                <div class="team-member-preview">
                                    <img src="{{ asset('assets/img/gallery/team3.png') }}" alt="Dr. Emily Rodriguez">
                                    <div class="member-info">
                                        <h4>Dr. Emily Rodriguez</h4>
                                        <p>Veterinarian</p>
                                    </div>
                                </div>
                                
                                <div class="team-member-preview">
                                    <img src="{{ asset('assets/img/gallery/team1.png') }}" alt="Lisa Thompson">
                                    <div class="member-info">
                                        <h4>Lisa Thompson</h4>
                                        <p>Pet Care Specialist</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Team Preview Section End -->

        <!--? About CTA Section Start -->
        <div class="about-cta-section">
            <div class="container">
                <div class="cta-content text-center">
                    <h3>Ready to Experience the PetCare Difference?</h3>
                    <p>Join thousands of satisfied pet owners who trust us with their beloved companions' health and happiness</p>
                    <div class="cta-buttons">
                        <a href="{{ url('/contact') }}" class="btn-primary">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Schedule Appointment</span>
                        </a>
                        <a href="{{ url('/services') }}" class="btn-outline">
                            <i class="fas fa-paw"></i>
                            <span>Our Services</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About CTA Section End -->
    </main>
@endsection
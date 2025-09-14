<!-- Preloader Start -->
<!-- <div id="preloader-active">
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-inner position-relative">
            <div class="preloader-circle"></div>
            <div class="preloader-img pere-text">
                <img src="assets/img/logo/logo.png" alt="">
            </div>
        </div>
    </div>
</div> -->
<!-- Preloader Start -->

<!-- Modern PetCare Navbar - 3 Layer Layout -->
<header class="modern-navbar">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <!-- Layer 1: Brand Logo (Top) -->
            <div class="navbar-top">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <div class="brand-container">
                        <div class="brand-icon">
                            <i class="fas fa-paw"></i>
                        </div>
                        <div class="brand-text">
                            <span class="brand-name">PetCare</span>
                            <span class="brand-tagline">Your Pet's Best Friend</span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Layer 2: Navigation Links (Middle) -->
            <div class="navbar-middle">
                <!-- Mobile Toggle Button -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navigation Menu -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}">
                                <i class="fas fa-home"></i>
                                <span>Home</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/mypets') }}">
                                <i class="fas fa-heart"></i>
                                <span>My Pets</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/products') }}">
                                <i class="fas fa-shopping-bag"></i>
                                <span>Products</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/adoptepets') }}">
                                <i class="fas fa-hands-helping"></i>
                                <span>Adoption</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/services') }}">
                                <i class="fas fa-stethoscope"></i>
                                <span>Services</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/appointment') }}">
                                <i class="fas fa-calendar-check"></i>
                                <span>Appointments</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/about') }}">
                                <i class="fas fa-info-circle"></i>
                                <span>About</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/contact') }}">
                                <i class="fas fa-envelope"></i>
                                <span>Contact</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Layer 3: Emergency & Auth (Bottom) -->
            <div class="navbar-bottom">
                <div class="navbar-actions">
                    <!-- Emergency Vet Call Button -->
                    <a href="{{ url('/appointment') }}" class="btn-emergency">
                        <i class="fas fa-phone"></i>
                        <span>Emergency Vet</span>
                    </a>

                    <!-- Shopping Cart -->
                    <div class="cart-container">
                        <a href="{{ url('/shoppingcart') }}" class="cart-link">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count">0</span>
                        </a>
                    </div>

                    @if(session("ownername") || session("veterinatorname") || session("sheltername") || session("adminname"))
                        <!-- Professional User Profile Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-user dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar">
                                    @if(session("adminrole"))
                                        <i class="fas fa-crown"></i>
                                    @elseif(session("veterinatorrole"))
                                        <i class="fas fa-stethoscope"></i>
                                    @elseif(session("shelterrole"))
                                        <i class="fas fa-home"></i>
                                    @else
                                        <i class="fas fa-user-circle"></i>
                                    @endif
                                </div>
                                <div class="user-info">
                                    <div class="user-name">
                                        {{ session("ownername") ?? session("veterinatorname") ?? session("sheltername") ?? session("adminname") }}
                                    </div>
                                    <div class="user-role">
                                        @if(session("adminrole"))
                                            <span class="role-badge admin">Admin</span>
                                        @elseif(session("veterinatorrole"))
                                            <span class="role-badge vet">Vet</span>
                                        @elseif(session("shelterrole"))
                                            <span class="role-badge shelter">Shelter</span>
                                        @else
                                            <span class="role-badge owner">Owner</span>
                                        @endif
                                    </div>
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                <li class="dropdown-header">
                                    <div class="profile-header">
                                        <div class="profile-avatar">
                                            @if(session("adminrole"))
                                                <i class="fas fa-crown"></i>
                                            @elseif(session("veterinatorrole"))
                                                <i class="fas fa-stethoscope"></i>
                                            @elseif(session("shelterrole"))
                                                <i class="fas fa-home"></i>
                                            @else
                                                <i class="fas fa-user-circle"></i>
                                            @endif
                                        </div>
                                        <div class="profile-info">
                                            <div class="profile-name">{{ session("ownername") ?? session("veterinatorname") ?? session("sheltername") ?? session("adminname") }}</div>
                                            <div class="profile-email">
                                                @if(session("adminrole"))
                                                    System Administrator
                                                @elseif(session("veterinatorrole"))
                                                    Veterinarian
                                                @elseif(session("shelterrole"))
                                                    Shelter Manager
                                                @else
                                                    Pet Owner
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                
                                @if(session("adminrole"))
                                    <li><a class="dropdown-item" href="{{ url('/admin/') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/admin/users') }}"><i class="fas fa-users"></i> Manage Users</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/admin/contacts') }}"><i class="fas fa-envelope"></i> Contact Messages</a></li>
                                @elseif(session("veterinatorrole"))
                                    <li><a class="dropdown-item" href="{{ url('/veterinator/home') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/veterinator/appointments') }}"><i class="fas fa-calendar-check"></i> Appointments</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/veterinator/accessible-pets') }}"><i class="fas fa-paw"></i> Pet Records</a></li>
                                @elseif(session("shelterrole"))
                                    <li><a class="dropdown-item" href="{{ url('/shelter/home') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/shelter/registerpets') }}"><i class="fas fa-paw"></i> Manage Pets</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/shelter/adopter') }}"><i class="fas fa-heart"></i> Adoptions</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ url('/mypets') }}"><i class="fas fa-paw"></i> My Pets</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/appointment') }}"><i class="fas fa-calendar"></i> Appointments</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/shoppingcart') }}"><i class="fas fa-shopping-cart"></i> Shopping Cart</a></li>
                                @endif
                                
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ url('/profile') }}"><i class="fas fa-user-cog"></i> Profile Settings</a></li>
                                <li><a class="dropdown-item" href="{{ url('/logout') }}"><i class="fas fa-sign-out-alt"></i> Sign Out</a></li>
                            </ul>
                        </div>
                    @else
                        <!-- Guest Authentication Buttons -->
                        <a href="{{ url('/login') }}" class="btn-guest">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Login</span>
                        </a>
                        
                        <a href="{{ url('/signup') }}" class="btn-guest secondary">
                            <i class="fas fa-user-plus"></i>
                            <span>Sign Up</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- JavaScript for Navbar Interactions -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sticky navbar effect
    const navbar = document.querySelector('.modern-navbar');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Close mobile menu when clicking on a link
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navbarCollapse.classList.contains('show')) {
                navbarCollapse.classList.remove('show');
            }
        });
    });
});
</script>
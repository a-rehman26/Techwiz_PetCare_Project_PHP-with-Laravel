<footer class="modern-footer">
    <!-- Footer Start-->
    <div class="footer-main">
        <div class="container">
            <div class="row">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-widget">
                        <div class="footer-logo mb-3">
                            <a href="{{ url('/') }}">
                                <div class="logo-container">
                                    <i class="fas fa-paw brand-icon"></i>
                                    <span class="brand-text">PetCare</span>
                                </div>
                            </a>
                        </div>
                        <div class="footer-description mb-4">
                            <p>Your trusted partner in pet care. We provide comprehensive veterinary services, 
                            pet adoption, and premium pet products to ensure your beloved companions live 
                            their happiest, healthiest lives.</p>
                        </div>
                        <div class="footer-social">
                            <a href="#" class="social-link facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-link twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="social-link instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="social-link linkedin">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-link youtube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h4 class="widget-title">Quick Links</h4>
                        <ul class="footer-links">
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li><a href="{{ url('/about') }}">About Us</a></li>
                            <li><a href="{{ url('/services') }}">Services</a></li>
                            <li><a href="{{ url('/adoptepets') }}">Adopt Pets</a></li>
                            <li><a href="{{ url('/products') }}">Products</a></li>
                            <li><a href="{{ url('/contact') }}">Contact</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h4 class="widget-title">Our Services</h4>
                        <ul class="footer-links">
                            <li><a href="{{ url('/services') }}">Veterinary Care</a></li>
                            <li><a href="{{ url('/services') }}">Pet Grooming</a></li>
                            <li><a href="{{ url('/services') }}">Pet Boarding</a></li>
                            <li><a href="{{ url('/services') }}">Pet Training</a></li>
                            <li><a href="{{ url('/services') }}">Emergency Care</a></li>
                            <li><a href="{{ url('/adoptepets') }}">Pet Adoption</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h4 class="widget-title">Contact Info</h4>
                        <div class="contact-info">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-details">
                                    <p>123 Pet Care Street<br>Animal City, AC 12345</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="contact-details">
                                    <p>+1 (555) 123-4567<br>Emergency: +1 (555) 911-PETS</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-details">
                                    <p>info@petcare.com<br>emergency@petcare.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="footer-copyright">
                        <p>&copy; {{ date('Y') }} PetCare. All rights reserved. Made with <i class="fas fa-heart"></i> for pets everywhere.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="footer-links-bottom">
                        <a href="{{ url('/privacy') }}">Privacy Policy</a>
                        <a href="{{ url('/terms') }}">Terms of Service</a>
                        <a href="{{ url('/sitemap') }}">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <div id="back-top" style="display: none;">
        <a href="#" title="Back to Top">
            <i class="fas fa-chevron-up"></i>
        </a>
    </div>
</footer>
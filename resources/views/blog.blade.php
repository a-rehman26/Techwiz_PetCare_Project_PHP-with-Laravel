@extends('Layouts.app')

@section('title', 'Pet Care Blog - PetCare')

@section('main')
    <main>
        <!-- Modern Blog Hero Section -->
        <div class="modern-blog-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-blog"></i>
                                <span>Pet Care Blog</span>
                            </div>
                            <h1 class="hero-title">
                                Expert 
                                <span class="title-highlight">Pet Care Tips</span>
                            </h1>
                            <p class="hero-description">
                                Discover valuable insights, expert advice, and the latest trends in pet care. 
                                From health tips to training guides, our blog is your go-to resource for keeping your pets happy and healthy.
                            </p>
                            <div class="hero-stats">
                                <div class="stat-item">
                                    <div class="stat-number">50+</div>
                                    <div class="stat-label">Expert Articles</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">1000+</div>
                                    <div class="stat-label">Happy Readers</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">Weekly</div>
                                    <div class="stat-label">New Posts</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery4.png') }}" alt="Pet Care Blog">
                            </div>
                            <div class="floating-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-blog"></i>
                                </div>
                                <div class="floating-icon icon-2">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="floating-icon icon-3">
                                    <i class="fas fa-book"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog Section -->
        <div class="blog-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="blog-posts">
                            <!-- Blog Post 1 -->
                            <article class="blog-post-card" data-aos="fade-up">
                                <div class="post-image">
                                    <img src="{{ asset('assets/img/blog/single_blog_1.png') }}" alt="Pet Health Tips">
                                    <div class="post-date">
                                        <span class="date-day">15</span>
                                        <span class="date-month">Jan</span>
                                    </div>
                                </div>
                                <div class="post-content">
                                    <div class="post-meta">
                                        <span class="post-category">
                                            <i class="fas fa-paw"></i>
                                            Pet Health
                                        </span>
                                        <span class="post-comments">
                                            <i class="fas fa-comments"></i>
                                            12 Comments
                                        </span>
                                    </div>
                                    <h2 class="post-title">
                                        <a href="{{ url('/blog_details') }}">Essential Pet Health Tips for Happy Living</a>
                                    </h2>
                                    <p class="post-excerpt">
                                        Discover the fundamental health practices that every pet owner should know. 
                                        From nutrition to exercise, learn how to keep your furry friends healthy and vibrant.
                                    </p>
                                    <a href="{{ url('/blog_details') }}" class="read-more-btn">
                                        <span>Read More</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>

                            <!-- Blog Post 2 -->
                            <article class="blog-post-card" data-aos="fade-up" data-aos-delay="100">
                                <div class="post-image">
                                    <img src="{{ asset('assets/img/blog/single_blog_2.png') }}" alt="Pet Training Guide">
                                    <div class="post-date">
                                        <span class="date-day">12</span>
                                        <span class="date-month">Jan</span>
                                    </div>
                                </div>
                                <div class="post-content">
                                    <div class="post-meta">
                                        <span class="post-category">
                                            <i class="fas fa-graduation-cap"></i>
                                            Training
                                        </span>
                                        <span class="post-comments">
                                            <i class="fas fa-comments"></i>
                                            8 Comments
                                        </span>
                                    </div>
                                    <h2 class="post-title">
                                        <a href="{{ url('/blog_details') }}">Effective Pet Training Techniques for Beginners</a>
                                    </h2>
                                    <p class="post-excerpt">
                                        Master the art of pet training with our comprehensive guide. 
                                        Learn positive reinforcement techniques that build trust and create well-behaved companions.
                                    </p>
                                    <a href="{{ url('/blog_details') }}" class="read-more-btn">
                                        <span>Read More</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>

                            <!-- Blog Post 3 -->
                            <article class="blog-post-card" data-aos="fade-up" data-aos-delay="200">
                                <div class="post-image">
                                    <img src="{{ asset('assets/img/blog/single_blog_3.png') }}" alt="Pet Nutrition">
                                    <div class="post-date">
                                        <span class="date-day">10</span>
                                        <span class="date-month">Jan</span>
                                    </div>
                                </div>
                                <div class="post-content">
                                    <div class="post-meta">
                                        <span class="post-category">
                                            <i class="fas fa-utensils"></i>
                                            Nutrition
                                        </span>
                                        <span class="post-comments">
                                            <i class="fas fa-comments"></i>
                                            15 Comments
                                        </span>
                                    </div>
                                    <h2 class="post-title">
                                        <a href="{{ url('/blog_details') }}">Complete Guide to Pet Nutrition and Diet</a>
                                    </h2>
                                    <p class="post-excerpt">
                                        Understanding your pet's nutritional needs is crucial for their well-being. 
                                        Explore the best feeding practices and dietary requirements for different life stages.
                                    </p>
                                    <a href="{{ url('/blog_details') }}" class="read-more-btn">
                                        <span>Read More</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>

                            <!-- Blog Post 4 -->
                            <article class="blog-post-card" data-aos="fade-up" data-aos-delay="300">
                                <div class="post-image">
                                    <img src="{{ asset('assets/img/blog/single_blog_4.png') }}" alt="Pet Grooming">
                                    <div class="post-date">
                                        <span class="date-day">08</span>
                                        <span class="date-month">Jan</span>
                                    </div>
                                </div>
                                <div class="post-content">
                                    <div class="post-meta">
                                        <span class="post-category">
                                            <i class="fas fa-cut"></i>
                                            Grooming
                                        </span>
                                        <span class="post-comments">
                                            <i class="fas fa-comments"></i>
                                            6 Comments
                                        </span>
                                    </div>
                                    <h2 class="post-title">
                                        <a href="{{ url('/blog_details') }}">Professional Pet Grooming Tips at Home</a>
                                    </h2>
                                    <p class="post-excerpt">
                                        Learn professional grooming techniques you can practice at home. 
                                        Keep your pets looking and feeling their best with our expert grooming guide.
                                    </p>
                                    <a href="{{ url('/blog_details') }}" class="read-more-btn">
                                        <span>Read More</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>

                            <!-- Blog Post 5 -->
                            <article class="blog-post-card" data-aos="fade-up" data-aos-delay="400">
                                <div class="post-image">
                                    <img src="{{ asset('assets/img/blog/single_blog_5.png') }}" alt="Pet Safety">
                                    <div class="post-date">
                                        <span class="date-day">05</span>
                                        <span class="date-month">Jan</span>
                                    </div>
                                </div>
                                <div class="post-content">
                                    <div class="post-meta">
                                        <span class="post-category">
                                            <i class="fas fa-shield-alt"></i>
                                            Safety
                                        </span>
                                        <span class="post-comments">
                                            <i class="fas fa-comments"></i>
                                            9 Comments
                                        </span>
                                    </div>
                                    <h2 class="post-title">
                                        <a href="{{ url('/blog_details') }}">Pet Safety: Creating a Secure Home Environment</a>
                                    </h2>
                                    <p class="post-excerpt">
                                        Ensure your home is a safe haven for your pets. 
                                        Discover essential safety measures and create a pet-friendly environment that protects your furry family members.
                                    </p>
                                    <a href="{{ url('/blog_details') }}" class="read-more-btn">
                                        <span>Read More</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>

                            <!-- Pagination -->
                            <nav class="blog-pagination">
                                <ul class="pagination">
                                    <li class="page-item">
                                        <a href="#" class="page-link" aria-label="Previous">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                    <li class="page-item">
                                        <a href="#" class="page-link">1</a>
                                    </li>
                                    <li class="page-item active">
                                        <a href="#" class="page-link">2</a>
                                    </li>
                                    <li class="page-item">
                                        <a href="#" class="page-link">3</a>
                                    </li>
                                    <li class="page-item">
                                        <a href="#" class="page-link" aria-label="Next">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <div class="blog-sidebar">
                            <!-- Search Widget -->
                            <div class="sidebar-widget">
                                <h3 class="widget-title">
                                    <i class="fas fa-search"></i>
                                    Search Articles
                                </h3>
                                <form class="search-form">
                                    <div class="search-input-group">
                                        <input type="text" class="search-input" placeholder="Search for articles...">
                                        <button type="submit" class="search-btn">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Categories Widget -->
                            <div class="sidebar-widget">
                                <h3 class="widget-title">
                                    <i class="fas fa-folder"></i>
                                    Categories
                                </h3>
                                <ul class="category-list">
                                    <li>
                                        <a href="#">
                                            <i class="fas fa-paw"></i>
                                            <span>Pet Health</span>
                                            <span class="count">(15)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fas fa-graduation-cap"></i>
                                            <span>Training</span>
                                            <span class="count">(8)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fas fa-utensils"></i>
                                            <span>Nutrition</span>
                                            <span class="count">(12)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fas fa-cut"></i>
                                            <span>Grooming</span>
                                            <span class="count">(6)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fas fa-shield-alt"></i>
                                            <span>Safety</span>
                                            <span class="count">(9)</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <!-- Recent Posts Widget -->
                            <div class="sidebar-widget">
                                <h3 class="widget-title">
                                    <i class="fas fa-clock"></i>
                                    Recent Posts
                                </h3>
                                <div class="recent-posts">
                                    <div class="recent-post-item">
                                        <img src="{{ asset('assets/img/post/post_1.png') }}" alt="Recent Post">
                                        <div class="post-info">
                                            <h4><a href="#">Essential Pet Health Tips</a></h4>
                                            <span class="post-date">January 15, 2024</span>
                                        </div>
                                    </div>
                                    <div class="recent-post-item">
                                        <img src="{{ asset('assets/img/post/post_2.png') }}" alt="Recent Post">
                                        <div class="post-info">
                                            <h4><a href="#">Training Techniques Guide</a></h4>
                                            <span class="post-date">January 12, 2024</span>
                                        </div>
                                    </div>
                                    <div class="recent-post-item">
                                        <img src="{{ asset('assets/img/post/post_3.png') }}" alt="Recent Post">
                                        <div class="post-info">
                                            <h4><a href="#">Pet Nutrition Basics</a></h4>
                                            <span class="post-date">January 10, 2024</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tags Widget -->
                            <div class="sidebar-widget">
                                <h3 class="widget-title">
                                    <i class="fas fa-tags"></i>
                                    Popular Tags
                                </h3>
                                <div class="tag-cloud">
                                    <a href="#" class="tag">Pet Health</a>
                                    <a href="#" class="tag">Training</a>
                                    <a href="#" class="tag">Nutrition</a>
                                    <a href="#" class="tag">Grooming</a>
                                    <a href="#" class="tag">Safety</a>
                                    <a href="#" class="tag">Care Tips</a>
                                    <a href="#" class="tag">Veterinary</a>
                                    <a href="#" class="tag">Wellness</a>
                                </div>
                            </div>

                            <!-- Newsletter Widget -->
                            <div class="sidebar-widget newsletter-widget">
                                <h3 class="widget-title">
                                    <i class="fas fa-envelope"></i>
                                    Newsletter
                                </h3>
                                <p>Subscribe to get the latest pet care tips and updates delivered to your inbox.</p>
                                <form class="newsletter-form">
                                    <div class="form-group">
                                        <input type="email" class="newsletter-input" placeholder="Enter your email" required>
                                    </div>
                                    <button type="submit" class="newsletter-btn">
                                        <i class="fas fa-paper-plane"></i>
                                        <span>Subscribe</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
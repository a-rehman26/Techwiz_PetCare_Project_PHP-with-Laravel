@extends('Layouts.app')

@section('title', 'Pet Products - PetCare')

@section('main')
    <main>
        <!-- Modern Products Hero Section -->
        <div class="modern-products-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="hero-content">
                            <div class="hero-badge">
                                <i class="fas fa-shopping-bag"></i>
                                <span>Pet Products</span>
                            </div>
                            <h1 class="hero-title">
                                Premium 
                                <span class="title-highlight">Pet Products</span>
                            </h1>
                            <p class="hero-description">
                                Discover our carefully curated collection of high-quality pet products. 
                                From food and toys to accessories and healthcare items - everything your pet needs for a happy, healthy life.
                            </p>
                            <div class="hero-stats">
                                <div class="stat-item">
                                    <div class="stat-number">{{ count($products) }}</div>
                                    <div class="stat-label">Products Available</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">100%</div>
                                    <div class="stat-label">Quality Guaranteed</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">Fast</div>
                                    <div class="stat-label">Delivery</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="hero-visual">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/gallery/gallery4.png') }}" alt="Pet Products">
                            </div>
                            <div class="floating-elements">
                                <div class="floating-icon icon-1">
                                    <i class="fas fa-shopping-bag"></i>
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

        <!-- Products Section -->
        <div class="products-section">
            <div class="container">
                <!-- Search and Actions Bar -->
                <div class="products-actions-bar">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <form action="{{ url('/search/products') }}" method="POST" class="search-form">
                                @csrf
                                <div class="search-wrapper">
                                    <i class="fas fa-search search-icon"></i>
                                    <input type="search" name="search" class="search-input" placeholder="Search products by name, category, or description...">
                                    <button type="submit" class="search-btn">
                                        <i class="fas fa-search"></i>
                                        <span>Search</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-4 text-end">
                            <div class="action-buttons">
                                <a href="{{ url('/shoppingcart') }}" class="btn-cart">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span>View Cart</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="products-header">
                    <h2 class="products-title">
                        <i class="fas fa-paw"></i>
                        Our Products
                    </h2>
                    <p class="products-count">
                        Showing {{ count($products) }} premium pet product{{ count($products) !== 1 ? 's' : '' }}
                    </p>
                </div>

                @if(count($products) > 0)
                    <div class="products-grid">
                        @foreach ($products as $product)
                            <div class="product-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <div class="product-image">
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                                    <div class="product-overlay">
                                        <div class="product-actions">
                                            <a href="{{ url('/addtocart', $product->id) }}" class="action-btn buy-btn" title="Add to Cart">
                                                <i class="fas fa-shopping-cart"></i>
                                                <span>Add to Cart</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-badge">
                                        <span class="badge-text">Premium</span>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <div class="product-category">{{ $product->category }}</div>
                                    <h3 class="product-name">{{ $product->name }}</h3>
                                    <p class="product-description">{{ Str::limit($product->description, 80) }}</p>
                                    <div class="product-price">
                                        <span class="price-currency">$</span>
                                        <span class="price-amount">{{ number_format($product->price, 2) }}</span>
                                    </div>
                                    <div class="product-actions-bottom">
                                        <a href="{{ url('/addtocart', $product->id) }}" class="btn-buy-now">
                                            <i class="fas fa-shopping-cart"></i>
                                            <span>Buy Now</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- No Products State -->
                    <div class="no-products-state">
                        <div class="no-products-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <h3>No Products Found</h3>
                        <p>We couldn't find any products matching your search criteria. Try adjusting your search terms or browse all our products.</p>
                        <div class="no-products-actions">
                            <a href="{{ url('/products') }}" class="btn-browse-all">
                                <i class="fas fa-list"></i>
                                <span>Browse All Products</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>
@endsection
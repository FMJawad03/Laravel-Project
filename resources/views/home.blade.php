<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CARTIVA | Home</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sanchez&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>

<body id="top">

    <!-- HEADER -->
    <header class="header">

        <div class="header-top">

            <nav class="navigation">
                <a href="#newest-arrivals">NEWEST ARRIVALS</a>
                <a href="#categories">CATEGORIES</a>
                <a href="#about">ABOUT US</a>
                <a href="#contact">CONTACT US</a>
            </nav>

            <a href="{{ route('login') }}" class="account-icon" aria-label="Account">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="7" r="4"/>
                    <path d="M4 21v-2a8 8 0 0 1 16 0v2z"/>
                </svg>
            </a>

        </div>

        <div class="header-bottom">

            <a href="{{ route('home') }}" class="logo">CARTIVA</a>

            <form class="search-bar" action="{{ route('products.index') }}" method="GET">
                <input
                    type="text"
                    name="search"
                    placeholder="Search products..."
                    aria-label="Search products"
                >

                <button type="submit" aria-label="Search">
                    <svg viewBox="0 0 24 24">
                        <circle cx="10.5" cy="10.5" r="7"/>
                        <path d="m16 16 5 5"/>
                    </svg>
                </button>
            </form>

            <a href="#" class="cart-icon" aria-label="Shopping cart">
                <svg viewBox="0 0 24 24">
                    <path d="M2 3h2l3 13h12l3-9H5"/>
                    <circle cx="9" cy="20" r="1.5"/>
                    <circle cx="18" cy="20" r="1.5"/>
                </svg>
            </a>

        </div>

    </header>


    <!-- BANNER SLIDER -->
    <section class="banner-section">

        <div class="banner-container">

            @if($banners->count() > 0)

                <div class="banner-slides">

                    @foreach($banners as $banner)

                        <div class="banner-slide">
                            <img
                                src="{{ asset('storage/' . $banner->image_path) }}"
                                alt="CARTIVA promotional banner"
                            >
                        </div>

                    @endforeach

                </div>

                @if($banners->count() > 1)

                    <button class="banner-arrow previous-banner"
                            type="button"
                            aria-label="Previous banner">
                        &#10094;
                    </button>

                    <button class="banner-arrow next-banner"
                            type="button"
                            aria-label="Next banner">
                        &#10095;
                    </button>

                    <div class="banner-dots"></div>

                @endif

            @else

                <div class="empty-banner"></div>

            @endif

        </div>

    </section>


    <!-- NEWEST ARRIVALS -->
    <section class="newest-section" id="newest-arrivals">

        <h2>Newest Arrivals</h2>

        <div class="product-grid">

            @forelse($products as $product)

                @php
                    $discount = $product->discount_percentage ?? 0;

                    $finalPrice = $product->original_price
                        - ($product->original_price * $discount / 100);

                    $available = $product->availability_mode === 'automatic'
                        && $product->stock_quantity > 0;
                @endphp

                <div class="product-card">

                    <a href="#" class="product-image">

                        @if($product->main_image)
                            <img
                                src="{{ asset('storage/' . $product->main_image) }}"
                                alt="{{ $product->name }}"
                            >
                        @else
                            <div class="image-placeholder"></div>
                        @endif

                        @if($product->availability_mode === 'coming_soon')
                            <span class="product-badge">Coming Soon</span>
                        @elseif(!$available)
                            <span class="product-badge">Out of Stock</span>
                        @endif

                    </a>

                    <div class="product-info">

                        <div class="product-name">
                            {{ $product->name }}
                        </div>

                        <div class="product-actions">

                            <button
                                type="button"
                                class="card-icon cart-card-icon {{ !$available ? 'disabled-icon' : '' }}"
                                aria-label="Add to cart"
                                {{ !$available ? 'disabled' : '' }}
                            >
                                <svg viewBox="0 0 24 24">
                                    <path d="M2 3h2l3 13h12l3-9H5"/>
                                    <circle cx="9" cy="20" r="1.5"/>
                                    <circle cx="18" cy="20" r="1.5"/>
                                    <path d="M16 2v6 M13 5h6"/>
                                </svg>
                            </button>

                            <button
                                type="button"
                                class="card-icon wishlist-card-icon"
                                aria-label="Add to wishlist"
                            >
                                <svg viewBox="0 0 24 24">
                                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/>
                                </svg>
                            </button>

                        </div>

                        <div class="product-price">

                            @if($discount > 0)
                                <span class="old-price">
                                    ৳ {{ number_format($product->original_price, 2) }}
                                </span>
                            @endif

                            <span>
                                ৳ {{ number_format($finalPrice, 2) }}
                            </span>

                            @if($discount > 0)
                                <span class="discount">
                                    -{{ number_format($discount, 0) }}%
                                </span>
                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <p class="empty-message">
                    No products available yet.
                </p>

            @endforelse

        </div>

        <div class="view-all-container">
            <a href="{{ route('products.index') }}" class="view-all-button">
                View All Products <span>⟶</span>
            </a>
        </div>

    </section>


    <!-- CATEGORIES -->
    <section class="categories-section" id="categories">

        <h2>Categories</h2>

        <div class="category-grid">

            @forelse($categories as $category)

                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category-card">

                    @if($category->image_path)
                        <img
                            src="{{ asset('storage/' . $category->image_path) }}"
                            alt="{{ $category->name }}"
                        >
                    @else
                        <div class="category-image-placeholder"></div>
                    @endif

                    <div class="category-name">
                        {{ $category->name }}
                    </div>

                </a>

            @empty

                <p class="empty-message">
                    No categories available yet.
                </p>

            @endforelse

        </div>

        <div class="view-all-container">
            <a href="{{ route('products.index') }}" class="view-all-button">
                View All Categories <span>⟶</span>
            </a>
        </div>

    </section>


    <!-- ABOUT CARTIVA -->
    <section class="about-section" id="about">

        <h2>About CARTIVA</h2>

        <div class="about-container">

            <div class="about-description">

                <p>
                    Welcome to CARTIVA, your everyday shopping destination.
                    Explore a variety of products and discover things you'll love.
                    We aim to make your shopping experience simple and convenient.
                </p>

            </div>

            <div class="about-image">
                <!-- Image will be added later -->
            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer" id="contact">

        <div class="footer-content">

            <div class="footer-column">
                <h2><a href="#top">CARTIVA</a></h2>

                <p>
                    Your everyday shopping destination.<br>
                    Discover products you'll love.
                </p>

                <div class="social-icons">
                    <a href="#">ⓕ</a>
                    <a href="#" aria-label="Instagram">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="18" cy="6" r="1" fill="white" stroke="none"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="footer-column">
                <h2>Customer Service</h2>

                <a href="#">My Account</a>
                <a href="#">My Orders</a>
                <a href="#">Refund Policy</a>
                <a href="#">Complaints</a>
            </div>

            <div class="footer-column">
                <h2>Contact Us</h2>

                <p>☎: 01xxx-xxxxxxx</p>
                <p>✉: xyz@gmail.com</p>
                <p>✆: 018xxx-xxxxxxx</p>

                <p>
                    25/C, Kazi Nazrul Islam Road,<br>
                    Mohammadpur, Dhaka-1207
                </p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© 2026 CARTIVA. All Rights Reserved</p>

            <p>
                <a href="#">Privacy Policy</a> ·
                <a href="#">Terms</a>
            </p>
        </div>

    </footer>


    <script src="{{ asset('js/home.js') }}"></script>

</body>
</html>
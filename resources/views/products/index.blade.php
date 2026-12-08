<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products | CARTIVA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sanchez&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
</head>

<body id="top">
<!-- HEADER -->
<header class="header">

    <a href="{{ route('home') }}" class="logo">CARTIVA</a>

    <nav class="navigation">
        <a href="{{ route('home') }}#newest-arrivals">NEWEST ARRIVALS</a>
        <a href="{{ route('home') }}#categories">CATEGORIES</a>
        <a href="{{ route('home') }}#about">ABOUT US</a>
        <a href="#contact">CONTACT US</a>
    </nav>

    <div class="header-actions">

        <a href="{{ route('login') }}" class="icon-button" aria-label="Account">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="7" r="4"/>
                <path d="M4 21v-2a8 8 0 0 1 16 0v2z"/>
            </svg>
        </a>

        <a href="#" class="icon-button" aria-label="Shopping cart">
            <svg viewBox="0 0 24 24">
                <path d="M2 3h2l3 13h12l3-9H5"/>
                <circle cx="9" cy="20" r="1.5"/>
                <circle cx="18" cy="20" r="1.5"/>
            </svg>
        </a>

    </div>

</header>

<main class="catalog-page">

    {{-- Empty GET form: controls are associated with it using the form attribute. --}}
    <form id="catalogFilters" method="GET" action="{{ route('products.index') }}">
        @if($categoryId)
            <input type="hidden" name="category" value="{{ $categoryId }}">
        @endif
    </form>

    <div class="catalog-search">
        <input
            type="text"
            name="search"
            form="catalogFilters"
            value="{{ request('search') }}"
            placeholder="Search for products..."
            aria-label="Search products"
        >

        <button type="submit" form="catalogFilters" class="search-button">
            Search
        </button>
    </div>

    <div class="catalog-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>

        @if($selectedCategory)
            <a href="{{ route('products.index') }}">All Products</a>
            <span>/</span>
            <span>{{ $selectedCategory->name }}</span>
        @else
            <span>All Products</span>
        @endif
    </div>

    <div class="catalog-layout">

        {{-- FILTER SIDEBAR --}}
        <aside class="catalog-sidebar">

            <div class="filter-heading">
                <h2>Filters</h2>
                <a href="{{ $categoryId ? route('products.index', ['category' => $categoryId]) : route('products.index') }}">
                    Clear All
                </a>
            </div>

            {{-- Categories --}}
            <section class="filter-section">
                <h3>Categories</h3>

                <a
                    href="{{ route('products.index') }}"
                    class="category-filter {{ !$categoryId ? 'active-category' : '' }}"
                >
                    <span>All Products</span>
                    <span>{{ $totalProducts }}</span>
                </a>

                @foreach($categories as $index => $category)
                    <a
                        href="{{ route('products.index', ['category' => $category->id]) }}"
                        class="category-filter category-extra {{ $index >= 7 ? 'category-hidden' : '' }} {{ $categoryId == $category->id ? 'active-category' : '' }}"
                    >
                        <span>{{ $category->name }}</span>
                        <span>{{ $category->product_count }}</span>
                    </a>
                @endforeach

                @if($categories->count() > 7)
                    <button type="button" class="see-more-button" id="seeMoreCategories">
                        See More
                    </button>
                @endif
            </section>

            {{-- Price Range --}}
            <section class="filter-section">
                <h3>Price Range</h3>

                @php
                    $priceOptions = [
                        'under_1000' => 'Under ৳1000',
                        '1000_2000' => '৳1000 - ৳2000',
                        '2000_4000' => '৳2000 - ৳4000',
                        '4000_7000' => '৳4000 - ৳7000',
                        'above_7000' => 'Above ৳7000',
                    ];
                @endphp

                @foreach($priceOptions as $value => $label)
                    <label class="filter-option">
                        <input
                            type="checkbox"
                            name="prices[]"
                            value="{{ $value }}"
                            form="catalogFilters"
                            {{ in_array($value, $selectedPrices) ? 'checked' : '' }}
                        >
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </section>

            {{-- Brands --}}
            <section class="filter-section">
                <h3>Brands</h3>

                @if($categoryId && $brands->isNotEmpty())
                    @foreach($brands as $brand)
                        <label class="filter-option">
                            <input
                                type="checkbox"
                                name="brands[]"
                                value="{{ $brand }}"
                                form="catalogFilters"
                                {{ in_array($brand, $selectedBrands) ? 'checked' : '' }}
                            >
                            <span>{{ $brand }}</span>
                        </label>
                    @endforeach
                @elseif($categoryId)
                    <p class="no-filter-options">No brands available.</p>
                @endif
            </section>

            {{-- Availability --}}
            <section class="filter-section">
                <h3>Availability</h3>

                @php
                    $availabilityOptions = [
                        'coming_soon' => 'Up Coming',
                        'in_stock' => 'In Stock',
                        'out_of_stock' => 'Out of Stock',
                    ];
                @endphp

                @foreach($availabilityOptions as $value => $label)
                    <label class="filter-option">
                        <input
                            type="checkbox"
                            name="availability[]"
                            value="{{ $value }}"
                            form="catalogFilters"
                            {{ in_array($value, $selectedAvailability) ? 'checked' : '' }}
                        >
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </section>

            {{-- Discounts --}}
            <section class="filter-section">
                <h3>Discounts</h3>

                @foreach([10, 20, 30, 50] as $discount)
                    <label class="filter-option">
                        <input
                            type="checkbox"
                            name="discounts[]"
                            value="{{ $discount }}"
                            form="catalogFilters"
                            {{ in_array((string)$discount, $selectedDiscounts) ? 'checked' : '' }}
                        >
                        <span>{{ $discount }}% or more</span>
                    </label>
                @endforeach
            </section>

            {{-- Customer Rating --}}
            <section class="filter-section">
                <h3>Customer Rating</h3>

                @foreach([1, 2, 3, 4, 5] as $rating)
                    <label class="filter-option">
                        <input
                            type="checkbox"
                            name="ratings[]"
                            value="{{ $rating }}"
                            form="catalogFilters"
                            {{ in_array((string)$rating, $selectedRatings) ? 'checked' : '' }}
                        >
                        <span>
                            {{ $rating }} {{ $rating === 1 ? 'star' : 'stars' }}{{ $rating === 5 ? '' : ' & above' }}
                        </span>
                    </label>
                @endforeach
            </section>

        </aside>

        {{-- PRODUCT RESULTS --}}
        <section class="catalog-results">

            <div class="catalog-toolbar">
                <div>
                    <h1>
                        {{ $selectedCategory ? $selectedCategory->name : 'All Products' }}
                    </h1>
                    <p>{{ $productCount }} products found</p>
                </div>

                <div class="sort-control">
                    <label for="sort">Sort By:</label>

                    <select name="sort" id="sort" form="catalogFilters">
                        <option value="default" {{ $sort === 'default' ? 'selected' : '' }}>
                            Default
                        </option>
                        <option value="low_to_high" {{ $sort === 'low_to_high' ? 'selected' : '' }}>
                            Price: Low to High
                        </option>
                        <option value="high_to_low" {{ $sort === 'high_to_low' ? 'selected' : '' }}>
                            Price: High to Low
                        </option>
                    </select>
                </div>
            </div>

            @if(session('success'))
                <p class="catalog-message success-message">{{ session('success') }}</p>
            @endif

            @if(session('error'))
                <p class="catalog-message error-message">{{ session('error') }}</p>
            @endif

            @if($errors->any())
                <p class="catalog-message error-message">
                    {{ $errors->first() }}
                </p>
            @endif

            @if($products->isEmpty())
                <div class="empty-products">
                    <h2>No products found</h2>
                    <p>Try changing your search or filters.</p>
                </div>
            @else

                <div class="product-grid" id="productGrid">

                    @foreach($products as $index => $product)

                        @php
                            $discount = (float) ($product->discount_percentage ?? 0);
                            $originalPrice = (float) $product->original_price;
                            $sellingPrice = $originalPrice * (1 - $discount / 100);

                            $isNewest = $product->created_at &&
                                \Carbon\Carbon::parse($product->created_at)->greaterThanOrEqualTo(now()->subDays(7));

                            $isComingSoon = $product->availability_mode === 'coming_soon';
                            $isOutOfStock = !$isComingSoon && (int) $product->stock_quantity === 0;

                            $canAddToCart = $product->availability_mode === 'automatic'
                                && (int) $product->stock_quantity > 0;
                        @endphp

                        <article class="product-card {{ $index >= 9 ? 'product-hidden' : '' }}">

                            <div class="product-image-container">

                                @if($product->main_image)
                                    <img
                                        src="{{ asset('storage/' . $product->main_image) }}"
                                        alt="{{ $product->name }}"
                                        class="product-image"
                                    >
                                @else
                                    <div class="product-no-image">No image available</div>
                                @endif

                                @if($isComingSoon)
                                    <span class="product-badge coming-soon-badge">Coming Soon</span>
                                @elseif($isOutOfStock)
                                    <span class="product-badge out-of-stock-badge">Out of Stock</span>
                                @elseif($isNewest)
                                    <span class="product-badge newest-badge">Newest Arrival</span>
                                @endif

                            </div>

                            <div class="product-information">
                                <h2>{{ $product->name }}</h2>

                                @if($discount > 0)
                                    <div class="product-prices">
                                        <span class="original-price">
                                            ৳{{ number_format($originalPrice, 2) }}
                                        </span>

                                        <span class="selling-price">
                                            ৳{{ number_format($sellingPrice, 2) }}
                                        </span>

                                        <span class="discount-label">
                                            {{ rtrim(rtrim(number_format($discount, 2), '0'), '.') }}% OFF
                                        </span>
                                    </div>
                                @else
                                    <div class="product-prices">
                                        <span class="selling-price">
                                            ৳{{ number_format($originalPrice, 2) }}
                                        </span>
                                    </div>
                                @endif

                                <div class="product-rating">
                                    <span class="rating-star">★</span>
                                    <span>{{ number_format((float) ($product->average_rating ?? 0), 1) }}</span>
                                    <span class="review-count">
                                        ({{ $product->review_count }} Reviews)
                                    </span>
                                </div>

                                <div class="product-actions">

                                    <form method="POST" action="{{ route('cart.add') }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                                        <button
                                            type="submit"
                                            class="cart-action {{ !$canAddToCart ? 'disabled-cart' : '' }}"
                                            aria-label="Add {{ $product->name }} to cart"
                                            {{ !$canAddToCart ? 'disabled' : '' }}
                                        >
                                            <svg viewBox="0 0 24 24">
                                                <path d="M2 3h2l3 13h12l3-9H5"/>
                                                <circle cx="9" cy="20" r="1.5"/>
                                                <circle cx="18" cy="20" r="1.5"/>
                                                <path d="M16 2v6 M13 5h6"/>
                                            </svg>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('wishlist.toggle') }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                                        <button
                                            type="submit"
                                            class="wishlist-action"
                                            aria-label="Add {{ $product->name }} to wishlist"
                                        >
                                           <svg viewBox="0 0 24 24">
                                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/>
                                            </svg>
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </article>

                    @endforeach

                </div>

                @if($productCount > 9)
                    <div class="load-more-container">
                        <button type="button" id="loadMoreProducts">
                            Load More
                        </button>
                    </div>
                @endif

            @endif

        </section>
    </div>
</main>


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

<script src="{{ asset('js/catalog.js') }}"></script>

</body>
</html>
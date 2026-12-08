<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | CARTIVA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sanchez&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <script src="{{ asset('js/login.js') }}" defer></script>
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

    <!-- LOGIN / REGISTRATION SECTION -->
    <main class="login-container">

        <div class="auth-tabs">
            <button type="button" id="loginTab" class="active-tab">Login</button>
            <button type="button" id="registerTab">Register</button>
        </div>

        <!-- LOGIN FORM -->
        <section class="login-content" id="loginSection">
            @if (session('success'))
                <p class="success-message">{{ session('success') }}</p>
            @endif
            <h1>Welcome Back!</h1>

            <p class="subtitle">
                Login to access your CARTIVA account
            </p>

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >

                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group password-group">
                    <label for="password">Password</label>

                    <div class="password-input">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            aria-label="Show password"
                        >
                            <svg id="eyeIcon" viewBox="0 0 24 24">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="forgot-password">
                    <a href="#">Forgot Password?</a>
                </div>

                <button type="submit" class="login-button">
                    Login
                </button>
            </form>

            <p class="register-prompt">
                Don't have an account?
                <a href="#" id="registerLink">Register</a>
            </p>

        </section>


        <!-- REGISTRATION FORM -->
        <section class="register-content" id="registerSection" hidden>

            <h1>Create an Account</h1>

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <!-- FULL NAME -->
                <div class="form-group">
                    <label>Full Name*</label>

                    <div class="form-row two-columns">
                        <input
                            type="text"
                            name="first_name"
                            placeholder="First Name"
                            autocomplete="given-name"
                            required
                        >

                        <input
                            type="text"
                            name="last_name"
                            placeholder="Last Name"
                            autocomplete="family-name"
                            required
                        >
                    </div>
                </div>

                <!-- PHONE NUMBER -->
                <div class="form-group">
                    <label for="phone">Phone Number*</label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="Enter your phone number"
                        autocomplete="tel"
                        required
                    >
                </div>

                <!-- ADDRESS -->
                <div class="form-group">
                    <label for="address">Address*</label>

                    <input
                        type="text"
                        id="address"
                        name="address"
                        placeholder="Enter your address"
                        autocomplete="street-address"
                        required
                    >
                </div>

                <!-- POST OFFICE, CITY, ZIP CODE -->
                <div class="form-group">
                    <div class="form-row three-columns">
                        <input
                            type="text"
                            name="post_office"
                            placeholder="Post Office"
                        >

                        <input
                            type="text"
                            name="city"
                            placeholder="City"
                        >

                        <input
                            type="text"
                            name="zip_code"
                            placeholder="ZIP Code"
                        >
                    </div>
                </div>

                <!-- COUNTRY -->
                <div class="form-group">
                    <input
                        type="text"
                        name="country"
                        placeholder="Country/Region"
                        autocomplete="country-name"
                    >
                </div>

                <!-- EMAIL -->
                <div class="form-group">
                    <label for="registerEmail">Email Address*</label>

                    <input
                        type="email"
                        id="registerEmail"
                        name="email"
                        placeholder="Enter your email"
                        autocomplete="email"
                        required
                    >
                </div>

                <!-- NEW PASSWORD -->
                <div class="form-group">
                    <label for="registerPassword">New Password*</label>

                    <div class="password-input">
                        <input
                            type="password"
                            id="registerPassword"
                            name="password"
                            placeholder="Enter your new password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-target="registerPassword"
                            aria-label="Show password"
                        >
                            <svg viewBox="0 0 24 24">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="form-group">
                    <label for="confirmPassword">Confirm Password*</label>

                    <div class="password-input">
                        <input
                            type="password"
                            id="confirmPassword"
                            name="password_confirmation"
                            placeholder="Re-enter your new password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-target="confirmPassword"
                            aria-label="Show password"
                        >
                            <svg viewBox="0 0 24 24">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    Create Account
                </button>

            </form>

            <p class="register-prompt">
                Already have an account?
                <a href="#" id="loginLink">Login</a>
            </p>

        </section>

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

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holy Cross College - Facilities Reservation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --hcc-purple: #4A148C;
            --hcc-purple-light: #6A1B9A;
            --hcc-purple-dark: #38006B;
            --hcc-gold: #FFC107;
            --hcc-gold-dark: #FFA000;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, var(--hcc-purple) 0%, var(--hcc-purple-light) 50%, var(--hcc-purple-dark) 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        
        .navbar-top {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 1.2rem 2rem;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .navbar-brand-custom {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .navbar-brand-custom i {
            color: var(--hcc-gold);
            font-size: 2rem;
        }
        
        .navbar-links {
            display: flex;
            gap: 24px;
            align-items: center;
        }
        
        .navbar-links a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 8px 16px;
            border-radius: 6px;
        }
        
        .navbar-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            color: var(--hcc-gold);
        }
        
        .logout-btn {
            color: white;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: var(--hcc-gold);
        }
        
        .hero-section {
            color: white;
            text-align: center;
            padding: 80px 20px;
        }
        
        .hero-section h1 {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 4px 8px rgba(0, 0, 0, 0.3);
            line-height: 1.2;
        }
        
        .hero-section .subtitle {
            font-size: 1.5rem;
            margin-bottom: 16px;
            opacity: 0.95;
            font-weight: 600;
        }
        
        .hero-section .description {
            font-size: 1.1rem;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 32px;
        }
        
        .btn-cta {
            padding: 16px 48px;
            font-size: 1.1rem;
            border-radius: 12px;
            border: none;
            font-weight: 700;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-primary-cta {
            background-color: var(--hcc-gold);
            color: var(--hcc-purple);
        }
        
        .btn-primary-cta:hover {
            background-color: var(--hcc-gold-dark);
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(255, 193, 7, 0.4);
            color: var(--hcc-purple);
        }
        
        .btn-secondary-cta {
            background-color: white;
            color: var(--hcc-purple);
        }
        
        .btn-secondary-cta:hover {
            background-color: #f8f9fa;
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(255, 255, 255, 0.3);
            color: var(--hcc-purple);
        }
        
        .features-section {
            background-color: #F5F7FA;
            padding: 80px 20px;
        }
        
        .features-section h2 {
            text-align: center;
            margin-bottom: 24px;
            color: var(--hcc-purple);
            font-weight: 800;
            font-size: 2.5rem;
        }
        
        .features-section .subtitle-text {
            text-align: center;
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 48px;
        }
        
        .feature-card {
            background: white;
            padding: 32px;
            border-radius: 16px;
            transition: all 0.3s ease;
            height: 100%;
            border: 2px solid transparent;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 32px rgba(74, 20, 140, 0.2);
            border-color: var(--hcc-purple);
        }
        
        .icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--hcc-purple) 0%, var(--hcc-purple-light) 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .icon-wrapper i {
            font-size: 2.5rem;
            color: var(--hcc-gold);
        }
        
        .feature-card h4 {
            margin-bottom: 16px;
            color: var(--hcc-purple);
            font-weight: 700;
            font-size: 1.4rem;
            text-align: center;
        }
        
        .feature-card p {
            color: #666;
            text-align: center;
            margin-bottom: 12px;
            line-height: 1.6;
        }
        
        .badge-reserved {
            background: linear-gradient(135deg, #DC3545 0%, #C82333 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 700;
            display: inline-block;
            margin-top: 16px;
        }
        
        .register-section {
            background: white;
            padding: 80px 20px;
        }
        
        .register-section h2 {
            text-align: center;
            margin-bottom: 16px;
            color: var(--hcc-purple);
            font-weight: 800;
            font-size: 2.5rem;
        }
        
        .register-section .subtitle-text {
            text-align: center;
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 48px;
        }
        
        .register-form {
            max-width: 550px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(74, 20, 140, 0.15);
            border: 2px solid #E8E8E8;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-group label {
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--hcc-purple);
            display: block;
            font-size: 0.95rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #E8E8E8;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus {
            border-color: var(--hcc-purple);
            outline: none;
            box-shadow: 0 0 0 4px rgba(74, 20, 140, 0.1);
        }
        
        .register-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--hcc-purple) 0%, var(--hcc-purple-light) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .register-btn:hover {
            background: linear-gradient(135deg, var(--hcc-purple-dark) 0%, var(--hcc-purple) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(74, 20, 140, 0.3);
        }
        
        .login-link {
            text-align: center;
            margin-top: 24px;
            font-size: 1rem;
        }
        
        .login-link a {
            color: var(--hcc-purple);
            text-decoration: none;
            font-weight: 700;
        }
        
        .login-link a:hover {
            color: var(--hcc-purple-light);
            text-decoration: underline;
        }
        
        .alert-custom {
            padding: 18px 24px;
            border-radius: 12px;
            margin: 24px auto;
            max-width: 700px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .alert-success {
            background-color: #D4EDDA;
            color: #155724;
            border: 2px solid #C3E6CB;
        }
        
        .alert-error {
            background-color: #F8D7DA;
            color: #721C24;
            border: 2px solid #F5C6CB;
        }
        
        .info-badge {
            background: rgba(255, 193, 7, 0.2);
            color: var(--hcc-purple);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            display: block;
            margin-top: 8px;
        }
        
        /* Modal Styles */
        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(74, 20, 140, 0.3);
            background: white;
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--hcc-purple) 0%, var(--hcc-purple-light) 100%);
            color: white;
            border: none;
            border-radius: 16px 16px 0 0;
            padding: 2rem;
        }
        
        .modal-header .modal-title {
            font-weight: 800;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .modal-form-group {
            margin-bottom: 20px;
        }
        
        .modal-form-group label {
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--hcc-purple);
            display: block;
            font-size: 0.95rem;
        }
        
        .modal-form-group input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #E8E8E8;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .modal-form-group input:focus {
            border-color: var(--hcc-purple);
            outline: none;
            box-shadow: 0 0 0 4px rgba(74, 20, 140, 0.1);
        }
        
        .modal-btn {
            width: 100%;
            padding: 14px 18px;
            background: linear-gradient(135deg, var(--hcc-purple) 0%, var(--hcc-purple-light) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .modal-btn:hover {
            background: linear-gradient(135deg, var(--hcc-purple-dark) 0%, var(--hcc-purple) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(74, 20, 140, 0.3);
        }
        
        .modal-link {
            text-align: center;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #E8E8E8;
        }
        
        .modal-link a {
            color: var(--hcc-purple);
            text-decoration: none;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .modal-link a:hover {
            color: var(--hcc-gold);
        }
        
        .modal-error {
            background-color: #F8D7DA;
            color: #721C24;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            border: 1px solid #F5C6CB;
        }
        
        .modal-success {
            background-color: #D4EDDA;
            color: #155724;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            border: 1px solid #C3E6CB;
        }
    </style>
</head>
<body>
    <div class="navbar-top container-fluid">
        <div class="d-flex justify-content-between align-items-center w-100">
            <div class="navbar-brand-custom">
                <i class="fas fa-graduation-cap"></i>
                <span>Holy Cross College</span>
            </div>
            <div class="navbar-links">
                @auth
                <a href="@if(auth()->user()->isAdmin()) {{ route('admin.dashboard') }} @else {{ route('user.dashboard') }} @endif">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to logout?');">
                    @csrf
                    <button class="logout-btn" type="submit">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
                @else
                <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                @endauth
            </div>
        </div>
    </div>

    <div class="hero-section">
        <h1>Holy Cross College</h1>
        <p class="subtitle">Facilities Reservation System</p>
        <p class="description">Book campus facilities with ease. Browse available spaces, check availability, and make your reservations online.</p>
        
        @if(session('success'))
            <div class="alert-custom alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert-custom alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif
        
        <div class="cta-buttons">
            <a href="#features" class="btn-cta btn-primary-cta">
                <i class="fas fa-building"></i> View Facilities
            </a>
            @guest
            <a href="#" class="btn-cta btn-secondary-cta" data-bs-toggle="modal" data-bs-target="#registerModal">
                <i class="fas fa-user-plus"></i> Get Started
            </a>
            @endguest
        </div>
    </div>

    <div class="features-section" id="features">
        <div class="container">
            <h2><i class="fas fa-landmark"></i> Available Facilities</h2>
            <p class="subtitle-text">Discover our state-of-the-art campus facilities available for reservation</p>
            <div class="row">
                @forelse($facilities as $facility)
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="icon-wrapper">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <h4>{{ $facility->name }}</h4>
                        <p>{{ $facility->description }}</p>
                        <p><strong><i class="fas fa-map-marker-alt"></i> Location:</strong> {{ $facility->location }}</p>
                        <p><strong><i class="fas fa-users"></i> Capacity:</strong> {{ $facility->capacity }} people</p>
                        <p><strong><i class="fas fa-clock"></i> Available:</strong> {{ $facility->available_hours }} hours</p>
                        
                        @php
                            $hasApprovedReservation = $facility->reservations()->where('status', 'approved')->exists();
                        @endphp
                        
                        @if($hasApprovedReservation)
                            <span class="badge-reserved">
                                <i class="fas fa-lock"></i> RESERVED
                            </span>
                        @else
                            @auth
                                <a href="{{ route('reservations.create', ['facility' => $facility->id]) }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-calendar-check"></i> Reserve Now
                                </a>
                            @else
                                <a href="#" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#loginModal">
                                    <i class="fas fa-sign-in-alt"></i> Login to Reserve
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <div class="alert-custom alert-error" style="max-width: 600px;">
                        <i class="fas fa-info-circle"></i> No facilities available at the moment.
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any())
                        <div class="modal-error">
                            <i class="fas fa-exclamation-circle"></i> Login failed. Please check your credentials.
                        </div>
                    @endif
                    
                    <form action="{{ route('login') }}" method="POST" id="loginForm">
                        @csrf
                        <div class="modal-form-group">
                            <label for="loginEmail">
                                <i class="fas fa-envelope"></i> Email Address
                            </label>
                            <input type="email" id="loginEmail" name="email" placeholder="your.email@user" required value="{{ old('email') }}">
                        </div>

                        <div class="modal-form-group">
                            <label for="loginPassword">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required>
                        </div>

                        <button type="submit" class="modal-btn">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>

                    <div class="modal-link">
                        Don't have an account? 
                        <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal">
                            <i class="fas fa-user-plus"></i> Sign Up
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerModalLabel">
                        <i class="fas fa-user-graduate"></i> Create Account
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any())
                        <div class="modal-error">
                            <i class="fas fa-exclamation-circle"></i>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                    
                    <form action="{{ route('register') }}" method="POST" id="registerForm">
                        @csrf
                        <div class="modal-form-group">
                            <label for="registerName">
                                <i class="fas fa-user"></i> Full Name
                            </label>
                            <input type="text" id="registerName" name="name" placeholder="Enter your full name" required value="{{ old('name') }}">
                        </div>

                        <div class="modal-form-group">
                            <label for="registerEmail">
                                <i class="fas fa-envelope"></i> Email Address
                            </label>
                            <input type="email" id="registerEmail" name="email" placeholder="example@user" required value="{{ old('email') }}">
                            <small class="info-badge" style="margin-top: 6px;">
                                <i class="fas fa-info-circle"></i> Must end with <strong>@user</strong>
                            </small>
                        </div>

                        <div class="modal-form-group">
                            <label for="registerPassword">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <input type="password" id="registerPassword" name="password" placeholder="Create a secure password" required>
                        </div>

                        <div class="modal-form-group">
                            <label for="registerPasswordConfirm">
                                <i class="fas fa-lock"></i> Confirm Password
                            </label>
                            <input type="password" id="registerPasswordConfirm" name="password_confirmation" placeholder="Confirm your password" required>
                        </div>

                        <button type="submit" class="modal-btn">
                            <i class="fas fa-check-circle"></i> Create Account
                        </button>
                    </form>

                    <div class="modal-link">
                        Already have an account? 
                        <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show login modal if there are login errors
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (window.location.pathname === '/' && document.querySelector('#loginForm') && document.querySelectorAll('.modal-error').length > 0) {
                const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                loginModal.show();
            }
        });
    </script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holy Cross College - Facilities Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --hcc-blue: #1a3a52;
            --hcc-blue-light: #2d5a7b;
            --hcc-gold: #d4af37;
            --hcc-gold-dark: #b8941f;
            --text-dark: #1a1a1a;
            --text-light: #f8f9fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--hcc-blue) 0%, #0f2432 100%);
            min-height: 100vh;
        }

        /* Navbar */
        .navbar-custom {
            background: linear-gradient(90deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
            padding: 1rem 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .navbar-brand-text {
            color: white;
            font-size: 1.5rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .navbar-brand-text i {
            color: var(--hcc-gold);
            font-size: 1.8rem;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
            margin: 0;
        }

        .nav-links a, .nav-links button {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
            border: none;
            background: none;
            cursor: pointer;
        }

        .nav-links a:hover, .nav-links button:hover {
            background: rgba(212, 175, 55, 0.2);
            color: var(--hcc-gold);
        }

        /* Hero Section */
        .hero-section {
            text-align: center;
            padding: 100px 20px;
            color: white;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 16px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
        }

        .hero-section .subtitle {
            font-size: 1.4rem;
            margin-bottom: 20px;
            color: var(--hcc-gold);
            font-weight: 600;
        }

        .hero-section .description {
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto 40px;
            opacity: 0.95;
            line-height: 1.6;
        }

        .alert-success-custom {
            background: #D4EDDA;
            color: #155724;
            padding: 16px 24px;
            border-radius: 10px;
            margin: 20px auto;
            max-width: 700px;
            border: 2px solid #C3E6CB;
            font-weight: 600;
        }

        .cta-button {
            background: linear-gradient(135deg, var(--hcc-gold) 0%, var(--hcc-gold-dark) 100%);
            color: var(--hcc-blue);
            padding: 14px 40px;
            font-size: 1.1rem;
            font-weight: 700;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .cta-button:hover {
            background: linear-gradient(135deg, var(--hcc-gold-dark) 0%, var(--hcc-gold) 100%);
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(212, 175, 55, 0.4);
            color: var(--hcc-blue);
        }

        /* Features Section */
        .features-section {
            background: white;
            padding: 80px 20px;
        }

        .features-section h2 {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--hcc-blue);
            margin-bottom: 16px;
        }

        .features-section .subtitle-text {
            text-align: center;
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 50px;
        }

        .feature-card {
            background: white;
            padding: 32px;
            border-radius: 12px;
            text-align: center;
            border: 2px solid #f0f0f0;
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            border-color: var(--hcc-gold);
            box-shadow: 0 8px 24px rgba(212, 175, 55, 0.15);
            transform: translateY(-5px);
        }

        .icon-box {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .icon-box i {
            color: var(--hcc-gold);
            font-size: 2rem;
        }

        .feature-card h4 {
            color: var(--hcc-blue);
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .feature-card ul {
            list-style: none;
            padding: 0;
            text-align: left;
            margin-top: 20px;
        }

        .feature-card li {
            padding: 8px 0;
            color: #555;
        }

        .feature-card li i {
            color: var(--hcc-blue);
            margin-right: 10px;
            font-size: 0.9rem;
        }

        /* Modals */
        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            background: linear-gradient(90deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
            color: white;
            border: none;
            border-radius: 16px 16px 0 0;
            padding: 2rem;
        }

        .modal-title {
            font-weight: 800;
            font-size: 1.4rem;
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

        .form-group-modal {
            margin-bottom: 20px;
        }

        .form-group-modal label {
            font-weight: 600;
            color: var(--hcc-blue);
            margin-bottom: 8px;
            display: block;
        }

        .form-group-modal input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group-modal input:focus {
            border-color: var(--hcc-blue);
            outline: none;
            box-shadow: 0 0 0 4px rgba(26, 58, 82, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--hcc-blue) 0%, var(--hcc-blue-light) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, var(--hcc-blue-light) 0%, var(--hcc-blue) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 58, 82, 0.3);
        }

        .modal-footer-text {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .modal-footer-text a {
            color: var(--hcc-blue);
            text-decoration: none;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-footer-text a:hover {
            color: var(--hcc-gold);
        }

        .info-badge {
            background: rgba(212, 175, 55, 0.15);
            color: var(--hcc-blue);
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-top: 6px;
            display: block;
        }

        .modal-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-custom">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a href="#" class="navbar-brand-text">
                <i class="fas fa-graduation-cap"></i>
                <span>Holy Cross College</span>
            </a>
            <ul class="nav-links">
                <?php if(auth()->guard()->check()): ?>
                <li>
                    <a href="<?php if(auth()->user()->isAdmin()): ?> <?php echo e(route('admin.dashboard')); ?> <?php else: ?> <?php echo e(route('user.dashboard')); ?> <?php endif; ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" onclick="return confirm('Are you sure you want to logout?')">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
                <?php else: ?>
                <li>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <h1>Holy Cross College</h1>
        <p class="subtitle">Facilities Reservation System</p>
        <p class="description">Book campus facilities with ease. Browse available spaces, check availability, and make your reservations online.</p>

        <?php if(session('success')): ?>
            <div class="alert-success-custom">
                <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(auth()->guard()->guest()): ?>
        <button class="cta-button" data-bs-toggle="modal" data-bs-target="#registerModal">
            <i class="fas fa-user-plus"></i> Get Started
        </button>
        <?php endif; ?>
    </div>

    <!-- Features Section -->
    <div class="features-section">
        <div class="container">
            <h2><i class="fas fa-info-circle"></i> About Our System</h2>
            <p class="subtitle-text">Holy Cross College Facilities Reservation Platform</p>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4>Easy Reservations</h4>
                        <p>Browse and reserve campus facilities with just a few clicks. Our intuitive interface makes scheduling simple and efficient.</p>
                        <ul>
                            <li><i class="fas fa-check"></i> Real-time availability</li>
                            <li><i class="fas fa-check"></i> Instant confirmations</li>
                            <li><i class="fas fa-check"></i> 24/7 access</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-building"></i>
                        </div>
                        <h4>Wide Range of Spaces</h4>
                        <p>From conference rooms and lecture halls to recreational facilities. Holy Cross College offers diverse venues.</p>
                        <ul>
                            <li><i class="fas fa-check"></i> Multiple locations</li>
                            <li><i class="fas fa-check"></i> Various capacities</li>
                            <li><i class="fas fa-check"></i> Modern amenities</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Secure & Reliable</h4>
                        <p>Your reservations are protected with secure authentication. Get instant notifications for all your bookings.</p>
                        <ul>
                            <li><i class="fas fa-check"></i> Secure login</li>
                            <li><i class="fas fa-check"></i> Email notifications</li>
                            <li><i class="fas fa-check"></i> Admin support</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php if($errors->any()): ?>
                        <div class="modal-error">
                            <i class="fas fa-exclamation-circle"></i> Login failed. Please check your credentials.
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('login')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="form-group-modal">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="your.email@user" required value="<?php echo e(old('email')); ?>">
                        </div>
                        <div class="form-group-modal">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>

                    <div class="modal-footer-text">
                        Don't have an account? 
                        <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal">
                            Sign Up
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-graduate"></i> Create Account
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php if($errors->any()): ?>
                        <div class="modal-error">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div><?php echo e($error); ?></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('register')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="form-group-modal">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="Enter your full name" required value="<?php echo e(old('name')); ?>">
                        </div>
                        <div class="form-group-modal">
                            <label for="register-email">Email Address</label>
                            <input type="email" id="register-email" name="email" placeholder="example@user" required value="<?php echo e(old('email')); ?>">
                            <span class="info-badge">Must end with <strong>@user</strong></span>
                        </div>
                        <div class="form-group-modal">
                            <label for="register-password">Password</label>
                            <input type="password" id="register-password" name="password" placeholder="Create a secure password" required>
                        </div>
                        <div class="form-group-modal">
                            <label for="register-password-confirm">Confirm Password</label>
                            <input type="password" id="register-password-confirm" name="password_confirmation" placeholder="Confirm your password" required>
                        </div>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-check-circle"></i> Create Account
                        </button>
                    </form>

                    <div class="modal-footer-text">
                        Already have an account? 
                        <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-show login modal if there are login errors
        document.addEventListener('DOMContentLoaded', function() {
            <?php if($errors->any()): ?>
                const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                loginModal.show();
            <?php endif; ?>
        });
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\my-project\resources\views/welcome.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SPMB Online - Sistem Pendaftaran Digital')</title>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --primary: #4A90E2;
            --primary-light: #87CEEB;
            --primary-very-light: #E3F2FD;
            --secondary: #6C63FF;
            --white: #FFFFFF;
            --light-blue: #F0F8FF;
            --text-dark: #2C3E50;
            --text-light: #7F8C8D;
            --gradient-blue: linear-gradient(135deg, #87CEEB 0%, #4A90E2 100%);
            --gradient-white-blue: linear-gradient(135deg, #FFFFFF 0%, #E3F2FD 100%);
        }

        body {
            font-family: 'Figtree', 'Segoe UI', sans-serif;
            background-color: var(--white);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Preloader */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--white);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .cloud-loader {
            width: 120px;
            height: 120px;
            position: relative;
        }

        .cloud-loader:before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 40px;
            background: var(--primary-light);
            border-radius: 40px;
            animation: floatCloud 2s ease-in-out infinite;
        }

        .cloud-loader:after {
            content: '';
            position: absolute;
            top: 25px;
            left: 20px;
            width: 40px;
            height: 40px;
            background: var(--primary-light);
            border-radius: 50%;
            box-shadow: 30px 0 0 0 var(--primary-light);
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes floatCloud {
            0%, 100% { transform: translate(-50%, -50%); }
            50% { transform: translate(-50%, -60%); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.8; }
            50% { opacity: 1; }
        }

        /* Header & Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(74, 144, 226, 0.1);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            background: var(--gradient-blue);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .navbar-nav .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            margin: 0 15px;
            position: relative;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary) !important;
        }

        .navbar-nav .nav-link:hover:after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--gradient-blue);
            border-radius: 2px;
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(to bottom, #FFFFFF 0%, #F0F8FF 100%);
            position: relative;
            overflow: hidden;
            padding-top: 120px;
        }

        .hero-section:before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 50%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" opacity="0.15"><path d="M400,300 Q550,150 650,300 Q750,450 600,500 Q450,550 300,450 Q150,350 250,250 Q350,150 400,300 Z" fill="%234A90E2"/></svg>') no-repeat;
            background-size: contain;
            background-position: right center;
        }

        .hero-section:after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(74, 144, 226, 0.05);
        }

        .hero-title {
            font-size: 3.2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            color: var(--text-dark);
        }

        .hero-title span {
            background: var(--gradient-blue);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 2rem;
            max-width: 500px;
        }

        .hero-image {
            position: relative;
            z-index: 2;
        }

        .cloud {
            position: absolute;
            background: white;
            border-radius: 100px;
            box-shadow: 0 10px 30px rgba(135, 206, 235, 0.2);
            animation: floatClouds 25s linear infinite;
        }

        .cloud-1 {
            width: 150px;
            height: 60px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .cloud-2 {
            width: 120px;
            height: 50px;
            top: 40%;
            right: 15%;
            animation-delay: 5s;
        }

        .cloud-3 {
            width: 100px;
            height: 40px;
            bottom: 30%;
            left: 20%;
            animation-delay: 10s;
        }

        @keyframes floatClouds {
            0% { transform: translateX(-100px); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateX(calc(100vw + 100px)); opacity: 0; }
        }

        /* Features Section */
        .features-section {
            padding: 100px 0;
            background: var(--light-blue);
            position: relative;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .section-title p {
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
            font-size: 1.1rem;
        }

        .feature-card {
            background: var(--white);
            border-radius: 20px;
            padding: 40px 30px;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid rgba(135, 206, 235, 0.2);
            box-shadow: 0 10px 30px rgba(135, 206, 235, 0.1);
            position: relative;
            overflow: hidden;
        }

        .feature-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-blue);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(135, 206, 235, 0.15);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: var(--gradient-blue);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            color: white;
            font-size: 28px;
        }

        .feature-card h4 {
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
        }

        /* How to Section */
        .how-to-section {
            padding: 100px 0;
            background: var(--white);
        }

        .step-card {
            text-align: center;
            padding: 40px 20px;
            position: relative;
            background: var(--white);
            border-radius: 15px;
            border: 1px solid rgba(135, 206, 235, 0.2);
            transition: all 0.3s ease;
        }

        .step-card:hover {
            background: var(--light-blue);
            transform: translateY(-5px);
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: var(--gradient-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 25px;
        }

        /* Contact Section */
        .contact-section {
            padding: 100px 0;
            background: var(--gradient-white-blue);
        }

        .contact-card {
            background: var(--white);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 30px rgba(135, 206, 235, 0.15);
        }

        /* Footer */
        .footer {
            background: var(--text-dark);
            color: var(--white);
            padding: 80px 0 20px;
        }

        .footer h5 {
            color: var(--primary-light);
            margin-bottom: 25px;
            font-weight: 600;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--primary-light);
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icons a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: var(--primary-light);
            transform: translateY(-3px);
        }

        /* Button Styles */
        .btn-primary-custom {
            background: var(--gradient-blue);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(74, 144, 226, 0.3);
        }

        .btn-outline-blue {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
            padding: 10px 28px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-blue:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 50px rgba(135, 206, 235, 0.2);
        }

        .modal-header {
            background: var(--gradient-white-blue);
            border-bottom: 1px solid rgba(135, 206, 235, 0.2);
            border-radius: 20px 20px 0 0;
            padding: 30px;
        }

        .modal-body {
            padding: 30px;
            background: var(--white);
        }

        .modal-footer {
            background: var(--light-blue);
            border-top: 1px solid rgba(135, 206, 235, 0.2);
            border-radius: 0 0 20px 20px;
            padding: 20px 30px;
        }

        .form-control {
            border: 1px solid rgba(135, 206, 235, 0.3);
            border-radius: 10px;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(135, 206, 235, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-section:before {
                opacity: 0.1;
            }

            .feature-card {
                margin-bottom: 30px;
            }
        }

        /* Cloud Animations */
        .floating-clouds {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .floating-cloud {
            position: absolute;
            background: white;
            border-radius: 50px;
            opacity: 0.1;
            animation: floatCloudsSlow 60s linear infinite;
        }

        @keyframes floatCloudsSlow {
            0% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-20px) translateX(20px); }
            50% { transform: translateY(-40px) translateX(0); }
            75% { transform: translateY(-20px) translateX(-20px); }
            100% { transform: translateY(0) translateX(0); }
        }
        @stack('styles')
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="cloud-loader"></div>
    </div>

    <!-- Floating Clouds Background -->
    <div class="floating-clouds">
        <div class="floating-cloud" style="width: 80px; height: 30px; top: 10%; left: 5%; animation-delay: 0s;"></div>
        <div class="floating-cloud" style="width: 60px; height: 25px; top: 30%; right: 10%; animation-delay: 10s;"></div>
        <div class="floating-cloud" style="width: 100px; height: 35px; bottom: 20%; left: 15%; animation-delay: 20s;"></div>
        <div class="floating-cloud" style="width: 70px; height: 28px; bottom: 40%; right: 20%; animation-delay: 30s;"></div>
    </div>

    @include('partials.awal.navbar')

    @yield('content')

    @include('partials.awal.footer')
    @include('partials.awal.modals')

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Preloader
        window.addEventListener('load', function() {
            const preloader = document.querySelector('.preloader');
            setTimeout(() => {
                preloader.style.opacity = '0';
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 300);
            }, 1000);
        });

        // Toggle password visibility for login modal
        document.getElementById('toggleLoginPassword')?.addEventListener('click', function() {
            const passwordInput = this.closest('.input-group').querySelector('input');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });

        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (navbar) {
                if (window.scrollY > 50) {
                    navbar.style.boxShadow = '0 4px 20px rgba(135, 206, 235, 0.15)';
                } else {
                    navbar.style.boxShadow = '0 2px 20px rgba(74, 144, 226, 0.1)';
                }
            }
        });

        // Create floating clouds dynamically
        function createClouds() {
            const cloudsContainer = document.querySelector('.floating-clouds');
            if (cloudsContainer) {
                for (let i = 0; i < 8; i++) {
                    const cloud = document.createElement('div');
                    cloud.className = 'floating-cloud';
                    cloud.style.width = `${Math.random() * 60 + 40}px`;
                    cloud.style.height = `${Math.random() * 20 + 15}px`;
                    cloud.style.top = `${Math.random() * 100}%`;
                    cloud.style.left = `${Math.random() * 100}%`;
                    cloud.style.opacity = `${Math.random() * 0.15 + 0.05}`;
                    cloud.style.animationDelay = `${Math.random() * 60}s`;
                    cloudsContainer.appendChild(cloud);
                }
            }
        }

        createClouds();

        // SweetAlert notifications for Laravel errors/success
        @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
        });
        @endif

        @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '{{ session('error') }}'
        });
        @endif

        @if ($errors->any())
        @php
            $errorMessages = '';
            foreach ($errors->all() as $error) {
                $errorMessages .= '<li>' . $error . '</li>';
            }
        @endphp

        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            html: `<ul style="text-align:left">{!! $errorMessages !!}</ul>`
        });
        @endif

        // Auto open modal if there are validation errors
        @if ($errors->has('login') || $errors->has('password'))
        document.addEventListener('DOMContentLoaded', function() {
            const loginModalEl = document.getElementById('loginModal');
            if (loginModalEl) {
                const loginModal = new bootstrap.Modal(loginModalEl);
                loginModal.show();
            }
        });
        @endif

        @if (
            $errors->has('name') ||
            $errors->has('username') ||
            $errors->has('email') ||
            $errors->has('password') ||
            $errors->has('password_confirmation')
        )

        document.addEventListener('DOMContentLoaded', function() {
            const registerModalEl = document.getElementById('registerModal');
            if (registerModalEl) {
                const registerModal = new bootstrap.Modal(registerModalEl);
                registerModal.show();
            }
        });
        @endif
    </script>
    @stack('scripts')
</body>
</html>

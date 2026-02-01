<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Siswa - SPMB Online')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary: #4A90E2;
            --primary-light: #87CEEB;
            --secondary: #6C63FF;
            --success: #2ecc71;
            --info: #3498db;
            --warning: #f1c40f;
            --danger: #e74c3c;
            --dark: #2C3E50;
            --light: #F0F8FF;
            --white: #ffffff;
            --gray-100: #f8f9fa;
            --gray-200: #eef2f7;
        }
        
        * { box-sizing: border-box; }

        html, body {
            height: 100vh;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
            font-family: 'Figtree', 'Poppins', sans-serif;
            overflow: hidden;
        }
        
        /* Unified Flex Layout */
        .app-wrapper {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        .sidebar {
            width: 280px;
            height: 100%;
            background: #ffffff;
            color: var(--dark);
            border-right: 1px solid #eef2f7;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: all 0.3s ease-in-out;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 25px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            flex-shrink: 0;
            border-bottom: 1px solid #f8f9fa;
        }
        
        .sidebar-menu {
            padding: 10px 15px;
            flex-grow: 1;
            overflow-y: auto;
            scrollbar-width: thin;
        }
        
        .sidebar-footer {
            flex-shrink: 0;
            padding: 20px 15px;
            border-top: 1px solid #f8f9fa;
        }
        
        .menu-item {
            padding: 12px 18px;
            color: #7f8c8d;
            text-decoration: none;
            display: block;
            transition: all 0.2s ease;
            margin-bottom: 5px;
            border-radius: 10px;
            font-weight: 500;
        }
        
        .menu-item:hover {
            background: var(--light);
            color: var(--primary);
        }
        
        .menu-item.active {
            background: var(--primary);
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.2);
        }
        
        .menu-icon {
            width: 24px;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .main-content {
            flex-grow: 1;
            height: 100%;
            overflow-y: auto;
            padding: 30px;
            background-color: #f4f7f6;
            position: relative;
        }
        
        .topbar {
            background: #fff;
            border-radius: 15px;
            padding: 15px 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            margin-bottom: 30px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        .btn-primary-custom {
            background: var(--gradient-blue, linear-gradient(135deg, #87CEEB 0%, #4A90E2 100%));
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.2);
        }
    </style>
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body>
    
    <div class="app-wrapper">
        @include('partials.sidebar-siswa')
        
        <main class="main-content" id="mainContent">
            @include('partials.navbar-siswa')
            
            <div class="page-content">
                @if(session('success'))
                <div class="d-none" id="flash-success" data-message="{{ session('success') }}"></div>
                @endif

                @if(session('error'))
                <div class="d-none" id="flash-error" data-message="{{ session('error') }}"></div>
                @endif
                
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
            
            <footer class="mt-5 text-center text-muted small pb-4">
                 <p>&copy; {{ date('Y') }} {{ $global_settings['nama_sekolah'] ?? 'SPMB Online' }}. All rights reserved.</p>
            </footer>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtns = document.querySelectorAll('.sidebarToggle, #sidebarToggle');
            
            toggleBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    if (window.innerWidth >= 992) {
                        sidebar.classList.toggle('collapsed');
                    } else {
                        sidebar.classList.toggle('show');
                    }
                });
            });

            // Alerts
            const successMsg = document.getElementById('flash-success');
            const errorMsg = document.getElementById('flash-error');

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            if (successMsg) {
                Toast.fire({
                    icon: 'success',
                    title: successMsg.getAttribute('data-message')
                });
            }

            if (errorMsg) {
                Toast.fire({
                    icon: 'error',
                    title: errorMsg.getAttribute('data-message')
                });
            }

            // Global Logout Confirmation
            window.confirmLogout = function(event) {
                if (event) event.preventDefault();
                const form = event ? event.target.closest('form') : document.getElementById('logout-form');
                
                Swal.fire({
                    title: 'Keluar Sistem?',
                    text: "Anda akan mengakhiri sesi pendaftaran ini.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#4A90E2',
                    cancelButtonColor: '#7F8C8D',
                    confirmButtonText: 'Ya, Keluar!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    borderRadius: '15px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            };
        });
    </script>
    @stack('scripts')
</body>
</html>

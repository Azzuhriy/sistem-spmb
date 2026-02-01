    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                @if(isset($global_settings['logo_sekolah']) && $global_settings['logo_sekolah'])
                    <img src="{{ asset('storage/' . $global_settings['logo_sekolah']) }}" alt="Logo" style="height: 48px; width: auto; object-fit: contain;">
                @else
                    <i class="fas fa-cloud text-primary"></i>
                @endif
                <span class="fw-bold">{{ $global_settings['nama_sekolah'] ?? 'SPMB ONLINE' }}</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-primary"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#howto">Cara Daftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                </ul>

                @guest
                <div class="d-flex gap-3">
                    <button class="btn-outline-blue" data-bs-toggle="modal" data-bs-target="#loginModal">
                        Login
                    </button>
                    <button class="btn-primary-custom" data-bs-toggle="modal" data-bs-target="#registerModal">
                        Daftar
                    </button>
                </div>
                @else
                <div class="d-flex gap-3">
                    <a href="{{ url('/dashboard') }}" class="btn-primary-custom text-decoration-none">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-outline-blue">
                            Logout
                        </button>
                    </form>
                </div>
                @endguest
            </div>
        </div>
    </nav>

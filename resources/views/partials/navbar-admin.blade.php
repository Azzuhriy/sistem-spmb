<!-- Top Navbar -->
<div class="top-navbar">
    <div class="d-flex justify-content-between align-items-center">
        
        <div class="d-flex align-items-center">
            <button class="btn btn-primary-custom d-lg-none me-3 burger-btn" type="button">
                <i class="bi bi-list"></i>
            </button>
            <!-- Desktop Toggle -->
            <button class="btn btn-light shadow-sm d-none d-lg-block me-3 link-dark" id="sidebarToggle" type="button">
                <i class="bi bi-list fs-5"></i>
            </button>
            <!-- Search Bar -->
            <div class="search-bar d-none d-md-block">
                <div class="input-group" style="min-width: 400px;">
                    <input type="text" class="form-control search-input" placeholder="Cari data siswa, pendaftaran...">
                    <button class="btn btn-link text-primary" type="button" style="text-decoration:none">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- User Profile & Notifications -->
        <div class="d-flex align-items-center gap-3">
            <!-- User Profile -->
            <div class="dropdown">
                <button class="btn btn-light d-flex align-items-center gap-2 p-1 pe-3 rounded-pill bg-white border-0 shadow-sm" type="button" data-bs-toggle="dropdown">
                    <div class="user-avatar rounded-circle overflow-hidden bg-light d-flex align-items-center justify-content-center border" style="width: 38px; height: 38px;">
                        @if(Auth::user()->foto_profil)
                        <img src="{{ asset('storage/'.Auth::user()->foto_profil) }}" alt="Avatar" class="w-100 h-100" style="object-fit: cover;">
                        @else
                        <i class="bi bi-person-fill text-secondary" style="font-size: 1.2rem;"></i>
                        @endif
                    </div>
                    <div class="user-info text-start d-none d-md-block">
                        <h6 style="font-size: 0.9rem; margin-bottom: 0;">{{ Auth::user()->name }}</h6>
                        <small style="font-size: 0.75rem;" class="text-muted">Administrator</small>
                    </div>
                    <i class="bi bi-chevron-down d-none d-md-block ms-1 text-muted small"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width: 200px;">
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.profil.index') }}">
                            <i class="bi bi-person me-2"></i>Profil Saya
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.pengaturan.index') }}">
                            <i class="bi bi-gear me-2"></i>Pengaturan
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" id="logout-form-nav-admin">
                            @csrf
                            <button type="button" onclick="confirmLogout(event)" class="dropdown-item text-danger w-100 text-start">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

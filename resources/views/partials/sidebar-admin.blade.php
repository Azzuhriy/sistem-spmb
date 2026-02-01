<div class="sidebar">
    <!-- Pinned Logo Area (Horizontal Layout) -->
    <div class="sidebar-logo">
        <div class="flex-shrink-0">
            @if (isset($global_settings['logo_sekolah']) && $global_settings['logo_sekolah'])
                <img src="{{ asset('storage/' . $global_settings['logo_sekolah']) }}" alt="Logo"
                    class="shadow-sm p-1 bg-white rounded-circle" style="height: 55px; width: 55px; object-fit: contain;">
            @else
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm"
                    style="width: 55px; height: 55px;">
                    <i class="bi bi-cloud-arrow-up fs-3 text-primary"></i>
                </div>
            @endif
        </div>
        <div class="overflow-hidden">
            <h5 class="fw-bold mb-0" style="color: #4361ee; font-size: 1rem; line-height: 1.2;">
                {{ $global_settings['nama_sekolah'] ?? 'SPMB Online' }}</h5>
            <p class="small text-muted mb-0 fw-medium" style="font-size: 0.7rem; letter-spacing: 0.3px;">Panel
                Administrator</p>
        </div>
    </div>

    <!-- Scrollable Menu Area -->
    <div class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}"
            class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-speedometer2 menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </div>
        </a>

        <div class="px-3 py-2 text-uppercase small fw-bold text-muted mt-3">Manajemen Data</div>

        <a href="{{ route('admin.akun-siswa.index') }}"
            class="menu-item {{ request()->routeIs('admin.akun-siswa.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-people-fill menu-icon"></i>
                <span class="menu-title">Kelola Akun Siswa</span>
            </div>
        </a>

        <a href="{{ route('admin.siswa.index') }}"
            class="menu-item {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-person-lines-fill menu-icon"></i>
                <span class="menu-title">Data Siswa</span>
            </div>
        </a>

        <a href="{{ route('admin.pendaftaran.index') }}"
            class="menu-item {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-file-text menu-icon"></i>
                <span class="menu-title">Pendaftaran</span>
            </div>
        </a>

        <a href="{{ route('admin.jurusan.index') }}"
            class="menu-item {{ request()->routeIs('admin.jurusan.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-building menu-icon"></i>
                <span class="menu-title">Jurusan</span>
            </div>
        </a>

        <a href="{{ route('admin.panitia.index') }}"
            class="menu-item {{ request()->routeIs('admin.panitia.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-person-badge menu-icon"></i>
                <span class="menu-title">Data Panitia</span>
            </div>
        </a>
        <div class="px-3 py-2 text-uppercase small fw-bold text-muted mt-3">Laporan & Analisis</div>

        <a href="{{ route('admin.laporan.index') }}"
            class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-file-earmark-bar-graph menu-icon"></i>
                <span class="menu-title">Laporan</span>
            </div>
        </a>

        <div class="px-3 py-2 text-uppercase small fw-bold text-muted mt-3">Pengaturan Sistem</div>

        <a href="{{ route('admin.pengaturan.index') }}"
            class="menu-item {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-sliders menu-icon"></i>
                <span class="menu-title">Pengaturan</span>
            </div>
        </a>
    </div>

    <!-- Pinned Footer Area (Logout) -->
    <div class="sidebar-footer">
        <div class="small fw-800 text-muted text-uppercase mb-3 ps-2" style="letter-spacing: 1px; font-size: 0.65rem;">Sesi Akun</div>
        <form method="POST" action="{{ route('logout') }}" id="logout-form">
            @csrf
            <button type="button" onclick="confirmLogout(event)"
                class="menu-item text-danger border-0 w-100 text-start m-0 d-flex align-items-center gap-3"
                style="background: rgba(231, 76, 60, 0.05); padding: 12px 18px; border-radius: 12px; transition: all 0.3s ease;">
                <div class="bg-danger bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </div>
                <span class="fw-bold" style="font-size: 0.9rem;">Keluar Sistem</span>
            </button>
        </form>
    </div>
</div>

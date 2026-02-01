    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="d-flex align-items-center gap-2">
                        @if(isset($global_settings['logo_sekolah']) && $global_settings['logo_sekolah'])
                            <img src="{{ asset('storage/' . $global_settings['logo_sekolah']) }}" alt="Logo" style="height: 35px; width: auto; object-fit: contain;">
                        @else
                            <i class="fas fa-cloud"></i>
                        @endif
                        <span>{{ $global_settings['nama_sekolah'] ?? 'SPMB ONLINE' }}</span>
                    </h5>
                    <p class="mt-3" style="opacity: 0.8;">
                        Sistem pendaftaran peserta didik baru yang modern, transparan, dan terintegrasi.
                    </p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 mb-4">
                    <h5>Menu</h5>
                    <ul class="footer-links list-unstyled">
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="#howto">Panduan</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4 mb-4">
                    <h5>Dokumen</h5>
                    <ul class="footer-links list-unstyled">
                        <li><a href="#">Persyaratan</a></li>
                        <li><a href="#">Jadwal</a></li>
                        <li><a href="#">Panduan</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4 mb-4">
                    <h5>Download App</h5>
                    <div class="mt-3">
                        <a href="#" class="btn btn-outline-light mb-2 w-100">
                            <i class="fab fa-google-play me-2"></i>Google Play
                        </a>
                        <a href="#" class="btn btn-outline-light w-100">
                            <i class="fab fa-app-store me-2"></i>App Store
                        </a>
                    </div>
                </div>
            </div>

            <hr style="border-color: rgba(255,255,255,0.1);">

            <div class="text-center pt-3" style="opacity: 0.7;">
                <p>&copy; {{ date('Y') }} {{ $global_settings['nama_sekolah'] ?? 'SPMB Online' }}. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

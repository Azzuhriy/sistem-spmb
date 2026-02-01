    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-title animate__animated animate__fadeInUp text-center mb-5">
                <h2>Hubungi Kami</h2>
                <p>Tim support kami siap membantu Anda 24/7</p>
            </div>

            <div class="row g-4 animate__animated animate__fadeInUp">
                <!-- Contact Info Column -->
                <div class="col-lg-5">
                    <div class="contact-card h-100 p-4 border-0" style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(74, 144, 226, 0.1);">
                        <h4 class="fw-bold mb-4 text-primary">Informasi Kontak</h4>
                        
                        <div class="d-flex align-items-center mb-4">
                            <div class="feature-icon me-3 mb-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; min-width: 50px; background: var(--gradient-blue); border-radius: 12px; color: white;">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Telepon</h6>
                                <p class="text-muted mb-0 small">{{ $global_settings['telepon_sekolah'] ?? '(021) 1234-5678' }}</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-4">
                            <div class="feature-icon me-3 mb-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; min-width: 50px; background: var(--gradient-blue); border-radius: 12px; color: white;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Email</h6>
                                <p class="text-muted mb-0 small">{{ $global_settings['email_sekolah'] ?? 'support@ppdbonline.id' }}</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <div class="feature-icon me-3 mb-0 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; min-width: 50px; background: var(--gradient-blue); border-radius: 12px; color: white;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold">Alamat</h6>
                                <p class="text-muted mb-0 small">{{ $global_settings['alamat_sekolah'] ?? 'Jl. Pendidikan No. 123, Jakarta' }}</p>
                            </div>
                        </div>

                        <hr class="my-4" style="opacity: 0.1;">
                        
                        <div class="social-icons justify-content-start d-flex gap-2">
                            <a href="#" class="shadow-sm d-flex align-items-center justify-content-center text-decoration-none" style="width: 40px; height: 40px; border-radius: 50%; background: #f0f8ff; color: #4A90E2;"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="shadow-sm d-flex align-items-center justify-content-center text-decoration-none" style="width: 40px; height: 40px; border-radius: 50%; background: #f0f8ff; color: #4A90E2;"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="shadow-sm d-flex align-items-center justify-content-center text-decoration-none" style="width: 40px; height: 40px; border-radius: 50%; background: #f0f8ff; color: #4A90E2;"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="shadow-sm d-flex align-items-center justify-content-center text-decoration-none" style="width: 40px; height: 40px; border-radius: 50%; background: #f0f8ff; color: #4A90E2;"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Maps Column -->
                <div class="col-lg-7">
                    <div class="map-container h-100 rounded-4 overflow-hidden border-0" style="min-height: 400px; box-shadow: 0 10px 30px rgba(74, 144, 226, 0.1);">
                        @if(isset($global_settings['maps_link']) && $global_settings['maps_link'])
                            <iframe 
                                src="{{ $global_settings['maps_link'] }}" 
                                width="100%" 
                                height="100%" 
                                style="border:0; min-height: 400px;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        @else
                            <div class="bg-light h-100 d-flex flex-column align-items-center justify-content-center text-center p-5">
                                <i class="fas fa-map-marked-alt text-muted fa-4x mb-3"></i>
                                <h5 class="text-muted">Peta belum tersedia</h5>
                                <p class="text-muted small">Silakan atur link Google Maps di menu Pengaturan Admin.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

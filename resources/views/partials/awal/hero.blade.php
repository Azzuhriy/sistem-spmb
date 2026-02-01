    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="cloud cloud-1"></div>
        <div class="cloud cloud-2"></div>
        <div class="cloud cloud-3"></div>

        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 animate__animated animate__fadeInLeft">
                    <h1 class="hero-title">
                        Selamat Datang di<br>
                        <span>{{ $global_settings['nama_sekolah'] ?? 'SPMB Online' }}</span>
                    </h1>
                    <p class="hero-subtitle">
                        Sistem penerimaan peserta didik baru berbasis digital yang modern, cepat, dan aman.
                        Daftar sekarang dan raih kesempatan belajar terbaik!
                    </p>

                    <div class="mt-4">
                        <button class="btn-primary-custom me-3" data-bs-toggle="modal" data-bs-target="#registerModal">
                            <i class="fas fa-cloud-upload-alt me-2"></i>Daftar Sekarang
                        </button>
                        <a href="#howto" class="btn-outline-blue text-decoration-none">
                            <i class="fas fa-play-circle me-2"></i>Cara Daftar
                        </a>
                    </div>

                    <div class="row mt-5 g-4">
                        <div class="col-4">
                            <div class="text-center p-3 bg-white rounded-4 shadow-sm">
                                <h3 class="text-primary fw-bold mb-1">{{ $global_stats['total_siswa'] ?? 0 }}</h3>
                                <p class="text-muted small mb-0">Siswa Terdaftar</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center p-3 bg-white rounded-4 shadow-sm">
                                <h3 class="text-primary fw-bold mb-1">{{ $global_stats['total_diterima'] ?? 0 }}</h3>
                                <p class="text-muted small mb-0">Siswa Diterima</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center p-3 bg-white rounded-4 shadow-sm">
                                <h3 class="text-primary fw-bold mb-1">{{ $global_stats['total_jurusan'] ?? 0 }}</h3>
                                <p class="text-muted small mb-0">Pilihan Jurusan</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 animate__animated animate__fadeInRight">
                    <div class="hero-image text-center">
                        @if(isset($global_settings['brosur']) && count($global_settings['brosur']) > 0)
                            <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                                <div class="carousel-indicators">
                                    @foreach($global_settings['brosur'] as $index => $brosur)
                                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}" aria-label="Slide {{ $index + 1 }}"></button>
                                    @endforeach
                                </div>
                                <div class="carousel-inner">
                                    @foreach($global_settings['brosur'] as $index => $brosur)
                                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}" data-bs-interval="3000">
                                            <img src="{{ asset('storage/' . $brosur) }}" class="d-block w-100" alt="Brosur {{ $index + 1 }}" style="max-height: 550px; object-fit: contain; filter: drop-shadow(0 15px 30px rgba(0,0,0,0.1));">
                                        </div>
                                    @endforeach
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon p-3 bg-dark bg-opacity-10 rounded-circle" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon p-3 bg-dark bg-opacity-10 rounded-circle" aria-hidden="true"></span>
                                </button>
                            </div>
                        @else
                            <img src="https://cdn.pixabay.com/photo/2018/09/27/09/22/artificial-intelligence-3706562_1280.png"
                                 alt="Education Illustration"
                                 class="img-fluid"
                                 style="max-height: 500px; filter: drop-shadow(0 20px 40px rgba(135, 206, 235, 0.3));">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

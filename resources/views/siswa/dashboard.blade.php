@extends('layouts.siswa')

@section('title', 'Dashboard - Portal Calon Siswa')

@section('content')
<!-- Top Header: Title & Breadcrumbs -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
            <i class="bi bi-grid-fill text-primary fs-4"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold" style="color: #4361ee;">Dashboard Beranda</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none small text-primary">Home</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">Dashboard</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Welcome Card -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden welcome-banner position-relative" 
             style="background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);">
            
            <div class="card-body p-4 p-md-5 position-relative d-flex align-items-center" style="z-index: 10;">
                <div class="row w-100 align-items-center">
                    <div class="col-md-9 text-white">
                        <h2 class="fw-bold mb-2 tracking-tight">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
                        <p class="opacity-75 mb-4 fw-light" style="max-width: 600px; font-size: 1rem;">
                            Wujudkan cita-citamu bersama <strong>{{ $global_settings['nama_sekolah'] ?? 'Sekolah Kami' }}</strong>. Mari lengkapi persyaratan pendaftaranmu hari ini!
                        </p>
                        <a href="{{ route('siswa.profil') }}" class="btn btn-white text-primary rounded-pill fw-bold shadow-sm px-4 py-2 bg-white border-0 hov-grow">
                            <i class="bi bi-person-badge-fill me-2"></i> Lengkapi Data Diri
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Status Pendaftaran Card -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-white border-0 py-4 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary rounded-2" style="width: 4px; height: 20px;"></div>
                    <h5 class="fw-bold mb-0">Status Pendaftaran</h5>
                </div>
            </div>
            <div class="card-body p-4">
                <!-- Visual Timeline (Redesigned to avoid text overlap) -->
                <div class="mx-auto py-4" style="max-width: 600px;">
                    <div class="position-relative mb-2">
                        <div class="progress" style="height: 4px; background-color: #f1f5f9; margin: 0 20px;">
                            @php
                                $progressVal = 0;
                                if ($pendaftaran) {
                                    if ($pendaftaran->status_pendaftaran == 'menunggu') $progressVal = 50;
                                    elseif (in_array($pendaftaran->status_pendaftaran, ['diterima', 'ditolak'])) $progressVal = 100;
                                    else $progressVal = 25;
                                }
                            @endphp
                            <div class="progress-bar {{ $pendaftaran && $pendaftaran->status_pendaftaran == 'ditolak' ? 'bg-danger' : 'bg-primary' }}"
                                style="width: {{ $progressVal }}%;"></div>
                        </div>

                        <!-- Step Icons -->
                        <div class="position-absolute top-50 start-0 translate-middle-y rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center bg-{{ $pendaftaran ? 'primary' : 'white' }}"
                            style="width: 40px; height:40px; z-index: 15; left: 0;">
                            <i class="bi bi-file-earmark-plus {{ $pendaftaran ? 'text-white' : 'text-muted' }} fs-6"></i>
                        </div>
                        
                        <div class="position-absolute top-50 start-50 translate-middle rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center bg-{{ $pendaftaran && $pendaftaran->status_pendaftaran != 'menunggu' && $pendaftaran->status_pendaftaran ? 'primary' : ($pendaftaran && $pendaftaran->status_pendaftaran == 'menunggu' ? 'warning' : 'white') }}"
                            style="width: 40px; height:40px; z-index: 15;">
                            <i class="bi bi-shield-check {{ $pendaftaran && $pendaftaran->status_pendaftaran == 'menunggu' ? 'text-dark' : ($pendaftaran && $pendaftaran->status_pendaftaran != 'menunggu' && $pendaftaran->status_pendaftaran ? 'text-white' : 'text-muted') }} fs-6"></i>
                        </div>

                        <div class="position-absolute top-50 start-100 translate-middle rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center bg-{{ $pendaftaran && $pendaftaran->status_pendaftaran == 'diterima' ? 'success' : ($pendaftaran && $pendaftaran->status_pendaftaran == 'ditolak' ? 'danger' : 'white') }}"
                            style="width: 40px; height:40px; z-index: 15;">
                            <i class="bi bi-award {{ $pendaftaran && in_array($pendaftaran->status_pendaftaran, ['diterima', 'ditolak']) ? 'text-white' : 'text-muted' }} fs-6"></i>
                        </div>
                    </div>
                    
                    <!-- Labels (Aligned with icons) -->
                    <div class="position-relative" style="height: 30px;">
                        <span class="small fw-bold text-dark text-uppercase position-absolute start-0 translate-middle-x mt-2" style="left: 0;">Pendaftaran</span>
                        <span class="small fw-bold text-dark text-uppercase position-absolute start-50 translate-middle-x mt-2">Verifikasi</span>
                        <span class="small fw-bold text-dark text-uppercase position-absolute start-100 translate-middle-x mt-2" style="left: 100%;">Hasil Seleksi</span>
                    </div>
                </div>

                <div class="status-indicator p-4 rounded-4 bg-light bg-opacity-50 border border-2 text-center mt-3">
                    @if ($pendaftaran)
                        @if ($pendaftaran->status_pendaftaran == 'menunggu')
                            <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-clock-history fs-3"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Berkas Dalam Antrean</h5>
                            <p class="text-muted small mb-0 mx-auto" style="max-width: 400px;">Sabar ya, tim panitia kami sedang mengecek kelengkapan data-mu. Pantau terus dashboard-mu!</p>
                        @elseif($pendaftaran->status_pendaftaran == 'diterima')
                            <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-patch-check-fill fs-3"></i>
                            </div>
                            <h5 class="fw-bold text-success mb-2">Selamat! Kamu Lolos Seleksi</h5>
                            <p class="text-muted small mb-0 mx-auto" style="max-width: 400px;">Selamat bergabung di jurusan <strong>{{ $pendaftaran->jurusan->nama_prodi }}</strong>. Persiapkan dirimu untuk langkah selanjutnya!</p>
                        @elseif($pendaftaran->status_pendaftaran == 'ditolak')
                            <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-x-circle-fill fs-3"></i>
                            </div>
                            <h5 class="fw-bold text-danger mb-2">Belum Berhasil</h5>
                            <p class="text-muted small mb-0 mx-auto" style="max-width: 400px;">Meskipun kali ini belum berhasil, jangan patah semangat ya. Teruslah mengejar mimpimu di tempat lain!</p>
                        @endif
                    @else
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-journal-plus fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Siap Untuk Daftar?</h5>
                        <p class="text-muted small mb-3">Lengkapi profil dan segera kirim pendaftaranmu sekarang.</p>
                        <a href="{{ route('siswa.pendaftaran.index') }}" class="btn btn-primary rounded-pill px-4 shadow-sm border-0">
                            <i class="bi bi-send-fill me-2"></i>Kirim Berkas Sekarang
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats & Info -->
    <div class="col-lg-4">
        <div class="row g-4">
            <!-- Data Diri Mini Card -->
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-header bg-white border-0 py-4 px-4 border-bottom">
                         <h6 class="fw-bold mb-0">Rangkuman Profil</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="flex-shrink-0">
                                @if(Auth::user()->foto_profil)
                                    <img src="{{ asset('storage/'.Auth::user()->foto_profil) }}" class="rounded-circle shadow-sm p-1 bg-white border" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center border" style="width: 60px; height: 60px;">
                                        <i class="bi bi-person text-secondary fs-3"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="ms-3 overflow-hidden">
                                <h6 class="fw-bold text-dark mb-1 text-truncate">{{ Auth::user()->name }}</h6>
                                <p class="small text-muted mb-0 text-truncate">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        
                        <div class="list-group list-group-flush border-top pt-2">
                            <div class="list-group-item px-0 border-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted small">NIS</span>
                                <span class="badge bg-light text-primary fw-bold rounded-pill px-3">{{ $siswa->nis ?? '-' }}</span>
                            </div>
                            <div class="list-group-item px-0 border-0 py-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted small">Asal Sekolah</span>
                                <span class="small fw-bold text-dark text-end ms-2">{{ $siswa->asalSekolah->nama_sekolah ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Progress Card -->
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-body p-4">
                        @php
                            $progressPrc = 0;
                            if($siswa) $progressPrc += 25;
                            if($siswa && $siswa->orangTua) $progressPrc += 25;
                            if($siswa && $siswa->dokumen->count() >= 3) $progressPrc += 25;
                            if($pendaftaran) $progressPrc += 25;
                        @endphp
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark mb-0">Langkah Persiapan</h6>
                            <span class="badge bg-{{ $progressPrc == 100 ? 'success' : 'primary' }} rounded-pill">{{ $progressPrc }}%</span>
                        </div>

                        <div class="progress rounded-pill mb-4" style="height: 6px; background-color: #f1f5f9;">
                            <div class="progress-bar {{ $progressPrc == 100 ? 'bg-success' : 'bg-primary' }}" 
                                 role="progressbar" style="width: {{ $progressPrc }}%"></div>
                        </div>

                        <div class="row g-2 text-center">
                            <div class="col-3">
                                <div class="p-2 rounded-3 {{ $siswa ? 'bg-success bg-opacity-10 text-success' : 'bg-light text-muted opacity-50' }}" 
                                     data-bs-toggle="tooltip" title="Lengkapi Biodata">
                                    <i class="bi bi-person-check fs-5"></i>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="p-2 rounded-3 {{ $siswa && $siswa->orangTua ? 'bg-success bg-opacity-10 text-success' : 'bg-light text-muted opacity-50' }}"
                                     data-bs-toggle="tooltip" title="Lengkapi Orang Tua">
                                    <i class="bi bi-people fs-5"></i>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="p-2 rounded-3 {{ $siswa && $siswa->dokumen->count() >= 3 ? 'bg-success bg-opacity-10 text-success' : 'bg-light text-muted opacity-50' }}"
                                     data-bs-toggle="tooltip" title="Unggah Dokumen">
                                    <i class="bi bi-cloud-check fs-5"></i>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="p-2 rounded-3 {{ $pendaftaran ? 'bg-success bg-opacity-10 text-success' : 'bg-light text-muted opacity-50' }}"
                                     data-bs-toggle="tooltip" title="Kirim Pendaftaran">
                                    <i class="bi bi-send-check fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .welcome-banner { border: none !important; }
    .tracking-tight { letter-spacing: -0.025em; }
    .status-indicator { border-style: solid !important; border-color: #f1f5f9 !important; }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endpush

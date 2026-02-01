@extends('layouts.admin')

@section('title', 'Dashboard Admin - SPMB Online')

@section('content')
<!-- Top Header: Title & Breadcrumbs -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
            @if(isset($global_settings['logo_sekolah']) && $global_settings['logo_sekolah'])
                <img src="{{ asset('storage/' . $global_settings['logo_sekolah']) }}" alt="Logo" style="width: 28px; height: 28px; object-fit: contain;">
            @else
                <i class="bi bi-grid-fill text-primary fs-4"></i>
            @endif
        </div>
        <div>
            <h4 class="mb-0 fw-bold" style="color: #4361ee;">Dashboard Overview</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none small text-primary">Home</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">Dashboard</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.siswa.index') }}" class="btn btn-primary-custom px-4 shadow-sm">
            <i class="bi bi-plus-circle me-2"></i>Tambah Siswa Manual
        </a>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-4 mb-4">
    <!-- Stat Item: Total Pendaftar -->
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 stats-card-gradient" 
             style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: white;">
            <div class="card-body p-4 position-relative">
                <div class="position-relative" style="z-index: 10;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="rounded-3 bg-white p-2 shadow-sm" style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-people fs-4" style="color: #ff9a9e;"></i>
                        </div>
                    </div>
                    <h6 class="text-white opacity-75 small fw-bold text-uppercase mb-2" style="letter-spacing: 0.5px; font-size: 0.75rem;">Total Pendaftar</h6>
                    <h2 class="fw-bold mb-0 display-6">{{ $totalPendaftar }}</h2>
                    <div class="small mt-2 text-white fw-medium">
                        <i class="bi bi-person-check me-1"></i> Total Pendaftar Masuk
                    </div>
                </div>
                <!-- Decorations -->
                <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 100px; height: 100px; top: -30px; right: -30px; z-index: 1;"></div>
                <div class="position-absolute rounded-circle bg-white opacity-5" style="width: 80px; height: 80px; bottom: -20px; right: -20px; z-index: 1;"></div>
            </div>
        </div>
    </div>
    
    <!-- Stat Item: Diterima -->
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 stats-card-gradient" 
             style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="card-body p-4 position-relative">
                <div class="position-relative" style="z-index: 10;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="rounded-3 bg-white p-2 shadow-sm" style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-check2-circle fs-4" style="color: #667eea;"></i>
                        </div>
                    </div>
                    <h6 class="text-white opacity-75 small fw-bold text-uppercase mb-2" style="letter-spacing: 0.5px; font-size: 0.75rem;">Diterima</h6>
                    <h2 class="fw-bold mb-0 display-6">{{ $totalDiterima }}</h2>
                    <div class="small mt-2 text-white fw-medium">
                        <i class="bi bi-award me-1"></i> Siswa Lulus Seleksi
                    </div>
                </div>
                <!-- Decorations -->
                <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 100px; height: 100px; top: -30px; right: -30px; z-index: 1;"></div>
                <div class="position-absolute rounded-circle bg-white opacity-5" style="width: 80px; height: 80px; bottom: -20px; right: -20px; z-index: 1;"></div>
            </div>
        </div>
    </div>
    
    <!-- Stat Item: Total Jurusan -->
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 stats-card-gradient" 
             style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
            <div class="card-body p-4 position-relative">
                <div class="position-relative" style="z-index: 10;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="rounded-3 bg-white p-2 shadow-sm" style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-building fs-4" style="color: #4facfe;"></i>
                        </div>
                    </div>
                    <h6 class="text-white opacity-75 small fw-bold text-uppercase mb-2" style="letter-spacing: 0.5px; font-size: 0.75rem;">Total Jurusan</h6>
                    <h2 class="fw-bold mb-0 display-6">{{ $totalJurusan }}</h2>
                    <div class="small mt-2 text-white fw-medium">
                        <i class="bi bi-bookmark-star me-1"></i> Program Studi Aktif
                    </div>
                </div>
                <!-- Decorations -->
                <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 100px; height: 100px; top: -30px; right: -30px; z-index: 1;"></div>
                <div class="position-absolute rounded-circle bg-white opacity-5" style="width: 80px; height: 80px; bottom: -20px; right: -20px; z-index: 1;"></div>
            </div>
        </div>
    </div>
    
    <!-- Stat Item: Akun Siswa -->
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100 stats-card-gradient" 
             style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <div class="card-body p-4 position-relative">
                <div class="position-relative" style="z-index: 10;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="rounded-3 bg-white p-2 shadow-sm" style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person-badge fs-4" style="color: #f5576c;"></i>
                        </div>
                    </div>
                    <h6 class="text-white opacity-75 small fw-bold text-uppercase mb-2" style="letter-spacing: 0.5px; font-size: 0.75rem;">Akun Siswa</h6>
                    <h2 class="fw-bold mb-0 display-6">{{ $totalSiswa }}</h2>
                    <div class="small mt-2 text-white fw-medium">
                        <i class="bi bi-patch-check me-1"></i> Siswa Registrasi
                    </div>
                </div>
                <!-- Decorations -->
                <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 100px; height: 100px; top: -30px; right: -30px; z-index: 1;"></div>
                <div class="position-absolute rounded-circle bg-white opacity-5" style="width: 80px; height: 80px; bottom: -20px; right: -20px; z-index: 1;"></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Chart Container -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Statistik Pendaftaran Per Jurusan</h5>
                <div class="small text-muted fst-italic">Klik label untuk menyaring</div>
            </div>
            <div class="card-body p-4">
                <div style="height: 350px;">
                    <canvas id="pendaftaranChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body p-0 pb-3">
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.siswa.index') }}" class="list-group-item list-group-item-action d-flex align-items-center p-3 border-0 rounded-4 mx-3 mb-2 hover-bg-primary-light transition-all">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-3 person-icon-box">
                            <i class="bi bi-person-plus-fill text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold small text-dark">Kelola Data Siswa</h6>
                            <small class="text-muted x-small">Tambah atau edit data calon siswa</small>
                        </div>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </a>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="list-group-item list-group-item-action d-flex align-items-center p-3 border-0 rounded-4 mx-3 mb-2 hover-bg-primary-light transition-all">
                        <div class="rounded-circle bg-success bg-opacity-10 p-2 me-3 person-icon-box">
                            <i class="bi bi-file-earmark-check-fill text-success"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold small text-dark">Verifikasi Dokumen</h6>
                            <small class="text-muted x-small">Cek berkas & status di menu Pendaftaran</small>
                        </div>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </a>



                    <a href="{{ route('admin.jurusan.index') }}" class="list-group-item list-group-item-action d-flex align-items-center p-3 border-0 rounded-4 mx-3 hover-bg-primary-light transition-all">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-2 me-3 person-icon-box">
                            <i class="bi bi-building-fill text-warning"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold small text-dark">Data Jurusan</h6>
                            <small class="text-muted x-small">Atur kuota dan prodi</small>
                        </div>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .stats-card-gradient { transition: transform 0.3s, box-shadow 0.3s; cursor: pointer; border: none !important; }
    .stats-card-gradient:hover { transform: translateY(-5px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.175) !important; }
    .transition-all { transition: all 0.2s ease-in-out; }
    .hover-bg-primary-light:hover { background-color: rgba(67, 97, 238, 0.05); }
    .x-small { font-size: 0.75rem; }
    .person-icon-box { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; }
</style>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('pendaftaranChart').getContext('2d');
        
        const labels = @json($chartLabels);
        const data = @json($chartData);
        const colors = [
            '#4361ee', '#3f37c9', '#4cc9f0', '#4895ef', '#457b9d', '#e63946', '#f72585', '#7209b7'
        ];

        // Create separate datasets for each jurusan to allow legend toggling
        const datasets = labels.map((label, index) => {
            return {
                label: label,
                data: labels.map((_, i) => i === index ? data[index] : 0),
                backgroundColor: colors[index % colors.length],
                borderRadius: 4,
                barPercentage: 0.8,
                categoryPercentage: 0.8,
            };
        });
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 12, family: 'Poppins' }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#2b2d42',
                        padding: 10,
                        cornerRadius: 6,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.raw;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        stacked: true, // Stacked so we don't see gaps
                        ticks: { stepSize: 1, color: '#94a3b8', font: { size: 11 } },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        stacked: true, // Stacked so we don't see gaps
                        ticks: { color: '#94a3b8', font: { size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush

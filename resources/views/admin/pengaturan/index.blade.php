@extends('layouts.admin')

@section('title', 'Pengaturan Sistem - SPMB Online')

@section('content')
    <div class="row">
        <div class="col-12">
            <!-- Header with Breadcrumbs -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm"
                        style="width: 45px; height: 45px;">
                        @if(isset($global_settings['logo_sekolah']) && $global_settings['logo_sekolah'])
                            <img src="{{ asset('storage/' . $global_settings['logo_sekolah']) }}" alt="Logo" style="width: 28px; height: 28px; object-fit: contain;">
                        @else
                            <i class="bi bi-gear-fill text-primary fs-4"></i>
                        @endif
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold" style="color: #4361ee;">Pengaturan Sistem</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"
                                        class="text-decoration-none small text-primary">Home</a></li>
                                <li class="breadcrumb-item active small" aria-current="page">Pengaturan</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 py-4 px-4 bg-glass">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary rounded-2 shadow-sm" style="width: 4px; height: 20px;"></div>
                        <h5 class="fw-bold mb-0">Informasi Sekolah</h5>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-4">
                            <!-- Left Side: Text Inputs -->
                            <div class="col-lg-7">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Nama Sekolah</label>
                                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-building text-primary"></i></span>
                                                <input type="text" name="nama_sekolah" class="form-control border-start-0 ps-0" placeholder="Masukkan nama sekolah" value="{{ $settings['nama_sekolah'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Alamat Sekolah</label>
                                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                <span class="input-group-text bg-white border-end-0 align-items-start pt-2"><i class="bi bi-geo-alt text-primary"></i></span>
                                                <textarea name="alamat_sekolah" class="form-control border-start-0 ps-0" rows="3" placeholder="Alamat lengkap sekolah">{{ $settings['alamat_sekolah'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Kode Pos</label>
                                            <input type="text" name="kode_pos_sekolah" class="form-control shadow-sm rounded-3" placeholder="Kode Pos" value="{{ $settings['kode_pos_sekolah'] ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Email Sekolah</label>
                                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-primary"></i></span>
                                                <input type="email" name="email_sekolah" class="form-control border-start-0 ps-0" placeholder="email@sekolah.sch.id" value="{{ $settings['email_sekolah'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Telepon Sekolah</label>
                                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-telephone text-primary"></i></span>
                                                <input type="text" name="telepon_sekolah" class="form-control border-start-0 ps-0" placeholder="(0XX) XXXXXXX" value="{{ $settings['telepon_sekolah'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Website Sekolah</label>
                                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-globe text-primary"></i></span>
                                                <input type="text" name="website_sekolah" class="form-control border-start-0 ps-0" placeholder="www.sekolah.sch.id" value="{{ $settings['website_sekolah'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label fw-bold small text-muted text-uppercase mb-2">Link Google Maps</label>
                                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                <span class="input-group-text bg-white border-end-0"><i
                                                        class="bi bi-map text-primary"></i></span>
                                                <input type="text" name="maps_link"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="https://goo.gl/maps/..."
                                                    value="{{ $settings['maps_link'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Side: Logo Upload -->
                            <div class="col-lg-5">
                                <div
                                    class="p-4 rounded-4 bg-light border border-dashed border-2 text-center h-100 d-flex flex-column justify-content-center align-items-center">
                                    <label class="form-label fw-bold small text-muted text-uppercase mb-3 w-100">Logo
                                        Sekolah</label>
                                    <div class="logo-preview-container mb-3 position-relative group">
                                        @if (isset($settings['logo_sekolah']) && $settings['logo_sekolah'])
                                            <div
                                                class="position-absolute top-0 end-0 p-2 opacity-0 group-hover-opacity-100 transition-all">
                                                <span class="badge bg-success shadow">Aktif</span>
                                            </div>
                                            <img src="{{ asset('storage/' . $settings['logo_sekolah']) }}" alt="Logo"
                                                id="imgPreview" class="img-fluid rounded-4 shadow-lg p-2 bg-white"
                                                style="max-height: 180px; min-width: 120px; object-fit: contain;">
                                        @else
                                            <div id="noLogo"
                                                class="rounded-4 bg-white shadow-sm p-4 d-flex flex-column align-items-center justify-content-center"
                                                style="width: 180px; height: 180px;">
                                                <i class="bi bi-image text-muted fs-1 mb-2"></i>
                                                <p class="small text-muted mb-0">Belum ada logo</p>
                                            </div>
                                            <img id="imgPreview" class="d-none img-fluid rounded-4 shadow-lg p-2 bg-white"
                                                style="max-height: 180px; min-width: 120px; object-fit: contain;">
                                        @endif
                                    </div>

                                    <div class="w-100">
                                        <input type="file" name="logo_sekolah" id="logoInput"
                                            class="form-control d-none">
                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm rounded-pill px-4 mb-2"
                                            onclick="document.getElementById('logoInput').click()">
                                            <i class="bi bi-cloud-upload me-2"></i>Pilih File Baru
                                        </button>
                                        <p class="x-small text-muted mb-0 mt-2">Format: JPG, PNG. Rekomendasi 1:1. Maks:
                                            2MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end align-items-center gap-3 mt-5 pt-4 border-top">
                            <button type="reset"
                                class="btn btn-light-custom rounded-pill px-4 fw-bold transition-all hov-grow">
                                Batalkan
                            </button>
                            <button type="submit"
                                class="btn btn-primary-custom rounded-pill px-5 fw-bold shadow-primary transition-all hov-grow">
                                <i class="bi bi-check-circle-fill me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 py-4 px-4 bg-glass">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary rounded-2 shadow-sm" style="width: 4px; height: 20px;"></div>
                            <h5 class="fw-bold mb-0">Brosur Sekolah (Carousel)</h5>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-4" onclick="document.getElementById('brosurInput').click()">
                            <i class="bi bi-plus-lg me-2"></i>Tambah Brosur
                        </button>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data" id="brosurForm">
                        @csrf
                        <input type="file" name="brosur[]" id="brosurInput" class="d-none" multiple onchange="this.form.submit()">
                    </form>

                    <div class="row g-4">
                        @php
                            $brosurFiles = json_decode($settings['brosur'] ?? '[]', true);
                        @endphp
                        
                        @forelse ($brosurFiles as $file)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="position-relative brochure-card group">
                                    <img src="{{ asset('storage/' . $file) }}" class="img-fluid rounded-4 shadow-sm border p-1 bg-white" 
                                         style="height: 200px; width: 100%; object-fit: cover;">
                                    <div class="position-absolute top-0 end-0 p-2 opacity-0 group-hover-opacity-100 transition-all">
                                        <button type="button" class="btn btn-danger btn-sm rounded-circle shadow" onclick="deleteBrosur('{{ $file }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <div class="bg-light rounded-4 p-5 d-inline-block">
                                    <i class="bi bi-images text-muted fs-1 mb-3"></i>
                                    <p class="text-muted mb-0">Belum ada brosur yang diunggah.</p>
                                    <small class="text-muted">Brosur akan tampil sebagai carousel di halaman depan.</small>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .bg-glass {
            background: rgba(255, 255, 255, 0.7) !important;
            backdrop-filter: blur(10px);
        }

        .border-dashed {
            border-style: dashed !important;
            border-color: #dee2e6 !important;
        }

        .hover-shadow:hover {
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.1) !important;
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        .hov-grow:hover {
            transform: scale(1.02);
        }

        .shadow-primary {
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .x-small {
            font-size: 0.7rem;
        }

        .group:hover .group-hover-opacity-100 {
            opacity: 1 !important;
        }

        .btn-light-custom {
            background-color: #f8f9fa;
            border-color: #eee;
            color: #666;
        }

        .btn-light-custom:hover {
            background-color: #e9ecef;
        }
    </style>
@endsection

@push('scripts')
    <script>
        document.getElementById('logoInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('imgPreview');
                    const noLogo = document.getElementById('noLogo');

                    preview.src = event.target.result;
                    preview.classList.remove('d-none');

                    if (noLogo) {
                        noLogo.classList.add('d-none');
                    }
                }
                reader.readAsDataURL(file);
            }
        });
        // Delete brochure via AJAX
        function deleteBrosur(path) {
            Swal.fire({
                title: 'Hapus Brosur?',
                text: "Foto brosur ini akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('{{ route("admin.pengaturan.delete-brosur") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ path: path })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Terhapus!', 'Brosur berhasil dihapus.', 'success').then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire('Gagal!', data.message || 'Terjadi kesalahan.', 'error');
                        }
                    });
                }
            });
        }
    </script>
@endpush

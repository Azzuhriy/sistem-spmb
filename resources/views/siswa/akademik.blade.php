@extends('layouts.siswa')

@section('title', 'Data Akademik - SPMB Online')

@section('content')
<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
            <i class="bi bi-trophy-fill text-primary fs-4"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold" style="color: #4361ee;">Data Akademik & Prestasi</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('siswa.dashboard') }}" class="text-decoration-none small text-primary">Home</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">Akademik</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-4 px-4 bg-glass border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary rounded-2 shadow-sm" style="width: 4px; height: 20px;"></div>
                    <h5 class="fw-bold mb-0">Kualifikasi Akademik</h5>
                </div>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('siswa.akademik.store') }}" method="POST">
                    @csrf
                    
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="form-group mb-4">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Nilai Rata-Rata Rapor (SMT 1-5)</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                     <span class="input-group-text bg-white border-0 px-3"><i class="bi bi-calculator-fill text-primary fs-5"></i></span>
                                     <input type="number" step="0.01" min="0" max="100" name="nilai_rata_rata" class="form-control border-0 bg-light-soft py-2 px-3 ps-0" 
                                        value="{{ $akademik->nilai_rata_rata ?? old('nilai_rata_rata') }}" required placeholder="Contoh: 85.50">
                                </div>
                                <div class="form-text small mt-2 opacity-75">
                                    <i class="bi bi-info-circle me-1 text-primary"></i> Gunakan tanda titik (.) untuk pecahan desimal.
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-3 d-flex align-items-center">
                                    Riwayat Prestasi & Keahlian
                                    <span class="badge bg-light text-muted fw-normal ms-2 border px-2">Opsional</span>
                                </label>
                                <div class="p-4 rounded-4 bg-light bg-opacity-50 border border-dashed border-2">
                                    <textarea name="prestasi" class="form-control border-0 bg-white shadow-sm p-4 rounded-4" rows="6" 
                                        placeholder="Tuliskan prestasi yang pernah diraih, seperti:
1. Juara 1 Lomba Matematika Tingkat Kota (2024)
2. Ketua OSIS di Sekolah Asal
3. Sertifikat Kompetensi ICT
...">{{ $akademik->prestasi ?? old('prestasi') }}</textarea>
                                </div>
                                <p class="small text-muted mt-3 mb-0">Cantumkan prestasi terbaik Anda untuk menambah poin pertimbangan seleksi jalur prestasi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center gap-3 mt-5 pt-4 border-top">
                        <a href="{{ route('siswa.dashboard') }}" class="btn btn-light-custom rounded-pill px-4 fw-bold transition-all hov-grow">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-5 fw-bold shadow-primary transition-all hov-grow">
                            <i class="bi bi-check2-circle me-2"></i>Simpan Akademik
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-soft { background-color: #f8fafc; }
    .bg-light-soft:focus { background-color: #fff; box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.1) !important; color: #333; }
    .btn-light-custom { background-color: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
    .btn-light-custom:hover { background-color: #e2e8f0; color: #334155; }
</style>
@endsection

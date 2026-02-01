@extends('layouts.siswa')

@section('title', 'Asal Sekolah - SPMB Online')

@section('content')
<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
            <i class="bi bi-building-fill text-primary fs-4"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold" style="color: #4361ee;">Informasi Asal Sekolah</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('siswa.dashboard') }}" class="text-decoration-none small text-primary">Home</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">Asal Sekolah</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-4 px-4 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary rounded-2" style="width: 4px; height: 20px;"></div>
                    <h5 class="fw-bold mb-0">Data Sekolah Sebelumnya</h5>
                </div>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('siswa.asal-sekolah.store') }}" method="POST">
                    @csrf
                    
                    <div class="row g-4">
                         <div class="col-md-12">
                            <div class="form-group border-bottom pb-4 mb-2">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Nama Sekolah Asal</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-0"><i class="bi bi-mortarboard text-primary"></i></span>
                                    <input type="text" name="nama_sekolah" class="form-control border-0 bg-light-soft py-2 px-3 ps-0" 
                                        value="{{ $asalSekolah->nama_sekolah ?? old('nama_sekolah') }}" required placeholder="Masukkan nama sekolah lengkap">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mt-lg-0">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Status Sekolah</label>
                                <select name="status_sekolah" class="form-select shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3" required>
                                    <option value="">Pilih Status...</option>
                                    <option value="Negeri" {{ ($asalSekolah->status_sekolah ?? '') == 'Negeri' ? 'selected' : '' }}>Negeri (Sekolah Pemerintah)</option>
                                    <option value="Swasta" {{ ($asalSekolah->status_sekolah ?? '') == 'Swasta' ? 'selected' : '' }}>Swasta (Sekolah Yayasan)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 mt-md-0">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Tahun Kelulusan</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-0"><i class="bi bi-calendar-check text-primary"></i></span>
                                    <input type="number" name="tahun_lulus" class="form-control border-0 bg-light-soft py-2 px-3 ps-0" 
                                        value="{{ $asalSekolah->tahun_lulus ?? old('tahun_lulus') }}" required placeholder="Contoh: 2024">
                                </div>
                            </div>
                        </div>

                         <div class="col-12 mt-4">
                            <div class="form-group bg-light bg-opacity-50 p-3 rounded-3 border border-1">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">NPSN (Opsional)</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-0"><i class="bi bi-key text-primary"></i></span>
                                    <input type="text" name="npsn" class="form-control border-0 bg-light-soft py-2 px-3 ps-0" 
                                        value="{{ $asalSekolah->npsn ?? old('npsn') }}" placeholder="Masukkan 8 digit NPSN jika ada">
                                </div>
                                <small class="text-muted mt-2 d-block small">NPSN mempermudah penarikan data pokok pendidikan.</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center gap-3 mt-5 pt-4 border-top">
                        <a href="{{ route('siswa.dashboard') }}" class="btn btn-light-custom rounded-pill px-4 fw-bold transition-all hov-grow">
                            Kembali Ke Home
                        </a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-5 fw-bold shadow-primary transition-all hov-grow">
                            <i class="bi bi-save2-fill me-2"></i>Simpan Perubahan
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

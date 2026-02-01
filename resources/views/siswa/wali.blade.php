@extends('layouts.siswa')

@section('title', 'Data Wali - PPDB Online')

@section('content')
<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
            <i class="bi bi-person-badge-fill text-primary fs-4"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold" style="color: #4361ee;">Data Wali</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('siswa.dashboard') }}" class="text-decoration-none small text-primary">Home</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">Data Wali</li>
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
                    <h5 class="fw-bold mb-0 text-dark">Informasi Wali Siswa <small class="text-muted fw-normal ms-2">(Opsional)</small></h5>
                </div>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('siswa.wali.store') }}" method="POST">
                    @csrf
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group border-bottom pb-4 mb-2">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Nama Lengkap Wali</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-0"><i class="bi bi-person text-primary"></i></span>
                                    <input type="text" name="nama_wali" class="form-control border-0 bg-light-soft py-2 px-3 ps-0" 
                                        value="{{ $wali->nama_wali ?? old('nama_wali') }}" placeholder="Contoh: Budi Santoso">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group border-bottom pb-4 mb-2">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">NIK Wali</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-0"><i class="bi bi-card-text text-primary"></i></span>
                                    <input type="text" name="nik_wali" class="form-control border-0 bg-light-soft py-2 px-3 ps-0" 
                                        value="{{ $wali->nik_wali ?? old('nik_wali') }}" placeholder="NIK 16 digit">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mt-lg-0">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Pekerjaan Wali</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-0 px-3"><i class="bi bi-briefcase text-primary"></i></span>
                                    <input type="text" name="pekerjaan_wali" class="form-control border-0 bg-light-soft py-2 px-3 ps-0" 
                                        value="{{ $wali->pekerjaan_wali ?? old('pekerjaan_wali') }}" placeholder="Pekerjaan saat ini">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mt-md-0">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">No. HP / WhatsApp Wali</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-0 px-3"><i class="bi bi-whatsapp text-success"></i></span>
                                    <input type="text" name="no_hp_wali" class="form-control border-0 bg-light-soft py-2 ps-0" 
                                        value="{{ $wali->no_hp_wali ?? old('no_hp_wali') }}" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center gap-3 mt-5 pt-4 border-top">
                        <button type="reset" class="btn btn-light-custom rounded-pill px-4 fw-bold transition-all hov-grow">
                            Bersihkan Form
                        </button>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-5 fw-bold shadow-primary transition-all hov-grow">
                            <i class="bi bi-check2-circle me-2"></i>Simpan Data Wali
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

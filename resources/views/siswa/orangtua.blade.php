@extends('layouts.siswa')

@section('title', 'Data Orang Tua - SPMB Online')

@section('content')
<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
            <i class="bi bi-people-fill text-primary fs-4"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold" style="color: #4361ee;">Data Orang Tua Kandung</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('siswa.dashboard') }}" class="text-decoration-none small text-primary">Home</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">Data Orang Tua</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <form action="{{ route('siswa.orangtua.store') }}" method="POST">
            @csrf
            
            <div class="row g-4">
                <!-- Data Ayah -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100">
                        <div class="card-header bg-white border-0 py-4 px-4 bg-glass border-bottom d-flex align-items-center gap-3">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 35px; height: 35px;">
                                <i class="bi bi-gender-male text-white"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Informasi Ayah</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group border-bottom pb-3">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">Nama Lengkap Ayah</label>
                                        <input type="text" name="nama_ayah" class="form-control border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm" 
                                            value="{{ $orangTua->nama_ayah ?? old('nama_ayah') }}" required placeholder="Nama sesuai KTP">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group border-bottom pb-3">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">NIK Ayah</label>
                                        <input type="text" name="nik_ayah" class="form-control border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm" 
                                            value="{{ $orangTua->nik_ayah ?? old('nik_ayah') }}" required placeholder="NIK 16 digit">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">Pekerjaan</label>
                                        <input type="text" name="pekerjaan_ayah" class="form-control border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm" 
                                            value="{{ $orangTua->pekerjaan_ayah ?? old('pekerjaan_ayah') }}" required placeholder="Contoh: PNS, Buruh">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">Pendidikan</label>
                                        <input type="text" name="pendidikan_ayah" class="form-control border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm" 
                                            value="{{ $orangTua->pendidikan_ayah ?? old('pendidikan_ayah') }}" required placeholder="Contoh: SMA, S1">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">No. HP / WhatsApp</label>
                                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                            <span class="input-group-text bg-white border-0 px-3"><i class="bi bi-whatsapp text-success"></i></span>
                                            <input type="text" name="no_hp_ayah" class="form-control border-0 bg-light-soft py-2 ps-0" 
                                                value="{{ $orangTua->no_hp_ayah ?? old('no_hp_ayah') }}" required placeholder="08xxxxxxxxxx">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">Pendapatan Per Bulan</label>
                                        <select name="pendapatan_ayah" class="form-select border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm" required>
                                            <option value="" disabled selected>Pilih...</option>
                                            @foreach(['Kurang dari Rp 500.000', 'Rp 500.000 - Rp 999.999', 'Rp 1.000.000 - Rp 1.999.999', 'Rp 2.000.000 - Rp 4.999.999', 'Rp 5.000.000 - Rp 20.000.000', 'Lebih dari Rp 20.000.000', 'Tidak Berpenghasilan'] as $pnd)
                                                <option value="{{ $pnd }}" {{ ($orangTua->pendapatan_ayah ?? old('pendapatan_ayah')) == $pnd ? 'selected' : '' }}>{{ $pnd }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Ibu -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100">
                        <div class="card-header bg-white border-0 py-4 px-4 bg-glass border-bottom d-flex align-items-center gap-3">
                            <div class="bg-danger bg-opacity-75 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 35px; height: 35px;">
                                <i class="bi bi-gender-female text-white"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Informasi Ibu</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group border-bottom pb-3">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">Nama Lengkap Ibu</label>
                                        <input type="text" name="nama_ibu" class="form-control border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm" 
                                            value="{{ $orangTua->nama_ibu ?? old('nama_ibu') }}" required placeholder="Nama sesuai KTP">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group border-bottom pb-3">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">NIK Ibu</label>
                                        <input type="text" name="nik_ibu" class="form-control border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm" 
                                            value="{{ $orangTua->nik_ibu ?? old('nik_ibu') }}" required placeholder="NIK 16 digit">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">Pekerjaan</label>
                                        <input type="text" name="pekerjaan_ibu" class="form-control border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm" 
                                            value="{{ $orangTua->pekerjaan_ibu ?? old('pekerjaan_ibu') }}" required placeholder="Contoh: IRT, Pegawai">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">Pendidikan</label>
                                        <input type="text" name="pendidikan_ibu" class="form-control border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm" 
                                            value="{{ $orangTua->pendidikan_ibu ?? old('pendidikan_ibu') }}" required placeholder="Contoh: SMA, D3">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">No. HP / WhatsApp</label>
                                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                            <span class="input-group-text bg-white border-0 px-3"><i class="bi bi-whatsapp text-success"></i></span>
                                            <input type="text" name="no_hp_ibu" class="form-control border-0 bg-light-soft py-2 ps-0" 
                                                value="{{ $orangTua->no_hp_ibu ?? old('no_hp_ibu') }}" required placeholder="08xxxxxxxxxx">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label fw-bold small text-muted text-uppercase mb-2">Pendapatan Per Bulan</label>
                                        <select name="pendapatan_ibu" class="form-select border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm" required>
                                            <option value="" disabled selected>Pilih...</option>
                                            @foreach(['Kurang dari Rp 500.000', 'Rp 500.000 - Rp 999.999', 'Rp 1.000.000 - Rp 1.999.999', 'Rp 2.000.000 - Rp 4.999.999', 'Rp 5.000.000 - Rp 20.000.000', 'Lebih dari Rp 20.000.000', 'Tidak Berpenghasilan'] as $pnd)
                                                <option value="{{ $pnd }}" {{ ($orangTua->pendapatan_ibu ?? old('pendapatan_ibu')) == $pnd ? 'selected' : '' }}>{{ $pnd }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mb-5">
                    <div class="d-flex justify-content-end align-items-center gap-3 mt-4 pt-4 border-top">
                        <a href="{{ route('siswa.dashboard') }}" class="btn btn-light-custom rounded-pill px-4 fw-bold transition-all hov-grow">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-5 fw-bold shadow-primary transition-all hov-grow">
                            <i class="bi bi-check-circle-fill me-2"></i>Simpan Data Orang Tua
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .bg-light-soft { background-color: #f8fafc; }
    .bg-light-soft:focus { background-color: #fff; box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.1) !important; color: #333; }
    .btn-light-custom { background-color: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
    .btn-light-custom:hover { background-color: #e2e8f0; color: #334155; }
</style>
@endsection

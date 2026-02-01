@extends('layouts.siswa')

@section('title', 'Identitas Diri - PPDB Online')

@section('content')
<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
            <i class="bi bi-person-bounding-box text-primary fs-4"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold" style="color: #4361ee;">Identitas Lengkap</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('siswa.dashboard') }}" class="text-decoration-none small text-primary">Home</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">Profil Saya</li>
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
                    <h5 class="fw-bold mb-0">Informasi Pribadi Siswa</h5>
                </div>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <form action="{{ $siswa ? route('siswa.profil.update') : route('siswa.profil.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Foto Profile & Akun Info -->
                    <div class="p-4 rounded-4 bg-light bg-opacity-50 border border-dashed border-2 mb-5">
                        <div class="row align-items-center">
                            <div class="col-lg-2 text-center mb-3 mb-lg-0">
                                <div class="position-relative d-inline-block">
                                    @if (Auth::user()->foto_profil)
                                        <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" id="preview-foto" alt="Foto Profil"
                                            class="img-fluid rounded-circle shadow p-1 bg-white border"
                                            style="width: 120px; height: 120px; object-fit: cover;">
                                    @else
                                        <div id="placeholder-foto" class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow text-secondary border"
                                            style="width: 120px; height: 120px;">
                                            <i class="bi bi-person-fill" style="font-size: 3rem; opacity: 0.3;"></i>
                                        </div>
                                        <img id="preview-foto" class="d-none img-fluid rounded-circle shadow p-1 bg-white border" style="width: 120px; height: 120px; object-fit: cover;">
                                    @endif
                                    <button type="button" class="btn btn-primary btn-sm rounded-circle position-absolute bottom-0 end-0 shadow-sm" 
                                            onclick="document.getElementById('foto_profil').click()" style="width: 32px; height: 32px; padding: 0;">
                                        <i class="bi bi-camera-fill"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-lg-10">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <h6 class="fw-bold text-dark mb-1">Pas Foto & Kredensial</h6>
                                        <p class="small text-muted mb-3">Gunakan foto formal (latar merah/biru) untuk akreditasi ijazah.</p>
                                        <input type="file" class="form-control d-none" id="foto_profil" name="foto_profil" accept="image/*">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="small fw-bold text-muted text-uppercase mb-2">Username Sistem</label>
                                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-at text-primary"></i></span>
                                                <input type="text" class="form-control border-start-0 ps-0 bg-white" value="{{ $user->username }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="small fw-bold text-muted text-uppercase mb-2">Alamat Email</label>
                                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-primary"></i></span>
                                                <input type="text" class="form-control border-start-0 ps-0 bg-white" value="{{ $user->email }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Biodata -->
                    <div class="row g-4">
                        <div class="col-12">
                            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                                <span class="bg-primary bg-opacity-10 text-primary rounded-pill p-1 px-3 me-2 small">1</span>
                                Data Utama
                            </h6>
                        </div>
                        <div class="col-md-4 d-none">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">NIS (Otomatis)</label>
                                <input type="text" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3"
                                    value="{{ $siswa->nis ?? 'Akan digenerate otomatis' }}" readonly
                                    placeholder="NIS akan muncul setelah simpan">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">NISN</label>
                                <input type="text" name="nisn" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3"
                                    value="{{ $siswa->nisn ?? old('nisn') }}" required
                                    placeholder="Masukkan NISN anda">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">NIK (Sesuai KK)</label>
                                <input type="text" name="nik" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3"
                                    value="{{ $siswa->nik ?? old('nik') }}" required
                                    placeholder="Masukkan NIK 16 digit">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Nama Lengkap Sesuai Ijazah</label>
                                <input type="text" name="nama_siswa" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3"
                                    value="{{ $siswa->nama_siswa ?? $user->name }}" required
                                    placeholder="Gunakan HURUF KAPITAL untuk kejelasan">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3" required>
                                    <option value="">Pilih...</option>
                                    <option value="L" {{ ($siswa->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ ($siswa->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Agama</label>
                                <select name="agama" class="form-select shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3" required>
                                    <option value="">Pilih...</option>
                                    @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agm)
                                        <option value="{{ $agm }}" {{ ($siswa->agama ?? '') == $agm ? 'selected' : '' }}>{{ $agm }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3"
                                    value="{{ $siswa->tempat_lahir ?? old('tempat_lahir') }}" required
                                    placeholder="Kota Kelahiran">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3"
                                    value="{{ $siswa->tanggal_lahir ?? old('tanggal_lahir') }}" required>
                            </div>
                        </div>

                        <div class="col-12 mt-5">
                            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                                <span class="bg-primary bg-opacity-10 text-primary rounded-pill p-1 px-3 me-2 small">2</span>
                                Alamat Domisili & Kontak
                            </h6>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Alamat Rumah Lengkap</label>
                                <textarea name="alamat" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3" rows="3" 
                                    required placeholder="Nama Jalan, No. Rumah, RT/RW, Dusun">{{ $siswa->alamat ?? old('alamat') }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3"
                                    value="{{ $siswa->kecamatan ?? old('kecamatan') }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Kabupaten / Kota</label>
                                <input type="text" name="kabupaten" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3"
                                    value="{{ $siswa->kabupaten ?? old('kabupaten') }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Provinsi</label>
                                <input type="text" name="provinsi" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3"
                                    value="{{ $siswa->provinsi ?? old('provinsi') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-control shadow-sm border-0 bg-light-soft py-2 px-3 rounded-3"
                                    value="{{ $siswa->kode_pos ?? old('kode_pos') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold small text-muted text-uppercase mb-2">No. HP Aktif (WhatsApp)</label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-white border-0"><i class="bi bi-whatsapp text-success"></i></span>
                                    <input type="text" name="no_hp" class="form-control border-0 bg-light-soft py-2"
                                        value="{{ $siswa->no_hp ?? old('no_hp') }}" required
                                        placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center gap-3 mt-5 pt-4 border-top">
                        <button type="reset" class="btn btn-light-custom rounded-pill px-4 fw-bold transition-all hov-grow">
                            Bersihkan Input
                        </button>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-5 fw-bold shadow-primary transition-all hov-grow">
                            <i class="bi bi-save2-fill me-2"></i>Simpan Identitas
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

@push('scripts')
<script>
    document.getElementById('foto_profil').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.getElementById('preview-foto');
                const placeholder = document.getElementById('placeholder-foto');
                
                preview.src = event.target.result;
                preview.classList.remove('d-none');
                
                if (placeholder) {
                    placeholder.classList.add('d-none');
                }
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush

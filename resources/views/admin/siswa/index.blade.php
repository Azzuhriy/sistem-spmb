@extends('layouts.admin')

@section('title', 'Data Siswa')

@push('styles')
<style>
    .custom-pills .nav-link {
        color: #64748b;
        font-weight: 500;
        border-radius: 10px;
        padding: 10px 20px;
        transition: all 0.3s;
        border: 1px solid transparent;
    }
    .custom-pills .nav-link.active {
        background-color: #4361ee !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
    }
    .custom-pills .nav-link:hover:not(.active) {
        background-color: rgba(67, 97, 238, 0.05);
        color: #4361ee;
    }
    .border-bottom-focus {
        border-bottom: 2px solid transparent;
        transition: border-color 0.3s;
    }
    .form-floating > .form-control {
        padding-top: 2rem !important; /* Increased from 1.725rem */
        padding-bottom: 0.5rem !important;
        height: 3.85rem !important;
        line-height: 1.5;
    }
    .form-floating > label {
        padding-top: 1rem !important;
        padding-left: 1rem !important;
        transition: transform 0.2s ease-in-out, opacity 0.2s ease-in-out;
    }
    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label {
        transform: scale(0.70) translateY(-1.1rem) translateX(0.15rem) !important; /* Lifted even higher (-1.1rem) and slightly smaller (0.70) */
        opacity: 1; /* More visible */
        color: #4361ee;
        font-weight: 800; /* Extra bold for clarity */
        background-color: white; /* Add background to avoid clashing with border if any */
        padding: 0 5px;
        height: auto;
    }
    /* Select specific fix */
    .form-floating > .form-select {
        padding-top: 2rem !important;
        height: 3.85rem !important;
    }
    .btn-premium {
        background: linear-gradient(135deg, #4361ee 0%, #4e73df 100%);
        border: none;
        color: white;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    .btn-premium:hover {
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 8px 20px rgba(67, 97, 238, 0.35);
        color: white;
        background: linear-gradient(135deg, #4e73df 0%, #4361ee 100%);
    }
    .btn-premium:active {
        transform: translateY(0) scale(0.98);
    }
    .btn-soft-secondary {
        background-color: #f8f9fa;
        color: #64748b;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }
    .btn-soft-secondary:hover {
        background-color: #f1f5f9;
        color: #475569;
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">Data Siswa</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.siswa.export.excel') }}" class="btn btn-success btn-sm rounded-pill px-3">
                    <i class="bi bi-file-earmark-excel me-1"></i> Excel
                </a>
                <a href="{{ route('admin.siswa.export.pdf') }}" class="btn btn-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive" id="table-siswa-container">
                <table class="table table-hover align-middle custom-table" id="table-siswa">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="10%">Foto</th>
                            <th>NIS</th>
                            <th>Nama & Email</th>
                            <th>Asal Sekolah</th>
                            <th>Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa as $s)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    @php
                                        $fotoFormal = $s->dokumen->where('jenis_dokumen', 'Foto Formal')->first();
                                        $fotoPath = $fotoFormal
                                            ? asset('storage/' . $fotoFormal->path_file)
                                            : ($s->user->foto_profil
                                                ? asset('storage/' . $s->user->foto_profil)
                                                : null);
                                    @endphp

                                    @if ($fotoPath)
                                        <img src="{{ $fotoPath }}"
                                            onclick="showImageModal('{{ $fotoPath }}', 'Foto Siswa')"
                                            class="rounded bg-white shadow-sm cursor-pointer object-fit-cover"
                                            style="width: 45px; height: 55px; border: 2px solid #fff;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center shadow-sm"
                                            style="width: 45px; height: 55px; border: 1px dashed #ccc;">
                                            <i class="bi bi-person text-secondary"></i>
                                        </div>
                                    @endif
                                </td>
                                <td><span class="fw-medium">{{ $s->nis }}</span></td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $s->nama_siswa }}</div>
                                    <small class="text-muted">{{ $s->user->email ?? '-' }}</small>
                                </td>
                                <td>{{ $s->asalSekolah->nama_sekolah ?? '-' }}</td>
                                <td>
                                    @php
                                        $status = $s->pendaftaran->last()->status_pendaftaran ?? 'Belum Mendaftar';
                                        $badgeClass = 'bg-secondary';
                                        if ($status == 'diterima') {
                                            $badgeClass = 'bg-success';
                                        } elseif ($status == 'ditolak') {
                                            $badgeClass = 'bg-danger';
                                        } elseif ($status == 'menunggu_verifikasi') {
                                            $badgeClass = 'bg-warning text-dark';
                                        }
                                    @endphp
                                    <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-info btn-sm text-white rounded-3 shadow-sm"
                                            onclick="showDetail('{{ $s->nis }}')" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-warning btn-sm text-white rounded-3 shadow-sm"
                                            onclick="editSiswa('{{ $s->nis }}')" title="Edit Data">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm text-white rounded-3 shadow-sm"
                                            onclick="confirmDelete('{{ $s->nis }}')" title="Hapus Data">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Create (Premium & Modern Layout) -->
    <div class="modal fade" id="createModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('admin.siswa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                    <!-- Modern Header -->
                    <div class="modal-header bg-white border-bottom px-4 py-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3">
                                <i class="bi bi-person-plus-fill text-primary fs-5"></i>
                            </div>
                            <h5 class="modal-title fw-bold text-dark mb-0">Tambah Data Siswa</h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="row g-4">
                            <!-- Left: Photo Upload (Modern 3x4 style) -->
                            <div class="col-md-4 text-center border-end pe-md-4">
                                <div class="mb-3 text-start">
                                    <label class="form-label fw-bold small text-muted"><i class="bi bi-camera me-1"></i>Foto Profil</label>
                                </div>
                                <div class="position-relative d-inline-block mb-3">
                                    <div class="profile-photo-wrapper shadow-sm border border-3 border-white rounded-4 overflow-hidden bg-light d-flex align-items-center justify-content-center" 
                                         style="width: 140px; height: 180px;">
                                        <img id="create-siswa-preview"
                                            src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs="
                                            class="w-100 h-100 object-fit-cover d-none">
                                        <div id="create-siswa-placeholder" class="text-center">
                                            <i class="bi bi-person text-secondary opacity-25" style="font-size: 4rem;"></i>
                                            <p class="small text-muted mb-0">Rasio 3:4</p>
                                        </div>
                                    </div>
                                    <label for="create-siswa-foto"
                                        class="btn btn-premium rounded-circle position-absolute bottom-0 end-0 shadow-sm border border-2 border-white d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px; transform: translate(25%, 25%); cursor: pointer;">
                                        <i class="bi bi-camera-fill"></i>
                                    </label>
                                </div>
                                <input type="file" id="create-siswa-foto" name="foto_profil" class="d-none"
                                    accept="image/*"
                                    onchange="previewImage(this, 'create-siswa-preview', 'create-siswa-placeholder')">
                                <div class="mt-2 text-start px-3">
                                    <p class="small text-muted mb-0 fw-medium">Format: JPG, PNG</p>
                                    <p class="small text-muted fst-italic" style="font-size: 0.7rem;">Maksimal 2MB</p>
                                </div>
                            </div>

                            <!-- Right: Form Inputs (Floating Labels) -->
                            <div class="col-md-8">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nis" class="form-control border-0 bg-light border-bottom border-primary" readonly placeholder="NIS">
                                            <label class="text-primary fw-bold small">NIS (Otomatis)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nisn" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="NISN">
                                            <label class="text-primary fw-bold small">NISN</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nik" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="NIK">
                                            <label class="text-primary fw-bold small">NIK (Sesuai KK)</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="name" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="Nama">
                                            <label class="text-primary fw-bold small">Nama Lengkap</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="username" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="Username">
                                            <label class="text-primary fw-bold small">Username</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="email" name="email" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="Email">
                                            <label class="text-primary fw-bold small">Email</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12 mt-4">
                                        <div class="p-3 bg-light rounded-4 border border-light shadow-sm">
                                            <div class="mb-3 text-primary small fw-bold d-flex align-items-center">
                                                <i class="bi bi-shield-lock-fill me-2"></i> Pengaturan Akun
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input type="password" name="password" class="form-control" required placeholder="Password">
                                                        <label class="small">Password</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Konfirmasi">
                                                        <label class="small">Konfirmasi </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-top p-3 px-4">
                        <button type="button" class="btn btn-soft-secondary px-4 rounded-pill fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-premium px-5 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-check-lg me-1"></i> Simpan Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail (Modern & Premium Design) -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <!-- Modern Header -->
                <div class="modal-header bg-white border-bottom px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-3 bg-info bg-opacity-10 p-2 me-3">
                            <i class="bi bi-eye text-info fs-5"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Detail Profil Siswa</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-0">
                    <!-- Profile Header Section -->
                    <div class="bg-light p-4 border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="profile-photo-wrapper shadow-sm border border-3 border-white rounded-4 overflow-hidden me-4" style="width: 100px; height: 130px;">
                                <img id="view-foto-preview" src="https://via.placeholder.com/150" class="w-100 h-100 object-fit-cover">
                            </div>
                            <div>
                                <h5 class="fw-bold text-dark mb-1" id="view-display-nama">Memuat Nama...</h5>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-white text-dark shadow-sm border px-3 py-2 rounded-pill font-monospace" style="font-size: 0.85rem;">
                                        ID NIS: <span id="view-display-nis" class="fw-bold text-primary"></span>
                                    </span>
                                    <span id="view-status-badge"></span>
                                </div>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-envelope me-1"></i> <span id="view-display-email"></span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Modern Tabs Navigation -->
                    <div class="px-4 pt-4">
                        <ul class="nav nav-pills custom-pills mb-4 gap-2" id="detailTab" role="tablist">
                            <li class="nav-item">
                                <button type="button" class="nav-link active px-4" data-bs-toggle="tab" data-bs-target="#view-biodata">
                                    <i class="bi bi-person-lines-fill me-2"></i>Biodata
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link px-4" data-bs-toggle="tab" data-bs-target="#view-sekolah">
                                    <i class="bi bi-building me-2"></i>Asal Sekolah
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link px-4" data-bs-toggle="tab" data-bs-target="#view-orangtua">
                                    <i class="bi bi-people me-2"></i>Orang Tua
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link px-4" data-bs-toggle="tab" data-bs-target="#view-dokumen">
                                    <i class="bi bi-folder-check me-2"></i>Dokumen
                                </button>
                            </li>
                        </ul>
                    </div>

                    <!-- Tab Content Scrollable -->
                    <div class="tab-content px-4 pb-4" style="max-height: 480px; overflow-y: auto;">
                        <!-- Tab Biodata -->
                        <div class="tab-pane fade show active pt-3" id="view-biodata">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <label class="text-muted fw-bold small mb-1">NIS (Sistem)</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary" id="det-nis"></div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted fw-bold small mb-1">NISN</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary" id="det-nisn"></div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted fw-bold small mb-1">NIK</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary" id="det-nik"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Nama Lengkap</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary" id="det-nama"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Nomor WhatsApp</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary" id="det-hp"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Jenis Kelamin</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary" id="det-jk"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Agama</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary" id="det-agama"></div>
                                </div>
                                <div class="col-md-12">
                                    <label class="text-muted fw-bold small mb-1">Tempat, Tanggal Lahir</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary" id="det-ttl"></div>
                                </div>

                                <!-- Alamat Section -->
                                <div class="col-12 mt-4">
                                    <div class="d-flex align-items-center mb-2 px-1">
                                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                            <i class="bi bi-geo-alt-fill text-primary small"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-0">Informasi Alamat</h6>
                                    </div>
                                    <hr class="mt-0 mb-3 opacity-10">
                                </div>
                                <div class="col-12">
                                    <label class="text-muted fw-bold small mb-1">Alamat Lengkap</label>
                                    <div class="p-3 bg-light rounded-3" id="det-alamat"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Provinsi</label>
                                    <div class="p-3 bg-light rounded-3" id="det-provinsi"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Kota/Kabupaten</label>
                                    <div class="p-3 bg-light rounded-3" id="det-kabupaten"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Kecamatan</label>
                                    <div class="p-3 bg-light rounded-3" id="det-kecamatan"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Kode Pos</label>
                                    <div class="p-3 bg-light rounded-3" id="det-kodepos"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab Sekolah -->
                        <div class="tab-pane fade pt-3" id="view-sekolah">
                            <div class="row g-4">
                                <div class="col-md-8">
                                    <label class="text-muted fw-bold small mb-1">Nama Sekolah Asal</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary" id="det-sek-nama"></div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted fw-bold small mb-1">NPSN</label>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-primary" id="det-sek-npsn"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Status Sekolah</label>
                                    <div class="p-3 bg-light rounded-3" id="det-sek-status"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Tahun Lulus</label>
                                    <div class="p-3 bg-light rounded-3" id="det-sek-tahun"></div>
                                </div>
                                <div class="col-12">
                                    <label class="text-muted fw-bold small mb-1">Nilai Rata-rata</label>
                                    <div class="p-3 bg-primary bg-opacity-10 rounded-3 text-primary fw-bold fs-5" id="det-sek-nilai"></div>
                                </div>
                                <div class="col-12 mt-4">
                                    <h6 class="fw-bold text-dark mb-3 px-1"><i class="bi bi-award me-2"></i>Riwayat Prestasi</h6>
                                    <div id="det-sek-prestasi-container"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab Orang Tua -->
                        <div class="tab-pane fade pt-3" id="view-orangtua">
                            <div class="row g-4 mb-4">
                                <!-- Ayah Section -->
                                <div class="col-12 mt-2">
                                    <div class="d-flex align-items-center mb-2 px-1">
                                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                            <i class="bi bi-person-fill text-primary small"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-0">Data Ayah Kandung</h6>
                                    </div>
                                    <hr class="mt-0 mb-3 opacity-10">
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Nama Ayah</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ayah-nama"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">NIK Ayah</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ayah-nik"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Pekerjaan</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ayah-kerja"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Pendidikan</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ayah-pendidikan"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Pendapatan</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ayah-pendapatan"></div>
                                </div>
                                <div class="col-md-12">
                                    <label class="text-muted fw-bold small mb-1">WhatsApp</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ayah-hp"></div>
                                </div>

                                <!-- Ibu Section -->
                                <div class="col-12 mt-5">
                                    <div class="d-flex align-items-center mb-2 px-1">
                                        <div class="rounded-circle bg-pink bg-opacity-10 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: rgba(232, 62, 140, 0.1);">
                                            <i class="bi bi-person-fill text-pink small" style="color: #e83e8c;"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-0">Data Ibu Kandung</h6>
                                    </div>
                                    <hr class="mt-0 mb-3 opacity-10">
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Nama Ibu</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ibu-nama"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">NIK Ibu</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ibu-nik"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Pekerjaan</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ibu-kerja"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Pendidikan</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ibu-pendidikan"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted fw-bold small mb-1">Pendapatan</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ibu-pendapatan"></div>
                                </div>
                                <div class="col-md-12">
                                    <label class="text-muted fw-bold small mb-1">WhatsApp</label>
                                    <div class="p-3 bg-light rounded-3" id="det-ot-ibu-hp"></div>
                                </div>

                                <!-- Wali Section (Optional Display) -->
                                <div id="det-wali-container" class="row g-4 m-0 p-0 d-none">
                                    <div class="col-12 mt-5">
                                        <div class="d-flex align-items-center mb-2 px-1">
                                            <div class="rounded-circle bg-success bg-opacity-10 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="bi bi-person-plus-fill text-success small"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-0">Data Wali</h6>
                                        </div>
                                        <hr class="mt-0 mb-3 opacity-10">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted fw-bold small mb-1">Nama Wali</label>
                                        <div class="p-3 bg-light rounded-3" id="det-ot-wali-nama"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted fw-bold small mb-1">WhatsApp Wali</label>
                                        <div class="p-3 bg-light rounded-3" id="det-ot-wali-hp"></div>
                                    </div>
                                    <div class="col-12">
                                        <label class="text-muted fw-bold small mb-1">Pekerjaan Wali</label>
                                        <div class="p-3 bg-light rounded-3" id="det-ot-wali-kerja"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab Dokumen -->
                        <div class="tab-pane fade pt-3" id="view-dokumen">
                            <h6 class="fw-bold text-dark mb-3 px-1">Berkas Terunggah</h6>
                            <div class="row g-3" id="det-dokumen-list"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-top p-4 d-flex justify-content-between align-items-center">
                    <div id="view-verification-container">
                        <!-- Pendaftaran Link will be here -->
                    </div>
                    <button type="button" class="btn btn-soft-secondary px-5 rounded-pill fw-bold" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit (Modern & Premium Design) -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <form id="form-edit" method="POST" enctype="multipart/form-data" onsubmit="return confirmEdit(event)">
                @csrf
                @method('PUT')
                <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                    <!-- Modern Header -->
                    <div class="modal-header bg-white border-bottom px-4 py-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3">
                                <i class="bi bi-pencil-square text-primary fs-5"></i>
                            </div>
                            <h5 class="modal-title fw-bold text-dark mb-0">Edit Profil Siswa</h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-0">
                        <!-- Profile Header Section -->
                        <div class="bg-light p-4 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="position-relative me-4">
                                    <div class="profile-photo-wrapper shadow-sm border border-3 border-white rounded-4 overflow-hidden" style="width: 100px; height: 130px;">
                                        <img id="edit-foto-preview" src="https://via.placeholder.com/150" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <label for="edit-foto-input" class="btn btn-primary rounded-circle shadow-sm position-absolute bottom-0 end-0 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; transform: translate(30%, 30%); cursor: pointer;">
                                        <i class="bi bi-camera-fill small"></i>
                                    </label>
                                    <input type="file" id="edit-foto-input" name="foto_formal" class="d-none" accept="image/*" onchange="previewEditImage(this)">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">Informasi Siswa</h5>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-white text-dark shadow-sm border px-3 py-2 rounded-pill font-monospace" style="font-size: 0.85rem;">
                                            ID NIS: <span id="display-nis-header" class="fw-bold text-primary"></span>
                                        </span>
                                    </div>
                                    <p class="text-muted small mb-0 fst-italic">
                                        <i class="bi bi-info-circle me-1"></i> Klik ikon kamera pada foto untuk mengubah foto profil/formal.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Modern Tabs Navigation -->
                        <div class="px-4 pt-4">
                            <ul class="nav nav-pills custom-pills mb-4 gap-2" id="editTab" role="tablist">
                                <li class="nav-item">
                                    <button type="button" class="nav-link active px-4" data-bs-toggle="tab" data-bs-target="#edit-biodata">
                                        <i class="bi bi-person-lines-fill me-2"></i>Biodata
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link px-4" data-bs-toggle="tab" data-bs-target="#edit-sekolah">
                                        <i class="bi bi-building me-2"></i>Asal Sekolah
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link px-4" data-bs-toggle="tab" data-bs-target="#edit-orangtua">
                                        <i class="bi bi-people me-2"></i>Orang Tua
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link px-4" data-bs-toggle="tab" data-bs-target="#edit-dokumen">
                                        <i class="bi bi-folder-check me-2"></i>Dokumen
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <!-- Tab Content Scrollable -->
                        <div class="tab-content px-4 pb-4" style="max-height: 480px; overflow-y: auto;">
                            <!-- Tab Biodata -->
                            <div class="tab-pane fade show active" id="edit-biodata">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nis" id="edit-nis" class="form-control border-0 bg-light" placeholder="NIS" readonly>
                                            <label class="text-muted fw-bold small">NIS (Readonly)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nisn" id="edit-nisn" class="form-control border-0 bg-light border-bottom border-primary" placeholder="NISN" required>
                                            <label class="text-primary fw-bold small">NISN</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nik" id="edit-nik" class="form-control border-0 bg-light border-bottom border-primary" placeholder="NIK" required>
                                            <label class="text-primary fw-bold small">NIK (Sesuai KK)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nama_siswa" id="edit-nama" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Nama Lengkap" required>
                                            <label class="text-primary fw-bold small">Nama Lengkap Siswa</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="email" name="email" id="edit-email" class="form-control border-0 bg-light" placeholder="Email" readonly>
                                            <label class="text-muted fw-bold small">Alamat Email (User)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="no_hp" id="edit-hp" class="form-control border-0 bg-light border-bottom border-primary" placeholder="No Handphone">
                                            <label class="text-primary fw-bold small">Nomor Handphone</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <select name="jenis_kelamin" id="edit-jk" class="form-select border-0 bg-light border-bottom border-primary" required>
                                                <option value="L">Laki-laki</option>
                                                <option value="P">Perempuan</option>
                                            </select>
                                            <label class="text-primary fw-bold small">Jenis Kelamin</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <select name="agama" id="edit-agama" class="form-select border-0 bg-light border-bottom border-primary">
                                                <option value="Islam">Islam</option>
                                                <option value="Kristen">Kristen</option>
                                                <option value="Katolik">Katolik</option>
                                                <option value="Hindu">Hindu</option>
                                                <option value="Buddha">Buddha</option>
                                                <option value="Konghucu">Konghucu</option>
                                                <option value="Lainnya">Lainnya</option>
                                            </select>
                                            <label class="text-primary fw-bold small">Agama</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="tempat_lahir" id="edit-tempat" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Tempat Lahir">
                                            <label class="text-primary fw-bold small">Tempat Lahir</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="date" name="tanggal_lahir" id="edit-tgl" class="form-control border-0 bg-light border-bottom border-primary">
                                            <label class="text-primary fw-bold small">Tanggal Lahir</label>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <div class="d-flex align-items-center mb-2 px-1">
                                            <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="bi bi-geo-alt-fill text-primary small"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-0">Informasi Alamat</h6>
                                        </div>
                                        <hr class="mt-0 mb-3 opacity-10">
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating border-bottom-focus">
                                            <textarea name="alamat" id="edit-alamat" class="form-control border-0 bg-light border-bottom border-primary" style="height: 80px" placeholder="Alamat"></textarea>
                                            <label class="text-primary fw-bold small">Alamat Lengkap (Jalan/RT/RW/Dusun)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="provinsi" id="edit-provinsi" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Provinsi">
                                            <label class="text-primary fw-bold small">Provinsi</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="kabupaten" id="edit-kabupaten" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Kota/Kabupaten">
                                            <label class="text-primary fw-bold small">Kota/Kabupaten</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="kecamatan" id="edit-kecamatan" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Kecamatan">
                                            <label class="text-primary fw-bold small">Kecamatan</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="kode_pos" id="edit-kode-pos" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Kode Pos">
                                            <label class="text-primary fw-bold small">Kode Pos</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab Sekolah -->
                            <div class="tab-pane fade" id="edit-sekolah">
                                <div class="row g-4">
                                    <div class="col-md-8">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nama_sekolah" id="edit-sek-nama" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Sekolah">
                                            <label class="text-primary fw-bold small">Nama Sekolah Asal</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="npsn" id="edit-sek-npsn" class="form-control border-0 bg-light border-bottom border-primary" placeholder="NPSN">
                                            <label class="text-primary fw-bold small">NPSN</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <select name="status_sekolah" id="edit-sek-status" class="form-select border-0 bg-light border-bottom border-primary">
                                                <option value="Negeri">Negeri</option>
                                                <option value="Swasta">Swasta</option>
                                            </select>
                                            <label class="text-primary fw-bold small">Status Sekolah</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="tahun_lulus" id="edit-sek-tahun" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Tahun">
                                            <label class="text-primary fw-bold small">Tahun Lulus</label>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <div class="p-3 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-25">
                                            <div class="d-flex">
                                                <i class="bi bi-info-circle-fill text-warning me-3 fs-5"></i>
                                                <span class="small text-dark-emphasis">Data Akademik & Prestasi hanya dapat diperbarui oleh siswa untuk menjaga validitas data.</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab Orang Tua -->
                            <!-- Tab Orang Tua (Redesigned to match Biodata layout) -->
                            <div class="tab-pane fade pt-4" id="edit-orangtua">
                                <div class="row g-4 mb-4">
                                    <!-- Ayah Section -->
                                    <div class="col-12 mt-2">
                                        <div class="d-flex align-items-center mb-2 px-1">
                                            <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="bi bi-person-fill text-primary small"></i>
                                            </div>

                                            <h6 class="fw-bold text-dark mb-0">Data Ayah Kandung</h6>
                                        </div>
                                        <hr class="mt-0 mb-3 opacity-10">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nama_ayah" id="edit-ayah-nama" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Nama">
                                            <label class="text-primary fw-bold small">Nama Ayah</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nik_ayah" id="edit-ayah-nik" class="form-control border-0 bg-light border-bottom border-primary" placeholder="NIK">
                                            <label class="text-primary fw-bold small">NIK Ayah</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="no_hp_ayah" id="edit-ayah-hp" class="form-control border-0 bg-light border-bottom border-primary" placeholder="WA">
                                            <label class="text-primary fw-bold small">Nomor WhatsApp Ayah</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="pekerjaan_ayah" id="edit-ayah-kerja" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Kerja">
                                            <label class="text-primary fw-bold small">Pekerjaan Ayah</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="pendidikan_ayah" id="edit-ayah-pendidikan" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Pendidikan">
                                            <label class="text-primary fw-bold small">Pendidikan Terakhir</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="pendapatan_ayah" id="edit-ayah-pendapatan" class="form-control border-0 bg-light border-bottom border-primary" placeholder="Pendapatan">
                                            <label class="text-primary fw-bold small">Pendapatan Ayah</label>
                                        </div>
                                    </div>

                                    <!-- Ibu Section -->
                                    <div class="col-12 mt-5">
                                        <div class="d-flex align-items-center mb-2 px-1">
                                            <div class="rounded-circle bg-pink bg-opacity-10 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: rgba(232, 62, 140, 0.1);">
                                                <i class="bi bi-person-fill text-pink small" style="color: #e83e8c;"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-0">Data Ibu Kandung</h6>
                                        </div>
                                        <hr class="mt-0 mb-3 opacity-10">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nama_ibu" id="edit-ibu-nama" class="form-control border-0 bg-light border-bottom border-pink" style="--bs-border-color: rgba(232, 62, 140, 0.3);" placeholder="Nama">
                                            <label class="text-pink fw-bold small" style="color: #e83e8c;">Nama Ibu</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nik_ibu" id="edit-ibu-nik" class="form-control border-0 bg-light border-bottom border-pink" style="--bs-border-color: rgba(232, 62, 140, 0.3);" placeholder="NIK">
                                            <label class="text-pink fw-bold small" style="color: #e83e8c;">NIK Ibu</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="no_hp_ibu" id="edit-ibu-hp" class="form-control border-0 bg-light border-bottom border-pink" style="--bs-border-color: rgba(232, 62, 140, 0.3);" placeholder="WA">
                                            <label class="text-pink fw-bold small" style="color: #e83e8c;">Nomor WhatsApp Ibu</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="pekerjaan_ibu" id="edit-ibu-kerja" class="form-control border-0 bg-light border-bottom border-pink" style="--bs-border-color: rgba(232, 62, 140, 0.3);" placeholder="Kerja">
                                            <label class="text-pink fw-bold small" style="color: #e83e8c;">Pekerjaan Ibu</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="pendidikan_ibu" id="edit-ibu-pendidikan" class="form-control border-0 bg-light border-bottom border-pink" style="--bs-border-color: rgba(232, 62, 140, 0.3);" placeholder="Pendidikan">
                                            <label class="text-pink fw-bold small" style="color: #e83e8c;">Pendidikan Terakhir</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="pendapatan_ibu" id="edit-ibu-pendapatan" class="form-control border-0 bg-light border-bottom border-pink" style="--bs-border-color: rgba(232, 62, 140, 0.3);" placeholder="Pendapatan">
                                            <label class="text-pink fw-bold small" style="color: #e83e8c;">Pendapatan Ibu</label>
                                        </div>
                                    </div>

                                    <!-- Wali Section -->
                                    <div class="col-12 mt-5">
                                        <div class="d-flex align-items-center mb-2 px-1">
                                            <div class="rounded-circle bg-success bg-opacity-10 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="bi bi-person-plus-fill text-success small"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-0">Data Wali (Jika Ada)</h6>
                                        </div>
                                        <hr class="mt-0 mb-3 opacity-10">
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nama_wali" id="edit-wali-nama" class="form-control border-0 bg-light border-bottom border-success" placeholder="Nama">
                                            <label class="text-success fw-bold small">Nama Wali</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="nik_wali" id="edit-wali-nik" class="form-control border-0 bg-light border-bottom border-success" placeholder="NIK">
                                            <label class="text-success fw-bold small">NIK Wali</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="no_hp_wali" id="edit-wali-hp" class="form-control border-0 bg-light border-bottom border-success" placeholder="WA">
                                            <label class="text-success fw-bold small">Nomor WhatsApp Wali</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating border-bottom-focus">
                                            <input type="text" name="pekerjaan_wali" id="edit-wali-kerja" class="form-control border-0 bg-light border-bottom border-success" placeholder="Kerja">
                                            <label class="text-success fw-bold small">Pekerjaan Wali</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab Dokumen -->
                            <div class="tab-pane fade" id="edit-dokumen">
                                <h6 class="fw-bold text-dark mb-3 px-1">Berkas Unggahan</h6>
                                <div class="row g-3">
                                    @php
                                        $docs = [
                                            ['name' => 'kk', 'label' => 'Kartu Keluarga', 'icon' => 'bi-card-list'],
                                            ['name' => 'akta', 'label' => 'Akta Kelahiran', 'icon' => 'bi-file-earmark-person'],
                                            ['name' => 'ijazah_sd', 'label' => 'Ijazah SD', 'icon' => 'bi-mortarboard'],
                                            ['name' => 'ijazah_smp', 'label' => 'Ijazah SMP', 'icon' => 'bi-mortarboard-fill'],
                                            ['name' => 'raport', 'label' => 'Raport Terakhir', 'icon' => 'bi-file-earmark-check'],
                                            ['name' => 'sertifikat', 'label' => 'Sertifikat Prestasi', 'icon' => 'bi-award'],
                                            ['name' => 'dokumen_lainnya', 'label' => 'Dokumen Lainnya', 'icon' => 'bi-folder-plus'],
                                        ];
                                    @endphp
                                    @foreach ($docs as $d)
                                        <div class="col-lg-6">
                                            <div class="card border-0 bg-white shadow-sm rounded-4 p-3 h-100 transition-all hover-shadow-sm border-transparent-focus">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="rounded-3 bg-light border p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                            <i class="bi {{ $d['icon'] }} text-primary fs-5"></i>
                                                        </div>
                                                        <span class="fw-bold text-dark-emphasis">{{ $d['label'] }}</span>
                                                    </div>
                                                    <div class="status-badge" id="badge-container-{{ $d['name'] }}">
                                                        <span class="badge rounded-pill bg-light text-muted border px-3" id="badge-{{ $d['name'] }}">Kosong</span>
                                                    </div>
                                                </div>
                                                
                                                @if ($d['name'] == 'dokumen_lainnya')
                                                    <div id="nama-dokumen-lainnya-container" class="mb-2">
                                                        <input type="text" name="nama_dokumen_lainnya" id="edit-nama-dokumen-lainnya" class="form-control form-control-sm bg-light border-0 px-3" placeholder="Label Dokumen (Nama Sertifikat, dll)">
                                                    </div>
                                                @endif

                                                <div class="custom-file-input-wrapper">
                                                    <input type="file" name="{{ $d['name'] }}" class="form-control form-control-sm border-0 bg-light px-3 py-2" accept=".pdf,.jpg,.jpeg,.png">
                                                    <div class="d-flex align-items-center mt-2 px-1">
                                                        <i class="bi bi-paperclip text-muted small me-2"></i>
                                                        <small class="text-muted text-truncate d-inline-block font-monospace" id="filename-{{ $d['name'] }}" style="max-width: 85%; font-size: 0.75rem;">-</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-top p-4 d-flex justify-content-between align-items-center">
                        <div class="small text-muted d-none d-md-block">
                            <i class="bi bi-clock-history me-1"></i> Terakhir diperbarui oleh Sistem Admin
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-white border px-4 rounded-pill fw-medium" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm btn-premium">Simpan Perubahan</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Delete -->
    <form id="form-delete" method="POST" style="display:none">@csrf @method('DELETE')</form>


    <!-- Form Verifikasi Hidden -->
    <form id="form-verifikasi" method="POST" class="d-none">
        @csrf
        <input type="hidden" name="status" id="verifikasi-status">
    </form>

    <!-- Modal Document Preview (Image & PDF) -->
    <div class="modal fade" id="documentModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
        <div class="modal-dialog modal-dialog-centered modal-xl"> <!-- Use XL for better PDF view -->
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-dark text-white border-0">
                    <h5 class="modal-title fw-bold" id="preview-caption">Pratinjau Dokumen</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 bg-light text-center d-flex align-items-center justify-content-center"
                    style="min-height: 500px;">
                    <!-- Content will be injected here -->
                    <div id="preview-content" class="w-100 h-100"></div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <a href="#" id="download-link" class="btn btn-primary" download>
                        <i class="bi bi-download me-2"></i> Download File
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- SweetAlert2 -->

    <script>
        function initSiswaTable() {
            if ($.fn.DataTable.isDataTable('#table-siswa')) {
                $('#table-siswa').DataTable().destroy();
            }
            var table = $('#table-siswa').DataTable({
                "pageLength": 25,
                "lengthMenu": [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "Semua"]
                ],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                },
                "dom": "<'row mb-3'<'col-md-6'l><'col-md-6 d-flex align-items-center justify-content-end'f>>rtip",
                "initComplete": function() {
                    // Inject Refresh Button
                    var refreshBtn = $(
                        '<button class="btn-refresh-polos" title="Refresh Tabel"><i class="bi bi-arrow-clockwise"></i></button>'
                        );
                    $('.dataTables_filter').append(refreshBtn);

                    refreshBtn.on('click', function() {
                        var btn = $(this);
                        btn.html(
                            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'
                            );
                        btn.prop('disabled', true);
                        $('#table-siswa-container').load(location.href + ' #table-siswa-container > *',
                            function() {
                                initSiswaTable();
                            });
                    });
                }
            });
        }

        $(document).ready(function() {
            initSiswaTable();
        });

        // Handle Session Flash Messages with SweetAlert
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}'
            });
        @endif
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal!',
                html: '<ul class="text-start">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>'
            });
        @endif

        function showDocumentModal(src, caption) {
            $('#preview-caption').text(caption || 'Pratinjau Dokumen');
            $('#download-link').attr('href', src);

            let contentHtml = '';
            if (src.toLowerCase().endsWith('.pdf')) {
                contentHtml = `<iframe src="${src}" class="w-100 border-0" style="height: 80vh;"></iframe>`;
            } else {
                contentHtml = `<img src="${src}" class="img-fluid rounded shadow-sm" style="max-height: 75vh;">`;
            }

            $('#preview-content').html(contentHtml);
            $('#documentModal').modal('show');
        }

        // Legacy support if needed, redirects to new function
        function showImageModal(src, caption) {
            showDocumentModal(src, caption);
        }

        function previewImage(input, previewId, placeholderId) {
            const preview = document.getElementById(previewId);
            const placeholder = document.getElementById(placeholderId);
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    if (placeholder) {
                        placeholder.classList.add('d-none');
                    }
                }
                reader.readAsDataURL(file);
            }
        }

        function previewEditImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit-foto-preview').attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function confirmEdit(event) {
            event.preventDefault(); // Stop form from submitting immediately
            Swal.fire({
                title: 'Simpan Perubahan?',
                text: "Pastikan data yang diubah sudah benar.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    event.target.submit(); // Submit form programmatically
                }
            });
            return false;
        }

        function confirmDelete(nis) {
            Swal.fire({
                title: 'Hapus Data Siswa?',
                text: "Data ini tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit hidden delete form
                    let form = $('#form-delete');
                    form.attr('action', '/admin/siswa/' + nis);
                    form.submit();
                }
            });
        }

        // Detail Modal Population
        function showDetail(nis) {
            $.get('/admin/siswa/' + nis + '/detail', function(data) {
                const pendaftaran = data.pendaftaran && data.pendaftaran.length > 0 ? data.pendaftaran[data.pendaftaran.length - 1] : null;
                const status = pendaftaran ? pendaftaran.status_pendaftaran : 'Belum Mendaftar';
                
                // Set Badge Style
                let badgeClass = 'bg-secondary';
                if (status == 'diterima') badgeClass = 'bg-success';
                else if (status == 'ditolak') badgeClass = 'bg-danger';
                else if (status == 'menunggu_verifikasi') badgeClass = 'bg-warning text-dark';

                // Profile Header
                $('#view-display-nama').text(data.nama_siswa);
                $('#view-display-nis').text(data.nis);
                $('#view-display-email').text(data.user.email || '-');
                $('#view-status-badge').html(`<span class="badge ${badgeClass} rounded-pill px-3 py-2 border-0 shadow-sm">${status.toUpperCase().replace('_', ' ')}</span>`);
                
                // Photo Preview (Prioritize Foto Formal)
                let fotoFormal = data.dokumen ? data.dokumen.find(d => d.jenis_dokumen === 'Foto Formal') : null;
                if (fotoFormal) {
                    $('#view-foto-preview').attr('src', '/storage/' + fotoFormal.path_file);
                } else if (data.user.foto_profil) {
                    // Update this path if needed based on where profile photos are stored
                    $('#view-foto-preview').attr('src', '/storage/' + data.user.foto_profil);
                } else {
                    $('#view-foto-preview').attr('src', 'https://via.placeholder.com/150');
                }

                // Tab Biodata
                $('#det-nis').text(data.nis);
                $('#det-nisn').text(data.nisn || '-');
                $('#det-nik').text(data.nik || '-');
                $('#det-nama').text(data.nama_siswa);
                $('#det-hp').text(data.no_hp || '-');
                $('#det-jk').text(data.jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan');
                $('#det-agama').text(data.agama || '-');
                $('#det-ttl').text(`${data.tempat_lahir || '-'}, ${data.tanggal_lahir || '-'}`);
                
                // Alamat
                $('#det-alamat').text(data.alamat || '-');
                $('#det-provinsi').text(data.provinsi || '-');
                $('#det-kabupaten').text(data.kabupaten || '-');
                $('#det-kecamatan').text(data.kecamatan || '-');
                $('#det-kodepos').text(data.kode_pos || '-');

                // Sekolah & Akademik
                if (data.asal_sekolah) {
                    $('#det-sek-nama').text(data.asal_sekolah.nama_sekolah || '-');
                    $('#det-sek-status').text(data.asal_sekolah.status_sekolah || '-');
                    $('#det-sek-npsn').text(data.asal_sekolah.npsn || '-');
                    $('#det-sek-tahun').text(data.asal_sekolah.tahun_lulus || '-');
                } else {
                    $('#det-sek-nama, #det-sek-status, #det-sek-npsn, #det-sek-tahun').text('-');
                }

                // Akademik & Prestasi
                if (data.akademik) {
                    $('#det-sek-nilai').text(data.akademik.nilai_rata_rata || '-');
                    let prestasiText = data.akademik.prestasi;
                    if (prestasiText && prestasiText !== '-') {
                        $('#det-sek-prestasi-container').html(`
                            <div class="p-3 bg-white rounded border-start border-3 border-warning shadow-sm">
                                <p class="mb-0 small text-dark" style="white-space: pre-wrap; line-height: 1.6;">${prestasiText}</p>
                            </div>
                        `);
                    } else {
                        $('#det-sek-prestasi-container').html('<div class="alert alert-secondary small mb-0 p-2">Tidak ada data prestasi.</div>');
                    }
                } else {
                    $('#det-sek-nilai').text('-');
                    $('#det-sek-prestasi-container').html('<div class="alert alert-secondary small mb-0 p-2">Belum ada data akademik.</div>');
                }

                // Orang Tua
                if (data.orang_tua) {
                    let ot = Array.isArray(data.orang_tua) ? data.orang_tua[0] : data.orang_tua;
                    if (ot) {
                        $('#det-ot-ayah-nama').text(ot.nama_ayah || '-');
                        $('#det-ot-ayah-nik').text(ot.nik_ayah || '-');
                        $('#det-ot-ayah-kerja').text(ot.pekerjaan_ayah || '-');
                        $('#det-ot-ayah-pendidikan').text(ot.pendidikan_ayah || '-');
                        $('#det-ot-ayah-pendapatan').text(ot.pendapatan_ayah || '-');
                        $('#det-ot-ayah-hp').text(ot.no_hp_ayah || '-');

                        $('#det-ot-ibu-nama').text(ot.nama_ibu || '-');
                        $('#det-ot-ibu-nik').text(ot.nik_ibu || '-');
                        $('#det-ot-ibu-kerja').text(ot.pekerjaan_ibu || '-');
                        $('#det-ot-ibu-pendidikan').text(ot.pendidikan_ibu || '-');
                        $('#det-ot-ibu-pendapatan').text(ot.pendapatan_ibu || '-');
                        $('#det-ot-ibu-hp').text(ot.no_hp_ibu || '-');
                    }
                }

                // Wali
                if (data.wali) {
                    let w = Array.isArray(data.wali) ? data.wali[0] : data.wali;
                    if (w) {
                        $('#det-wali-container').removeClass('d-none');
                        $('#det-ot-wali-nama').text(w.nama_wali || '-');
                        $('#det-ot-wali-nik').text(w.nik_wali || '-');
                        $('#det-ot-wali-hp').text(w.no_hp_wali || '-');
                        $('#det-ot-wali-kerja').text(w.pekerjaan_wali || '-');
                    } else {
                        $('#det-wali-container').addClass('d-none');
                    }
                } else {
                    $('#det-wali-container').addClass('d-none');
                }

                // Populate Dokumen
                let docHtml = '';
                if (data.dokumen && data.dokumen.length > 0) {
                    data.dokumen.forEach(doc => {
                        if (doc.jenis_dokumen === 'Foto Formal') return;
                        let filePath = '/storage/' + doc.path_file;
                        let isPdf = doc.path_file.toLowerCase().endsWith('.pdf');
                        let thumb = isPdf ? `<div class="d-flex align-items-center justify-content-center bg-light text-danger" style="height: 120px;"><i class="bi bi-file-pdf fs-1"></i></div>` 
                                          : `<img src="${filePath}" class="card-img-top object-fit-cover" style="height: 120px;">`;

                        docHtml += `
                            <div class="col-md-4">
                                <div class="card h-100 shadow-sm border-0 bg-white overflow-hidden">
                                    <div class="position-relative" style="cursor: pointer;" onclick="showDocumentModal('${filePath}', '${doc.jenis_dokumen}')">
                                         ${thumb}
                                         <div class="position-absolute bottom-0 w-100 text-center bg-dark bg-opacity-50 py-1">
                                            <small class="text-white small">Lihat</small>
                                         </div>
                                    </div>
                                    <div class="card-body p-2 text-center">
                                        <small class="fw-bold d-block text-truncate" title="${doc.jenis_dokumen}">${doc.jenis_dokumen}</small>
                                    </div>
                                </div>
                            </div>`;
                    });
                }
                $('#det-dokumen-list').html(docHtml || '<div class="col-12 text-center text-muted py-3">Belum ada dokumen.</div>');

                // Action Bridge to Pendaftaran
                if (pendaftaran) {
                    $('#view-verification-container').html(`
                        <a href="/admin/pendaftaran/${pendaftaran.id_pendaftaran}" class="btn btn-premium rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-file-earmark-text me-2"></i>Buka Pendaftaran
                        </a>
                    `);
                } else {
                    $('#view-verification-container').html('<div class="badge bg-light text-muted border px-3 py-2 rounded-pill">Belum ada pendaftaran</div>');
                }

                $('#detailModal').modal('show');
            });
        }

        function editSiswa(nis) {
            $.get('/admin/siswa/' + nis + '/detail', function(data) {
                $('#form-edit').attr('action', '/admin/siswa/' + nis);

                // Populate Fields
                $('#edit-nis').val(data.nis);
                $('#edit-nisn').val(data.nisn);
                $('#edit-nik').val(data.nik);
                $('#display-nis-header').text(data.nis); // New Header Display
                $('#edit-nama').val(data.nama_siswa);
                $('#edit-email').val(data.user.email);
                $('#edit-jk').val(data.jenis_kelamin);
                $('#edit-hp').val(data.no_hp);
                $('#edit-tempat').val(data.tempat_lahir);
                $('#edit-tgl').val(data.tanggal_lahir);
                $('#edit-agama').val(data.agama);
                $('#edit-alamat').val(data.alamat);
                $('#edit-provinsi').val(data.provinsi);
                $('#edit-kabupaten').val(data.kabupaten);
                $('#edit-kecamatan').val(data.kecamatan);
                $('#edit-kode-pos').val(data.kode_pos);

                // Status Pendaftaran
                if (data.pendaftaran && data.pendaftaran.length > 0) {
                    $('#edit-status-pendaftaran').val(data.pendaftaran[data.pendaftaran.length - 1]
                        .status_pendaftaran);
                }

                // Photo Preview (Prioritize Foto Formal)
                let fotoFormal = data.dokumen ? data.dokumen.find(d => d.jenis_dokumen === 'Foto Formal') : null;
                if (fotoFormal) {
                    $('#edit-foto-preview').attr('src', '/storage/' + fotoFormal.path_file);
                } else if (data.user.foto_profil) {
                    $('#edit-foto-preview').attr('src', '/storage/' + data.user.foto_profil);
                } else {
                    $('#edit-foto-preview').attr('src', 'https://via.placeholder.com/150');
                }

                // Sekolah
                if (data.asal_sekolah) {
                    $('#edit-sek-nama').val(data.asal_sekolah.nama_sekolah);
                    $('#edit-sek-npsn').val(data.asal_sekolah.npsn);
                    $('#edit-sek-status').val(data.asal_sekolah.status_sekolah);
                    $('#edit-sek-tahun').val(data.asal_sekolah.tahun_lulus);
                }

                // Orang Tua & Wali
                if (data.orang_tua) {
                    let ots = Array.isArray(data.orang_tua) ? data.orang_tua : [data.orang_tua];
                    if (ots.length > 0) {
                        let ot = ots[0];
                        $('#edit-ayah-nama').val(ot.nama_ayah);
                        $('#edit-ayah-nik').val(ot.nik_ayah);
                        $('#edit-ayah-kerja').val(ot.pekerjaan_ayah);
                        $('#edit-ayah-pendidikan').val(ot.pendidikan_ayah);
                        $('#edit-ayah-pendapatan').val(ot.pendapatan_ayah);
                        $('#edit-ayah-hp').val(ot.no_hp_ayah);

                        $('#edit-ibu-nama').val(ot.nama_ibu);
                        $('#edit-ibu-nik').val(ot.nik_ibu);
                        $('#edit-ibu-kerja').val(ot.pekerjaan_ibu);
                        $('#edit-ibu-pendidikan').val(ot.pendidikan_ibu);
                        $('#edit-ibu-pendapatan').val(ot.pendapatan_ibu);
                        $('#edit-ibu-hp').val(ot.no_hp_ibu);
                    }
                }

                // Data Wali
                if (data.wali) {
                    let walis = Array.isArray(data.wali) ? data.wali : [data.wali];
                    if (walis.length > 0) {
                        let w = walis[0];
                        $('#edit-wali-nama').val(w.nama_wali);
                        $('#edit-wali-nik').val(w.nik_wali);
                        $('#edit-wali-kerja').val(w.pekerjaan_wali);
                        $('#edit-wali-hp').val(w.no_hp_wali);
                    }
                } else {
                    $('#edit-wali-nama, #edit-wali-nik, #edit-wali-kerja, #edit-wali-hp').val('');
                }

                // Reset Badges
                $('small[id^="badge-"]').text('Kosong').removeClass('bg-success').addClass('bg-secondary');
                $('small[id^="filename-"]').text('-');

                // Populate Documents
                const docMap = {
                    'Kartu Keluarga': 'kk',
                    'Akta Kelahiran': 'akta',
                    'Ijazah SD': 'ijazah_sd',
                    'Ijazah SMP': 'ijazah_smp',
                    'Raport Terakhir': 'raport',
                    'Sertifikat Prestasi': 'sertifikat'
                };

                if (data.dokumen && data.dokumen.length > 0) {
                    data.dokumen.forEach(doc => {
                        let key = docMap[doc.jenis_dokumen];
                        if (key) {
                            $('#badge-' + key).text('Ada').removeClass('bg-secondary').addClass(
                                'bg-success');
                            $('#filename-' + key).text(doc.nama_file);
                        }
                    });
                }

                $('#editModal').modal('show');
            });
        }

        // Initialized
    </script>
@endpush

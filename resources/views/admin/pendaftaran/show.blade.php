@extends('layouts.admin')

@section('title', 'Detail Pendaftaran')

@section('content')
<div class="row g-4">
    <!-- TOP HEADER: Profile & Verification -->
    <div class="col-12">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="row g-0">
                    <!-- Left: Profile Info -->
                    <div class="col-md-7 p-4 bg-white">
                        <div class="d-flex align-items-center gap-4">
                            <div class="position-relative">
                                @php
                                    $fotoFormal = $pendaftaran->siswa->dokumen->where('jenis_dokumen', 'Foto Formal')->first();
                                    $fotoPath = $fotoFormal ? asset('storage/' . $fotoFormal->path_file) : ($pendaftaran->siswa->user->foto_profil ? asset('storage/' . $pendaftaran->siswa->user->foto_profil) : 'https://via.placeholder.com/200x250?text=No+Photo');
                                @endphp
                                <div class="rounded-3 p-1 bg-white shadow-sm border border-primary border-opacity-25" style="width: 105px; height: 140px;">
                                    <img src="{{ $fotoPath }}" class="w-100 h-100 object-fit-cover rounded-2" alt="Foto Siswa">
                                </div>
                                <span class="position-absolute bottom-0 start-50 translate-middle-x badge rounded-pill bg-primary border border-2 border-white shadow-sm px-2 py-1 small fw-bold mb-n2" style="white-space: nowrap;">
                                    {{ $pendaftaran->nis }}
                                </span>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-1 text-dark">{{ $pendaftaran->siswa->nama_siswa }}</h3>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="badge bg-light text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2 small">
                                        <i class="bi bi-person-badge-fill me-1"></i> NIS: <strong>{{ $pendaftaran->nis }}</strong>
                                    </span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 small fw-bold">
                                        <i class="bi bi-stack me-1"></i> {{ $pendaftaran->jurusan->nama_prodi ?? '-' }}
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Status Saat Ini:</small>
                                        @php
                                            $statusClass = [
                                                'diterima' => 'bg-success',
                                                'menunggu' => 'bg-warning text-dark',
                                                'ditolak' => 'bg-danger'
                                            ][$pendaftaran->status_pendaftaran] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge rounded-pill {{ $statusClass }} px-3 py-1 fw-bold" style="font-size: 0.75rem;">
                                            {{ strtoupper($pendaftaran->status_pendaftaran) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right: Verification Panel -->
                    <div class="col-md-5 p-4 border-start bg-light bg-opacity-50">
                        <div class="d-flex flex-column h-100 justify-content-center">
                            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center" style="font-size: 0.9rem;">
                                <i class="bi bi-shield-lock-fill text-warning me-2"></i>KEPUTUSAN VERIFIKASI
                            </h6>
                            <form action="{{ route('admin.pendaftaran.verify', $pendaftaran->id_pendaftaran) }}" method="POST" id="formVerifyPendaftaran">
                                @csrf
                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <input type="radio" class="btn-check" name="status_pendaftaran" id="status_diterima" value="diterima" {{ $pendaftaran->status_pendaftaran == 'diterima' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-success w-100 rounded-3 py-2 transition-all small fw-bold d-flex flex-column align-items-center gap-1" for="status_diterima">
                                            <i class="bi bi-check-circle-fill fs-5"></i> TERIMA
                                        </label>
                                    </div>
                                    <div class="col-4">
                                        <input type="radio" class="btn-check" name="status_pendaftaran" id="status_menunggu" value="menunggu" {{ $pendaftaran->status_pendaftaran == 'menunggu' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-warning w-100 rounded-3 py-2 transition-all small fw-bold d-flex flex-column align-items-center gap-1" for="status_menunggu">
                                            <i class="bi bi-hourglass-split fs-5"></i> TUNDA
                                        </label>
                                    </div>
                                    <div class="col-4">
                                        <input type="radio" class="btn-check" name="status_pendaftaran" id="status_ditolak" value="ditolak" {{ $pendaftaran->status_pendaftaran == 'ditolak' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-danger w-100 rounded-3 py-2 transition-all small fw-bold d-flex flex-column align-items-center gap-1" for="status_ditolak">
                                            <i class="bi bi-x-circle-fill fs-5"></i> TOLAK
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3" id="kelasSelection">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Tugaskan ke Kelas</label>
                                    <select name="id_kelas" class="form-select rounded-3 shadow-sm border-primary border-opacity-25">
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id_kelas }}" {{ $pendaftaran->id_kelas == $class->id_kelas ? 'selected' : '' }}>
                                                {{ $class->nama_kelas }} (Sisa: {{ $class->kapasitas - $class->siswa_terdaftar_count }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">Wajib diisi jika status <strong>TERIMA</strong></small>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" onclick="confirmStatusPendaftaran()" class="btn btn-primary flex-grow-1 rounded-pill fw-bold shadow-sm border-0 py-2">
                                        <i class="bi bi-save2-fill me-2"></i>Simpan Keputusan
                                    </button>
                                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-secondary rounded-pill fw-bold px-3 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-arrow-left"></i>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT: Tabs -->
    <div class="col-12">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                <ul class="nav nav-pills nav-fill gap-3 p-1 bg-light rounded-pill mb-3" id="detailTab" role="tablist">
                    <li class="nav-item border-0">
                        <button class="nav-link active rounded-pill fw-bold py-2 transition-all" id="bio-tab" data-bs-toggle="tab" data-bs-target="#tab-biodata" type="button">
                            <i class="bi bi-person-fill me-2"></i>Biodata
                        </button>
                    </li>
                    <li class="nav-item border-0">
                        <button class="nav-link rounded-pill fw-bold py-2 transition-all" id="school-tab" data-bs-toggle="tab" data-bs-target="#tab-sekolah" type="button">
                            <i class="bi bi-building-fill me-2"></i>Sekolah & Akademik
                        </button>
                    </li>
                    <li class="nav-item border-0">
                        <button class="nav-link rounded-pill fw-bold py-2 transition-all" id="family-tab" data-bs-toggle="tab" data-bs-target="#tab-keluarga" type="button">
                            <i class="bi bi-people-fill me-2"></i>Keluarga
                        </button>
                    </li>
                    <li class="nav-item border-0">
                        <button class="nav-link rounded-pill fw-bold py-2 transition-all" id="doc-tab" data-bs-toggle="tab" data-bs-target="#tab-dokumen" type="button">
                            <i class="bi bi-file-earmark-pdf-fill me-2"></i>Dokumen
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-0">
                <div class="tab-content" id="detailTabContent">
                    <!-- Tab Biodata -->
                    <div class="tab-pane fade show active" id="tab-biodata" role="tabpanel">
                        <div class="p-4 bg-white">
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-4 d-flex align-items-center">
                                <i class="bi bi-info-circle-fill text-primary me-2"></i>Informasi Pribadi & Kontak
                            </h6>
                            <div class="row g-4">
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light p-2 rounded-3 text-secondary">
                                            <i class="bi bi-gender-ambiguous fs-5"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Jenis Kelamin</small>
                                            <span class="fw-bold text-dark">{{ $pendaftaran->siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light p-2 rounded-3 text-secondary">
                                            <i class="bi bi-moon-stars-fill fs-5"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Agama</small>
                                            <span class="fw-bold text-dark">{{ $pendaftaran->siswa->agama ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light p-2 rounded-3 text-secondary">
                                            <i class="bi bi-calendar-event-fill fs-5"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Lahir</small>
                                            <span class="fw-bold text-dark text-truncate d-block" title="{{ $pendaftaran->siswa->tempat_lahir ?? '-' }}, {{ $pendaftaran->siswa->tanggal_lahir ? \Carbon\Carbon::parse($pendaftaran->siswa->tanggal_lahir)->translatedFormat('d F Y') : '-' }}">
                                                {{ $pendaftaran->siswa->tempat_lahir ?? '-' }}, {{ $pendaftaran->siswa->tanggal_lahir ? \Carbon\Carbon::parse($pendaftaran->siswa->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light p-2 rounded-3 text-secondary">
                                            <i class="bi bi-telephone-fill fs-5"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">No. HP</small>
                                            <span class="fw-bold text-dark">{{ $pendaftaran->siswa->no_hp ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 border-top pt-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light p-2 rounded-3 text-secondary">
                                            <i class="bi bi-envelope-at-fill fs-5"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Alamat Email Login</small>
                                            <span class="fw-bold text-dark">{{ $pendaftaran->siswa->user->email ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 border-top pt-4">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="bg-light p-2 rounded-3 text-secondary">
                                            <i class="bi bi-geo-alt-fill fs-5"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Alamat Lengkap</small>
                                            <span class="fw-bold text-dark">
                                                {{ $pendaftaran->siswa->alamat ?? '-' }}
                                                @if($pendaftaran->siswa->kecamatan), Kec. {{ $pendaftaran->siswa->kecamatan }} @endif
                                                @if($pendaftaran->siswa->kabupaten), {{ $pendaftaran->siswa->kabupaten }} @endif
                                                @if($pendaftaran->siswa->provinsi), {{ $pendaftaran->siswa->provinsi }} @endif
                                                @if($pendaftaran->siswa->kode_pos) ({{ $pendaftaran->siswa->kode_pos }}) @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Sekolah -->
                    <div class="tab-pane fade" id="tab-sekolah" role="tabpanel">
                        <div class="p-4 bg-white">
                            <div class="row g-4">
                                <div class="col-md-7">
                                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-4 d-flex align-items-center">
                                        <i class="bi bi-mortarboard-fill text-primary me-2"></i>Informasi Sekolah Asal
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <div class="p-3 rounded-4 border border-light bg-light bg-opacity-25 shadow-sm h-100">
                                                <small class="text-muted d-block mb-1">Nama Sekolah</small>
                                                <span class="fw-bold text-dark d-block text-truncate" title="{{ $pendaftaran->siswa->asalSekolah->nama_sekolah ?? '-' }}">{{ $pendaftaran->siswa->asalSekolah->nama_sekolah ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 rounded-4 border border-light bg-light bg-opacity-25 shadow-sm h-100">
                                                <small class="text-muted d-block mb-1">Status Sekolah</small>
                                                <span class="fw-bold text-dark">{{ $pendaftaran->siswa->asalSekolah->status_sekolah ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 rounded-4 border border-light bg-light bg-opacity-25 shadow-sm h-100">
                                                <small class="text-muted d-block mb-1">NPSN</small>
                                                <span class="fw-bold text-dark">{{ $pendaftaran->siswa->asalSekolah->npsn ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 rounded-4 border border-light bg-light bg-opacity-25 shadow-sm h-100">
                                                <small class="text-muted d-block mb-1">Tahun Lulus</small>
                                                <span class="fw-bold text-dark">{{ $pendaftaran->siswa->asalSekolah->tahun_lulus ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-4 d-flex align-items-center">
                                        <i class="bi bi-award-fill text-warning me-2"></i>Akademik
                                    </h6>
                                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-primary bg-gradient text-white">
                                        <div class="card-body p-4 text-center">
                                            <small class="d-block mb-1 text-uppercase fw-bold opacity-75 letter-spacing-1">Nilai Rata-rata Raport</small>
                                            <div class="display-4 fw-bold mb-0">{{ $pendaftaran->siswa->akademik->nilai_rata_rata ?? '0' }}</div>
                                            <small class="opacity-75">Berdasarkan data akademik terakhir</small>
                                        </div>
                                    </div>
                                    
                                    <div class="p-3 rounded-4 border border-warning border-opacity-25 bg-warning bg-opacity-10 shadow-sm">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="bi bi-trophy-fill text-warning me-2"></i>
                                            <small class="text-muted text-uppercase fw-bold letter-spacing-1" style="font-size: 0.65rem;">Prestasi & Catatan</small>
                                        </div>
                                        <p class="fw-bold small text-dark mb-0" style="white-space: pre-wrap; line-height: 1.5;">{{ $pendaftaran->siswa->akademik->prestasi ?? 'Tidak ada data prestasi yang tercatat.' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Keluarga -->
                    <div class="tab-pane fade" id="tab-keluarga" role="tabpanel">
                        <div class="p-4 bg-white">
                            <div class="row g-4 mb-4">
                                <div class="col-md-6 border-end">
                                    <div class="card border-0 shadow-sm h-100 rounded-4 bg-light bg-opacity-50">
                                        <div class="card-body p-4">
                                            <h6 class="fw-bold text-primary mb-4 border-bottom pb-2 d-flex align-items-center">
                                                <i class="bi bi-person-fill-check me-2"></i>Data Ayah
                                            </h6>
                                            <div class="row g-3">
                                                <div class="col-12"><small class="text-muted d-block">Nama Lengkap</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->orangTua->nama_ayah ?? '-' }}</span></div>
                                                <div class="col-6"><small class="text-muted d-block">Pekerjaan</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->orangTua->pekerjaan_ayah ?? '-' }}</span></div>
                                                <div class="col-6"><small class="text-muted d-block">Pendidikan</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->orangTua->pendidikan_ayah ?? '-' }}</span></div>
                                                <div class="col-6"><small class="text-muted d-block">No HP</small><span class="fw-bold text-primary">{{ $pendaftaran->siswa->orangTua->no_hp_ayah ?? '-' }}</span></div>
                                                <div class="col-6"><small class="text-muted d-block">Pendapatan</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->orangTua->pendapatan_ayah ?? '-' }}</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 shadow-sm h-100 rounded-4 bg-light bg-opacity-50">
                                        <div class="card-body p-4">
                                            <h6 class="fw-bold text-danger mb-4 border-bottom pb-2 d-flex align-items-center">
                                                <i class="bi bi-person-heart me-2"></i>Data Ibu
                                            </h6>
                                            <div class="row g-3">
                                                <div class="col-12"><small class="text-muted d-block">Nama Lengkap</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->orangTua->nama_ibu ?? '-' }}</span></div>
                                                <div class="col-6"><small class="text-muted d-block">Pekerjaan</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->orangTua->pekerjaan_ibu ?? '-' }}</span></div>
                                                <div class="col-6"><small class="text-muted d-block">Pendidikan</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->orangTua->pendidikan_ibu ?? '-' }}</span></div>
                                                <div class="col-6"><small class="text-muted d-block">No HP</small><span class="fw-bold text-primary">{{ $pendaftaran->siswa->orangTua->no_hp_ibu ?? '-' }}</span></div>
                                                <div class="col-6"><small class="text-muted d-block">Pendapatan</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->orangTua->pendapatan_ibu ?? '-' }}</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="bg-primary bg-opacity-10 rounded-4 p-4 border border-primary border-opacity-10 position-relative overflow-hidden">
                                        <i class="bi bi-emoji-smile-fill position-absolute text-primary opacity-10" style="font-size: 8rem; right: -20px; top: -20px;"></i>
                                        <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                                            <i class="bi bi-person-lines-fill me-2"></i>Informasi Wali (Alternatif)
                                        </h6>
                                        <div class="row g-4">
                                            <div class="col-md-4 border-end border-primary border-opacity-25 pb-2"><small class="text-muted d-block">Nama Wali</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->wali->nama_wali ?? '-' }}</span></div>
                                            <div class="col-md-4 border-end border-primary border-opacity-25 pb-2"><small class="text-muted d-block">Pekerjaan</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->wali->pekerjaan_wali ?? '-' }}</span></div>
                                            <div class="col-md-4 pb-2"><small class="text-muted d-block">No Handphone</small><span class="fw-bold text-dark">{{ $pendaftaran->siswa->wali->no_hp_wali ?? '-' }}</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Dokumen -->
                    <div class="tab-pane fade" id="tab-dokumen" role="tabpanel">
                        <div class="p-4 bg-white">
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-4 d-flex align-items-center">
                                <i class="bi bi-folder-check text-success me-2"></i>Verifikasi Berkas Pendukung
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle custom-table border-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-0 rounded-start" width="5%">No</th>
                                            <th class="border-0">Jenis Dokumen</th>
                                            <th class="border-0">Nama File</th>
                                            <th class="border-0">Status</th>
                                            <th class="border-0 rounded-end" width="25%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-0">
                                        @forelse($pendaftaran->siswa->dokumen as $d)
                                        <tr class="mb-2">
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="fw-bold">
                                                {{ $d->jenis_dokumen }}
                                                @if($d->jenis_dokumen == 'Dokumen Lainnya' && $d->nama_dokumen)
                                                    <div class="small text-muted fw-normal fst-italic">("{{ $d->nama_dokumen }}")</div>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm" onclick="showDocument('{{ asset('storage/' . $d->path_file) }}', '{{ $d->jenis_dokumen }}')">
                                                    <i class="bi bi-eye-fill me-1"></i> Preview
                                                </button>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill {{ $d->status_verifikasi == 'valid' ? 'bg-success' : ($d->status_verifikasi == 'menunggu' ? 'bg-warning text-dark' : 'bg-danger') }} px-3 py-2">
                                                    {{ ucfirst($d->status_verifikasi) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($d->status_verifikasi == 'menunggu')
                                                    <div class="d-flex gap-2">
                                                        <form action="{{ route('admin.dokumen.verify', $d->id_dokumen) }}" method="POST" class="form-verify">
                                                            @csrf
                                                            <input type="hidden" name="status_verifikasi" value="valid">
                                                            <button type="button" class="btn btn-success btn-sm rounded-pill px-3 btn-verify" data-action="valid">
                                                                <i class="bi bi-check-lg"></i> Valid
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('admin.dokumen.verify', $d->id_dokumen) }}" method="POST" class="form-verify">
                                                            @csrf
                                                            <input type="hidden" name="status_verifikasi" value="ditolak">
                                                            <button type="button" class="btn btn-danger btn-sm rounded-pill px-3 btn-verify" data-action="tolak">
                                                                <i class="bi bi-x-lg"></i> Tolak
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <button class="btn btn-sm btn-light text-muted rounded-pill px-3" disabled><i class="bi bi-check-all me-1"></i> Terverifikasi</button>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted border-0 bg-light rounded-4">
                                                <i class="bi bi-folder-x fs-1 opacity-25 d-block mb-3"></i>
                                                Belum ada dokumen yang diunggah.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Document Preview Modal -->
<div class="modal fade" id="documentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header bg-dark text-white border-bottom-0">
                <h5 class="modal-title" id="docTitle">Preview Dokumen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light text-center d-flex align-items-center justify-content-center" style="min-height: 500px;">
                <div id="fileContainer" class="w-100 h-100 p-3">
                    <!-- Content will be injected here -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // SweetAlert for Document Verification (Little Buttons)
    document.querySelectorAll('.btn-verify').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            const action = this.getAttribute('data-action');
            const title = action === 'valid' ? 'Validasi Dokumen?' : 'Tolak Dokumen?';
            const text = action === 'valid' ? 'Dokumen akan ditandai VALID.' : 'Dokumen akan ditandai DITOLAK.';
            const icon = action === 'valid' ? 'success' : 'warning';
            const confirmBtnColor = action === 'valid' ? '#198754' : '#dc3545';

            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: confirmBtnColor,
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // SweetAlert for Final Registration Status
    function confirmStatusPendaftaran() {
        const form = document.getElementById('formVerifyPendaftaran');
        const selected = document.querySelector('input[name="status_pendaftaran"]:checked');
        
        if (!selected) {
            Swal.fire('Pilih Status', 'Silakan pilih status terlebih dahulu.', 'info');
            return;
        }

        const status = selected.value;
        const idKelas = document.querySelector('select[name="id_kelas"]').value;

        if (status === 'diterima' && !idKelas) {
            Swal.fire('Pilih Kelas', 'Silakan pilih kelas untuk siswa yang diterima.', 'warning');
            return;
        }

        let title, text, icon, color;

        if (status === 'diterima') {
            title = 'Terima Siswa?';
            text = 'Siswa akan resmi diterima di jurusan ini. Kuota akan berkurang.';
            icon = 'success';
            color = '#198754';
        } else if (status === 'ditolak') {
            title = 'Tolak Siswa?';
            text = 'Siswa akan ditolak. Kuota akan dikembalikan (jika sebelumnya diterima).';
            icon = 'error';
            color = '#dc3545';
        } else {
            title = 'Set Menunggu?';
            text = 'Status akan diubah menjadi Menunggu.';
            icon = 'warning';
            color = '#ffc107';
        }

        Swal.fire({
            title: title,
            text: text,
            icon: icon,
            showCancelButton: true,
            confirmButtonColor: color,
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Simpan Status!',
             cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    function showDocument(url, title) {
        document.getElementById('docTitle').innerText = title;
        const container = document.getElementById('fileContainer');
        container.innerHTML = ''; // Clear previous content

        const ext = url.split('.').pop().toLowerCase();

        if (['jpg', 'jpeg', 'png', 'gif', 'bmp'].includes(ext)) {
            const img = document.createElement('img');
            img.src = url;
            img.className = 'img-fluid rounded shadow-sm';
            img.style.maxHeight = '80vh';
            container.appendChild(img);
        } else if (ext === 'pdf') {
            const iframe = document.createElement('iframe');
            iframe.src = url;
            iframe.style.width = '100%';
            iframe.style.height = '80vh';
            iframe.className = 'rounded shadow-sm border-0';
            container.appendChild(iframe);
        } else {
            const msg = document.createElement('div');
            msg.className = 'alert alert-info d-inline-block';
            msg.innerHTML = '<i class="bi bi-info-circle me-2"></i>File ini tidak dapat dipreview. <br><a href="' + url + '" target="_blank" class="btn btn-primary mt-2">Download File</a>';
            container.appendChild(msg);
        }

        new bootstrap.Modal(document.getElementById('documentModal')).show();
    }
</script>
<style>
    .btn-check:checked + label.btn-outline-success {
        background-color: #198754;
        color: white;
        box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
    }
    .btn-check:checked + label.btn-outline-warning {
        background-color: #ffc107;
        color: black;
        box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
    }
    .btn-check:checked + label.btn-outline-danger {
        background-color: #dc3545;
        color: white;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    }
    .check-icon {
        opacity: 0;
        transition: opacity 0.2s;
    }
    .btn-check:checked + label .check-icon {
        opacity: 1;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
    .letter-spacing-1 {
        letter-spacing: 1px;
    }
    .custom-table > :not(caption) > * > * {
        border-bottom-color: #eee !important;
    }
    .border-bottom {
        border-bottom-color: #eee !important;
    }
    .border-start {
        border-left-color: #eee !important;
    }
    .border-top {
        border-top-color: #eee !important;
    }
</style>
@endpush

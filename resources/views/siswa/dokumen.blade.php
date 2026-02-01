@extends('layouts.siswa')

@section('title', 'Unggah Berkas Persyaratan - SPMB Online')

@section('content')
<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
            <i class="bi bi-cloud-arrow-up-fill text-primary fs-4"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold" style="color: #4361ee;">Unggah Berkas Persyaratan</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('siswa.dashboard') }}" class="text-decoration-none small text-primary">Home</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">Dokumen</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <!-- Main Document Table Card (Polos/Admin Style) -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary rounded-2" style="width: 4px; height: 20px;"></div>
                    <h5 class="fw-bold mb-0 text-dark">Daftar Dokumen Pendukung</h5>
                </div>
                <span class="badge bg-light text-muted border fw-normal px-3 py-2 rounded-pill small">Maks 2MB (PDF/JPG)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 custom-table">
                        <thead class="bg-light text-muted small text-uppercase fw-bold">
                            <tr>
                                <th class="ps-4" style="width: 60px;">No</th>
                                <th>Jenis Berkas</th>
                                <th class="d-none d-md-table-cell">Keterangan</th>
                                <th class="text-center">Status</th>
                                <th class="text-end pe-4" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $docTypes = [
                                    ['id' => 'foto_formal', 'label' => 'Foto Formal', 'icon' => 'bi-person-bounding-box', 'desc' => 'Latar merah/biru, wajah terlihat jelas', 'required' => true],
                                    ['id' => 'kk', 'label' => 'Kartu Keluarga', 'icon' => 'bi-card-list', 'desc' => 'Scan KK asli tingkat keterbacaan tinggi', 'required' => true],
                                    ['id' => 'akta', 'label' => 'Akta Kelahiran', 'icon' => 'bi-file-person', 'desc' => 'Scan Akta asli (Lengkap)', 'required' => true],
                                    ['id' => 'ijazah_sd', 'label' => 'Ijazah SD', 'icon' => 'bi-award', 'desc' => 'Scan Ijazah SD/MI tampak depan', 'required' => true],
                                    ['id' => 'ijazah_smp', 'label' => 'Ijazah SMP', 'icon' => 'bi-award-fill', 'desc' => 'Scan Ijazah SMP/MTs (Asli)', 'required' => true],
                                    ['id' => 'raport', 'label' => 'Raport Terakhir', 'icon' => 'bi-journal-bookmark-fill', 'desc' => 'Lembar nilai semester terakhir', 'required' => true],
                                    ['id' => 'sertifikat', 'label' => 'Sertifikat Prestasi', 'icon' => 'bi-trophy', 'desc' => 'Piagam lomba (Opsional)', 'required' => false],
                                    ['id' => 'dokumen_lainnya', 'label' => 'Dokumen Lainnya', 'icon' => 'bi-folder-plus', 'desc' => 'Pendukung (Opsional)', 'required' => false],
                                ];
                            @endphp

                            @foreach($docTypes as $index => $type)
                                @php
                                    $existingDoc = $dokumen->where('jenis_dokumen', $type['label'])->first();
                                @endphp
                                <tr class="transition-all">
                                    <td class="ps-4 text-muted small text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi {{ $type['icon'] }} text-primary"></i>
                                            <span class="fw-bold text-dark">{{ $type['label'] }}</span>
                                            @if($type['id'] == 'dokumen_lainnya' && $existingDoc && $existingDoc->nama_dokumen)
                                                <small class="text-primary fw-medium ms-1">("{{ $existingDoc->nama_dokumen }}")</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-muted small d-none d-md-table-cell">{{ $type['desc'] }}</td>
                                    <td class="text-center">
                                        @if($existingDoc)
                                            @if($existingDoc->status_verifikasi == 'valid')
                                                <span class="badge bg-success rounded-pill px-3 py-2">
                                                    <i class="bi bi-check-circle-fill me-1"></i> Valid
                                                </span>
                                            @elseif($existingDoc->status_verifikasi == 'ditolak')
                                                <span class="badge bg-danger rounded-pill px-3 py-2" data-bs-toggle="tooltip" title="{{ $existingDoc->keterangan }}">
                                                    <i class="bi bi-x-circle-fill me-1"></i> Ditolak
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                                    <i class="bi bi-hourglass-split me-1"></i> Verifikasi
                                                </span>
                                            @endif
                                        @else
                                            @if($type['required'])
                                                <span class="badge bg-light text-danger border border-danger border-opacity-25 rounded-pill px-3 py-2">Wajib</span>
                                            @else
                                                <span class="badge bg-light text-muted border rounded-pill px-3 py-2">Opsional</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            @if($existingDoc)
                                                <button onclick="showDocument('{{ asset('storage/' . $existingDoc->path_file) }}', '{{ $type['label'] }}')" class="btn btn-sm btn-info text-white rounded-3" title="Lihat">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-warning text-white rounded-3" data-bs-toggle="modal" data-bs-target="#editModal{{ $type['id'] }}" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button onclick="confirmDelete('{{ $existingDoc->id_dokumen }}')" class="btn btn-sm btn-danger text-white rounded-3" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                                
                                                <!-- Hidden delete form -->
                                                <form id="delete-form-{{ $existingDoc->id_dokumen }}" action="{{ route('siswa.dokumen.destroy', $existingDoc->id_dokumen) }}" method="POST" class="d-none">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>

                                                <!-- Edit Modal -->
                                                <div class="modal fade" id="editModal{{ $type['id'] }}" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content rounded-4 border-0 shadow-lg">
                                                            <div class="modal-header border-bottom px-4 py-3">
                                                                <h6 class="modal-title fw-bold text-dark">Perbarui {{ $type['label'] }}</h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <form action="{{ route('siswa.dokumen.update', $existingDoc->id_dokumen) }}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body p-4">
                                                                    @if($type['id'] == 'dokumen_lainnya')
                                                                        <div class="mb-4">
                                                                            <label class="form-label small fw-bold text-muted text-uppercase">Ganti Nama Dokumen</label>
                                                                            <input type="text" name="nama_dokumen" class="form-control" value="{{ $existingDoc->nama_dokumen ?? '' }}" required>
                                                                        </div>
                                                                    @endif
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-muted text-uppercase">Pilih File Baru</label>
                                                                        <input type="file" name="file" class="form-control" required>
                                                                    </div>
                                                                    <p class="small text-muted mb-0"><i class="bi bi-info-circle me-1"></i> File ini akan menggantikan file lama.</p>
                                                                </div>
                                                                <div class="modal-footer border-top p-3 px-4">
                                                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-warning text-white rounded-pill px-4 fw-bold">Simpan Berubahan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                            @else
                                                <button class="btn btn-sm btn-primary rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#uploadModal{{ $type['id'] }}">
                                                    <i class="bi bi-upload me-1"></i> Unggah
                                                </button>
                                                
                                                <!-- Upload Modal -->
                                                <div class="modal fade" id="uploadModal{{ $type['id'] }}" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content rounded-4 border-0 shadow-lg">
                                                            <div class="modal-header border-bottom px-4 py-3">
                                                                <h6 class="modal-title fw-bold text-dark">Unggah {{ $type['label'] }}</h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <form action="{{ route('siswa.dokumen.store') }}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <div class="modal-body p-4">
                                                                    <input type="hidden" name="jenis_dokumen" value="{{ $type['label'] }}">
                                                                    @if($type['id'] == 'dokumen_lainnya')
                                                                        <div class="mb-4">
                                                                            <label class="form-label small fw-bold text-muted text-uppercase">Beri Nama Dokumen</label>
                                                                            <input type="text" name="nama_dokumen" class="form-control" placeholder="Contoh: Sertifikat Pramuka" required>
                                                                        </div>
                                                                    @endif
                                                                    <div class="mb-3">
                                                                        <label class="form-label small fw-bold text-muted text-uppercase">Pilih File</label>
                                                                        <input type="file" name="file" class="form-control" required>
                                                                    </div>
                                                                    <p class="extra-small text-muted mb-0"><i class="bi bi-info-circle me-1"></i> File PDF/JPG, Max 2MB.</p>
                                                                </div>
                                                                <div class="modal-footer border-top p-3 px-4">
                                                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Unggah Sekarang</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Document Preview Modal -->
<div class="modal fade" id="documentModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-bottom-0 py-3">
                <h6 class="modal-title mb-0" id="docTitle">Pratinjau Dokumen</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 bg-light d-flex align-items-center justify-content-center" style="min-height: 500px;">
                <div id="fileContainer" class="w-100 h-100 p-2 d-flex justify-content-center">
                    <!-- Dynamic Content -->
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-table thead th { border-bottom: none; font-size: 0.75rem; letter-spacing: 0.05em; }
    .transition-all { transition: all 0.2s; }
    .extra-small { font-size: 0.7rem; }
    .btn-info { background-color: #0dcaf0; border-color: #0dcaf0; }
</style>
@endsection

@push('scripts')
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Berkas?',
            text: "Berkas akan dihapus permanen dari server.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e63946',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }

    function showDocument(url, title) {
        document.getElementById('docTitle').innerText = 'Pratinjau: ' + title;
        const container = document.getElementById('fileContainer');
        container.innerHTML = '<div class="spinner-border text-primary my-5" role="status"></div>';

        const ext = url.split('.').pop().toLowerCase();

        setTimeout(() => {
            container.innerHTML = '';
            if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'].includes(ext)) {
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
                iframe.className = 'border-0';
                container.appendChild(iframe);
            } else {
                container.innerHTML = `<div class="p-5 text-center text-muted"><p>Pratinjau tidak tersedia.</p><a href="${url}" target="_blank" class="btn btn-primary rounded-pill">Download File</a></div>`;
            }
        }, 300);

        new bootstrap.Modal(document.getElementById('documentModal')).show();
    }
</script>
@endpush

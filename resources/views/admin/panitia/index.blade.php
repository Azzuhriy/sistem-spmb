@extends('layouts.admin')

@section('title', 'Data Panitia')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary">Data Panitia SPMB</h5>
        <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-person-plus-fill me-2"></i>Tambah Panitia
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive" id="table-panitia-container">
            <table class="table table-hover align-middle custom-table" id="table-panitia">
                <thead class="bg-light">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="10%">Foto</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>JK</th>
                        <th>Alamat</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($panitia as $p)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            @if($p->user && $p->user->foto_profil)
                                <img src="{{ asset('storage/' . $p->user->foto_profil) }}" class="rounded-circle shadow-sm" width="40" height="40" style="object-fit: cover;">
                            @else
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-secondary shadow-sm" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person"></i>
                                </div>
                            @endif
                        </td>
                        <td><span class="fw-bold">{{ $p->nama_panitia }}</span></td>
                        <td><span class="badge bg-light text-dark border">{{ $p->user->username ?? '-' }}</span></td>
                        <td>{{ $p->user->email ?? '-' }}</td>
                        <td>
                            @if($p->jenis_kelamin == 'L')
                                <span class="badge bg-blue-100 text-primary">L</span>
                            @else
                                <span class="badge bg-pink-100 text-danger">P</span>
                            @endif
                        </td>
                        <td><small>{{ Str::limit($p->alamat, 20) }}</small></td>
                        <td>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-info text-white rounded-3" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalView{{ $p->id_panitia }}" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-warning text-white rounded-3" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalEdit{{ $p->id_panitia }}" title="Edit Data">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form id="delete-form-{{ $p->id_panitia }}" action="{{ route('admin.panitia.destroy', $p->id_panitia) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger rounded-3" title="Hapus" onclick="confirmDelete('delete-form-{{ $p->id_panitia }}')"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal View (Premium Modernized) -->
                    <div class="modal fade" id="modalView{{ $p->id_panitia }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                <div class="modal-header bg-white border-bottom px-4 py-3">
                                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                                        <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3">
                                            <i class="bi bi-person-badge text-primary fs-5"></i>
                                        </div>
                                        Detail Panitia
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4 text-center">
                                    <div class="mb-4">
                                        <div class="profile-photo-wrapper shadow-sm border border-4 border-white rounded-circle overflow-hidden bg-light mx-auto mb-3" 
                                             style="width: 140px; height: 140px;">
                                            @if($p->user && $p->user->foto_profil)
                                                <img src="{{ asset('storage/' . $p->user->foto_profil) }}" class="w-100 h-100 object-fit-cover">
                                            @else
                                                <div class="h-100 d-flex align-items-center justify-content-center text-primary fw-bold fs-1" style="background-color: rgba(67, 97, 238, 0.1);">
                                                    {{ substr($p->nama_panitia, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                        <h4 class="fw-bold text-dark mb-1">{{ $p->nama_panitia }}</h4>
                                        <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill font-monospace">{{ $p->user->email ?? '-' }}</span>
                                    </div>
                                    
                                    <div class="row g-3 text-start">
                                        <div class="col-6">
                                            <div class="p-3 bg-light rounded-4">
                                                <small class="text-muted d-block small mb-1">Username</small>
                                                <span class="fw-bold text-dark">{{ $p->user->username ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-3 bg-light rounded-4">
                                                <small class="text-muted d-block small mb-1">Jenis Kelamin</small>
                                                <span class="fw-bold text-dark">{{ $p->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="p-3 bg-light rounded-4">
                                                <small class="text-muted d-block small mb-1">Alamat</small>
                                                <span class="fw-bold text-dark small">{{ $p->alamat }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 justify-content-center pb-4 text-center">
                                    <button type="button" class="btn btn-soft-secondary px-5 rounded-pill fw-bold" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Edit (Premium Modernized) -->
                    <div class="modal fade" id="modalEdit{{ $p->id_panitia }}" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                                <form action="{{ route('admin.panitia.update', $p->id_panitia) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header bg-white border-bottom px-4 py-3">
                                        <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                                            <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3">
                                                <i class="bi bi-pencil-square text-primary fs-5"></i>
                                            </div>
                                            Edit Data Panitia
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row g-4">
                                            <!-- Column 1: Photo Update (Circle style) -->
                                            <div class="col-md-4 text-center border-end pe-md-4">
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-bold small text-muted"><i class="bi bi-camera me-1"></i>Ubah Foto</label>
                                                </div>
                                                <div class="position-relative d-inline-block mb-3">
                                                    <div class="profile-photo-wrapper shadow-sm border border-3 border-white rounded-circle overflow-hidden bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 140px; height: 140px;">
                                                        @if($p->user->foto_profil)
                                                            <img id="edit-preview-{{ $p->id_panitia }}" src="{{ asset('storage/' . $p->user->foto_profil) }}" class="w-100 h-100 object-fit-cover shadow-sm bg-white">
                                                        @else
                                                            <div id="edit-placeholder-{{ $p->id_panitia }}" class="h-100 d-flex align-items-center justify-content-center">
                                                                <i class="bi bi-person text-secondary opacity-25" style="font-size: 3rem;"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    <label for="edit-foto-{{ $p->id_panitia }}" class="btn btn-premium rounded-circle position-absolute bottom-0 end-0 shadow-sm border border-2 border-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; transform: translate(5%, 5%);">
                                                        <i class="bi bi-camera-fill"></i>
                                                    </label>
                                                </div>
                                                <input type="file" id="edit-foto-{{ $p->id_panitia }}" name="foto_profil" class="d-none" accept="image/*" onchange="previewImage(this, 'edit-preview-{{ $p->id_panitia }}', 'edit-placeholder-{{ $p->id_panitia }}')">
                                                
                                                <div class="mt-3 p-3 bg-light rounded-4 text-start">
                                                    <small class="text-muted d-block mb-1 fw-bold">Login Access</small>
                                                    <span class="badge bg-white text-dark border shadow-sm px-3 py-2 w-100 rounded-pill"><i class="bi bi-at me-1 text-primary"></i>{{ $p->user->username }}</span>
                                                </div>
                                            </div>

                                            <!-- Column 2: Details (Floating Labels) -->
                                            <div class="col-md-8">
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <div class="form-floating border-bottom-focus">
                                                            <input type="text" name="nama_panitia" class="form-control border-0 bg-light border-bottom border-primary" value="{{ $p->nama_panitia }}" required placeholder="Nama">
                                                            <label class="text-primary fw-bold small">Nama Lengkap</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-floating border-bottom-focus">
                                                            <select name="jenis_kelamin" class="form-select border-0 bg-light border-bottom border-primary" required>
                                                                <option value="L" {{ $p->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                                                <option value="P" {{ $p->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                                                            </select>
                                                            <label class="text-primary fw-bold small">Jenis Kelamin</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-floating border-bottom-focus">
                                                            <input type="email" name="email" class="form-control border-0 bg-light border-bottom border-primary" value="{{ $p->user->email }}" required placeholder="Email">
                                                            <label class="text-primary fw-bold small">Email</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-floating border-bottom-focus">
                                                            <textarea name="alamat" class="form-control border-0 bg-light border-bottom border-primary" style="height: 80px" required placeholder="Alamat">{{ $p->alamat }}</textarea>
                                                            <label class="text-primary fw-bold small">Alamat Lengkap</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mt-4">
                                                        <div class="p-4 bg-light rounded-4 border border-light shadow-sm">
                                                            <div class="mb-3 text-dark small fw-bold d-flex align-items-center">
                                                                <i class="bi bi-shield-lock-fill me-2 text-primary"></i> Keamanan Akun
                                                            </div>
                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <div class="form-floating border-bottom-focus">
                                                                        <input type="password" name="password" class="form-control border-0 bg-white border-bottom border-primary-subtle" placeholder="Password Baru">
                                                                        <label class="small text-muted">Password Baru</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-floating border-bottom-focus">
                                                                        <input type="password" name="password_confirmation" class="form-control border-0 bg-white border-bottom border-primary-subtle" placeholder="Konfirmasi">
                                                                        <label class="small text-muted">Konfirmasi Password</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12 mt-1">
                                                                    <small class="text-muted fst-italic">Kosongkan jika tidak ingin mengubah password.</small>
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
                                        <button type="submit" class="btn btn-premium px-5 rounded-pill fw-bold shadow-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah (Premium Modernized) -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="{{ route('admin.panitia.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-white border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                        <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3">
                            <i class="bi bi-person-plus-fill text-primary fs-5"></i>
                        </div>
                        Tambah Panitia Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <!-- Left: Photo (Circle style) -->
                        <div class="col-md-4 text-center border-end pe-md-4">
                             <div class="mb-3 text-start">
                                <label class="form-label fw-bold small text-muted"><i class="bi bi-camera me-1"></i>Pas Foto</label>
                            </div>
                            <div class="position-relative d-inline-block mb-3">
                                <div class="profile-photo-wrapper shadow-sm border border-3 border-white rounded-circle overflow-hidden bg-light d-flex align-items-center justify-content-center" 
                                     style="width: 140px; height: 140px;">
                                    <img id="create-panitia-preview" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" class="w-100 h-100 object-fit-cover d-none">
                                    <div id="create-panitia-placeholder" class="text-center">
                                        <i class="bi bi-person text-secondary opacity-25" style="font-size: 3.5rem;"></i>
                                    </div>
                                </div>
                                <label for="create-panitia-foto" class="btn btn-premium rounded-circle position-absolute bottom-0 end-0 shadow-sm border border-2 border-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; transform: translate(5%, 5%);">
                                    <i class="bi bi-plus-lg"></i>
                                </label>
                            </div>
                            <input type="file" id="create-panitia-foto" name="foto_profil" class="d-none" accept="image/*" onchange="previewImage(this, 'create-panitia-preview', 'create-panitia-placeholder')">
                            <p class="small text-muted mb-0 fw-medium">Upload Foto (Opsional)</p>
                            @error('foto_profil') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        
                        <!-- Right: Inputs (Floating Labels) -->
                         <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating border-bottom-focus">
                                        <input type="text" name="nama_panitia" class="form-control border-0 bg-light border-bottom border-primary @error('nama_panitia') is-invalid @enderror" required placeholder="Nama" value="{{ old('nama_panitia') }}">
                                        <label class="text-primary fw-bold small">Nama Lengkap Panitia</label>
                                        @error('nama_panitia') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating border-bottom-focus">
                                        <input type="text" name="username" class="form-control border-0 bg-light border-bottom border-primary @error('username') is-invalid @enderror" required placeholder="Username" value="{{ old('username') }}">
                                        <label class="text-primary fw-bold small">Username Login</label>
                                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating border-bottom-focus">
                                        <input type="email" name="email" class="form-control border-0 bg-light border-bottom border-primary @error('email') is-invalid @enderror" required placeholder="Email" value="{{ old('email') }}">
                                        <label class="text-primary fw-bold small">Email Aktif</label>
                                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating border-bottom-focus">
                                        <select name="jenis_kelamin" class="form-select border-0 bg-light border-bottom border-primary" required>
                                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                        <label class="text-primary fw-bold small">Jenis Kelamin</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating border-bottom-focus">
                                        <input type="password" name="password" class="form-control border-0 bg-light border-bottom border-primary @error('password') is-invalid @enderror" required placeholder="Password">
                                        <label class="text-primary fw-bold small">Password</label>
                                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating border-bottom-focus">
                                        <textarea name="alamat" class="form-control border-0 bg-light border-bottom border-primary" style="height: 100px" required placeholder="Alamat">{{ old('alamat') }}</textarea>
                                        <label class="text-primary fw-bold small">Alamat Lengkap Domisili</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-3 px-4">
                    <button type="button" class="btn btn-soft-secondary px-4 rounded-pill fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>

<script>
    function previewImage(input, previewId, placeholderId) {
        const preview = document.getElementById(previewId);
        const placeholder = document.getElementById(placeholderId);
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                preview.style.display = 'block'; // Ensure inline style doesn't conflict
                if(placeholder) {
                    placeholder.classList.add('d-none');
                    placeholder.style.display = 'none';
                }
            }
            reader.readAsDataURL(file);
        }
    }

    function initPanitiaTable() {
        if ($.fn.DataTable.isDataTable('#table-panitia')) {
            $('#table-panitia').DataTable().destroy();
        }
        $('#table-panitia').DataTable({
            "pageLength": 10,
            "lengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            "dom": "<'row mb-3'<'col-md-6'l><'col-md-6 d-flex align-items-center justify-content-end'f>>rtip",
            "initComplete": function() {
                var refreshBtn = $('<button class="btn-refresh-polos" title="Refresh Tabel"><i class="bi bi-arrow-clockwise"></i></button>');
                $('.dataTables_filter').append(refreshBtn);

                refreshBtn.on('click', function() {
                    var btn = $(this);
                    btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                    btn.prop('disabled', true);
                    $('#table-panitia-container').load(location.href + ' #table-panitia-container > *', function() {
                        initPanitiaTable();
                    });
                });
            }
        });
    }

    $(document).ready(function() {
        initPanitiaTable();

        // Auto-reopen Create Modal if there are validation errors
        @if($errors->any())
            $('#modalTambah').modal('show');
        @endif
    });
</script>
@endpush

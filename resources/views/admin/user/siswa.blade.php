@extends('layouts.admin')

@section('title', 'Kelola Akun Siswa')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary">Kelola Akun Siswa</h5>
        <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="bi bi-person-plus-fill me-2"></i>Tambah Akun
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive" id="table-user-container">
            <table class="table table-hover align-middle custom-table" id="table-user">
                <thead class="bg-light">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="10%">Avatar</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Waktu Daftar</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            @if($user->foto_profil)
                                <img src="{{ asset('storage/' . $user->foto_profil) }}" class="rounded-circle shadow-sm" style="width: 40px; height: 40px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person text-secondary"></i>
                                </div>
                            @endif
                        </td>
                        <td><span class="fw-bold">{{ $user->name }}</span></td>
                        <td><span class="badge bg-light text-dark border">{{ $user->username }}</span></td>
                        <td>{{ $user->email }}</td>
                        <td class="small text-muted">{{ $user->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-primary btn-sm text-white rounded-3" onclick="viewUser({{ $user }})" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-warning btn-sm text-white rounded-3" onclick="editUser({{ $user }})" title="Edit Akun"
                                    data-foto="{{ $user->foto_profil ? asset('storage/'.$user->foto_profil) : '' }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-danger btn-sm text-white rounded-3" onclick="deleteUser({{ $user->id }})" title="Hapus Akun">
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

<!-- Modal Create (Premium Modernized - Panitia Sync Theme) -->
<div class="modal fade modal-blur" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('admin.akun-siswa.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header bg-white border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                        <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3">
                            <i class="bi bi-person-plus-fill text-primary fs-5"></i>
                        </div>
                        Tambah Akun Siswa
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
                                    <img id="create-akun-preview" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" class="w-100 h-100 object-fit-cover d-none">
                                    <div id="create-akun-placeholder" class="text-center">
                                        <i class="bi bi-person text-secondary opacity-25" style="font-size: 3.5rem;"></i>
                                    </div>
                                </div>
                                <label for="create-akun-foto" class="btn btn-premium rounded-circle position-absolute bottom-0 end-0 shadow-sm border border-2 border-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; transform: translate(5%, 5%);">
                                    <i class="bi bi-plus-lg"></i>
                                </label>
                            </div>
                            <input type="file" id="create-akun-foto" name="foto_profil" class="d-none" accept="image/*" onchange="previewImage(this, 'create-akun-preview', 'create-akun-placeholder')">
                            <p class="small text-muted mb-0 fw-medium">Upload Foto (Opsional)</p>
                        </div>
                        
                        <!-- Right: Inputs (Floating Labels) -->
                         <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <input type="hidden" name="modal_type" value="create">
                                    <div class="form-floating border-bottom-focus">
                                        <input type="text" name="name" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="Nama" value="{{ old('name') }}">
                                        <label class="text-primary fw-bold small">Nama Lengkap Siswa</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating border-bottom-focus">
                                        <input type="text" name="username" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="Username" value="{{ old('username') }}">
                                        <label class="text-primary fw-bold small">Username Login</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-floating border-bottom-focus">
                                        <input type="email" name="email" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="Email" value="{{ old('email') }}">
                                        <label class="text-primary fw-bold small">Email Aktif</label>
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
                                                    <input type="password" name="password" class="form-control border-0 bg-white border-bottom border-primary" required placeholder="Password">
                                                    <label class="small text-muted">Password</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating border-bottom-focus">
                                                    <input type="password" name="password_confirmation" class="form-control border-0 bg-white border-bottom border-primary" required placeholder="Konfirmasi">
                                                    <label class="small text-muted">Konfirmasi Password</label>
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
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">Simpan Akun</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit (Premium Modernized - Panitia Sync Theme) -->
<div class="modal fade modal-blur" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="form-edit" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="modal_type" value="edit">
            <input type="hidden" name="username" id="edit-username-input">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header bg-white border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                        <div class="rounded-3 bg-warning bg-opacity-10 p-2 me-3">
                            <i class="bi bi-pencil-square text-warning fs-5"></i>
                        </div>
                        Edit Akun Siswa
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
                                    <img id="edit-preview" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" class="w-100 h-100 object-fit-cover d-none shadow-sm bg-white">
                                    <div id="edit-placeholder" class="h-100 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-person text-secondary opacity-25" style="font-size: 3rem;"></i>
                                    </div>
                                </div>
                                <label for="edit-foto" class="btn btn-warning rounded-circle position-absolute bottom-0 end-0 shadow-sm border border-2 border-white d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px; transform: translate(5%, 5%);">
                                    <i class="bi bi-camera-fill"></i>
                                </label>
                            </div>
                            <input type="file" id="edit-foto" name="foto_profil" class="d-none" accept="image/*" onchange="previewImage(this, 'edit-preview', 'edit-placeholder')">
                            
                            <div class="mt-3 p-3 bg-light rounded-4 text-start">
                                <small class="text-muted d-block mb-1 fw-bold">Login Access</small>
                                <span class="badge bg-white text-dark border shadow-sm px-3 py-2 w-100 rounded-pill"><i class="bi bi-at me-1 text-warning"></i><span id="edit-username-text">Username</span></span>
                            </div>
                        </div>

                        <!-- Column 2: Details (Floating Labels) -->
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating border-bottom-focus">
                                        <input type="text" name="name" id="edit-name" class="form-control border-0 bg-light border-bottom border-warning" required placeholder="Nama">
                                        <label class="text-warning fw-bold small">Nama Lengkap Siswa</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating border-bottom-focus">
                                        <input type="email" name="email" id="edit-email" class="form-control border-0 bg-light border-bottom border-warning" required placeholder="Email">
                                        <label class="text-warning fw-bold small">Email Aktif</label>
                                    </div>
                                </div>
                                
                                <div class="col-12 mt-4">
                                    <div class="p-4 bg-light rounded-4 border border-light shadow-sm">
                                        <div class="mb-3 text-dark small fw-bold d-flex align-items-center">
                                            <i class="bi bi-shield-lock-fill me-2 text-warning"></i> Keamanan Akun
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="form-floating border-bottom-focus">
                                                    <input type="password" name="password" class="form-control border-0 bg-white border-bottom border-warning" placeholder="Password Baru">
                                                    <label class="small text-muted">Password Baru</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating border-bottom-focus">
                                                    <input type="password" name="password_confirmation" class="form-control border-0 bg-white border-bottom border-warning" placeholder="Konfirmasi">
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
                    <button type="submit" class="btn btn-warning px-5 rounded-pill fw-bold text-white shadow-sm">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal View (Premium Modernized - Panitia Sync Theme) -->
<div class="modal fade modal-blur" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-white border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                    <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3">
                        <i class="bi bi-person-badge text-primary fs-5"></i>
                    </div>
                    Detail Profil Siswa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-4">
                    <div class="profile-photo-wrapper shadow-sm border border-4 border-white rounded-circle overflow-hidden bg-light mx-auto mb-3" 
                         style="width: 140px; height: 140px;">
                        <img id="view-foto" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" class="w-100 h-100 object-fit-cover d-none">
                        <div id="view-foto-placeholder" class="h-100 d-flex align-items-center justify-content-center text-primary fw-bold fs-1" style="background-color: rgba(67, 97, 238, 0.1);">
                            <i class="bi bi-person"></i>
                        </div>
                    </div>
                    <h4 id="view-name" class="fw-bold text-dark mb-1"></h4>
                    <span id="view-username" class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill font-monospace"></span>
                </div>
                
                <div class="row g-3 text-start">
                    <div class="col-12">
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-muted d-block small mb-1">Alamat Email</small>
                            <span id="view-email" class="fw-bold text-dark"></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-muted d-block small mb-1">Status Akun</small>
                            <span id="view-role" class="badge bg-success text-white px-3 py-1 rounded-pill fw-bold"></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-muted d-block small mb-1">Dibuat Pada</small>
                            <span id="view-created" class="fw-bold text-dark small"></span>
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

<!-- Modal Delete (Premium Modernized) -->
<div class="modal fade modal-blur" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="form-delete" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-body text-center p-5">
                    <div class="mb-4 d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 shadow-sm" style="width: 90px; height: 90px;">
                        <i class="bi bi-trash3-fill text-danger fs-1"></i>
                    </div>
                    <h3 class="fw-bold mb-3 text-dark">Hapus Akun Ini?</h3>
                    <p class="text-muted mb-4 px-4">
                        Tindakan ini **tidak dapat dibatalkan**. Seluruh data pendaftaran, biodata, dan dokumen yang terkait dengan siswa ini akan terhapus secara permanen.
                    </p>
                    <div class="d-flex flex-column gap-2">
                        <button type="submit" class="btn btn-danger py-3 rounded-3 fw-bold shadow-sm">Ya, Hapus Sekarang</button>
                        <button type="button" class="btn btn-link text-decoration-none text-muted fw-bold py-2" data-bs-dismiss="modal">Batalkan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css">
<style>
    /* Premium Modal Styles */
    .modal-premium-header {
        background: linear-gradient(135deg, #ffffff 0%, #f0f8ff 100%);
        border-bottom: 2px solid #eef2f7;
    }
    
    .modal-side-info {
        background: #f8fbff;
        border-radius: 20px 0 0 20px;
    }
    
    .form-premium-input {
        background-color: #fcfdfe !important;
        border: 1.5px solid #eef2f7 !important;
        border-radius: 12px !important;
        padding: 12px 16px !important;
        transition: all 0.3s ease !important;
        font-weight: 500;
        color: #2c3e50 !important;
    }
    
    .form-premium-input:focus {
        background-color: #fff !important;
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.1) !important;
        transform: translateY(-1px);
    }
    
    .premium-label {
        font-weight: 600;
        color: var(--primary);
        font-size: 0.85rem;
        margin-bottom: 8px;
        display: block;
        transition: all 0.3s ease;
    }
    
    .input-group-premium {
        position: relative;
        margin-bottom: 1.5rem;
    }
    
    .security-badge {
        background: #fff;
        border: 1px solid #eef2f7;
        padding: 20px;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    
    .btn-premium {
        background: var(--primary);
        border: none;
        color: white;
        padding: 12px 35px;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 20px rgba(74, 144, 226, 0.2);
    }
    
    .btn-premium:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 15px 30px rgba(74, 144, 226, 0.3);
        background: #357abd;
        color: white;
    }
    
    .modal-blur {
        backdrop-filter: blur(5px);
    }
    
    .border-bottom-focus {
        border-bottom: 2px solid transparent;
        transition: border-color 0.3s;
    }

    .form-floating > .form-control:focus {
        border-bottom-color: var(--primary) !important;
        box-shadow: none !important;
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
    
    .profile-photo-area {
        padding: 40px 20px;
        background: linear-gradient(135deg, #f8faff 0%, #f0f7ff 100%);
        height: 100%;
    }

    /* Custom Table Fixes */
    .btn-refresh-polos {
        background: transparent;
        border: none;
        color: #7f8c8d;
        padding: 5px 10px;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .btn-refresh-polos:hover {
        background: #f0f2f5;
        color: var(--primary);
    }
</style>
@endpush

@push('scripts')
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
                if(placeholder) placeholder.classList.add('d-none');
            }
            reader.readAsDataURL(file);
        }
    }

    function initUserTable() {
         if ($.fn.DataTable.isDataTable('#table-user')) {
            $('#table-user').DataTable().destroy();
        }
        $('#table-user').DataTable({
            "pageLength": 10,
            "lengthMenu": [[5, 10, 25, 50, 100], [5, 10, 25, 50, 100]],
            "order": [[ 5, "desc" ]],
            "dom": "<'row mb-3'<'col-md-6'l><'col-md-6 d-flex align-items-center justify-content-end'f>>rtip",
            "initComplete": function() {
                var refreshBtn = $('<button class="btn-refresh-polos" title="Refresh Tabel"><i class="bi bi-arrow-clockwise"></i></button>');
                $('.dataTables_filter').append(refreshBtn);

                refreshBtn.on('click', function() {
                    var btn = $(this);
                    btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                    btn.prop('disabled', true);
                    $('#table-user-container').load(location.href + ' #table-user-container > *', function() {
                        initUserTable();
                    });
                });
            }
        });
    }

    $(document).ready(function() {
        initUserTable();

        // Auto-reopen correct Modal if there are validation errors
        @if($errors->any())
            @if(old('modal_type') == 'edit')
                // We need to re-trigger editUser with old data to populate the fields correctly
                // or just show the modal and let old() fill visible inputs.
                // But hidden fields like the action URL and username need special handling.
                $('#editModal').modal('show');
                $('#form-edit').attr('action', '{{ old("modal_action") }}');
                $('#edit-username-input').val('{{ old("username") }}');
                $('#edit-username-text').text('{{ old("username") }}');
            @else
                $('#createModal').modal('show');
            @endif
        @endif
    });

    function editUser(user) {
        let actionUrl = '/admin/akun-siswa/' + user.id;
        $('#form-edit').attr('action', actionUrl);
        
        // Add hidden action for recovery on validation error
        if($('#edit-modal-action').length == 0) {
            $('#form-edit').append(`<input type="hidden" name="modal_action" id="edit-modal-action" value="${actionUrl}">`);
        } else {
            $('#edit-modal-action').val(actionUrl);
        }

        $('#edit-name').val(user.name);
        $('#edit-username-input').val(user.username);
        $('#edit-username-text').text(user.username);
        $('#edit-email').val(user.email);
        
        // Populate Photo
        if(user.foto_profil) {
            $('#edit-preview').attr('src', '/storage/' + user.foto_profil).removeClass('d-none');
            $('#edit-placeholder').addClass('d-none');
        } else {
            $('#edit-preview').addClass('d-none').attr('src', 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');
            $('#edit-placeholder').removeClass('d-none');
        }
        
        $('#editModal').modal('show');
    }

    function viewUser(user) {
        $('#view-name').text(user.name);
        $('#view-username').text(user.username);
        $('#view-email').text(user.email);
        $('#view-role').text(user.role);
        $('#view-created').text(new Date(user.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' }));
        
        if(user.foto_profil) {
            $('#view-foto').attr('src', '/storage/' + user.foto_profil).removeClass('d-none');
            $('#view-foto-placeholder').addClass('d-none');
        } else {
            $('#view-foto').addClass('d-none').attr('src', 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=');
            $('#view-foto-placeholder').removeClass('d-none');
        }
        
        $('#viewModal').modal('show');
    }

    function deleteUser(id) {
        // Use Global SweetAlert Helper
        Swal.fire({
            title: 'Hapus Akun Ini?',
            text: "Menghapus akun ini juga akan menghapus seluruh data siswa terkait!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus Permanen!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit Form via hidden form or AJAX. 
                // Since there is a dedicated delete modal form in DOM, we can just use that or create one on fly.
                // Easier: Use the existing #form-delete but submit it directly.
                let form = $('#form-delete');
                form.attr('action', '/admin/akun-siswa/' + id);
                form.submit();
            }
        });
    }
</script>
@endpush

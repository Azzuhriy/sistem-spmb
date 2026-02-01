@extends('layouts.admin')

@section('title', 'Data Jurusan')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary">Data Jurusan & Kuota</h5>
        <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-2"></i>Tambah Jurusan
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive" id="table-jurusan-container">
            <table class="table table-hover align-middle custom-table" id="table-jurusan">
                <thead class="bg-light">
                    <tr>
                         <th width="15%">Kode Prodi</th>
                         <th width="20%">Nama Prodi</th>
                         <th width="15%">Kuota</th>
                         <th width="15%">Aksi</th>
                     </tr>
                 </thead>
                 <tbody>
                     @foreach($jurusan as $j)
                     <tr>
                         <td><span class="badge bg-light text-dark border shadow-sm">{{ $j->kode_prodi }}</span></td>
                         <td><span class="fw-bold text-dark">{{ $j->nama_prodi }}</span></td>
                         <td>
                             <div class="d-flex flex-column">
                                 <span class="badge rounded-pill px-3 py-2 shadow-sm text-white mb-1" style="background-color: #0d47a1;">
                                     {{ $j->terisi_count }} / {{ $j->kuota }} Siswa
                                 </span>
                                 @php
                                     $totalCap = $j->kelas->sum('kapasitas');
                                     $capColor = $totalCap > $j->kuota ? 'text-danger' : ($totalCap == $j->kuota ? 'text-success' : 'text-muted');
                                 @endphp
                                 <small class="{{ $capColor }} fw-bold" style="font-size: 0.7rem;">
                                     <i class="bi bi-door-open-fill"></i> Cap: {{ $totalCap }}/{{ $j->kuota }}
                                 </small>
                             </div>
                         </td>
                         <td>
                             <div class="d-flex gap-1">
                                 <button type="button" class="btn btn-sm btn-info text-white rounded-3 shadow-sm" 
                                     data-bs-toggle="modal" 
                                     data-bs-target="#modalView{{ $j->kode_prodi }}" title="Lihat Detail">
                                     <i class="bi bi-eye"></i>
                                 </button>
                                 <button type="button" class="btn btn-sm btn-dark text-white rounded-3 shadow-sm" 
                                     data-bs-toggle="modal" 
                                     data-bs-target="#modalKelas{{ $j->kode_prodi }}" title="Kelola Kelas">
                                     <i class="bi bi-door-open-fill"></i>
                                 </button>
                                 <button type="button" class="btn btn-sm btn-warning text-white rounded-3 shadow-sm" 
                                     data-bs-toggle="modal" 
                                     data-bs-target="#modalEdit{{ $j->kode_prodi }}" title="Edit Data">
                                     <i class="bi bi-pencil-square"></i>
                                 </button>
                                 <form id="delete-form-{{ $j->kode_prodi }}" action="{{ route('admin.jurusan.destroy', $j->kode_prodi) }}" method="POST" class="d-inline">
                                     @csrf
                                     @method('DELETE')
                                     <button type="button" class="btn btn-sm btn-danger rounded-3 shadow-sm" title="Hapus" onclick="confirmDelete('delete-form-{{ $j->kode_prodi }}')"><i class="bi bi-trash"></i></button>
                                 </form>
                             </div>
                         </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($jurusan as $j)
<!-- Modal View (Premium Modernized) -->
<div class="modal fade" id="modalView{{ $j->kode_prodi }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-white border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                    <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3">
                        <i class="bi bi-building text-primary fs-5"></i>
                    </div>
                    Detail Jurusan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-4">
                    <div class="avatar-lg bg-light-primary rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 80px; height: 80px; background-color: rgba(67, 97, 238, 0.1);">
                        <i class="bi bi-building text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">{{ $j->nama_prodi }}</h4>
                    <span class="badge bg-primary px-4 py-2 rounded-pill shadow-sm">{{ $j->kode_prodi }}</span>
                </div>
                
                <div class="row g-3 text-start">
                    <div class="col-12">
                        <div class="p-4 bg-light rounded-4 border-start border-4 border-primary">
                            <small class="text-muted d-block mb-1 fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Kuota Tersedia</small>
                            <h3 class="mb-0 fw-bold text-primary">{{ $j->kuota }} <span class="fs-6 text-muted fw-normal">Siswa</span></h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <button type="button" class="btn btn-soft-secondary px-5 rounded-pill fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit (Premium Modernized) -->
<div class="modal fade" id="modalEdit{{ $j->kode_prodi }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="{{ route('admin.jurusan.update', $j->kode_prodi) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-white border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                        <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3">
                            <i class="bi bi-pencil-square text-primary fs-5"></i>
                        </div>
                        Edit Data Jurusan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating border-bottom-focus">
                                <input type="text" name="nama_prodi" class="form-control border-0 bg-light border-bottom border-primary" value="{{ $j->nama_prodi }}" required placeholder="Nama">
                                <label class="text-primary fw-bold small">Nama Program Studi</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating border-bottom-focus">
                                <input type="number" name="kuota" class="form-control border-0 bg-light border-bottom border-primary" value="{{ $j->kuota }}" required placeholder="Kuota">
                                <label class="text-primary fw-bold small">Jumlah Kuota</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info border-0 rounded-4 shadow-sm mb-0">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                                    <div>
                                        <p class="mb-0 small fw-bold">Statistik Saat Ini:</p>
                                        <p class="mb-0 small">- Terisi: {{ $j->terisi_count }} Siswa</p>
                                        <p class="mb-0 small">- Total Kapasitas Kelas: {{ $j->kelas->sum('kapasitas') }} / {{ $j->kuota }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-3 px-4">
                    <button type="button" class="btn btn-soft-secondary px-4 rounded-pill fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Kelola Kelas -->
<div class="modal fade" id="modalKelas{{ $j->kode_prodi }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-white border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                    <div class="rounded-3 bg-dark bg-opacity-10 p-2 me-3">
                        <i class="bi bi-door-open text-dark fs-5"></i>
                    </div>
                    Manajemen Kelas - <span class="text-primary">{{ $j->nama_prodi }}</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Form Tambah Kelas -->
                <div class="card border-0 bg-light rounded-4 mb-4 shadow-sm">
                    <div class="card-body p-3">
                        <form action="{{ route('admin.jurusan.store-kelas', $j->kode_prodi) }}" method="POST">
                            @csrf
                            <div class="row g-2 align-items-end">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase mb-1" style="font-size: 0.65rem;">Nama Kelas (Contoh: X DKV 1)</label>
                                    <input type="text" name="nama_kelas" class="form-control border-0 shadow-sm rounded-3 px-3 py-2" required placeholder="Input Nama Kelas..." value="X {{ $j->nama_prodi }} {{ $j->kelas->count() + 1 }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted text-uppercase mb-1" style="font-size: 0.65rem;">Kapasitas (Sisa Quota: {{ $j->kuota - $j->kelas->sum('kapasitas') }})</label>
                                    <input type="number" name="kapasitas" class="form-control border-0 shadow-sm rounded-3 px-3 py-2" required placeholder="0" value="{{ min($j->kapasitas_per_kelas ?? 32, $j->kuota - $j->kelas->sum('kapasitas')) }}">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 shadow-sm fw-bold">
                                        Tambah
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Daftar Kelas -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-muted small text-uppercase">
                                <th class="border-0 px-3">Nama Kelas</th>
                                <th class="border-0" width="15%">Kapasitas</th>
                                <th class="border-0" width="35%">Terisi / Sisa</th>
                                <th class="border-0 text-end px-3" width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($j->kelas as $k)
                            <tr class="kelas-row">
                                <td class="px-3">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-2 bg-light p-2 me-2">
                                            <i class="bi bi-door-closed text-muted"></i>
                                        </div>
                                        <input type="text" value="{{ $k->nama_kelas }}" class="form-control form-control-sm border-0 bg-transparent fw-bold p-0" readonly id="input-kelas-{{ $k->id_kelas }}">
                                    </div>
                                </td>
                                <td>
                                    <input type="number" value="{{ $k->kapasitas }}" class="form-control form-control-sm border-0 bg-transparent p-0 text-muted" readonly id="input-kapasitas-{{ $k->id_kelas }}">
                                </td>
                                <td>
                                    @php
                                        $terisi = $k->siswa_terdaftar_count;
                                        $sisa = $k->kapasitas - $terisi;
                                        $persen = $k->kapasitas > 0 ? ($terisi / $k->kapasitas) * 100 : 0;
                                        $barColor = $persen >= 100 ? 'bg-danger' : ($persen >= 80 ? 'bg-warning' : 'bg-primary');
                                    @endphp
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="progress flex-grow-1 shadow-none" style="height: 8px; border-radius: 10px; background-color: #f1f3f9;">
                                            <div class="progress-bar {{ $barColor }} rounded-pill" role="progressbar" style="width: {{ $persen }}%"></div>
                                        </div>
                                        <div class="d-flex flex-column align-items-end" style="min-width: 45px;">
                                            <span class="fw-bold small {{ $persen >= 100 ? 'text-danger' : 'text-dark' }}">{{ $terisi }}/{{ $k->kapasitas }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end px-3">
                                    <div class="d-flex gap-2 justify-content-end" id="action-view-{{ $k->id_kelas }}">
                                        <button type="button" class="btn btn-sm btn-outline-warning border-0 rounded-circle" onclick="editKelas('{{ $k->id_kelas }}')" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <form id="delete-kelas-{{ $k->id_kelas }}" action="{{ route('admin.kelas.destroy-kelas', $k->id_kelas) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick="confirmDelete('delete-kelas-{{ $k->id_kelas }}', 'Hapus kelas {{ $k->nama_kelas }}?')" title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="d-none gap-2 justify-content-end" id="action-edit-{{ $k->id_kelas }}">
                                        <form action="{{ route('admin.kelas.update-kelas', $k->id_kelas) }}" method="POST" class="d-flex gap-2 align-items-center">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="nama_kelas" id="hidden-nama-{{ $k->id_kelas }}">
                                            <input type="hidden" name="kapasitas" id="hidden-kapasitas-{{ $k->id_kelas }}">
                                            <button type="button" class="btn btn-sm btn-success rounded-circle shadow-sm" onclick="saveKelas('{{ $k->id_kelas }}')"><i class="bi bi-check-lg"></i></button>
                                            <button type="button" class="btn btn-sm btn-secondary rounded-circle shadow-sm" onclick="cancelEditKelas('{{ $k->id_kelas }}')"><i class="bi bi-x-lg"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted border-0">
                                    <img src="https://illustrations.popsy.co/gray/office-work.svg" alt="empty" style="width: 120px;" class="mb-3 opacity-50">
                                    <p class="small mb-0">Belum ada kelas yang terdaftar</p>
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
@endforeach
 
<!-- Modal Tambah (Premium Modernized) -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="{{ route('admin.jurusan.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-white border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                        <div class="rounded-3 bg-primary bg-opacity-10 p-2 me-3">
                            <i class="bi bi-plus-lg text-primary fs-5"></i>
                        </div>
                        Tambah Jurusan Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating border-bottom-focus">
                                <input type="text" name="kode_prodi" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="Kode">
                                <label class="text-primary fw-bold small">Kode Prodi (Contoh: TKJ, RPL)</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating border-bottom-focus">
                                <input type="text" name="nama_prodi" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="Nama">
                                <label class="text-primary fw-bold small">Nama Lengkap Program Studi</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating border-bottom-focus">
                                <input type="number" name="kuota" class="form-control border-0 bg-light border-bottom border-primary" required placeholder="Kuota">
                                <label class="text-primary fw-bold small">Jumlah Kuota Calon Siswa</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-3 px-4">
                    <button type="button" class="btn btn-soft-secondary px-4 rounded-pill fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">Simpan Jurusan</button>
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
    function editKelas(id) {
        $(`#input-kelas-${id}`).removeClass('border-0 bg-transparent').addClass('border bg-white p-1').removeAttr('readonly');
        $(`#input-kapasitas-${id}`).removeClass('border-0 bg-transparent').addClass('border bg-white p-1').removeAttr('readonly');
        $(`#action-view-${id}`).addClass('d-none');
        $(`#action-edit-${id}`).removeClass('d-none').addClass('d-flex');
    }

    function cancelEditKelas(id) {
        $(`#input-kelas-${id}`).addClass('border-0 bg-transparent').removeClass('border bg-white p-1').attr('readonly', true);
        $(`#input-kapasitas-${id}`).addClass('border-0 bg-transparent').removeClass('border bg-white p-1').attr('readonly', true);
        $(`#action-view-${id}`).removeClass('d-none');
        $(`#action-edit-${id}`).addClass('d-none').removeClass('d-flex');
    }

    function saveKelas(id) {
        const nama = $(`#input-kelas-${id}`).val();
        const kapasitas = $(`#input-kapasitas-${id}`).val();
        $(`#hidden-nama-${id}`).val(nama);
        $(`#hidden-kapasitas-${id}`).val(kapasitas);
        $(`#action-edit-${id} form`).submit();
    }

    function initJurusanTable() {
         if ($.fn.DataTable.isDataTable('#table-jurusan')) {
            $('#table-jurusan').DataTable().destroy();
        }
        $('#table-jurusan').DataTable({
            "dom": "<'row mb-3'<'col-md-6'l><'col-md-6 d-flex align-items-center justify-content-end'f>>rtip",
            "initComplete": function() {
                var refreshBtn = $('<button class="btn-refresh-polos" title="Refresh Tabel"><i class="bi bi-arrow-clockwise"></i></button>');
                $('.dataTables_filter').append(refreshBtn);

                refreshBtn.on('click', function() {
                    var btn = $(this);
                    btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                    btn.prop('disabled', true);
                    $('#table-jurusan-container').load(location.href + ' #table-jurusan-container > *', function() {
                        initJurusanTable();
                    });
                });
            }
        });
    }

    function confirmDelete(formId, customText = 'Data ini akan dihapus secara permanen!') {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: customText,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }

    $(document).ready(function() {
        initJurusanTable();
    });
</script>
@endpush

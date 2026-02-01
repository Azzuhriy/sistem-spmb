@extends('layouts.admin')

@section('title', 'Data Pendaftaran SPMB')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-primary">Data Pendaftaran Masuk</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive" id="table-pendaftaran-container">
            <table class="table table-hover align-middle custom-table" id="table-pendaftaran">
                <thead class="bg-light">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Jurusan Pilihan</th>
                        <th>Jalur</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendaftaran as $p)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $p->nis }}</span></td>
                        <td><span class="fw-bold">{{ $p->siswa->nama_siswa }}</span></td>
                        <td>{{ $p->jurusan->nama_prodi }}</td>
                        <td><span class="badge rounded-pill px-3 py-2 shadow-sm text-white" style="background-color: #0d47a1;">{{ $p->jalur_pendaftaran }}</span></td>
                        <td><small class="text-muted">{{ $p->tanggal_pendaftaran->format('d M Y') }}</small></td>
                        <td>
                            @if($p->status_pendaftaran == 'diterima')
                                <span class="badge bg-success text-white rounded-pill px-3 py-2 shadow-sm">Diterima</span>
                            @elseif($p->status_pendaftaran == 'ditolak')
                                <span class="badge bg-danger text-white rounded-pill px-3 py-2 shadow-sm">Ditolak</span>
                            @else
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm">Menunggu</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.pendaftaran.show', $p->id_pendaftaran) }}" class="btn btn-sm btn-info text-white rounded-3 shadow-sm" title="Lihat Detail">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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
    function initPendaftaranTable() {
        if ($.fn.DataTable.isDataTable('#table-pendaftaran')) {
            $('#table-pendaftaran').DataTable().destroy();
        }
        $('#table-pendaftaran').DataTable({
            "dom": "<'row mb-3'<'col-md-6'l><'col-md-6 d-flex align-items-center justify-content-end'f>>rtip"
        });
 
        var refreshBtn = $('<button class="btn-refresh-polos" title="Refresh Tabel"><i class="bi bi-arrow-clockwise"></i></button>');
        $('.dataTables_filter').append(refreshBtn);

        refreshBtn.on('click', function() {
            $('#table-pendaftaran-container').load(location.href + ' #table-pendaftaran-container > *', function() {
                initPendaftaranTable();
            });
        });
    }

    $(document).ready(function() {
        initPendaftaranTable();
    });
</script>
@endpush

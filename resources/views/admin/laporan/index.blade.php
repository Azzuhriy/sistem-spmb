@extends('layouts.admin')

@section('title', 'Laporan Pendaftaran')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white p-3 rounded-4 border-0 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1 opacity-75">Total Pendaftar</h6>
                        <h3 class="mb-0 fw-bold">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-2 rounded-circle">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white p-3 rounded-4 border-0 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1 opacity-75">Diterima</h6>
                        <h3 class="mb-0 fw-bold">{{ $stats['diterima'] }}</h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-2 rounded-circle">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white p-3 rounded-4 border-0 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1 opacity-75">Ditolak</h6>
                        <h3 class="mb-0 fw-bold">{{ $stats['ditolak'] }}</h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-2 rounded-circle">
                        <i class="bi bi-x-circle-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white p-3 rounded-4 border-0 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1 opacity-75">Menunggu</h6>
                        <h3 class="mb-0 fw-bold">{{ $stats['menunggu'] }}</h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-2 rounded-circle">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h5 class="mb-0 fw-bold text-primary">Data Laporan Pendaftaran</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive" id="table-laporan-container">
                <table class="table table-hover align-middle custom-table" id="table-laporan">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jurusan</th>
                            <th>Jalur</th>
                            <th>Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($laporan as $l)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td><span class="fw-bold">{{ $l->nis }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2 text-secondary fw-bold small"
                                            style="width: 35px; height: 35px;">
                                            {{ substr($l->siswa->nama_siswa, 0, 1) }}
                                        </div>
                                        <span class="fw-bold text-dark">{{ $l->siswa->nama_siswa }}</span>
                                    </div>
                                </td>
                                <td><span
                                        class="badge bg-info bg-opacity-10 text-info border border-info">{{ $l->jurusan->nama_prodi }}</span>
                                </td>
                                <td>{{ $l->jalur_pendaftaran }}</td>
                                <td>
                                    <span
                                        class="badge rounded-pill {{ $l->status_pendaftaran == 'diterima' ? 'bg-success' : ($l->status_pendaftaran == 'ditolak' ? 'bg-danger' : 'bg-warning text-dark') }} px-3">
                                        {{ ucfirst($l->status_pendaftaran) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.pendaftaran.cetak-formulir', $l->id_pendaftaran) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                                        <i class="bi bi-printer-fill me-1"></i> Cetak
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
        function initLaporanTable() {
            if ($.fn.DataTable.isDataTable('#table-laporan')) {
                $('#table-laporan').DataTable().destroy();
            }
            var table = $('#table-laporan').DataTable({
                dom: "<'row mb-3'<'col-md-4'l><'col-md-4 text-center'B><'col-md-4 d-flex align-items-center justify-content-end'f>>rtip",
                buttons: [
                    'copy', 'csv', 'excel', 'pdf'
                ]
            });

            var refreshBtn = $(
                '<button class="btn-refresh-polos" title="Refresh Tabel"><i class="bi bi-arrow-clockwise"></i></button>'
            );
            // Laporan has Buttons, so filter div might be different but usually still dataTables_filter
            $('.dataTables_filter').append(refreshBtn);

            refreshBtn.on('click', function() {
                var btn = $(this);
                btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
                btn.prop('disabled', true);
                $('#table-laporan-container').load(location.href + ' #table-laporan-container > *', function() {
                    initLaporanTable();
                });
            });
        }

        $(document).ready(function() {
            initLaporanTable();
        });
    </script>
@endpush

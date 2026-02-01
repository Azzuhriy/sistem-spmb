@extends('layouts.siswa')

@section('title', 'Status Pendaftaran - SPMB Online')

@section('content')
<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary bg-opacity-10 rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px;">
            <i class="bi bi-send-check-fill text-primary fs-4"></i>
        </div>
        <div>
            <h4 class="mb-0 fw-bold" style="color: #4361ee;">Status & Seleksi SPMB</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('siswa.dashboard') }}" class="text-decoration-none small text-primary">Home</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">Pendaftaran</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-11">
        @if($pendaftaran)
            <!-- STATUS VIEW (Clean Design) -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div class="card-header bg-white p-4 border-0 border-bottom d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary rounded-2 shadow-sm" style="width: 4px; height: 20px;"></div>
                        <h5 class="fw-bold mb-0">Pengumuman Kelulusan</h5>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fw-bold">
                        REG-{{ str_pad($pendaftaran->id_pendaftaran, 5, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <!-- Dynamic Status Banner (Flat Solid Color) -->
                    @php
                        $statusColor = 'primary';
                        $statusIcon = 'bi-hourglass-split';
                        $statusTitle = 'Tahap Verifikasi';
                        $statusDesc = 'Berkas Anda sudah kami terima dan sedang dalam antrean verifikasi petugas.';
                        $bannerBackground = '#4361ee';
                        
                        if($pendaftaran->status_pendaftaran == 'diterima') {
                            $statusColor = 'success';
                            $statusIcon = 'bi-patch-check-fill';
                            $statusTitle = 'SELAMAT, KAMU LOLOS!';
                            $statusDesc = 'Kamu dinyatakan DITERIMA pada kompetensi keahlian pilihanmu. Persiapkan diri untuk daftar ulang.';
                            $bannerBackground = '#10b981';
                        } elseif($pendaftaran->status_pendaftaran == 'ditolak') {
                            $statusColor = 'danger';
                            $statusIcon = 'bi-x-circle-fill';
                            $statusTitle = 'MOHON MAAF';
                            $statusDesc = 'Berdasarkan hasil seleksi, Anda belum dapat bergabung dengan kami tahun ini.';
                            $bannerBackground = '#ef4444';
                        } elseif($pendaftaran->status_pendaftaran == 'menunggu') {
                            $statusColor = 'warning';
                            $statusIcon = 'bi-clock-history';
                            $bannerBackground = '#f59e0b';
                        }
                    @endphp

                    <div class="text-center p-5 text-white position-relative overflow-hidden" style="background: {{ $bannerBackground }};">
                        <div class="position-relative" style="z-index: 5;">
                            <div class="mb-3"><i class="bi {{ $statusIcon }} display-1 shadow-sm"></i></div>
                            <h1 class="fw-bold tracking-tight mb-2">{{ $statusTitle }}</h1>
                            <p class="mb-0 opacity-90 fs-5 fw-light mx-auto" style="max-width: 500px;">{{ $statusDesc }}</p>
                        </div>
                    </div>

                    <!-- Progress Tracker (Polos Style, No stripes, No overlap) -->
                    <div class="p-4 bg-light bg-opacity-50 border-bottom">
                        <div class="mx-auto py-4" style="max-width: 650px;">
                            <div class="position-relative mb-2">
                                <div class="progress shadow-sm" style="height: 6px; background-color: #e2e8f0; margin: 0 21px;">
                                    <div class="progress-bar {{ $pendaftaran->status_pendaftaran == 'ditolak' ? 'bg-danger' : 'bg-primary' }}" 
                                        style="width: {{ $pendaftaran->status_pendaftaran == 'menunggu' ? '50' : '100' }}%;"></div>
                                </div>
                                
                                <div class="position-absolute top-50 start-0 translate-middle rounded-circle border border-4 border-white shadow-sm bg-primary d-flex align-items-center justify-content-center" style="width: 42px; height:42px; z-index: 10;">
                                    <i class="bi bi-check-lg text-white"></i>
                                </div>
                                <div class="position-absolute top-50 start-50 translate-middle rounded-circle border border-4 border-white shadow-sm d-flex align-items-center justify-content-center bg-{{ $pendaftaran->status_pendaftaran == 'menunggu' ? 'warning' : 'primary' }}" style="width: 42px; height:42px; z-index: 10;">
                                    @if($pendaftaran->status_pendaftaran != 'menunggu') <i class="bi bi-check-lg text-white"></i> @else <i class="bi bi-clock text-white"></i> @endif
                                </div>
                                <div class="position-absolute top-50 start-100 translate-middle rounded-circle border border-4 border-white shadow-sm d-flex align-items-center justify-content-center bg-{{ $pendaftaran->status_pendaftaran == 'menunggu' ? 'light' : ($pendaftaran->status_pendaftaran == 'diterima' ? 'success' : 'danger') }}" style="width: 42px; height:42px; z-index: 10;">
                                    @if($pendaftaran->status_pendaftaran == 'menunggu') <i class="bi bi-megaphone text-muted small"></i> @elseif($pendaftaran->status_pendaftaran == 'diterima') <i class="bi bi-award text-white"></i> @else <i class="bi bi-x-lg text-white"></i> @endif
                                </div>
                            </div>
                            
                            <div class="row pt-4 text-center">
                                <div class="col-4">
                                    <span class="small fw-bold text-dark text-uppercase tracking-wider">Pendaftaran</span>
                                </div>
                                <div class="col-4">
                                    <span class="small fw-bold text-dark text-uppercase tracking-wider">Verifikasi</span>
                                </div>
                                <div class="col-4">
                                    <span class="small fw-bold text-dark text-uppercase tracking-wider">Hasil Seleksi</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details Content -->
                    <div class="p-4 p-md-5">
                        <div class="row g-4">
                            <div class="col-md-7">
                                <div class="card border-0 bg-light bg-opacity-50 rounded-4 h-100">
                                    <div class="card-body p-4">
                                        <h6 class="fw-bold text-muted mb-4 border-bottom pb-2 text-uppercase small tracking-widest">Rincian Komitmen</h6>
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <p class="small text-muted mb-1">Jurusan Pilihan</p>
                                                <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $pendaftaran->jurusan->nama_prodi }}</h6>
                                            </div>
                                            <div class="col-6 text-end">
                                                <p class="small text-muted mb-1">Jalur Masuk</p>
                                                <h6 class="fw-bold text-dark mb-0">{{ $pendaftaran->jalur_pendaftaran }}</h6>
                                            </div>
                                            <div class="col-12 mt-3">
                                                <div class="p-3 bg-primary bg-opacity-10 rounded-3 border border-primary border-opacity-10 border-dashed">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <p class="small text-muted mb-0">Ditugaskan di Kelas</p>
                                                            <h6 class="fw-bold text-primary mb-0">{{ $pendaftaran->kelas->nama_kelas ?? 'Menunggu Penempatan Kelas' }}</h6>
                                                        </div>
                                                        <i class="bi bi-door-open-fill text-primary fs-3 opacity-50"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 mt-4">
                                                <div class="p-3 bg-white rounded-3 border">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <p class="small text-muted mb-0">Terdaftar Pada</p>
                                                            <h6 class="fw-bold text-dark mb-0">{{ \Carbon\Carbon::parse($pendaftaran->tgl_pendaftaran)->translatedFormat('d F Y, H:i') }} WIB</h6>
                                                        </div>
                                                        <i class="bi bi-calendar2-check text-primary fs-3 opacity-50"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="card border-0 bg-primary bg-opacity-10 rounded-4 h-100 border border-primary border-opacity-10 border-dashed">
                                    <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                                        <div class="bg-white rounded-circle shadow-sm p-3 mb-3">
                                            <i class="bi bi-printer-fill text-primary fs-2"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-2">Cetak Formulir Pendaftaran</h6>
                                        <p class="small text-muted mb-4">Gunakan formulir ini sebagai bukti fisik saat tahap daftar ulang dan verifikasi dokumen asli.</p>
                                        <a href="{{ route('siswa.pendaftaran.cetak') }}" target="_blank" class="btn btn-primary rounded-pill px-4 shadow-sm w-100 py-2 fw-bold">
                                            <i class="bi bi-printer-fill me-2"></i>Cetak Formulir Pendaftaran
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @else
            <!-- FORM VIEW (Clean/Polos Design) -->
            <div class="row g-4 mb-5">
                <!-- Instruction Sidebar -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100" style="background: #4361ee;">
                        <div class="card-body p-4 p-xl-5 position-relative text-white">
                            <h4 class="fw-bold mb-4 position-relative" style="z-index: 2;">Langkah Terakhir</h4>
                            <p class="opacity-75 mb-5 position-relative" style="z-index: 2;">Sebelum mengirimkan formulir, pastikan data berikut telah Anda lengkapi di menu lainnya:</p>
                            
                            <div class="d-flex gap-3 mb-4 position-relative" style="z-index: 2;">
                                <div class="bg-white bg-opacity-20 rounded-pill p-1 px-3 h-100 small fw-bold">1</div>
                                <p class="small opacity-90 mb-0">Biodata diri dan pas foto formal</p>
                            </div>
                            <div class="d-flex gap-3 mb-4 position-relative" style="z-index: 2;">
                                <div class="bg-white bg-opacity-20 rounded-pill p-1 px-3 h-100 small fw-bold">2</div>
                                <p class="small opacity-90 mb-0">Data akademik dan nilai rata-rata rapor</p>
                            </div>
                            <div class="d-flex gap-3 mb-5 position-relative" style="z-index: 2;">
                                <div class="bg-white bg-opacity-20 rounded-pill p-1 px-3 h-100 small fw-bold">3</div>
                                <p class="small opacity-90 mb-0">Semua berkas wajib (KK, Akta, dll)</p>
                            </div>
                            
                            <div class="p-3 bg-white bg-opacity-10 rounded-4 border border-white border-opacity-10 position-relative" style="z-index: 2;">
                                <small class="d-block mb-1 text-uppercase fw-bold opacity-50 tracking-widest" style="font-size: 0.65rem;">Butuh Bantuan?</small>
                                <p class="small mb-0">Hubungi Panitia: <strong>0812-XXXX-XXXX</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Enrollment Form -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-0 py-4 px-4 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-primary rounded-2 shadow-sm" style="width: 4px; height: 20px;"></div>
                                <h5 class="fw-bold mb-0 text-dark">Pilih Keahlian & Jalur</h5>
                            </div>
                        </div>
                        <div class="card-body p-4 p-md-5">
                            <form action="{{ route('siswa.pendaftaran.store') }}" method="POST" id="formPendaftaran">
                                @csrf
                                
                                <div class="mb-5">
                                    <label class="form-label fw-bold text-dark small text-uppercase tracking-wider mb-3">
                                        Kompetensi Keahlian Utama (Pilihan 1) <span class="text-danger">*</span>
                                    </label>
                                    <div class="row g-3">
                                        @foreach($jurusan as $j)
                                        <div class="col-md-6">
                                            <div class="jurusan-option" onclick="@if($j->kuota <= 0) alertKuotaFull('{{ $j->nama_prodi }}') @endif">
                                                <input type="radio" name="kode_prodi" value="{{ $j->kode_prodi }}" class="btn-check" id="j1-{{ $j->kode_prodi }}" {{ $j->kuota <= 0 ? 'disabled' : 'required' }}>
                                                <label class="card h-100 border-1 rounded-4 p-4 text-start transition-all cursor-pointer border-light-soft" for="j1-{{ $j->kode_prodi }}">
                                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                                            <i class="bi bi-laptop fs-4"></i>
                                                        </div>
                                                        @if($j->kuota > 0)
                                                            <span class="badge bg-success-subtle text-success rounded-pill px-2 small">{{ $j->kuota }} Tersisa</span>
                                                        @else
                                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-2 small">Penuh</span>
                                                        @endif
                                                    </div>
                                                    <h6 class="fw-bold text-dark mb-1">{{ $j->nama_prodi }}</h6>
                                                    <p class="extra-small text-muted mb-0">Disarankan untuk peminat teknologi.</p>
                                                </label>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="row g-4 mb-5">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label fw-bold text-dark small text-uppercase tracking-wider mb-2">Pilihan Ke-2 (Cadangan)</label>
                                            <select name="pilihan_jurusan_2" class="form-select border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm transition-all focus-ring">
                                                <option value="">-- Tidak Memilih --</option>
                                                @foreach($jurusan as $j)
                                                    <option value="{{ $j->kode_prodi }}" {{ $j->kuota <= 0 ? 'disabled' : '' }}>
                                                        {{ $j->nama_prodi }} {{ $j->kuota <= 0 ? '(Penuh)' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label fw-bold text-dark small text-uppercase tracking-wider mb-2">Jalur Seleksi <span class="text-danger">*</span></label>
                                            <select name="jalur_pendaftaran" class="form-select border-0 bg-light-soft py-2 px-3 rounded-3 shadow-sm transition-all focus-ring" required>
                                                <option value="">-- Pilih Jalur --</option>
                                                <option value="Zonasi">Zonasi (Jarak Rumah)</option>
                                                <option value="Prestasi">Prestasi (Akademik/Lomba)</option>
                                                <option value="Afirmasi">Afirmasi (Keluarga Ekonomi Kurang)</option>
                                                <option value="Perpindahan Orang Tua">Pindah Tugas Orang Tua</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-warning border-0 rounded-4 shadow-sm mb-5 p-4 bg-opacity-10 d-flex gap-3 border-start border-4 border-warning">
                                    <div class="mt-1"><i class="bi bi-exclamation-triangle-fill text-warning fs-4"></i></div>
                                    <div>
                                        <div class="form-check">
                                            <input class="form-check-input border-warning" type="checkbox" required id="pernyataan">
                                            <label class="form-check-label small text-dark fw-medium" for="pernyataan" style="line-height:1.6">
                                                Saya menyetujui bahwa semua data yang diisikan adalah benar. Saya memahami bahwa data tidak dapat diubah setelah tombol kirim ditekan.
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary rounded-pill py-3 fw-bold fs-5 shadow-sm border-0">
                                        <i class="bi bi-send-check me-2"></i>Kirim Pendaftaran Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .bg-light-soft { background-color: #f8fafc; }
    .btn-check:checked + label {
        border-color: #4361ee !important;
        background-color: rgba(67, 97, 238, 0.05);
    }
    .btn-check:checked + label h6 { color: #4361ee !important; }
    .btn-check:checked + label i { color: #4361ee !important; }
    .extra-small { font-size: 0.75rem; }
    .cursor-pointer { cursor: pointer; }
</style>
@endsection

@push('scripts')
<script>
    function alertKuotaFull(nama) {
        Swal.fire({
            icon: 'error',
            title: 'Kuota Penuh',
            text: 'Mohon maaf, jurusan ' + nama + ' saat ini sudah tidak tersedia. Silakan pilih alternatif jurusan lain.',
            confirmButtonColor: '#4361ee'
        });
    }

    document.getElementById('formPendaftaran')?.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Konfirmasi Kirim?',
            text: "Pastikan semua data sudah benar. Data yang sudah dikirim tidak dapat diubah kembali.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4361ee',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Kirim Sekarang!',
            cancelButtonText: 'Cek Kembali'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });
</script>
@endpush

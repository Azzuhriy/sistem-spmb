<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendaftaran - {{ $settings['nama_sekolah'] ?? 'Sistem SPMB' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page { size: landscape; margin: 1.5cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 10pt; line-height: 1.4; }
        
        .header-kop {
            display: flex;
            align-items: center;
            justify-content: center;
            padding-bottom: 5px;
            margin-bottom: 2px;
            position: relative;
        }
        .header-kop-double-line {
            border-bottom: 3px double #000;
            margin-bottom: 15px;
        }
        .header-kop .logo {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 80px;
        }
        .header-kop .text-center {
            text-align: center;
            flex: 1;
            padding: 0 100px;
        }
        .header-kop .school-name { 
            margin: 0; 
            font-size: 20pt; 
            font-weight: bold; 
            text-transform: uppercase;
        }
        .header-kop .committee-name { 
            margin: 2px 0; 
            font-size: 15pt; 
            font-weight: bold; 
            text-transform: uppercase;
        }
        .header-kop .school-address { margin: 2px 0; font-size: 11pt; }
        .header-kop .school-contact { margin: 2px 0; font-size: 11pt; }
        
        .title-report {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th { 
            background-color: #f2f2f2 !important; 
            text-align: center; 
            font-weight: bold;
            -webkit-print-color-adjust: exact;
            border: 1px solid black !important;
        }
        table td { border: 1px solid black !important; padding: 6px 10px; font-size: 11pt; }
        
        .footer-ttd {
            margin-top: 40px;
        }
        .ttd-item {
            text-align: center;
            width: 300px;
        }
        .ttd-space {
            height: 80px;
        }

        @media print {
            .no-print { display: none !important; }
            body { padding: 0; margin: 0; }
            @page { size: landscape; margin: 1.5cm; }
            .header-kop { border-bottom: 4px solid black; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="container-fluid py-4">
        <!-- Action Button -->
        <div class="no-print position-fixed top-0 end-0 p-3">
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary shadow-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            <button onclick="window.print()" class="btn btn-primary shadow-sm"><i class="bi bi-printer"></i> Cetak</button>
        </div>

        <!-- Kop Surat -->
        <div class="header-kop">
            @if(isset($settings['logo_sekolah']) && $settings['logo_sekolah'])
                <img src="{{ asset('storage/' . $settings['logo_sekolah']) }}" class="logo" alt="Logo">
            @endif
            <div class="text-center">
                <div class="school-name">{{ $settings['nama_sekolah'] ?? 'NAMA SEKOLAH' }}</div>
                <div class="committee-name">PANITIA SISTEM PENERIMAAN MURID BARU (SPMB)</div>
                <div class="school-address">
                    {{ $settings['alamat_sekolah'] ?? 'Alamat Sekolah' }}
                </div>
                <div class="school-contact">
                    Website: {{ $settings['website_sekolah'] ?? '-' }} | Email: {{ $settings['email_sekolah'] ?? '-' }} | Telp: {{ $settings['telepon_sekolah'] ?? '-' }}
                </div>
            </div>
        </div>
        <div class="header-kop-double-line"></div>

        <h4 class="title-report">LAPORAN DATA PENDAFTARAN SISTEM PENERIMAAN MURID BARU TAHUN {{ date('Y') }}</h4>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th>NIS</th>
                    <th>Nama Lengkap</th>
                    <th>Asal Sekolah</th>
                    <th>Jurusan</th>
                    <th>Jalur</th>
                    <th>Status</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $row)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $row->nis }}</td>
                    <td>{{ $row->siswa->nama_siswa }}</td>
                    <td>{{ $row->siswa->asalSekolah->nama_sekolah ?? '-' }}</td>
                    <td>{{ $row->jurusan->nama_prodi }}</td>
                    <td class="text-center">{{ $row->jalur_pendaftaran }}</td>
                    <td class="text-center fw-bold">
                        {{ strtoupper($row->status_pendaftaran) }}
                    </td>
                    <td class="text-center">{{ $row->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data pendaftaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Footer TTD -->
        <div class="footer-ttd">
            <div class="row">
                <div class="col-4 text-center">
                    <p>Mengetahui,</p>
                    <p>Kepala {{ $settings['nama_sekolah'] ?? 'Sekolah' }}</p>
                    <div class="ttd-space"></div>
                    <p class="fw-bold text-decoration-underline">( .................................... )</p>
                    <p>NIP. ................................</p>
                </div>
                <div class="col-4 offset-4 text-center">
                    <p>{{ date('d F Y') }}</p>
                    <p>Ketua Panitia SPMB,</p>
                    <div class="ttd-space"></div>
                    @php
                        $ketua = $panitia->first();
                    @endphp
                    <p class="fw-bold text-decoration-underline">{{ $ketua->nama_panitia ?? '....................................' }}</p>
                    <p>ID Panitia: {{ $ketua->id_panitia ?? '................' }}</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

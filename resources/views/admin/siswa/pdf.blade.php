<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa SPMB - {{ $global_settings['nama_sekolah'] ?? 'SMK Senopati' }}</title>
    <style>
        @page {
            size: landscape;
            margin: 1.5cm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10pt;
            color: #333;
            line-height: 1.4;
        }
        .kop-surat {
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            position: relative;
        }
        .logo-container {
            position: absolute;
            left: 0;
            top: 0;
        }
        .logo {
            width: 100px;
            height: auto;
        }
        .header-text {
            text-align: center;
            width: 100%;
        }
        .header-text h1 {
            margin: 0;
            font-size: 20pt;
            color: #1a237e;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header-text h2 {
            margin: 2px 0;
            font-size: 12pt;
            font-weight: bold;
        }
        .header-text p {
            margin: 0;
            font-size: 9pt;
        }
        .title {
            text-align: center;
            margin-bottom: 15px;
        }
        .title h3 {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
            border-bottom: 1px solid #000;
            display: inline-block;
            padding-bottom: 2px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
        }
        th {
            background-color: #f0f0f0;
            color: #000;
            font-weight: bold;
            border: 1px solid #000;
            padding: 8px 4px;
            text-align: center;
        }
        td {
            border: 1px solid #000;
            padding: 6px 4px;
            vertical-align: middle;
        }
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        .badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 8pt;
            text-transform: uppercase;
        }
        .footer {
            margin-top: 30px;
            float: right;
            width: 250px;
            text-align: center;
        }
        .footer p { margin-bottom: 60px; }
        .clear { clear: both; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <div class="logo-container">
            @if(isset($global_settings['logo_sekolah']) && $global_settings['logo_sekolah'])
                <img src="{{ public_path('storage/' . $global_settings['logo_sekolah']) }}" class="logo">
            @else
                <img src="{{ public_path('assets/img/logo-smk.png') }}" class="logo">
            @endif
        </div>
        <div class="header-text">
            <h1>{{ $global_settings['nama_sekolah'] ?? 'SMK SENOPATI SEDATI' }}</h1>
            <h2>SELEKSI PENERIMAAN MURID BARU (SPMB) ONLINE</h2>
            <p>{{ $global_settings['alamat_sekolah'] ?? '' }} - Telp: {{ $global_settings['telepon_sekolah'] ?? '' }}</p>
            <p>Website: {{ $global_settings['website_sekolah'] ?? '' }} - Email: {{ $global_settings['email_sekolah'] ?? '' }}</p>
        </div>
    </div>

    <div class="title">
        <h3>LAPORAN DATA SISWA PENDAFTAR</h3>
        <p>Tahun Pelajaran {{ date('Y') }}/{{ date('Y')+1 }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="10%">NIS</th>
                <th width="18%">Nama Lengkap</th>
                <th width="5%">JK</th>
                <th width="12%">Tempat, Tgl Lahir</th>
                <th width="15%">Asal Sekolah</th>
                <th width="15%">Nama Orang Tua</th>
                <th width="12%">No. HP</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswa as $s)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $s->nis }}</td>
                <td class="text-bold">{{ $s->nama_siswa }}</td>
                <td class="text-center">{{ $s->jenis_kelamin }}</td>
                <td>{{ $s->tempat_lahir }}, {{ \Carbon\Carbon::parse($s->tanggal_lahir)->format('d-m-Y') }}</td>
                <td>{{ $s->asalSekolah->nama_sekolah ?? '-' }}</td>
                <td>
                    Ayah: {{ $s->orangTua->nama_ayah ?? '-' }}<br>
                    Ibu: {{ $s->orangTua->nama_ibu ?? '-' }}
                </td>
                <td class="text-center">{{ $s->no_hp }}</td>
                <td class="text-center">
                    @php
                        $status = $s->pendaftaran->last()->status_pendaftaran ?? 'Belum Daftar';
                        $displayStatus = ucfirst(str_replace('_', ' ', $status));
                    @endphp
                    {{ $displayStatus }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Sidoarjo, {{ date('d F Y') }}<br>Ketua Panitia SPMB,</p>
        <p class="text-bold">( __________________________ )</p>
    </div>
    <div class="clear"></div>
</body>
</html>

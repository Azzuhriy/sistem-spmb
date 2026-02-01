<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - {{ $pendaftaran->siswa->nama_siswa }}</title>
    <style>
        @page {
            size: A4;
            margin: 0.8cm 1.5cm; /* Tighter vertical margin */
        }
        @media print {
            .no-print { display: none !important; }
            body { 
                margin: 0; 
                padding: 0;
            }
            /* Removes browser headers and footers */
            header, footer { display: none !important; }
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt; /* Slightly smaller font */
            line-height: 1.3; /* Tighter line height to fit 1 page */
            margin: 0;
            padding: 0;
            color: #000;
            background: #fff;
        }
        
        .header-kop {
            display: flex;
            align-items: center;
            justify-content: center;
            padding-bottom: 10px;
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
            padding: 0 90px;
        }
        .header-kop .school-name { 
            margin: 0; 
            font-size: 18pt; 
            font-weight: bold; 
            text-transform: uppercase;
            line-height: 1.2;
        }
        .header-kop .committee-name { 
            margin: 2px 0; 
            font-size: 14pt; 
            font-weight: bold; 
            text-transform: uppercase;
        }
        .header-kop .school-address { margin: 2px 0; font-size: 10pt; }
        .header-kop .school-contact { margin: 2px 0; font-size: 10pt; }
        
        .form-title {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            text-decoration: underline;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        
        .content-wrapper {
            position: relative;
            padding-top: 5px;
        }

        .photo-box {
            position: absolute;
            top: 0;
            right: 0;
            width: 3cm; /* Slightly smaller photo box */
            height: 4cm;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 8pt;
            color: #000;
            background: #fff;
            overflow: hidden;
            z-index: 10;
        }
        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .section-label {
            font-weight: bold;
            font-size: 11pt;
            margin-top: 10px;
            margin-bottom: 5px;
            display: block;
        }
        
        .form-table {
            width: 100%;
            border-collapse: collapse;
        }
        .form-table td {
            padding: 2px 0; /* Tight padding */
            vertical-align: top;
        }
        .form-table td.num {
            width: 25px;
            text-align: left;
        }
        .form-table td.label {
            width: 200px;
        }
        .form-table td.colon {
            width: 15px;
            text-align: center;
        }
        .sub-item {
            padding-left: 20px !important;
        }
        .sub-letter {
            width: 20px;
            display: inline-block;
        }
        
        .footer-sig {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }
        .sig-box {
            text-align: center;
            width: 45%;
        }
        .sig-space {
            height: 60px; /* Reduced height to fit 1 page */
        }
        
        .btn-print {
            position: fixed;
            bottom: 30px;
            right: 30px;
            padding: 12px 24px;
            background: #000;
            color: #fff;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-print:hover { background: #333; }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.history.back()" class="btn-print" style="right: auto; left: 30px; background: #6c757d;">
             Kembali
        </button>
        <button class="btn-print" onclick="window.print()">
             Cetak Formulir
        </button>
    </div>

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

    <div class="form-title">FORMULIR PENDAFTARAN SISWA BARU</div>

    <div class="content-wrapper">
        <div class="photo-box">
            @if($pendaftaran->siswa->user && $pendaftaran->siswa->user->foto_profil)
                <img src="{{ asset('storage/' . $pendaftaran->siswa->user->foto_profil) }}" alt="Pas Foto">
            @else
                Foto<br>Terbaru<br><br>4x6
            @endif
        </div>

        <span class="section-label">I. DATA SISWA</span>
        
        <table class="form-table">
            <tr>
                <td class="num">1.</td>
                <td class="label">Nama Lengkap</td>
                <td class="colon">:</td>
                <td><strong>{{ strtoupper($pendaftaran->siswa->nama_siswa) }}</strong></td>
            </tr>
            <tr>
                <td class="num">2.</td>
                <td class="label">Nomor Induk Siswa (NIS)</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->nis }}</td>
            </tr>
            <tr>
                <td class="num">3.</td>
                <td class="label">NISN</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->nisn ?? '-' }}</td>
            </tr>
            <tr>
                <td class="num">4.</td>
                <td class="label">Tempat, Tanggal Lahir</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftaran->siswa->tanggal_lahir)->format('d F Y') }}</td>
            </tr>
            <tr>
                <td class="num">5.</td>
                <td class="label">Jenis Kelamin</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
                <td class="num">6.</td>
                <td class="label">Agama</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->agama }}</td>
            </tr>
            <tr>
                <td class="num">7.</td>
                <td class="label">Alamat Lengkap</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->alamat }}</td>
            </tr>
            <tr>
                <td class="num">8.</td>
                <td class="label">Nomor HP/WhatsApp</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->no_hp }}</td>
            </tr>
            <tr>
                <td class="num">9.</td>
                <td class="label">Email Pemberitahuan</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->user->email ?? '-' }}</td>
            </tr>
            <tr>
                <td class="num">10.</td>
                <td class="label">Program Studi Dipilih</td>
                <td class="colon">:</td>
                <td><strong>{{ $pendaftaran->jurusan->nama_prodi }}</strong></td>
            </tr>
            <tr>
                <td class="num">11.</td>
                <td class="label">Asal Sekolah</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->asalSekolah->nama_sekolah ?? '-' }} (NPSN: {{ $pendaftaran->siswa->asalSekolah->npsn ?? '-' }})</td>
            </tr>
        </table>

        <span class="section-label">II. DATA ORANG TUA / WALI</span>
        <table class="form-table">
            <tr>
                <td class="num">1.</td>
                <td class="label">Nama Ayah / Ibu</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->orangTua->nama_ayah ?? '-' }} / {{ $pendaftaran->siswa->orangTua->nama_ibu ?? '-' }}</td>
            </tr>
            <tr>
                <td class="num">2.</td>
                <td class="label">Pekerjaan Ayah / Ibu</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->orangTua->pekerjaan_ayah ?? '-' }} / {{ $pendaftaran->siswa->orangTua->pekerjaan_ibu ?? '-' }}</td>
            </tr>
            <tr>
                <td class="num">3.</td>
                <td class="label">Nomor HP Orang Tua</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->orangTua->no_hp_ayah ?? ($pendaftaran->siswa->orangTua->no_hp_ibu ?? '-') }}</td>
            </tr>
            <tr>
                <td class="num">4.</td>
                <td class="label">Nama Wali (Jika ada)</td>
                <td class="colon">:</td>
                <td>{{ $pendaftaran->siswa->wali->nama_wali ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="footer-sig">
        <div class="sig-box">
            <p>Mengetahui,<br>Orang Tua/Wali Calon Siswa</p>
            <div class="sig-space"></div>
            <p>( ____________________ )</p>
        </div>
        <div class="sig-box">
            <p>{{ $settings['alamat_sekolah'] ? explode(',', $settings['alamat_sekolah'])[0] : 'Kota' }}, {{ date('d F Y') }}<br>Panitia Pendaftaran,</p>
            <div class="sig-space"></div>
            @php
                $petugas = $panitia->where('id_panitia', $pendaftaran->id_panitia)->first() ?? $panitia->first();
            @endphp
            <p><strong><u>{{ $petugas->nama_panitia ?? '....................................' }}</u></strong></p>
        </div>
    </div>

    <div style="margin-top: 15px; font-size: 8pt; font-style: italic; border-top: 1px dashed #ccc; padding-top: 5px;">
        <p>Lakukan konfirmasi pendaftaran ke nomor WhatsApp panitia setelah mencetak formulir ini.</p>
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>

</body>
</html>

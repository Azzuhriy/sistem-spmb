<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SiswaExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private $rowNumber = 0;

    /**
    * @return \Illuminate\Support\Collection
    */
     public function collection()
    {
        return Siswa::with(['user', 'asalSekolah', 'orangTua', 'wali', 'pendaftaran.jurusan', 'pendaftaran.kelas', 'akademik'])->get();
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as header
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4361EE']
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Lengkap',
            'NIS',
            'NISN',
            'NIK',
            'Jenis Kelamin',
            'Tempat, Tanggal Lahir',
            'Agama',
            'Alamat Lengkap',
            'No. HP',
            'Email',
            'Jurusan Pilihan',
            'Kelas',
            'Status Pendaftaran',
            'Asal Sekolah',
            'NPSN',
            'Status Sekolah',
            'Tahun Lulus',
            'Nilai Rata-rata',
            'NIK Ayah',
            'Nama Ayah',
            'Pekerjaan Ayah',
            'Pendidikan Ayah',
            'Pendapatan Ayah',
            'No. HP Ayah',
            'NIK Ibu',
            'Nama Ibu',
            'Pekerjaan Ibu',
            'Pendidikan Ibu',
            'Pendapatan Ibu',
            'No. HP Ibu',
            'NIK Wali',
            'Nama Wali',
            'Pekerjaan Wali',
            'No. HP Wali',
            'Alamat Wali'
        ];
    }

    public function map($siswa): array
    {
        $this->rowNumber++;
        $pendaftaran = $siswa->pendaftaran->first();

        return [
            $this->rowNumber,
            $siswa->nama_siswa,
            $siswa->nis,
            $siswa->nisn ?? '-',
            $siswa->nik ?? '-',
            $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            ($siswa->tempat_lahir ?? '-') . ', ' . ($siswa->tanggal_lahir ?? '-'),
            $siswa->agama,
            sprintf(
                '%s, Kec. %s, %s, %s %s',
                $siswa->alamat ?? '-',
                $siswa->kecamatan ?? '-',
                $siswa->kabupaten ?? '-',
                $siswa->provinsi ?? '-',
                $siswa->kode_pos ?? '-'
            ),
            $siswa->no_hp,
            $siswa->user->email ?? '-',
            $pendaftaran->jurusan->nama_prodi ?? 'Belum Mendaftar',
            $pendaftaran->kelas->nama_kelas ?? '-',
            ucwords(str_replace('_', ' ', $pendaftaran->status_pendaftaran ?? 'Belum Mendaftar')),
            $siswa->asalSekolah->nama_sekolah ?? '-',
            $siswa->asalSekolah->npsn ?? '-',
            $siswa->asalSekolah->status_sekolah ?? '-',
            $siswa->asalSekolah->tahun_lulus ?? '-',
            $siswa->akademik->nilai_rata_rata ?? '-',
            $siswa->orangTua->nik_ayah ?? '-',
            $siswa->orangTua->nama_ayah ?? '-',
            $siswa->orangTua->pekerjaan_ayah ?? '-',
            $siswa->orangTua->pendidikan_ayah ?? '-',
            $siswa->orangTua->pendapatan_ayah ?? '-',
            $siswa->orangTua->no_hp_ayah ?? '-',
            $siswa->orangTua->nik_ibu ?? '-',
            $siswa->orangTua->nama_ibu ?? '-',
            $siswa->orangTua->pekerjaan_ibu ?? '-',
            $siswa->orangTua->pendidikan_ibu ?? '-',
            $siswa->orangTua->pendapatan_ibu ?? '-',
            $siswa->orangTua->no_hp_ibu ?? '-',
            $siswa->wali->nik_wali ?? '-',
            $siswa->wali->nama_wali ?? '-',
            $siswa->wali->pekerjaan_wali ?? '-',
            $siswa->wali->no_hp_wali ?? '-',
            $siswa->wali->alamat_wali ?? '-',
        ];
    }
}

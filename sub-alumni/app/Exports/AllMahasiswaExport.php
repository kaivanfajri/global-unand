<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\Exportable;

class AllMahasiswaExport implements FromQuery, WithHeadings, WithMapping, WithChunkReading
{
    use Exportable;

    public function query()
    {
        return Mahasiswa::query(); // Customize the query if needed
    }

    public function headings(): array
    {
        return [
            "NO",
            "NAMA LENGKAP",
            "NIM",
            "TANGGAL LAHIR",
            "ALAMAT",
            "KOTA",
            "NEGARA",
            "EMAIL",
            "NO. TELP/WA",
            "TAHUN MASUK",
            "TAHUN LULUS",
            "FAKULTAS",
            "PRODI",
            "PEKERJAAN SAAT INI",
            "JABATAN",
            "NAMA PERUSAHAAN/INSTANSI",
            "NO. TELP PERUSAHAAN/INSTANSI",
            "EMAIL PERUSAHAAN/INSTANSI",
            "ALAMAT PERUSAHAAN/INSTANSI",
            "HOBI",
        ];
    }

    public function map($row): array
    {
        return [
            "",
            $row->nama_lengkap,
            $row->nim,
            $row->tgl_lahir,
            $row->alamat,
            $row->kota,
            $row->negara,
            $row->email,
            $row->telp,
            $row->tahun_masuk,
            $row->tahun_lulus,
            $row->fakultas,
            $row->program_studi,
            $row->pekerjaan,
            $row->jabatan,
            $row->nama_perusahaan,
            $row->telp_perusahaan,
            $row->email_perusahaan,
            $row->alamat_perusahaan,
            $row->hobi,
        ];
    }

    public function chunkSize(): int
    {
        return 1000; // Adjust based on your server capacity
    }
}

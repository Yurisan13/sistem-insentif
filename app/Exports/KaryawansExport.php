<?php

namespace App\Exports;

use App\Models\Karyawan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KaryawansExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Karyawan::with('user')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama',
            'Email',
            'NIP',
            'Jabatan',
            'Departemen',
            'Nama Bank',
            'No Rekening',
            'Tanggal Masuk',
            'Status'
        ];
    }

    public function map($karyawan): array
    {
        return [
            $karyawan->id,
            $karyawan->user ? $karyawan->user->name : '',
            $karyawan->user ? $karyawan->user->email : '',
            $karyawan->nip,
            $karyawan->jabatan,
            $karyawan->departemen,
            $karyawan->nama_bank,
            $karyawan->no_rekening,
            $karyawan->tanggal_masuk,
            $karyawan->status,
        ];
    }
}

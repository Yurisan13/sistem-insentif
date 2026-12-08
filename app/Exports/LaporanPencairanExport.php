<?php

namespace App\Exports;

use App\Models\PencairanInsentif;
use App\Models\PengajuanPencairan;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;

class LaporanPencairanExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $pengajuanId;

    public function __construct($pengajuanId)
    {
        $this->pengajuanId = $pengajuanId;
    }

    public function view(): View
    {
        $pengajuan = PengajuanPencairan::findOrFail($this->pengajuanId);
        $pencairans = PencairanInsentif::with(['karyawan.user'])
            ->where('pengajuan_id', $this->pengajuanId)
            ->get();

        return view('exports.laporan-pencairan', [
            'pengajuan' => $pengajuan,
            'pencairans' => $pencairans
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();

        // Terapkan border ke semua data (mulai baris 4 sampai bawah)
        $sheet->getStyle('A4:' . $highestColumn . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ]);

        return [
            // Row 4 adalah header tabel, buat tebal
            4 => ['font' => ['bold' => true]],
        ];
    }
}

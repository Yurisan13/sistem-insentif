<?php

namespace App\Exports;

use App\Models\Absensi;
use App\Models\Karyawan;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class AbsensisExport implements FromArray, WithEvents
{
    protected $periodeBulan;
    protected $periodeTahun;
    protected $karyawans;
    protected $absensis;

    public function __construct($periodeBulan, $periodeTahun)
    {
        $this->periodeBulan = $periodeBulan;
        $this->periodeTahun = $periodeTahun;
        $this->karyawans = Karyawan::with('user')
            ->where('status', 'aktif')
            ->get();
        $absensisRaw = Absensi::where('periode_bulan', $periodeBulan)
            ->where('periode_tahun', $periodeTahun)
            ->get()
            ->keyBy('karyawan_id');
        $this->absensis = $absensisRaw;
    }

    public function array(): array
    {
        $namaBulan = strtoupper(Carbon::create()->month($this->periodeBulan)->isoFormat('MMMM'));

        $rows = [];
        // Row 1: Judul
        $rows[] = ['SIPIKA  -  SISTEM PENCAIRAN INSENTIF KARYAWAN', '', '', '', '', '', '', '', ''];
        // Row 2: Periode
        $rows[] = ["PT. [NAMA PERUSAHAAN]     Periode: {$namaBulan}  {$this->periodeTahun}     Departemen: SEMUA", '', '', '', '', '', '', '', ''];
        // Row 3: Ketentuan
        $rows[] = ['Ketentuan Potongan:   Tidak Hadir = -Rp 15.000/hari     Rapel OFF = -Rp 15.000/hari     Tidak Absen = -Rp 7.500/kejadian', '', '', '', '', '', '', '', ''];
        // Row 4: Header atas
        $rows[] = ['NO', 'NIP', 'NAMA KARYAWAN', 'JABATAN', "INSENTIF\nDASAR (Rp)", 'DATA KEHADIRAN', '', '', ''];
        // Row 5: Sub-header
        $rows[] = ['', '', '', '', '', "HADIR\n(hari)", "TIDAK\nHADIR\n(hari)", "RAPEL\nOFF\n(hari)", "TIDAK\nABSEN\n(kjd)"];

        // Data rows — all active karyawans, with their absensi data if available
        $no = 1;
        foreach ($this->karyawans as $karyawan) {
            $a = $this->absensis->get($karyawan->id);
            $rows[] = [
                $no++,
                $karyawan->nip,
                $karyawan->user->name ?? '-',
                $karyawan->jabatan,
                400000,
                $a ? $a->hari_hadir  : '',
                $a ? $a->tidak_hadir : '',
                $a ? $a->rapel_off   : '',
                $a ? $a->tidak_absen : '',
            ];
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastDataRow = 5 + $this->karyawans->count();

                // Column widths
                $sheet->getColumnDimension('A')->setWidth(5);
                $sheet->getColumnDimension('B')->setWidth(9);
                $sheet->getColumnDimension('C')->setWidth(22);
                $sheet->getColumnDimension('D')->setWidth(18);
                $sheet->getColumnDimension('E')->setWidth(15);
                $sheet->getColumnDimension('F')->setWidth(8);
                $sheet->getColumnDimension('G')->setWidth(9);
                $sheet->getColumnDimension('H')->setWidth(9);
                $sheet->getColumnDimension('I')->setWidth(8);

                // Row heights
                $sheet->getRowDimension(1)->setRowHeight(36);
                $sheet->getRowDimension(2)->setRowHeight(18);
                $sheet->getRowDimension(3)->setRowHeight(16);
                $sheet->getRowDimension(4)->setRowHeight(28);
                $sheet->getRowDimension(5)->setRowHeight(46);
                for ($r = 6; $r <= $lastDataRow; $r++) {
                    $sheet->getRowDimension($r)->setRowHeight(18);
                }

                // Merge cells
                $sheet->mergeCells('A1:I1');
                $sheet->mergeCells('A2:I2');
                $sheet->mergeCells('A3:I3');
                $sheet->mergeCells('A4:A5');
                $sheet->mergeCells('B4:B5');
                $sheet->mergeCells('C4:C5');
                $sheet->mergeCells('D4:D5');
                $sheet->mergeCells('E4:E5');
                $sheet->mergeCells('F4:I4');

                // Row 1 – Judul (dark navy bg, gold text, size 16 bold)
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['name' => 'Arial', 'size' => 16, 'bold' => true, 'color' => ['rgb' => 'FFD700']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F3864']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);

                // Row 2 – Periode (dark navy bg, light blue text)
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['name' => 'Arial', 'size' => 10, 'bold' => false, 'color' => ['rgb' => 'BDD7EE']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F3864']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);

                // Row 3 – Ketentuan (yellow bg, dark navy text)
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => ['name' => 'Arial', 'size' => 9, 'bold' => true, 'color' => ['rgb' => '1F3864']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF2CC']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                ]);

                // Row 4 – Header atas (navy bg, white text, size 9 bold)
                $sheet->getStyle('A4:I4')->applyFromArray([
                    'font' => ['name' => 'Arial', 'size' => 9, 'bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F3864']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
                ]);

                // Row 5 – Sub-header kehadiran F5:I5 (medium blue bg, white text, size 8 bold)
                $sheet->getStyle('A5:E5')->applyFromArray([
                    'font' => ['name' => 'Arial', 'size' => 9, 'bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F3864']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
                ]);
                $sheet->getStyle('F5:I5')->applyFromArray([
                    'font' => ['name' => 'Arial', 'size' => 8, 'bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2E75B6']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
                ]);

                // Data rows
                for ($row = 6; $row <= $lastDataRow; $row++) {
                    $isOdd = (($row - 6) % 2 === 0); // row 6 = 1st data = white
                    $bgColor = $isOdd ? 'FFFFFF' : 'F2F2F2';

                    // A – NO (bold, center, alternating bg)
                    $sheet->getStyle('A' . $row)->applyFromArray([
                        'font' => ['name' => 'Arial', 'size' => 10, 'bold' => true, 'color' => ['rgb' => '000000']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D0D0D0']]],
                    ]);
                    // B – NIP (center, alternating bg)
                    $sheet->getStyle('B' . $row)->applyFromArray([
                        'font' => ['name' => 'Arial', 'size' => 10, 'bold' => false, 'color' => ['rgb' => '000000']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D0D0D0']]],
                    ]);
                    // C, D – Nama & Jabatan (left, alternating bg)
                    foreach (['C', 'D'] as $col) {
                        $sheet->getStyle($col . $row)->applyFromArray([
                            'font' => ['name' => 'Arial', 'size' => 10, 'bold' => false, 'color' => ['rgb' => '000000']],
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D0D0D0']]],
                        ]);
                    }
                    // E – Insentif (right, blue text, light blue bg)
                    $sheet->getStyle('E' . $row)->applyFromArray([
                        'font' => ['name' => 'Arial', 'size' => 10, 'bold' => false, 'color' => ['rgb' => '0000FF']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EBF3FB']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => false],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D0D0D0']]],
                    ]);
                    // F, G, H, I – Data kehadiran (center, blue text, light blue bg)
                    foreach (['F', 'G', 'H', 'I'] as $col) {
                        $sheet->getStyle($col . $row)->applyFromArray([
                            'font' => ['name' => 'Arial', 'size' => 10, 'bold' => false, 'color' => ['rgb' => '0000FF']],
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EBF3FB']],
                            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D0D0D0']]],
                        ]);
                    }
                }

                // Number format for Insentif column
                if ($lastDataRow >= 6) {
                    $sheet->getStyle('E6:E' . $lastDataRow)
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');
                }
            },
        ];
    }
}

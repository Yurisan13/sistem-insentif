<?php

namespace App\Imports;

use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class AbsensisImport implements ToCollection
{
    protected $periodeBulan;
    protected $periodeTahun;

    public function __construct($periodeBulan, $periodeTahun)
    {
        $this->periodeBulan = $periodeBulan;
        $this->periodeTahun = $periodeTahun;
    }

    public function collection(Collection $rows)
    {
        if ($rows->count() < 5) {
            throw new \Exception('Format file Excel tidak sesuai. Harap gunakan file template yang benar.');
        }

        if (!isset($rows[3][1]) || trim($rows[3][1]) !== 'NIP') {
            throw new \Exception('Format file Excel tidak valid. Pastikan Anda menggunakan file "Contoh-file-penginputan.xlsx".');
        }

        foreach ($rows as $index => $row) {
            if ($index < 5) {
                continue;
            }

            if (!isset($row[1]) || empty(trim($row[1]))) {
                continue;
            }

            $nip = trim($row[1]);
            $karyawan = Karyawan::where('nip', $nip)->first();

            if ($karyawan) {
                Absensi::updateOrCreate(
                    [
                        'karyawan_id'    => $karyawan->id,
                        'periode_bulan'  => $this->periodeBulan,
                        'periode_tahun'  => $this->periodeTahun,
                    ],
                    [
                        'hari_hadir'    => (int) ($row[5] ?? 0),
                        'tidak_hadir'   => (int) ($row[6] ?? 0),
                        'rapel_off'     => (int) ($row[7] ?? 0),
                        'tidak_absen'   => (int) ($row[8] ?? 0),
                        'created_by'    => auth()->id(),
                        'updated_by'    => auth()->id(),
                    ]
                );
            }
        }
    }
}

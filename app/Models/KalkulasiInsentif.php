<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KalkulasiInsentif extends Model
{
    protected $fillable = [
        'karyawan_id', 'periode_bulan', 'periode_tahun',
        'insentif_penuh', 'potongan_tidak_hadir', 'potongan_rapel_off',
        'potongan_tidak_absen', 'total_potongan', 'insentif_bersih'
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }
}

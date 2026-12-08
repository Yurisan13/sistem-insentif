<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $fillable = [
        'karyawan_id', 'periode_bulan', 'periode_tahun',
        'hari_hadir', 'tidak_hadir', 'rapel_off',
        'tidak_absen', 'total_potongan', 'created_by', 'updated_by'
    ];

    const INSENTIF_PENUH        = 400000;
    const POTONG_TIDAK_HADIR    = 15000;
    const POTONG_RAPEL_OFF      = 15000;
    const POTONG_TIDAK_ABSEN    = 7500;

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function hitungPotongan(): int
    {
        return ($this->tidak_hadir  * self::POTONG_TIDAK_HADIR)
             + ($this->rapel_off    * self::POTONG_RAPEL_OFF)
             + ($this->tidak_absen  * self::POTONG_TIDAK_ABSEN);
    }

    public function insentifBersih(): int
    {
        return max(0, self::INSENTIF_PENUH - $this->hitungPotongan());
    }

    protected static function booted(): void
    {
        static::saving(function ($model) {
            $model->total_potongan = $model->hitungPotongan();
        });
    }
}

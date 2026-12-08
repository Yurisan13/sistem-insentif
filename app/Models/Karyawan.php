<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Model
{
    protected $fillable = [
        'user_id', 'nip', 'jabatan', 'departemen',
        'tanggal_masuk', 'status', 'no_rekening', 'nama_bank'
    ];

    protected $casts = ['tanggal_masuk' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function kalkulasiInsentifs(): HasMany
    {
        return $this->hasMany(KalkulasiInsentif::class);
    }

    public function pencairanInsentifs(): HasMany
    {
        return $this->hasMany(PencairanInsentif::class);
    }

    public function absensiPeriode(int $bulan, int $tahun): ?Absensi
    {
        return $this->absensis()
            ->where('periode_bulan', $bulan)
            ->where('periode_tahun', $tahun)
            ->first();
    }
}

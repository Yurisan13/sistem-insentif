<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PencairanInsentif extends Model
{
    protected $fillable = [
        'karyawan_id', 'pengajuan_id', 'periode_bulan', 'periode_tahun',
        'jumlah_cair', 'total_potongan', 'status', 'tanggal_cair',
        'email_terkirim', 'email_terkirim_at'
    ];

    protected $casts = [
        'tanggal_cair' => 'date',
        'email_terkirim' => 'boolean',
        'email_terkirim_at' => 'datetime',
    ];

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPencairan::class, 'pengajuan_id');
    }
}

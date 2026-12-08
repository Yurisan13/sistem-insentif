<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PengajuanPencairan extends Model
{
    protected $fillable = [
        'periode_bulan', 'periode_tahun', 'total_karyawan',
        'total_cair', 'total_potongan', 'status',
        'catatan_owner', 'diajukan_oleh', 'disetujui_oleh', 'diproses_oleh',
        'tanggal_ajuan', 'tanggal_approval',
        'tanggal_cair_rencana', 'tanggal_cair_realisasi'
    ];

    protected $casts = [
        'tanggal_ajuan'          => 'datetime',
        'tanggal_approval'       => 'datetime',
        'tanggal_cair_rencana'   => 'date',
        'tanggal_cair_realisasi' => 'date',
    ];

    public function pencairans()
    {
        return $this->hasMany(PencairanInsentif::class, 'pengajuan_id');
    }

    public function diajukanOleh() { return $this->belongsTo(User::class, 'diajukan_oleh'); }
    public function disetujuiOleh() { return $this->belongsTo(User::class, 'disetujui_oleh'); }

    /**
     * Hitung hari Senin berikutnya setelah +30 hari dari hari ini
     */
    public static function hitungTanggalCair(): Carbon
    {
        $tgl = now()->addDays(30);
        while ($tgl->dayOfWeek !== Carbon::MONDAY) {
            $tgl->addDay();
        }
        return $tgl;
    }

    public function getNamaBulanAttribute(): string
    {
        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return $bulan[$this->periode_bulan] . ' ' . $this->periode_tahun;
    }
}

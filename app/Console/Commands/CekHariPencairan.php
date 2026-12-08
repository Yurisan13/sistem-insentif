<?php

namespace App\Console\Commands;

use App\Models\PengajuanPencairan;
use Illuminate\Console\Command;

class CekHariPencairan extends Command
{
    protected $signature   = 'insentif:cek-pencairan';
    protected $description = 'Cek dan kirim reminder pencairan setiap hari Senin';

    public function handle(): void
    {
        if (now()->dayOfWeek !== \Carbon\Carbon::MONDAY) {
            $this->info('Bukan hari Senin, skip.');
            return;
        }

        $siapCair = PengajuanPencairan::where('status', 'approved')
            ->where('tanggal_cair_rencana', '<=', today())
            ->get();

        if ($siapCair->isEmpty()) {
            $this->info('Tidak ada pencairan yang jatuh tempo hari ini.');
            return;
        }

        $this->info("Ada {$siapCair->count()} pencairan siap diproses hari ini.");

        // Kirim notifikasi ke accounting (opsional)
        // User::where('role','accounting')->each(fn($u) => $u->notify(new PencairanJatuhTempoNotification()));
    }
}

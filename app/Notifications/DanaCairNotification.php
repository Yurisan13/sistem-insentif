<?php

namespace App\Notifications;

use App\Models\{PencairanInsentif, PengajuanPencairan};
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DanaCairNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public PencairanInsentif $pencairan,
        public PengajuanPencairan $pengajuan
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $bulanIndonesia = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $namaBulan = $bulanIndonesia[$this->pencairan->periode_bulan] . ' ' . $this->pencairan->periode_tahun;
        $jumlah    = 'Rp ' . number_format($this->pencairan->jumlah_cair, 0, ',', '.');
        $potongan  = 'Rp ' . number_format($this->pencairan->total_potongan, 0, ',', '.');
        $tanggalCair = \Carbon\Carbon::parse($this->pencairan->tanggal_cair);
        $tanggal     = $tanggalCair->isoFormat('D MMMM YYYY');

        // Kalkulasi pencairan bulan berikutnya (+30 hari lalu cari hari Senin)
        $nextDate = $tanggalCair->copy()->addDays(30);
        while ($nextDate->dayOfWeek !== \Carbon\Carbon::MONDAY) {
            $nextDate->addDay();
        }
        $nextTanggal = $nextDate->isoFormat('D MMMM YYYY');

        return (new MailMessage)
            ->subject('Dana Insentif Anda Telah Cair - ' . $namaBulan)
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Kabar baik! Dana insentif Anda untuk periode **' . $namaBulan . '** telah berhasil dicairkan.')
            ->line('**Rincian Pembayaran:**')
            ->line('Tanggal Cair : ' . $tanggal)
            ->line('Insentif Penuh : Rp 400.000')
            ->line('Total Potongan : ' . ($this->pencairan->total_potongan > 0 ? '-' . $potongan : '-'))
            ->line('**Jumlah Diterima : ' . $jumlah . '**')
            ->line('**Info Tambahan:** Pencairan insentif bulan berikutnya akan dilakukan pada tanggal ' . $nextTanggal . '.')
            ->action('Lihat Detail di Portal', url('/portal-saya'))
            ->line('Terima kasih atas dedikasi dan kerja keras Anda!')
            ->salutation('Hormat kami, Tim HRD & Keuangan');
    }
}

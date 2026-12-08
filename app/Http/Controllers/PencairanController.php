<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanPencairan;
use App\Models\PencairanInsentif;
use App\Notifications\DanaCairNotification;

class PencairanController extends Controller
{
    public function index()
    {
        $siapCair = PengajuanPencairan::with(['pencairans.karyawan.user'])
            ->where('status', 'approved')
            ->get();

        $sudahCair = PengajuanPencairan::with(['pencairans.karyawan.user'])
            ->where('status', 'done')
            ->latest('tanggal_cair_realisasi')
            ->take(5)
            ->get();

        $hariIni = now()->dayOfWeek;
        $isHariSenin = ($hariIni === \Carbon\Carbon::MONDAY);

        return view('admin.pencairan', compact('siapCair', 'sudahCair', 'isHariSenin'));
    }

    public function proses(Request $request)
    {
        $request->validate([
            'pengajuanId' => 'required|integer',
        ]);

        $pengajuan = PengajuanPencairan::with('pencairans.karyawan.user')
            ->findOrFail($request->pengajuanId);

        if ($pengajuan->status !== 'approved') {
            return redirect()->route('admin.pencairan')->withErrors(['Pengajuan belum disetujui Owner!']);
        }

        $tanggalCair = now()->toDateString();

        $pengajuan->update([
            'status'                 => 'done',
            'diproses_oleh'          => auth()->id(),
            'tanggal_cair_realisasi' => $tanggalCair,
        ]);

        foreach ($pengajuan->pencairans as $pencairan) {
            if ($pencairan->status !== 'approved') {
                continue;
            }

            $pencairan->update([
                'status'      => 'done',
                'tanggal_cair' => $tanggalCair,
            ]);

            $user = $pencairan->karyawan->user;
            if ($user && $user->email && filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                try {
                    $user->notify(
                        new DanaCairNotification($pencairan, $pengajuan)
                    );
                    $pencairan->update([
                        'email_terkirim'    => true,
                        'email_terkirim_at' => now(),
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Gagal kirim email ke ' . $user->email . ': ' . $e->getMessage());
                }
            } else {
                \Log::warning('Email tidak valid atau tidak terdaftar untuk karyawan: ' . $pencairan->karyawan->nama);
            }
        }

        return redirect()->route('admin.pencairan')->with('success', 'Pencairan berhasil diproses! Email notifikasi dikirim ke karyawan.');
    }
}

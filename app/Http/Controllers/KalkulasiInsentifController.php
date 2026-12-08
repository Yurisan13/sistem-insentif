<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\KalkulasiInsentif;
use App\Models\PengajuanPencairan;
use App\Models\PencairanInsentif;

class KalkulasiInsentifController extends Controller
{
    public function index(Request $request)
    {
        $periodeBulan = $request->input('periodeBulan', now()->month);
        $periodeTahun = $request->input('periodeTahun', now()->year);

        $kalkulasis = KalkulasiInsentif::with('karyawan.user')
            ->where('periode_bulan', $periodeBulan)
            ->where('periode_tahun', $periodeTahun)
            ->get();

        $pengajuan = PengajuanPencairan::where('periode_bulan', $periodeBulan)
            ->where('periode_tahun', $periodeTahun)
            ->first();

        return view('admin.kalkulasi', compact('kalkulasis', 'pengajuan', 'periodeBulan', 'periodeTahun'));
    }

    public function hitung(Request $request)
    {
        $periodeBulan = $request->input('periode_bulan', now()->month);
        $periodeTahun = $request->input('periode_tahun', now()->year);

        $karyawans = Karyawan::with(['user', 'absensis'])
            ->where('status', 'aktif')
            ->get();

        foreach ($karyawans as $k) {
            $absensi = $k->absensiPeriode($periodeBulan, $periodeTahun);

            $potTH  = ($absensi?->tidak_hadir ?? 0) * Absensi::POTONG_TIDAK_HADIR;
            $potRO  = ($absensi?->rapel_off   ?? 0) * Absensi::POTONG_RAPEL_OFF;
            $potTA  = ($absensi?->tidak_absen ?? 0) * Absensi::POTONG_TIDAK_ABSEN;
            $total  = $potTH + $potRO + $potTA;
            $bersih = max(0, Absensi::INSENTIF_PENUH - $total);

            KalkulasiInsentif::updateOrCreate(
                ['karyawan_id' => $k->id, 'periode_bulan' => $periodeBulan, 'periode_tahun' => $periodeTahun],
                [
                    'insentif_penuh'        => Absensi::INSENTIF_PENUH,
                    'potongan_tidak_hadir'  => $potTH,
                    'potongan_rapel_off'    => $potRO,
                    'potongan_tidak_absen'  => $potTA,
                    'total_potongan'        => $total,
                    'insentif_bersih'       => $bersih,
                ]
            );
        }

        return redirect()->route('admin.kalkulasi', [
            'periodeBulan' => $periodeBulan,
            'periodeTahun' => $periodeTahun
        ])->with('success', 'Kalkulasi selesai!');
    }

    public function ajukan(Request $request)
    {
        $periodeBulan = $request->input('periode_bulan', now()->month);
        $periodeTahun = $request->input('periode_tahun', now()->year);

        $kalkulasis = KalkulasiInsentif::with('karyawan.user')
            ->where('periode_bulan', $periodeBulan)
            ->where('periode_tahun', $periodeTahun)
            ->get();

        if ($kalkulasis->isEmpty()) {
            return redirect()->route('admin.kalkulasi', [
                'periodeBulan' => $periodeBulan,
                'periodeTahun' => $periodeTahun
            ])->withErrors(['Hitung kalkulasi terlebih dahulu!']);
        }

        $totalCair    = $kalkulasis->sum('insentif_bersih');
        $totalPotong  = $kalkulasis->sum('total_potongan');
        $tanggalCair  = PengajuanPencairan::hitungTanggalCair();

        $pengajuan = PengajuanPencairan::updateOrCreate(
            ['periode_bulan' => $periodeBulan, 'periode_tahun' => $periodeTahun],
            [
                'total_karyawan'      => $kalkulasis->count(),
                'total_cair'          => $totalCair,
                'total_potongan'      => $totalPotong,
                'status'              => 'pending',
                'diajukan_oleh'       => auth()->id(),
                'tanggal_ajuan'       => now(),
                'tanggal_cair_rencana' => $tanggalCair,
            ]
        );

        foreach ($kalkulasis as $k) {
            PencairanInsentif::updateOrCreate(
                ['karyawan_id' => $k->karyawan_id, 'pengajuan_id' => $pengajuan->id],
                [
                    'periode_bulan'  => $periodeBulan,
                    'periode_tahun'  => $periodeTahun,
                    'jumlah_cair'    => $k->insentif_bersih,
                    'total_potongan' => $k->total_potongan,
                    'status'         => 'pending',
                ]
            );
        }

        return redirect()->route('admin.kalkulasi', [
            'periodeBulan' => $periodeBulan,
            'periodeTahun' => $periodeTahun
        ])->with('success', 'Berhasil diajukan ke Owner!');
    }
}

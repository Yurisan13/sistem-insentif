<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PencairanInsentif;
use App\Models\KalkulasiInsentif;

class KaryawanPortalController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->input('tahun', now()->year);
        $karyawan = auth()->user()->karyawan;

        if (!$karyawan) {
            return view('karyawan.portal', ['karyawan' => null]);
        }

        $riwayat = PencairanInsentif::with('pengajuan')
            ->where('karyawan_id', $karyawan->id)
            ->where('periode_tahun', $tahun)
            ->where('status', 'done')
            ->orderByDesc('tanggal_cair')
            ->get();

        $pending = KalkulasiInsentif::where('karyawan_id', $karyawan->id)
            ->whereYear('created_at', $tahun)
            ->whereNotIn('periode_bulan', $riwayat->pluck('periode_bulan'))
            ->latest()
            ->first();

        $totalTahunIni = $riwayat->sum('jumlah_cair');
        $totalPotongan = $riwayat->sum('total_potongan');

        return view('karyawan.portal', compact(
            'karyawan', 'riwayat', 'pending', 'totalTahunIni', 'totalPotongan', 'tahun'
        ));
    }
}

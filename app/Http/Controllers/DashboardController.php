<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKaryawan = \App\Models\Karyawan::where('status', 'aktif')->count();
        
        $totalCairTahunIni = \App\Models\PencairanInsentif::where('status', 'done')
            ->where('periode_tahun', now()->year)
            ->sum('jumlah_cair');
            
        $pengajuanPending = \App\Models\PengajuanPencairan::where('status', 'pending')
            ->count();

        $danaPending = \App\Models\PengajuanPencairan::where('status', 'pending')
            ->sum('total_cair');

        return view('dashboard', compact(
            'totalKaryawan', 
            'totalCairTahunIni', 
            'pengajuanPending',
            'danaPending'
        ));
    }
}

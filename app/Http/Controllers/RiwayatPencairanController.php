<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanPencairan;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPencairanExport;

class RiwayatPencairanController extends Controller
{
    public function index()
    {
        $riwayats = PengajuanPencairan::with(['diajukanOleh', 'disetujuiOleh'])
            ->latest()
            ->paginate(15);
            
        return view('admin.riwayat', compact('riwayats'));
    }

    public function downloadExcel($id)
    {
        $pengajuan = PengajuanPencairan::findOrFail($id);
        $fileName = 'Laporan-Pencairan-Insentif-' . str_replace(' ', '-', $pengajuan->nama_bulan) . '.xlsx';
        
        return Excel::download(new LaporanPencairanExport($id), $fileName);
    }
}

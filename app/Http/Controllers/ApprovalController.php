<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanPencairan;
use App\Models\PencairanInsentif;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        $filterStatus = $request->input('filterStatus', 'pending');

        $pengajuans = PengajuanPencairan::with(['diajukanOleh', 'disetujuiOleh', 'pencairans.karyawan.user'])
            ->where('status', $filterStatus)
            ->latest()
            ->get();

        $counts = [
            'pending'  => PengajuanPencairan::where('status', 'pending')->count(),
            'approved' => PengajuanPencairan::where('status', 'approved')->count(),
            'rejected' => PengajuanPencairan::where('status', 'rejected')->count(),
            'done'     => PengajuanPencairan::where('status', 'done')->count(),
        ];

        return view('admin.approval', compact('pengajuans', 'counts', 'filterStatus'));
    }

    public function proses(Request $request)
    {
        $request->validate([
            'konfirmasiId'    => 'required|integer',
            'aksi'            => 'required|in:approved,rejected',
            'jenisKonfirmasi' => 'required|in:pengajuan,perorangan',
            'catatanOwner'    => 'nullable|string',
            'filterStatus'    => 'required|string',
        ]);

        if ($request->jenisKonfirmasi === 'perorangan') {
            $this->prosesApprovalPerOrang($request);
        } else {
            $pengajuan = PengajuanPencairan::findOrFail($request->konfirmasiId);

            $pengajuan->update([
                'status'           => $request->aksi,
                'disetujui_oleh'   => auth()->id(),
                'tanggal_approval' => now(),
                'catatan_owner'    => $request->catatanOwner,
            ]);

            if ($request->aksi === 'approved') {
                $pengajuan->pencairans()->where('status', 'pending')->update(['status' => 'approved']);
            } elseif ($request->aksi === 'rejected') {
                $pengajuan->pencairans()->where('status', 'pending')->update(['status' => 'rejected']);
            }
        }

        $message = $request->aksi === 'approved' ? 'Disetujui!' : 'Ditolak.';
        return redirect()->route('admin.approval', ['filterStatus' => $request->filterStatus])
            ->with('success', $message);
    }

    private function prosesApprovalPerOrang(Request $request)
    {
        $pencairan = PencairanInsentif::findOrFail($request->konfirmasiId);
        
        $pencairan->update([
            'status' => $request->aksi,
        ]);

        $pengajuan = $pencairan->pengajuan;

        $semuaDiproses = $pengajuan->pencairans()->where('status', 'pending')->count() === 0;

        if ($semuaDiproses) {
            $adaYangApproved = $pengajuan->pencairans()->where('status', 'approved')->count() > 0;
            
            $pengajuan->update([
                'status'           => $adaYangApproved ? 'approved' : 'rejected',
                'disetujui_oleh'   => auth()->id(),
                'tanggal_approval' => now(),
                'catatan_owner'    => $request->catatanOwner ?: 'Diproses per orang.',
            ]);
        }
    }
}

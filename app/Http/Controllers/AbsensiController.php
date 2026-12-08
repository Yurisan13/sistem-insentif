<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Imports\AbsensisImport;
use Maatwebsite\Excel\Facades\Excel;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $periodeBulan = $request->input('periodeBulan', now()->month);
        $periodeTahun = $request->input('periodeTahun', now()->year);

        $karyawans = Karyawan::with('user')
            ->where('status', 'aktif')
            ->get();

        $absensis = Absensi::with('karyawan.user')
            ->where('periode_bulan', $periodeBulan)
            ->where('periode_tahun', $periodeTahun)
            ->get();

        return view('admin.absensi', compact('karyawans', 'absensis', 'periodeBulan', 'periodeTahun'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id'    => 'required|exists:karyawans,id',
            'periode_bulan'  => 'required|integer|min:1|max:12',
            'periode_tahun'  => 'required|integer',
            'hari_hadir'     => 'required|integer|min:0|max:26',
            'tidak_hadir'    => 'required|integer|min:0|max:26',
            'rapel_off'      => 'required|integer|min:0|max:10',
            'tidak_absen'    => 'required|integer|min:0',
        ]);

        Absensi::updateOrCreate(
            [
                'karyawan_id'    => $request->karyawan_id,
                'periode_bulan'  => $request->periode_bulan,
                'periode_tahun'  => $request->periode_tahun,
            ],
            [
                'hari_hadir'    => (int) $request->hari_hadir,
                'tidak_hadir'   => (int) $request->tidak_hadir,
                'rapel_off'     => (int) $request->rapel_off,
                'tidak_absen'   => (int) $request->tidak_absen,
                'created_by'    => auth()->id(),
                'updated_by'    => auth()->id(),
            ]
        );

        return redirect()->route('admin.absensi', [
            'periodeBulan' => $request->periode_bulan,
            'periodeTahun' => $request->periode_tahun
        ])->with('success', 'Data absensi berhasil disimpan!');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
            'periodeBulan' => 'required|integer',
            'periodeTahun' => 'required|integer'
        ]);

        try {
            Excel::import(new AbsensisImport($request->periodeBulan, $request->periodeTahun), $request->file('file'));
            return redirect()->back()->with('success', 'Data absensi berhasil diimport!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['file' => $e->getMessage()]);
        }
    }

    public function reset(Request $request)
    {
        $request->validate([
            'periodeBulan' => 'required|integer',
            'periodeTahun' => 'required|integer'
        ]);

        Absensi::where('periode_bulan', $request->periodeBulan)
            ->where('periode_tahun', $request->periodeTahun)
            ->delete();

        return redirect()->back()->with('success', 'Seluruh data absensi untuk periode terpilih berhasil dihapus/direset!');
    }

    public function exportExcel(Request $request)
    {
        $periodeBulan = $request->input('periodeBulan', now()->month);
        $periodeTahun = $request->input('periodeTahun', now()->year);

        return Excel::download(new \App\Exports\AbsensisExport($periodeBulan, $periodeTahun), 'data_absensi_'.$periodeBulan.'_'.$periodeTahun.'.xlsx');
    }
}

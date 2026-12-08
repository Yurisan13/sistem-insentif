<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Exports\KaryawansExport;
use Maatwebsite\Excel\Facades\Excel;

class DataKaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with('user')->latest()->get();
        return view('admin.karyawan', compact('karyawans'));
    }

    public function exportExcel()
    {
        return Excel::download(new KaryawansExport, 'data_karyawan.xlsx');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'nip'           => 'required|string|unique:karyawans,nip',
            'jabatan'       => 'required|string',
            'departemen'    => 'required|string',
            'nama_bank'     => 'nullable|string',
            'no_rekening'   => 'nullable|string',
            'tanggal_masuk' => 'required|date',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make('password'),
            'role'     => 'karyawan',
        ]);

        Karyawan::create([
            'user_id'       => $user->id,
            'nip'           => $request->nip,
            'jabatan'       => $request->jabatan,
            'departemen'    => $request->departemen,
            'nama_bank'     => $request->nama_bank,
            'no_rekening'   => $request->no_rekening,
            'tanggal_masuk' => $request->tanggal_masuk,
            'status'        => 'aktif',
        ]);

        return redirect()->route('admin.karyawan')->with('success', 'Data karyawan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);
        
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $karyawan->user_id,
            'password'      => 'nullable|string|min:8',
            'nip'           => 'required|string|unique:karyawans,nip,' . $karyawan->id,
            'jabatan'       => 'required|string',
            'departemen'    => 'required|string',
            'nama_bank'     => 'nullable|string',
            'no_rekening'   => 'nullable|string',
            'tanggal_masuk' => 'required|date',
        ]);

        $karyawan->update([
            'nip'           => $request->nip,
            'jabatan'       => $request->jabatan,
            'departemen'    => $request->departemen,
            'nama_bank'     => $request->nama_bank,
            'no_rekening'   => $request->no_rekening,
            'tanggal_masuk' => $request->tanggal_masuk,
        ]);

        $userData = [
            'name'  => $request->name,
            'email' => $request->email,
        ];
        
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $karyawan->user->update($userData);

        return redirect()->route('admin.karyawan')->with('success', 'Data karyawan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $user = $karyawan->user;
        $karyawan->delete();
        $user->delete();

        return redirect()->route('admin.karyawan')->with('success', 'Data karyawan berhasil dihapus!');
    }
}

<table>
    <thead>
        <tr>
            <th colspan="11" style="text-align: center; font-size: 16px; font-weight: bold; height: 30px; vertical-align: middle;">
                LAPORAN PENCAIRAN INSENTIF KARYAWAN
            </th>
        </tr>
        <tr>
            <th colspan="11" style="text-align: center; font-size: 12px; font-weight: bold;">
                Periode: {{ $pengajuan->nama_bulan }}
            </th>
        </tr>
        <tr>
            <th colspan="11" style="text-align: center;"></th>
        </tr>
        <tr>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 50px;">No</th>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 120px;">ID</th>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 200px;">Nama Karyawan</th>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 150px;">Departemen</th>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 150px;">Jabatan</th>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 150px;">Nominal Cair (Rp)</th>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 120px;">Potongan (Rp)</th>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 150px;">Total Bersih (Rp)</th>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 150px;">Nama Bank</th>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 150px;">No Rekening</th>
            <th style="background-color: #4f46e5; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #000000; width: 120px;">Status</th>
        </tr>
    </thead>
    <tbody>
    @php
        $totalCair = 0;
        $totalPotongan = 0;
        $totalBersih = 0;
    @endphp
    @foreach($pencairans as $index => $pencairan)
        @php
            $karyawan = $pencairan->karyawan;
            $bersih = $pencairan->jumlah_cair - $pencairan->total_potongan;
            
            $totalCair += $pencairan->jumlah_cair;
            $totalPotongan += $pencairan->total_potongan;
            $totalBersih += $bersih;
            
            $status = 'Menunggu';
            if ($pencairan->status === 'done') $status = 'Sudah Cair';
            elseif ($pencairan->status === 'approved') $status = 'Disetujui';
            elseif ($pencairan->status === 'rejected') $status = 'Ditolak';
        @endphp
        <tr>
            <td style="text-align: center; border: 1px solid #000000;">{{ $index + 1 }}</td>
            <td style="border: 1px solid #000000;">{{ $karyawan ? $karyawan->nip : '-' }}</td>
            <td style="border: 1px solid #000000;">{{ $karyawan && $karyawan->user ? $karyawan->user->name : '-' }}</td>
            <td style="border: 1px solid #000000;">{{ $karyawan ? $karyawan->departemen : '-' }}</td>
            <td style="border: 1px solid #000000;">{{ $karyawan ? $karyawan->jabatan : '-' }}</td>
            <td style="border: 1px solid #000000;">{{ $pencairan->jumlah_cair }}</td>
            <td style="border: 1px solid #000000;">{{ $pencairan->total_potongan }}</td>
            <td style="border: 1px solid #000000;">{{ $bersih }}</td>
            <td style="border: 1px solid #000000;">{{ $karyawan ? $karyawan->nama_bank : '-' }}</td>
            <td style="border: 1px solid #000000;">{{ $karyawan ? $karyawan->no_rekening : '-' }}</td>
            <td style="text-align: center; border: 1px solid #000000;">{{ $status }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" style="text-align: right; font-weight: bold; background-color: #f1f5f9; border: 1px solid #000000;">TOTAL KESELURUHAN</td>
            <td style="font-weight: bold; background-color: #f1f5f9; border: 1px solid #000000;">{{ $totalCair }}</td>
            <td style="font-weight: bold; background-color: #f1f5f9; border: 1px solid #000000;">{{ $totalPotongan }}</td>
            <td style="font-weight: bold; background-color: #f1f5f9; border: 1px solid #000000;">{{ $totalBersih }}</td>
            <td colspan="3" style="background-color: #f1f5f9; border: 1px solid #000000;"></td>
        </tr>
    </tfoot>
</table>

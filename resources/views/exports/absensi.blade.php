<table>
    <thead>
        <tr>
            <th colspan="9" style="font-weight: bold; text-align: left;">SIPIKA  –  SISTEM PENCAIRAN INSENTIF KARYAWAN</th>
        </tr>
        <tr>
            <th colspan="9" style="font-weight: bold; text-align: left;">PT. KARYAWAN     Periode: {{ $namaBulan }} {{ $periodeTahun }}     Departemen: SEMUA</th>
        </tr>
        <tr>
            <th colspan="9" style="font-style: italic; text-align: left; color: #ff0000;">Ketentuan Potongan:   Tidak Hadir = -Rp 15.000/hari     Rapel OFF = -Rp 15.000/hari     Tidak Absen = -Rp 7.500/kejadian</th>
        </tr>
        <tr>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; border: 1px solid #000000;">NO</th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; border: 1px solid #000000;">NIP</th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; border: 1px solid #000000;">NAMA KARYAWAN</th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; border: 1px solid #000000;">JABATAN</th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; border: 1px solid #000000;">INSENTIF DASAR (Rp)</th>
            <th colspan="4" style="font-weight: bold; text-align: center; border: 1px solid #000000;">DATA KEHADIRAN</th>
        </tr>
        <tr>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000000;">HADIR (hari)</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000000;">TIDAK HADIR (hari)</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000000;">RAPEL OFF (hari)</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000000;">TIDAK ABSEN (kjd)</th>
        </tr>
    </thead>
    <tbody>
    @php $no = 1; @endphp
    @foreach($absensis as $absensi)
        <tr>
            <td style="text-align: center; border: 1px solid #000000;">{{ $no++ }}</td>
            <td style="border: 1px solid #000000;">{{ $absensi->karyawan->nip ?? '-' }}</td>
            <td style="border: 1px solid #000000;">{{ $absensi->karyawan->user->name ?? '-' }}</td>
            <td style="border: 1px solid #000000;">{{ $absensi->karyawan->jabatan ?? '-' }}</td>
            <td style="text-align: center; border: 1px solid #000000;">400000</td>
            <td style="text-align: center; border: 1px solid #000000;">{{ $absensi->hari_hadir }}</td>
            <td style="text-align: center; border: 1px solid #000000;">{{ $absensi->tidak_hadir }}</td>
            <td style="text-align: center; border: 1px solid #000000;">{{ $absensi->rapel_off }}</td>
            <td style="text-align: center; border: 1px solid #000000;">{{ $absensi->tidak_absen }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

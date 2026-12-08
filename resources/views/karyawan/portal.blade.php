<x-app-layout>
    <div class="space-y-6">
        @if(!$karyawan)
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-12 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-100 mb-6 text-slate-400">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-800">Profil Karyawan Belum Dilengkapi</h2>
                <p class="text-slate-500 mt-2 max-w-lg mx-auto">Akun Anda belum ditautkan ke data karyawan. Silakan hubungi tim Admin atau HRD untuk melengkapi profil Anda agar dapat mengakses Portal Insentif.</p>
            </div>
        @else
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-900 rounded-2xl shadow-xl p-8 relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white/10 blur-3xl group-hover:bg-white/20 transition-all duration-700"></div>
                <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-400 to-cyan-400 opacity-70"></div>
                
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-md border border-white/30 flex items-center justify-center text-3xl font-black text-white shadow-inner">
                            {{ substr($karyawan->user->name, 0, 2) }}
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white tracking-tight">Halo, {{ $karyawan->user->name }}!</h2>
                            <p class="text-indigo-200 mt-1 flex items-center gap-2">
                                <span class="font-medium bg-white/10 px-2 py-0.5 rounded text-sm">{{ $karyawan->nip }}</span>
                                <span>&bull;</span>
                                <span>{{ $karyawan->jabatan }} - {{ $karyawan->departemen }}</span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <a href="{{ route('profile.edit') }}" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white rounded-xl text-sm py-2 px-4 backdrop-blur-sm transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            <span class="hidden sm:inline">Edit Profil</span>
                        </a>
                        <form action="{{ route('karyawan.portal') }}" method="GET" id="tahunForm">
                            <select name="tahun" onchange="document.getElementById('tahunForm').submit()" class="bg-white/10 border-white/20 text-white rounded-xl focus:ring-white focus:border-white text-sm py-2 px-4 backdrop-blur-sm [&>option]:text-slate-800">
                                @foreach(range(now()->year-2, now()->year) as $y)
                                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Info Alert -->
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex gap-3 items-start shadow-sm mb-6 mt-[-10px]">
                <div class="text-blue-500 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-blue-800 font-bold text-sm">Informasi Jadwal Pencairan</h4>
                    <p class="text-blue-600 text-sm mt-1">Dana insentif akan diproses satu bulan setelah tanggal pencairan insentif bulan sebelumnya. Jika tanggal tersebut bertepatan dengan hari libur, maka proses pencairan akan dimajukan atau diundur 1 hari kerja.</p>
                </div>
            </div>

            <!-- Dashboard Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Stat 1: Total Diterima -->
                <div class="bg-white rounded-2xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-xs font-bold bg-emerald-100 text-emerald-700 px-2 py-1 rounded">Thn {{ $tahun }}</span>
                    </div>
                    <h4 class="text-slate-500 text-sm font-medium mb-1">Total Insentif Diterima</h4>
                    <div class="text-3xl font-black text-slate-800 tracking-tight">Rp {{ number_format($totalTahunIni, 0, ',', '.') }}</div>
                </div>

                <!-- Stat 2: Total Potongan -->
                <div class="bg-white rounded-2xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                        </div>
                        <span class="text-xs font-bold bg-pink-100 text-pink-700 px-2 py-1 rounded">Thn {{ $tahun }}</span>
                    </div>
                    <h4 class="text-slate-500 text-sm font-medium mb-1">Total Potongan (Ketidakhadiran)</h4>
                    <div class="text-3xl font-black text-slate-800 tracking-tight">Rp {{ number_format($totalPotongan, 0, ',', '.') }}</div>
                </div>

                <!-- Stat 3: Status Terkini -->
                <div class="bg-white rounded-2xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <h4 class="text-slate-500 text-sm font-medium mb-1">Status Insentif Bulan Ini</h4>
                    @if($pending)
                        <div class="text-2xl font-black text-slate-800 tracking-tight">Rp {{ number_format($pending->insentif_bersih, 0, ',', '.') }}</div>
                        <div class="text-xs font-medium text-amber-600 bg-amber-50 inline-block px-2 py-1 rounded mt-2 border border-amber-100">Sedang Diproses (Pending)</div>
                    @else
                        <div class="text-lg font-bold text-slate-400 tracking-tight mt-1">Belum Ada Pengajuan</div>
                        <div class="text-xs font-medium text-slate-500 mt-2">Menunggu proses Accounting</div>
                    @endif
                    
                    @if($riwayat->isNotEmpty())
                        @php
                            $lastCair = \Carbon\Carbon::parse($riwayat->first()->tanggal_cair);
                            $nextCair = $lastCair->copy()->addDays(30);
                            while ($nextCair->dayOfWeek !== \Carbon\Carbon::MONDAY) {
                                $nextCair->addDay();
                            }
                        @endphp
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <p class="text-xs text-slate-500">Estimasi Cair Berikutnya:</p>
                            <p class="text-sm font-bold text-indigo-600">{{ $nextCair->isoFormat('D MMMM YYYY') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Riwayat Table -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-lg font-bold text-slate-800">Detail Riwayat Pencairan {{ $tahun }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                                <th class="px-6 py-4">Periode</th>
                                <th class="px-6 py-4 text-center">Tanggal Cair</th>
                                <th class="px-6 py-4 text-right">Insentif Penuh</th>
                                <th class="px-6 py-4 text-right">Potongan</th>
                                <th class="px-6 py-4 text-right">Diterima Bersih</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($riwayat as $r)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-800 text-sm">
                                    {{ \Carbon\Carbon::create()->month($r->periode_bulan)->isoFormat('MMMM') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-sm font-medium text-slate-600 bg-slate-100 px-3 py-1 rounded-lg">
                                        {{ \Carbon\Carbon::parse($r->tanggal_cair)->isoFormat('D MMM YYYY') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-medium text-slate-600 text-sm">
                                    Rp {{ number_format(\App\Models\Absensi::INSENTIF_PENUH, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    @if($r->total_potongan > 0)
                                        <span class="text-pink-600 font-bold block">-Rp {{ number_format($r->total_potongan, 0, ',', '.') }}</span>
                                        @php
                                            $absensi = $karyawan->absensiPeriode($r->periode_bulan, $r->periode_tahun);
                                        @endphp
                                        @if($absensi)
                                        <div class="text-[10px] text-slate-400 mt-1 leading-tight text-right">
                                            @if($absensi->tidak_hadir > 0)<div>Alpa ({{$absensi->tidak_hadir}}x)</div>@endif
                                            @if($absensi->rapel_off > 0)<div>Rapel Off ({{$absensi->rapel_off}}x)</div>@endif
                                            @if($absensi->tidak_absen > 0)<div>Tdk Absen ({{$absensi->tidak_absen}}x)</div>@endif
                                        </div>
                                        @endif
                                    @else
                                        <span class="text-slate-400">Rp 0</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-emerald-700 font-black text-base tracking-tight">Rp {{ number_format($r->jumlah_cair, 0, ',', '.') }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-4 text-slate-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <h4 class="text-base font-bold text-slate-700 mb-1">Belum Ada Riwayat</h4>
                                    <p class="text-sm text-slate-500">Anda belum menerima pencairan insentif di tahun {{ $tahun }}.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>

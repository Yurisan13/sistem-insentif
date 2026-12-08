<x-app-layout>

    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-emerald-800 rounded-lg bg-emerald-50" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 mb-4 text-sm text-pink-800 rounded-lg bg-pink-50" role="alert">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="space-y-6">
        <!-- Header Area -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-800 tracking-tight">Kalkulasi Insentif</h3>
                        <p class="text-sm text-slate-500 mt-1">Hitung dan ajukan insentif karyawan bulanan.</p>
                    </div>
                </div>
                
                <div class="flex flex-wrap items-center gap-3">
                    <form action="{{ route('admin.kalkulasi') }}" method="GET" class="flex gap-2" id="periodeForm">
                        <select name="periodeBulan" onchange="document.getElementById('periodeForm').submit()" class="text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2.5 bg-slate-50">
                            @foreach(range(1,12) as $m)
                                <option value="{{ $m }}" {{ $periodeBulan == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}</option>
                            @endforeach
                        </select>
                        <select name="periodeTahun" onchange="document.getElementById('periodeForm').submit()" class="text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2.5 bg-slate-50">
                            @foreach(range(now()->year-1, now()->year+1) as $y)
                                <option value="{{ $y }}" {{ $periodeTahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </form>
                    <form action="{{ route('admin.kalkulasi.hitung') }}" method="POST">
                        @csrf
                        <input type="hidden" name="periode_bulan" value="{{ $periodeBulan }}">
                        <input type="hidden" name="periode_tahun" value="{{ $periodeTahun }}">
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 bg-slate-800 border border-transparent rounded-xl font-medium text-white hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 transition-all text-sm shadow-md disabled:opacity-50">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            Jalankan Kalkulasi
                        </button>
                    </form>
                </div>
            </div>

            @if($pengajuan)
            <div class="mt-6 pt-6 border-t border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3 text-sm">
                    <span class="text-slate-500">Status Pengajuan:</span>
                    @if($pengajuan->status === 'pending')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md font-semibold bg-amber-50 text-amber-700 border border-amber-200">Menunggu Approval</span>
                    @elseif($pengajuan->status === 'approved')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Approved Owner</span>
                    @elseif($pengajuan->status === 'done')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md font-semibold bg-blue-50 text-blue-700 border border-blue-200">Dana Dicairkan</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md font-semibold bg-pink-50 text-pink-700 border border-pink-200">Ditolak</span>
                    @endif
                </div>
                @if($pengajuan->status === 'pending')
                    <div class="text-sm text-slate-500">Menunggu persetujuan Owner.</div>
                @endif
            </div>
            @else
                @if($kalkulasis->isNotEmpty())
                <div class="mt-6 pt-6 border-t border-slate-100 flex justify-end">
                    <form action="{{ route('admin.kalkulasi.ajukan') }}" method="POST">
                        @csrf
                        <input type="hidden" name="periode_bulan" value="{{ $periodeBulan }}">
                        <input type="hidden" name="periode_tahun" value="{{ $periodeTahun }}">
                        <button type="submit" class="inline-flex items-center justify-center px-6 py-2.5 bg-indigo-600 border border-transparent rounded-xl font-medium text-white hover:bg-indigo-700 focus:outline-none transition-all shadow-md shadow-indigo-200">
                            Ajukan ke Owner
                        </button>
                    </form>
                </div>
                @endif
            @endif
        </div>

        <!-- Tabel Hasil Kalkulasi -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="px-6 py-4">Karyawan</th>
                            <th class="px-6 py-4 text-right">Insentif Penuh</th>
                            <th class="px-6 py-4 text-right text-pink-600">Total Potongan</th>
                            <th class="px-6 py-4 text-right text-emerald-600">Insentif Bersih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($kalkulasis as $k)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 text-sm">{{ $k->karyawan->user->name }}</div>
                                <div class="text-xs text-slate-500">{{ $k->karyawan->nip }}</div>
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-slate-600 text-sm">
                                Rp {{ number_format($k->insentif_penuh, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="text-pink-600 font-bold text-sm">-Rp {{ number_format($k->total_potongan, 0, ',', '.') }}</div>
                                <div class="text-[10px] text-slate-400 mt-1 flex flex-col gap-0.5 items-end">
                                    @if($k->potongan_tidak_hadir > 0) <span>TH: -{{ number_format($k->potongan_tidak_hadir,0,',','.') }}</span> @endif
                                    @if($k->potongan_rapel_off > 0) <span>RO: -{{ number_format($k->potongan_rapel_off,0,',','.') }}</span> @endif
                                    @if($k->potongan_tidak_absen > 0) <span>TA: -{{ number_format($k->potongan_tidak_absen,0,',','.') }}</span> @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 font-bold border border-emerald-100 text-sm">
                                    Rp {{ number_format($k->insentif_bersih, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-3 text-slate-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                </div>
                                <p class="text-sm font-medium text-slate-500">Data kalkulasi belum tersedia untuk periode ini.<br/>Silakan klik "Jalankan Kalkulasi".</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($kalkulasis->isNotEmpty())
                    <tfoot class="bg-slate-50/80 font-bold border-t-2 border-slate-200 text-sm">
                        <tr>
                            <td class="px-6 py-4 text-slate-800">TOTAL KESELURUHAN</td>
                            <td class="px-6 py-4 text-right text-slate-600">Rp {{ number_format($kalkulasis->sum('insentif_penuh'), 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right text-pink-600">-Rp {{ number_format($kalkulasis->sum('total_potongan'), 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right text-emerald-700 text-lg">Rp {{ number_format($kalkulasis->sum('insentif_bersih'), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

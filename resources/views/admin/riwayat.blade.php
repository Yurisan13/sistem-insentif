<x-app-layout>
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h3 class="text-xl font-bold text-slate-800 tracking-tight">Riwayat Pencairan & Pengajuan</h3>
                <p class="text-sm text-slate-500 mt-1">Daftar historis seluruh proses insentif yang pernah diajukan.</p>
            </div>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span class="inline-flex w-3 h-3 rounded-full bg-emerald-500"></span> Selesai (Cair)
                <span class="inline-flex w-3 h-3 rounded-full bg-pink-500 ml-3"></span> Ditolak
                <span class="inline-flex w-3 h-3 rounded-full bg-amber-500 ml-3"></span> Menunggu
            </div>
        </div>

        <!-- Timeline / Table View -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden relative">
            <!-- Table Area -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="px-6 py-4">Periode</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Karyawan</th>
                            <th class="px-6 py-4 text-right">Total Cair</th>
                            <th class="px-6 py-4">Pelaksana</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($riwayats as $r)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 text-sm">Periode {{ \Carbon\Carbon::create()->month($r->periode_bulan)->isoFormat('MMMM') }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">Diajukan: {{ $r->tanggal_ajuan->isoFormat('D MMM YYYY') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($r->status === 'done')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">Dicairkan (Done)</span>
                                    <div class="text-[10px] text-slate-400 mt-1">Tgl Cair: {{ $r->tanggal_cair_realisasi ? \Carbon\Carbon::parse($r->tanggal_cair_realisasi)->isoFormat('D MMM YYYY') : '-' }}</div>
                                @elseif($r->status === 'approved')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">Approved Owner</span>
                                @elseif($r->status === 'rejected')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-pink-50 text-pink-700 border border-pink-100">Ditolak Owner</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">Pending Approval</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600 font-medium">
                                {{ $r->total_karyawan }} Orang
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="text-sm font-bold {{ $r->status === 'rejected' ? 'text-slate-400 line-through' : 'text-emerald-600' }}">Rp {{ number_format($r->total_cair, 0, ',', '.') }}</div>
                                <div class="text-[10px] text-pink-500/80 mt-0.5">Pot: Rp {{ number_format($r->total_potongan, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs">
                                    <span class="text-slate-400">Oleh:</span> <span class="font-semibold text-slate-700">{{ $r->diajukanOleh->name }}</span>
                                </div>
                                @if($r->disetujuiOleh)
                                <div class="text-xs mt-1">
                                    <span class="text-slate-400">Approve:</span> <span class="font-semibold text-slate-700">{{ $r->disetujuiOleh->name }}</span>
                                </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.riwayat.download', $r->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-emerald-600 bg-emerald-50 hover:bg-emerald-100 hover:text-emerald-700 transition-colors" title="Download Excel">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-3 text-slate-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <p class="text-sm font-medium text-slate-500">Belum ada riwayat pengajuan/pencairan dana.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($riwayats->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $riwayats->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>

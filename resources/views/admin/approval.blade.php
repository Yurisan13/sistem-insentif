<x-app-layout>

    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-emerald-800 rounded-lg bg-emerald-50" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6" x-data="{
        showKonfirmasi: false,
        konfirmasiId: '',
        aksi: '',
        jenisKonfirmasi: '',
        
        openModal(id, aksi, jenis) {
            this.konfirmasiId = id;
            this.aksi = aksi;
            this.jenisKonfirmasi = jenis;
            this.showKonfirmasi = true;
        }
    }">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h3 class="text-xl font-bold text-slate-800 tracking-tight">Approval Pencairan</h3>
                <p class="text-sm text-slate-500 mt-1">Review dan persetujuan pengajuan insentif dari Accounting.</p>
            </div>
            <div class="flex bg-slate-100/80 p-1 rounded-xl">
                <a href="{{ route('admin.approval', ['filterStatus' => 'pending']) }}" class="{{ $filterStatus === 'pending' ? 'bg-white shadow-sm text-indigo-600' : 'text-slate-500 hover:text-slate-700' }} px-4 py-2 rounded-lg text-sm font-medium transition-all inline-flex items-center">
                    Pending <span class="ml-1 bg-indigo-100 text-indigo-600 px-1.5 py-0.5 rounded text-xs">{{ $counts['pending'] }}</span>
                </a>
                <a href="{{ route('admin.approval', ['filterStatus' => 'approved']) }}" class="{{ $filterStatus === 'approved' ? 'bg-white shadow-sm text-emerald-600' : 'text-slate-500 hover:text-slate-700' }} px-4 py-2 rounded-lg text-sm font-medium transition-all inline-flex items-center">
                    Approved <span class="ml-1 bg-emerald-100 text-emerald-600 px-1.5 py-0.5 rounded text-xs">{{ $counts['approved'] }}</span>
                </a>
                <a href="{{ route('admin.approval', ['filterStatus' => 'rejected']) }}" class="{{ $filterStatus === 'rejected' ? 'bg-white shadow-sm text-pink-600' : 'text-slate-500 hover:text-slate-700' }} px-4 py-2 rounded-lg text-sm font-medium transition-all inline-flex items-center">
                    Rejected <span class="ml-1 bg-pink-100 text-pink-600 px-1.5 py-0.5 rounded text-xs">{{ $counts['rejected'] }}</span>
                </a>
            </div>
        </div>

        <!-- Data List -->
        <div class="space-y-4">
            @forelse($pengajuans as $p)
            <div class="bg-white rounded-2xl shadow-lg shadow-slate-200/30 border border-slate-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-lg">
                            {{ \Carbon\Carbon::create()->month($p->periode_bulan)->isoFormat('MMM') }}
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-lg">Periode {{ \Carbon\Carbon::create()->month($p->periode_bulan)->isoFormat('MMMM') }} {{ $p->periode_tahun }}</h4>
                            <p class="text-sm text-slate-500">Diajukan oleh: {{ $p->diajukanOleh->name }} &bull; {{ $p->tanggal_ajuan->isoFormat('D MMM YYYY HH:mm') }}</p>
                        </div>
                    </div>
                    
                    <div class="text-right flex flex-col items-end">
                        <div class="text-sm text-slate-500 mb-1">Total Pencairan</div>
                        <div class="text-xl font-black text-emerald-600 tracking-tight mb-3">Rp {{ number_format($p->total_cair, 0, ',', '.') }}</div>
                        
                        @if($p->status === 'pending')
                        <div class="flex items-center gap-2">
                            <button @click="openModal({{ $p->id }}, 'rejected', 'pengajuan')" class="px-4 py-2 bg-white border border-pink-200 text-pink-600 hover:bg-pink-50 rounded-lg font-semibold transition-colors text-xs" title="Tolak Bulan Ini">Tolak Bulan Ini</button>
                            <button @click="openModal({{ $p->id }}, 'approved', 'pengajuan')" class="px-4 py-2 bg-emerald-600 border border-transparent text-white hover:bg-emerald-700 shadow-sm shadow-emerald-200 rounded-lg font-semibold transition-colors text-xs" title="Setujui Bulan Ini">Setujui Bulan Ini</button>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <div class="text-xs text-slate-500 font-medium uppercase tracking-wider mb-1">Total Karyawan</div>
                            <div class="text-lg font-bold text-slate-800">{{ $p->total_karyawan }} Orang</div>
                        </div>
                        <div class="bg-pink-50 rounded-xl p-4 border border-pink-100">
                            <div class="text-xs text-pink-600/80 font-medium uppercase tracking-wider mb-1">Total Potongan</div>
                            <div class="text-lg font-bold text-pink-700">Rp {{ number_format($p->total_potongan, 0, ',', '.') }}</div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 col-span-2">
                            <div class="text-xs text-slate-500 font-medium uppercase tracking-wider mb-1">Rencana Pencairan</div>
                            <div class="text-lg font-bold text-slate-800">{{ \Carbon\Carbon::parse($p->tanggal_cair_rencana)->isoFormat('dddd, D MMMM YYYY') }}</div>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-slate-100 pt-6">
                        <h5 class="text-sm font-bold text-slate-800 mb-4">Daftar Insentif Karyawan</h5>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-medium">
                                    <tr>
                                        <th class="px-4 py-3 rounded-l-lg">Karyawan</th>
                                        <th class="px-4 py-3 text-right">Potongan</th>
                                        <th class="px-4 py-3 text-right">Terima Bersih</th>
                                        <th class="px-4 py-3 text-center">Status</th>
                                        @if($p->status === 'pending')
                                        <th class="px-4 py-3 text-right rounded-r-lg">Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($p->pencairans as $pencairan)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-slate-800">
                                            {{ $pencairan->karyawan->user->name ?? 'Unknown' }}
                                        </td>
                                        <td class="px-4 py-3 text-right text-pink-600">Rp {{ number_format($pencairan->total_potongan, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-right font-bold text-emerald-600">Rp {{ number_format($pencairan->jumlah_cair, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if($pencairan->status === 'pending')
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-600">Pending</span>
                                            @elseif($pencairan->status === 'approved')
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-emerald-100 text-emerald-700">Approved</span>
                                            @elseif($pencairan->status === 'rejected')
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-pink-100 text-pink-700">Rejected</span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-indigo-100 text-indigo-700">{{ ucfirst($pencairan->status) }}</span>
                                            @endif
                                        </td>
                                        @if($p->status === 'pending')
                                        <td class="px-4 py-3 text-right">
                                            @if($pencairan->status === 'pending')
                                            <div class="flex justify-end gap-2">
                                                <button @click="openModal({{ $pencairan->id }}, 'rejected', 'perorangan')" class="px-3 py-1.5 bg-white border border-pink-200 text-pink-600 hover:bg-pink-50 rounded-lg text-xs font-semibold transition-colors" title="Tolak">Tolak</button>
                                                <button @click="openModal({{ $pencairan->id }}, 'approved', 'perorangan')" class="px-3 py-1.5 bg-emerald-600 text-white hover:bg-emerald-700 rounded-lg text-xs font-semibold transition-colors" title="Setujui">Setujui</button>
                                            </div>
                                            @endif
                                        </td>
                                        @endif
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($p->status !== 'pending' && $p->catatan_owner)
                    <div class="mt-4 p-4 rounded-xl {{ $p->status === 'approved' ? 'bg-emerald-50 border border-emerald-100' : 'bg-pink-50 border border-pink-100' }}">
                        <h5 class="text-xs font-bold uppercase tracking-wider {{ $p->status === 'approved' ? 'text-emerald-700' : 'text-pink-700' }} mb-1">Catatan Owner</h5>
                        <p class="text-sm {{ $p->status === 'approved' ? 'text-emerald-800' : 'text-pink-800' }}">{{ $p->catatan_owner }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-4 text-slate-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h4 class="text-lg font-bold text-slate-700">Tidak Ada Data</h4>
                <p class="text-slate-500 mt-1">Belum ada pengajuan dengan status {{ $filterStatus }}.</p>
            </div>
            @endforelse
        </div>

        <!-- Modal Konfirmasi -->
        <div x-show="showKonfirmasi" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
            <div x-show="showKonfirmasi" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showKonfirmasi = false"></div>
            
            <div x-show="showKonfirmasi" x-transition.scale.origin.bottom class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative z-10 overflow-hidden border border-slate-100">
                <form action="{{ route('admin.approval.proses') }}" method="POST">
                    @csrf
                    <input type="hidden" name="konfirmasiId" x-model="konfirmasiId">
                    <input type="hidden" name="aksi" x-model="aksi">
                    <input type="hidden" name="jenisKonfirmasi" x-model="jenisKonfirmasi">
                    <input type="hidden" name="filterStatus" value="{{ $filterStatus }}">

                    <div class="p-6">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4" :class="aksi === 'approved' ? 'bg-emerald-100 text-emerald-600' : 'bg-pink-100 text-pink-600'">
                            <template x-if="aksi === 'approved'">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </template>
                            <template x-if="aksi !== 'approved'">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </template>
                        </div>
                        
                        <h3 class="text-xl font-bold text-slate-900 text-center mb-2" x-text="aksi === 'approved' ? 'Setujui Pencairan?' : 'Tolak Pengajuan?'">
                        </h3>
                        <p class="text-center text-slate-500 text-sm mb-6">
                            Tindakan ini tidak dapat dibatalkan. Karyawan akan menerima notifikasi status.
                        </p>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Catatan Tambahan (Opsional)</label>
                            <textarea name="catatanOwner" rows="3" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" placeholder="Masukkan alasan atau catatan..."></textarea>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button" @click="showKonfirmasi = false" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2 text-white border border-transparent rounded-xl text-sm font-bold shadow-md transition-colors" :class="aksi === 'approved' ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-200' : 'bg-pink-600 hover:bg-pink-700 shadow-pink-200'" x-text="'Konfirmasi ' + (aksi === 'approved' ? 'Setujui' : 'Tolak')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

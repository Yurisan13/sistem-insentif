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

    <div class="space-y-6" x-data="{
        showKonfirmasi: false,
        pengajuanId: '',
        
        openModal(id) {
            this.pengajuanId = id;
            this.showKonfirmasi = true;
        }
    }">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h3 class="text-xl font-bold text-slate-800 tracking-tight">Pencairan Dana Insentif</h3>
                <p class="text-sm text-slate-500 mt-1">Eksekusi pencairan insentif yang telah disetujui Owner.</p>
            </div>
            
            @if(!$isHariSenin)
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 flex items-start gap-3 max-w-md">
                <svg class="w-5 h-5 text-amber-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <div class="text-sm text-amber-800">
                    <span class="font-bold">Info:</span> Hari ini bukan hari Senin. Sesuai ketentuan, pencairan sebaiknya diproses pada hari Senin.
                </div>
            </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Antrean Siap Cair -->
            <div class="lg:col-span-2 space-y-4">
                <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-2 ml-1 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Siap Dicairkan
                </h4>
                
                @forelse($siapCair as $p)
                <div class="bg-white rounded-2xl shadow-lg shadow-emerald-100/50 border border-emerald-100 overflow-hidden relative group transition-all hover:shadow-xl hover:-translate-y-1">
                    <div class="absolute top-0 left-0 w-1 h-full bg-emerald-500"></div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h5 class="text-lg font-bold text-slate-800">Periode {{ \Carbon\Carbon::create()->month($p->periode_bulan)->isoFormat('MMMM') }}</h5>
                                <p class="text-sm text-slate-500 mt-0.5">Disetujui oleh Owner pada {{ $p->tanggal_approval ? \Carbon\Carbon::parse($p->tanggal_approval)->isoFormat('D MMM YYYY') : '-' }}</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-700">APPROVED</span>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-4 mb-6 p-4 bg-slate-50 rounded-xl border border-slate-100">
                            <div>
                                <div class="text-xs font-semibold text-slate-500 uppercase">Karyawan</div>
                                <div class="text-base font-bold text-slate-800">{{ $p->total_karyawan }} Org</div>
                            </div>
                            <div>
                                <div class="text-xs font-semibold text-slate-500 uppercase">Rencana Cair</div>
                                <div class="text-base font-bold text-slate-800">{{ \Carbon\Carbon::parse($p->tanggal_cair_rencana)->isoFormat('D MMM YYYY') }}</div>
                            </div>
                            <div>
                                <div class="text-xs font-semibold text-emerald-600 uppercase">Total Dana</div>
                                <div class="text-lg font-black text-emerald-700 tracking-tight">Rp {{ number_format($p->total_cair, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end pt-4 border-t border-slate-100">
                            <button @click="openModal({{ $p->id }})" class="inline-flex items-center px-5 py-2.5 bg-slate-800 text-white text-sm font-semibold rounded-xl hover:bg-slate-900 transition-colors shadow-md group-hover:shadow-lg focus:ring-2 focus:ring-offset-2 focus:ring-slate-900">
                                Proses Pencairan & Kirim Email
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center border-dashed">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-50 mb-4 text-emerald-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-lg font-bold text-slate-700">Pencairan telah di setujui</h4>
                    <p class="text-slate-500 mt-1">Tidak ada antrean pencairan yang perlu diproses saat ini.</p>
                </div>
                @endforelse
            </div>

            <!-- Riwayat Singkat -->
            <div>
                <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-2 ml-1 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span> Riwayat Pencairan (5 Terakhir)
                </h4>
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden p-2">
                    <div class="space-y-1">
                        @forelse($sudahCair as $s)
                        <div class="p-3 hover:bg-slate-50 rounded-xl transition-colors border border-transparent hover:border-slate-100">
                            <div class="flex justify-between items-center mb-1">
                                <span class="font-bold text-slate-800 text-sm">Periode {{ \Carbon\Carbon::create()->month($s->periode_bulan)->isoFormat('MMM') }}</span>
                                <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded text-right">{{ \Carbon\Carbon::parse($s->tanggal_cair_realisasi)->isoFormat('D MMM YYYY') }}</span>
                            </div>
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-xs text-slate-500">{{ $s->total_karyawan }} Karyawan</span>
                                <span class="text-sm font-bold text-slate-700">Rp {{ number_format($s->total_cair, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="p-6 text-center text-sm text-slate-500">Belum ada riwayat.</div>
                        @endforelse
                    </div>
                    <div class="p-3 pt-2 mt-2 border-t border-slate-100">
                        <a href="{{ route('admin.riwayat') }}" class="text-sm text-indigo-600 font-semibold hover:text-indigo-800 flex items-center justify-center w-full">
                            Lihat Seluruh Riwayat
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi Pencairan -->
        <div x-show="showKonfirmasi" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
            <div x-show="showKonfirmasi" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showKonfirmasi = false"></div>
            
            <div x-show="showKonfirmasi" x-transition.scale.origin.bottom class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative z-10 overflow-hidden border border-slate-100">
                <form action="{{ route('admin.pencairan.proses') }}" method="POST">
                    @csrf
                    <input type="hidden" name="pengajuanId" x-model="pengajuanId">

                    <div class="p-6">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-emerald-100 text-emerald-600 ring-4 ring-emerald-50">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        
                        <h3 class="text-xl font-bold text-slate-900 text-center mb-2">Konfirmasi Pencairan Dana</h3>
                        <p class="text-center text-slate-500 text-sm mb-4">
                            Anda yakin ingin mengeksekusi pencairan ini? Sistem akan mencatat tanggal hari ini sebagai realisasi pencairan dan <strong>mengirimkan email notifikasi</strong> ke seluruh karyawan yang bersangkutan.
                        </p>
                        <div class="bg-amber-50 p-3 rounded-lg border border-amber-100 text-xs text-amber-800 text-center">
                            Pastikan dana sudah benar-benar ditransfer secara sistematis ke rekening masing-masing karyawan sebelum menekan tombol ini.
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button" @click="showKonfirmasi = false" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors shadow-sm">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-emerald-600 border border-transparent rounded-xl text-sm font-bold text-white shadow-md shadow-emerald-200 hover:bg-emerald-700 transition-colors flex items-center justify-center">
                            Ya, Eksekusi Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

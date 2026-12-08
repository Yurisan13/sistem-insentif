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
        showModal: false,
        showImportModal: false,
        showResetModal: false,
        karyawanId: '',
        karyawanName: '',
        karyawanNip: '',
        hariHadir: 26,
        tidakHadir: 0,
        rapelOff: 0,
        tidakAbsen: 0,
        
        get potTidakHadir() { return (parseInt(this.tidakHadir) || 0) * 15000; },
        get potRapelOff() { return (parseInt(this.rapelOff) || 0) * 15000; },
        get potTidakAbsen() { return (parseInt(this.tidakAbsen) || 0) * 7500; },
        get totalPotongan() { return this.potTidakHadir + this.potRapelOff + this.potTidakAbsen; },
        get estimasiBersih() { return Math.max(0, 400000 - this.totalPotongan); },

        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num).replace('Rp', 'Rp ').replace(',00', '');
        },

        openModal(id, name, nip, hh, th, ro, ta) {
            this.karyawanId = id;
            this.karyawanName = name;
            this.karyawanNip = nip;
            this.hariHadir = hh !== null ? hh : 26;
            this.tidakHadir = th !== null ? th : 0;
            this.rapelOff = ro !== null ? ro : 0;
            this.tidakAbsen = ta !== null ? ta : 0;
            this.showModal = true;
        }
    }">
        <!-- Header Controls -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Manajemen Absensi</h3>
                <p class="text-sm text-slate-500 mt-1">Pilih periode untuk mengelola data kehadiran.</p>
            </div>
            <div class="flex gap-2 items-center">
                <form action="{{ route('admin.absensi') }}" method="GET" class="flex flex-wrap items-center gap-3" id="periodeForm">
                    <select name="periodeBulan" onchange="document.getElementById('periodeForm').submit()" class="text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-slate-50 py-2.5 px-4">
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}" {{ $periodeBulan == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}</option>
                        @endforeach
                    </select>
                    <select name="periodeTahun" onchange="document.getElementById('periodeForm').submit()" class="text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-slate-50 py-2.5 px-4">
                        @foreach(range(now()->year-1, now()->year+1) as $y)
                            <option value="{{ $y }}" {{ $periodeTahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </form>
                
                <a href="{{ route('admin.absensi.export', ['periodeBulan' => $periodeBulan, 'periodeTahun' => $periodeTahun]) }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 border border-transparent rounded-xl font-bold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all text-sm shadow-lg shadow-indigo-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Template Data Gaji Karyawan
                </a>
                <button @click="showImportModal = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 border border-transparent rounded-xl font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all text-sm shadow-md shadow-emerald-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Import Excel
                </button>
                <button @click="showResetModal = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-pink-600 border border-transparent rounded-xl font-medium text-white hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 transition-all text-sm shadow-md shadow-pink-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Reset Data
                </button>
            </div>
        </div>

        <!-- Info box -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 rounded-2xl p-4 flex items-start gap-3">
            <div class="mt-0.5 text-blue-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-blue-900">Aturan Potongan Insentif</h4>
                <p class="text-sm text-blue-700/80 mt-1">Tidak hadir: <span class="font-medium">-Rp 15.000/hari</span> &bull; Rapel Off: <span class="font-medium">-Rp 15.000/hari</span> &bull; Tidak absen: <span class="font-medium">-Rp 7.500/kejadian</span></p>
            </div>
        </div>

        <!-- Tabel Absensi -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="px-6 py-4">Karyawan</th>
                            <th class="px-6 py-4 text-center">Hadir</th>
                            <th class="px-6 py-4 text-center">Tdk Hadir</th>
                            <th class="px-6 py-4 text-center">Rapel Off</th>
                            <th class="px-6 py-4 text-center">Tdk Absen</th>
                            <th class="px-6 py-4 text-right">Potongan</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($karyawans as $k)
                            @php $a = $absensis->firstWhere('karyawan_id', $k->id); @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 font-bold border border-slate-200">
                                            {{ substr($k->user->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-800">{{ $k->user->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $k->nip }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($a)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">{{ $a->hari_hadir }} hari</span>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($a && $a->tidak_hadir > 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-pink-50 text-pink-700 border border-pink-100">{{ $a->tidak_hadir }}x</span>
                                    @else
                                        <span class="text-slate-400 text-sm">0</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($a && $a->rapel_off > 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-amber-50 text-amber-700 border border-amber-100">{{ $a->rapel_off }}x</span>
                                    @else
                                        <span class="text-slate-400 text-sm">0</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($a && $a->tidak_absen > 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-orange-50 text-orange-700 border border-orange-100">{{ $a->tidak_absen }}x</span>
                                    @else
                                        <span class="text-slate-400 text-sm">0</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($a)
                                        <span class="font-bold text-pink-600">
                                            -Rp {{ number_format($a->total_potongan, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($a)
                                        <button @click="openModal('{{ $k->id }}', '{{ addslashes($k->user->name) }}', '{{ addslashes($k->nip) }}', {{ $a->hari_hadir }}, {{ $a->tidak_hadir }}, {{ $a->rapel_off }}, {{ $a->tidak_absen }})" class="text-indigo-600 hover:text-indigo-800 text-xs font-semibold bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors">Edit</button>
                                    @else
                                        <button @click="openModal('{{ $k->id }}', '{{ addslashes($k->user->name) }}', '{{ addslashes($k->nip) }}', null, null, null, null)" class="text-emerald-600 hover:text-emerald-800 text-xs font-semibold bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg transition-colors">Input</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                    <p class="text-sm font-medium">Belum ada data karyawan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Input -->
        <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0" style="display: none;">
            <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="showModal = false"></div>
            
            <div x-show="showModal" x-transition.scale.origin.bottom class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative z-10 transform transition-all overflow-hidden border border-slate-100">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800">Form Absensi <span x-text="karyawanName" class="text-indigo-600"></span></h3>
                    <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-lg hover:bg-slate-200/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form action="{{ route('admin.absensi.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="karyawan_id" x-model="karyawanId">
                    <input type="hidden" name="periode_bulan" value="{{ $periodeBulan }}">
                    <input type="hidden" name="periode_tahun" value="{{ $periodeTahun }}">

                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-4 pt-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider">Hadir (Hari)</label>
                                <input type="number" name="hari_hadir" x-model="hariHadir" min="0" max="26" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2.5" required>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider">Tdk Hadir</label>
                                <input type="number" name="tidak_hadir" x-model="tidakHadir" min="0" max="26" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2.5" required>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider">Rapel Off</label>
                                <input type="number" name="rapel_off" x-model="rapelOff" min="0" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2.5" required>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider">Tdk Absen</label>
                                <input type="number" name="tidak_absen" x-model="tidakAbsen" min="0" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2.5" required>
                            </div>
                        </div>

                        <!-- Preview Potongan Realtime -->
                        <div class="mt-6 bg-slate-50 border border-slate-100 rounded-xl p-4 space-y-2">
                            <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                                <span class="text-sm font-medium text-slate-600">Insentif Standar</span>
                                <span class="text-sm font-bold text-slate-800">Rp 400.000</span>
                            </div>
                            <template x-if="potTidakHadir > 0">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-pink-600/80">Pot. Tidak Hadir</span>
                                    <span class="font-medium text-pink-600" x-text="'-' + formatRupiah(potTidakHadir)"></span>
                                </div>
                            </template>
                            <template x-if="potRapelOff > 0">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-pink-600/80">Pot. Rapel Off</span>
                                    <span class="font-medium text-pink-600" x-text="'-' + formatRupiah(potRapelOff)"></span>
                                </div>
                            </template>
                            <template x-if="potTidakAbsen > 0">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-orange-600/80">Pot. Tidak Absen</span>
                                    <span class="font-medium text-orange-600" x-text="'-' + formatRupiah(potTidakAbsen)"></span>
                                </div>
                            </template>
                            <div class="flex justify-between items-center pt-3 border-t border-slate-200 mt-2">
                                <span class="text-sm font-bold text-slate-800">Estimasi Bersih</span>
                                <span class="text-lg font-black text-emerald-600 tracking-tight" x-text="formatRupiah(estimasiBersih)"></span>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button" @click="showModal = false" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition-colors shadow-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-xl text-sm font-medium text-white hover:bg-indigo-700 shadow-md shadow-indigo-200 transition-colors">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Modal Import -->
        <div x-show="showImportModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0" style="display: none;">
            <div x-show="showImportModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="showImportModal = false"></div>
            
            <div x-show="showImportModal" x-transition.scale.origin.bottom class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative z-10 transform transition-all overflow-hidden border border-slate-100">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800">Import Data Absensi</h3>
                    <button @click="showImportModal = false" class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-lg hover:bg-slate-200/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form action="{{ route('admin.absensi.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="periodeBulan" value="{{ $periodeBulan }}">
                    <input type="hidden" name="periodeTahun" value="{{ $periodeTahun }}">
                    
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">File Excel (.xlsx)</label>
                            <input type="file" name="file" accept=".xlsx,.xls,.csv" class="w-full text-sm border border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2 px-3" required>
                            
                            <div class="flex items-center justify-between mt-4 bg-indigo-50 border border-indigo-100 p-3 rounded-xl">
                                <div class="text-xs text-indigo-700 pr-2">
                                    Belum punya formatnya? Unduh template penginputan ini.
                                </div>
                                <a href="{{ asset('template/Contoh-file-penginputan.xlsx') }}" download class="inline-flex items-center justify-center px-3 py-1.5 bg-indigo-600 border border-transparent rounded-lg font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all text-xs shadow-sm whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Unduh Template
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button" @click="showImportModal = false" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition-colors shadow-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-emerald-600 border border-transparent rounded-xl text-sm font-medium text-white hover:bg-emerald-700 shadow-md shadow-emerald-200 transition-colors inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Upload & Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Modal Reset -->
        <div x-show="showResetModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0" style="display: none;">
            <div x-show="showResetModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="showResetModal = false"></div>
            
            <div x-show="showResetModal" x-transition.scale.origin.bottom class="bg-white rounded-2xl shadow-2xl w-full max-w-sm relative z-10 transform transition-all overflow-hidden border border-slate-100">
                <div class="p-6 text-center">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-pink-100 text-pink-600 ring-4 ring-pink-50">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </div>
                    
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Reset Data Bulan Ini?</h3>
                    <p class="text-slate-500 text-sm mb-6">
                        Seluruh data absensi untuk periode bulan <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::create()->month($periodeBulan)->isoFormat('MMMM') }} {{ $periodeTahun }}</span> akan dihapus permanen dan tidak dapat dikembalikan.
                    </p>
                    
                    <form action="{{ route('admin.absensi.reset') }}" method="POST" class="flex flex-col gap-3">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="periodeBulan" value="{{ $periodeBulan }}">
                        <input type="hidden" name="periodeTahun" value="{{ $periodeTahun }}">
                        <button type="submit" class="w-full px-5 py-2.5 bg-pink-600 text-white rounded-xl font-bold shadow-md shadow-pink-200 hover:bg-pink-700 transition-colors flex items-center justify-center">
                            Ya, Hapus Semua Data
                        </button>
                        <button type="button" @click="showResetModal = false" class="w-full px-5 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl font-semibold hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

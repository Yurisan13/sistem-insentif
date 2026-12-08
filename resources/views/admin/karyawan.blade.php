<x-app-layout>
    <div x-data="{ 
        showModal: {{ $errors->any() && !old('_method') ? 'true' : 'false' }}, 
        showEditModal: {{ $errors->any() && old('_method') == 'PUT' ? 'true' : 'false' }},
        showKonfirmasiHapus: false, 
        hapusId: null,
        karyawanEdit: { 
            id: '{{ old('id') }}', 
            name: '{{ old('name') }}', 
            email: '{{ old('email') }}', 
            nip: '{{ old('nip') }}', 
            departemen: '{{ old('departemen') }}', 
            jabatan: '{{ old('jabatan') }}', 
            nama_bank: '{{ old('nama_bank') }}', 
            no_rekening: '{{ old('no_rekening') }}',
            tanggal_masuk: '{{ old('tanggal_masuk') }}'
        },
        openCreateModal() {
            this.showModal = true;
        },
        openEditModal(k) {
            this.karyawanEdit = k;
            this.showEditModal = true;
        },
        confirmDelete(id) {
            this.hapusId = id;
            this.showKonfirmasiHapus = true;
        }
    }" class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-emerald-800 rounded-lg bg-emerald-50" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <!-- Header Area -->
        <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/50">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Direktori Karyawan</h3>
                <p class="text-sm text-slate-500 mt-1">Kelola data seluruh karyawan yang terdaftar dalam sistem.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.karyawan.export') }}" class="inline-flex items-center justify-center px-4 py-2 bg-emerald-600 border border-transparent rounded-xl font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all text-sm shadow-md shadow-emerald-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export Excel
                </a>
                <button @click="openCreateModal" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all text-sm shadow-md shadow-indigo-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Tambah Karyawan
                </button>
            </div>
        </div>

        <!-- Table Area -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                        <th class="px-6 py-4">Karyawan</th>
                        <th class="px-6 py-4">ID & Jabatan</th>
                        <th class="px-6 py-4">Departemen & Rekening</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($karyawans as $k)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-100 to-purple-100 flex items-center justify-center text-indigo-700 font-bold shadow-inner">
                                    {{ substr($k->user->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">{{ $k->user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $k->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-slate-700">{{ $k->nip }}</p>
                            <p class="text-xs text-slate-500">{{ $k->jabatan }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="mb-1">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    {{ $k->departemen }}
                                </span>
                            </div>
                            @if($k->nama_bank || $k->no_rekening)
                                <div class="text-xs text-slate-500 mt-1 flex flex-col gap-0.5">
                                    <span class="font-bold text-slate-700">{{ $k->nama_bank }}</span>
                                    <span>{{ $k->no_rekening }}</span>
                                </div>
                            @else
                                <span class="text-[10px] text-slate-400 italic">Rekening blm diisi</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($k->status === 'aktif')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Tidak Aktif
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button @click="openEditModal({ id: '{{ $k->id }}', name: '{{ addslashes($k->user->name) }}', email: '{{ addslashes($k->user->email) }}', nip: '{{ addslashes($k->nip) }}', jabatan: '{{ addslashes($k->jabatan) }}', departemen: '{{ addslashes($k->departemen) }}', nama_bank: '{{ addslashes($k->nama_bank) }}', no_rekening: '{{ addslashes($k->no_rekening) }}', tanggal_masuk: '{{ $k->tanggal_masuk ? \Carbon\Carbon::parse($k->tanggal_masuk)->format('Y-m-d') : '' }}' })" class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </button>
                                <button @click="confirmDelete('{{ $k->id }}')" class="p-1.5 text-slate-400 hover:text-pink-600 hover:bg-pink-50 rounded-lg transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-3">
                                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <p class="text-sm font-medium">Belum ada data karyawan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Modal Tambah Karyawan -->
        <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
            <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
            
            <div x-show="showModal" x-transition.scale.origin.bottom class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative z-10 overflow-hidden border border-slate-100">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Tambah Data Karyawan</h3>
                    <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form action="{{ route('admin.karyawan.store') }}" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                            @error('name') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                            @error('email') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">ID Karyawan (NIP)</label>
                                <input type="text" name="nip" value="{{ old('nip') }}" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                                @error('nip') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Departemen</label>
                                <input type="text" name="departemen" value="{{ old('departemen') }}" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                                @error('departemen') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan</label>
                                <input type="text" name="jabatan" value="{{ old('jabatan') }}" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                                @error('jabatan') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Bank</label>
                                <input type="text" name="nama_bank" value="{{ old('nama_bank') }}" placeholder="Cth: BCA" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                                @error('nama_bank') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">No Rekening</label>
                            <input type="text" name="no_rekening" value="{{ old('no_rekening') }}" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                            @error('no_rekening') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                            @error('tanggal_masuk') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button" @click="showModal = false" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 border border-transparent rounded-xl text-sm font-bold text-white shadow-md shadow-indigo-200 hover:bg-indigo-700 transition-colors inline-flex items-center">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Karyawan -->
        <div x-show="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
            <div x-show="showEditModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showEditModal = false"></div>
            
            <div x-show="showEditModal" x-transition.scale.origin.bottom class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative z-10 overflow-hidden border border-slate-100">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Edit Data Karyawan</h3>
                    <button @click="showEditModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form x-bind:action="`{{ url('karyawan') }}/${karyawanEdit.id}`" method="POST">
                    @csrf
                    @method('PUT')
                    <!-- Hidden ID just in case -->
                    <input type="hidden" name="id" x-model="karyawanEdit.id">
                    
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" x-model="karyawanEdit.name" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                            @error('name') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                            <input type="email" name="email" x-model="karyawanEdit.email" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                            @error('email') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru (Opsional)</label>
                            <input type="password" name="password" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" placeholder="Isi hanya jika ingin mengubah password">
                            @error('password') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">ID Karyawan (NIP)</label>
                                <input type="text" name="nip" x-model="karyawanEdit.nip" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                                @error('nip') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Departemen</label>
                                <input type="text" name="departemen" x-model="karyawanEdit.departemen" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                                @error('departemen') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan</label>
                                <input type="text" name="jabatan" x-model="karyawanEdit.jabatan" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                                @error('jabatan') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Bank</label>
                                <input type="text" name="nama_bank" x-model="karyawanEdit.nama_bank" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                                @error('nama_bank') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">No Rekening</label>
                            <input type="text" name="no_rekening" x-model="karyawanEdit.no_rekening" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                            @error('no_rekening') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" x-model="karyawanEdit.tanggal_masuk" class="w-full text-sm border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                            @error('tanggal_masuk') <span class="text-xs text-pink-600 mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 border border-transparent rounded-xl text-sm font-bold text-white shadow-md shadow-indigo-200 hover:bg-indigo-700 transition-colors inline-flex items-center">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Konfirmasi Hapus -->
        <div x-show="showKonfirmasiHapus" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
            <div x-show="showKonfirmasiHapus" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showKonfirmasiHapus = false"></div>
            
            <div x-show="showKonfirmasiHapus" x-transition.scale.origin.bottom class="bg-white rounded-2xl shadow-2xl w-full max-w-sm relative z-10 overflow-hidden border border-slate-100">
                <div class="p-6 text-center">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-pink-100 text-pink-600 ring-4 ring-pink-50">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </div>
                    
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Hapus Data?</h3>
                    <p class="text-slate-500 text-sm mb-6">
                        Data karyawan dan akun login terkait akan dihapus permanen. Aksi ini tidak dapat dibatalkan.
                    </p>
                    
                    <form x-bind:action="`{{ url('karyawan') }}/${hapusId}`" method="POST" class="flex flex-col gap-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-5 py-2.5 bg-pink-600 text-white rounded-xl font-bold shadow-md shadow-pink-200 hover:bg-pink-700 transition-colors flex items-center justify-center">
                            Ya, Hapus Permanen
                        </button>
                        <button type="button" @click="showKonfirmasiHapus = false" class="w-full px-5 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl font-semibold hover:bg-slate-50 transition-colors">
                            Batal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

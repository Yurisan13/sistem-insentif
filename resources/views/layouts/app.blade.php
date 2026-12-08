<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Sistem Insentif</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap');
        body { font-family: 'Outfit', sans-serif; }
        .glass-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }
        .nav-link {
            display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.75rem;
            color: #64748b; font-weight: 500; font-size: 0.9rem;
            transition: all 0.2s ease-in-out; margin-bottom: 0.25rem;
        }
        .nav-link:hover {
            background-color: #f1f5f9; color: #334155; transform: translateX(4px);
        }
        .nav-link.active {
            background: linear-gradient(to right, #4f46e5, #7c3aed); color: white;
            box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.2); font-weight: 600;
        }
    .font-aesthetic { font-family: 'Playfair Display', serif; letter-spacing: -0.02em; }
        </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-indigo-500 selection:text-white" x-data="{ sidebarOpen: false }">

    <!-- Mobile Header -->
    <header class="lg:hidden glass-header px-4 py-3 flex items-center justify-between sticky top-0 z-40">
        <div class="flex flex-col">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="font-aesthetic font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-800 to-purple-800 text-2xl">SIPIKA</h1>
            </div>
            <span class="text-[9px] font-bold tracking-wider text-slate-500 mt-1 uppercase">Sistem Pencairan Insentif Karyawan</span>
        </div>
        <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </header>

    <div class="flex min-h-screen">
        <!-- Sidebar Backdrop (Mobile) -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity 
             class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden backdrop-blur-sm"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 lg:static lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col shadow-xl lg:shadow-none">
            
            <!-- Branding -->
            <div class="p-6 border-b border-slate-100">
                <div class="mb-4 hidden lg:flex flex-col">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center shadow-md shadow-indigo-200">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h1 class="font-aesthetic font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-900 to-purple-800 text-3xl tracking-tight">SIPIKA</h1>
                    </div>
                    <span class="text-[10px] font-bold tracking-[0.05em] text-indigo-400 uppercase mt-2 ml-1">Sistem Pencairan Insentif Karyawan</span>
                </div>
                
                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium uppercase tracking-wider
                            {{ auth()->user()->role === 'owner' ? 'bg-purple-100 text-purple-700' :
                              (auth()->user()->role === 'accounting' ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700') }}">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto overflow-x-hidden">
                @if(auth()->user()->isKaryawan())

                    <a href="{{ route('karyawan.portal') }}" class="nav-link {{ request()->routeIs('karyawan.portal') ? 'active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Insentif Saya
                    </a>
                    
                    <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Pengaturan Profil
                    </a>
                @else
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 mt-4 px-3">Menu Utama</div>
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Dashboard
                    </a>
                    
                    @if(auth()->user()->isAccounting())
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 mt-6 px-3">Master Data</div>
                        <a href="{{ route('admin.karyawan') }}" class="nav-link {{ request()->routeIs('admin.karyawan') ? 'active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Data Karyawan
                        </a>
                        <a href="{{ route('admin.absensi') }}" class="nav-link {{ request()->routeIs('admin.absensi') ? 'active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Input Absensi
                        </a>
                    @endif
                    
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 mt-6 px-3">Proses Insentif</div>
                    @if(auth()->user()->isAccounting())
                        <a href="{{ route('admin.kalkulasi') }}" class="nav-link {{ request()->routeIs('admin.kalkulasi') ? 'active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            Kalkulasi
                        </a>
                    @endif
                    @if(auth()->user()->isOwner())
                        <a href="{{ route('admin.approval') }}" class="nav-link {{ request()->routeIs('admin.approval') ? 'active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Approval
                        </a>
                    @endif
                    @if(auth()->user()->isAccounting())
                        <a href="{{ route('admin.pencairan') }}" class="nav-link {{ request()->routeIs('admin.pencairan') ? 'active' : '' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Pencairan Dana
                        </a>
                    @endif
                    <a href="{{ route('admin.riwayat') }}" class="nav-link {{ request()->routeIs('admin.riwayat') ? 'active' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Riwayat
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full text-sm text-pink-600 hover:text-pink-700 hover:bg-pink-50 px-4 py-2.5 rounded-xl font-medium transition-colors">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 w-full max-w-full overflow-x-hidden">
            <!-- Top Spacing for desktop if needed, otherwise just padding -->
            <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto">
                <!-- Toast Notification -->
                <div x-data="{ show: false, message: '', type: 'success' }"
                     x-on:notify.window="show = true; let data = $event.detail[0] || $event.detail; message = data.message; type = data.type; setTimeout(() => show = false, 4000)"
                     class="fixed top-6 right-6 z-50">
                    <div x-show="show" x-transition.opacity.duration.300ms
                         :class="{
                            'bg-emerald-50 text-emerald-800 border-emerald-200': type === 'success',
                            'bg-pink-50 text-pink-800 border-pink-200': type === 'error',
                            'bg-indigo-50 text-indigo-800 border-indigo-200': type === 'info'
                         }"
                         class="border rounded-xl px-5 py-3.5 shadow-xl flex items-center gap-3 backdrop-blur-sm min-w-[300px]">
                        
                        <!-- Success Icon -->
                        <svg x-show="type === 'success'" class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        
                        <!-- Error Icon -->
                        <svg x-show="type === 'error'" class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>

                        <span x-text="message" class="font-medium text-sm"></span>
                        
                        <button @click="show = false" class="ml-auto opacity-50 hover:opacity-100 transition-opacity">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- Page Content -->
                <div class="animate-in fade-in slide-in-from-bottom-4 duration-500 fill-mode-both">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>


</body>
</html>

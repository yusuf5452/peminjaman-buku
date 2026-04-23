@php
    // Ambil data secara dinamis
    $bukuCount = \App\Models\Buku::count();
    $anggotaCount = \App\Models\User::where('role', 'siswa')->where('status_anggota', 'aktif')->count();
    
    // Logika Pintar untuk Transaksi
    $trxPending = \App\Models\Transaksi::where('status', 'pending')->count();
    $trxTelat = \App\Models\Transaksi::where('status', 'dipinjam')
                    ->whereDate('tgl_kembali_rencana', '<', \Carbon\Carbon::now()->startOfDay())
                    ->count();
    $trxAktif = \App\Models\Transaksi::where('status', 'dipinjam')->count();
@endphp

<!-- Container Utama: Mobile (Bottom Nav) | Desktop (Sidebar) -->
<aside id="sidebar" class="fixed bottom-0 left-0 right-0 z-50 bg-white border-t-2 border-slate-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]
    lg:sticky lg:top-0 lg:w-64 lg:h-screen lg:flex-col lg:border-t-0 lg:border-r-2 lg:shadow-sm">

    <!-- Logo & Profile (Hanya Muncul di Desktop) -->
    <div class="hidden lg:flex flex-col">
        <!-- Logo -->
        <div class="px-5 py-5 border-b-2 border-slate-200 flex items-center gap-3">
            <div class="bg-gradient-to-tr from-indigo-600 to-purple-600 text-white p-2 rounded-xl shadow-lg shadow-indigo-200 flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
            </div>
            <div class="nav-label overflow-hidden">
                <p class="font-bold text-slate-900 text-base tracking-tight leading-none">Pustaka<span class="text-indigo-600">Digital</span></p>
                <p class="text-[10px] text-slate-400 font-medium mt-0.5">Admin Panel</p>
            </div>
        </div>

        <!-- Admin Profile -->
        <div class="px-4 py-4 border-b-2 border-slate-200">
            <div class="flex items-center gap-3 bg-slate-50 rounded-2xl p-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ Auth::user() ? substr(Auth::user()->name, 0, 1) : 'A' }}
                </div>
                <div class="nav-label overflow-hidden">
                    <p class="font-semibold text-sm text-slate-900 leading-none truncate">{{ Auth::user() ? Auth::user()->name : 'Admin Utama' }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ Auth::user() ? Auth::user()->email : 'Super Admin' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <!-- Di mobile: flex-row, overflow-x-auto (bisa digeser ke samping jika menu banyak) -->
    <nav class="flex flex-row items-center px-1 py-2 overflow-x-auto gap-1 hide-scrollbar
                lg:flex-col lg:flex-1 lg:overflow-y-auto lg:overflow-x-hidden lg:px-3 lg:py-4 lg:justify-start lg:space-y-1">
        
        <!-- Label Menu Desktop -->
        <p class="hidden lg:block nav-label text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 mb-2 overflow-hidden w-full">Menu Utama</p>

        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}" class="flex-shrink-0 flex flex-col items-center gap-1 px-3 py-2 rounded-xl transition-all lg:flex-row lg:gap-3 lg:w-full lg:py-2.5 {{ request()->routeIs('admin.dashboard') ? 'text-indigo-600 bg-indigo-50/50 lg:bg-transparent lg:active' : 'text-slate-500 hover:bg-slate-50' }}">
            <span class="nav-icon flex-shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-indigo-600' : 'text-slate-400' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lg:w-[18px] lg:h-[18px]"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
            </span>
            <span class="text-[10px] font-medium lg:text-sm lg:font-semibold">Dashboard</span>
        </a>

        <!-- Label Manajemen Desktop -->
        <p class="hidden lg:block nav-label text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 mt-4 mb-2 overflow-hidden w-full">Manajemen</p>

        <!-- Kelola Buku -->
        <a href="{{ route('admin.buku.index') }}" class="relative flex-shrink-0 flex flex-col items-center gap-1 px-3 py-2 rounded-xl transition-all lg:flex-row lg:gap-3 lg:w-full lg:py-2.5 {{ request()->routeIs('admin.buku.*') ? 'text-indigo-600 bg-indigo-50/50 lg:bg-transparent lg:active' : 'text-slate-500 hover:bg-slate-50' }}">
            <span class="nav-icon flex-shrink-0 {{ request()->routeIs('admin.buku.*') ? 'text-indigo-600' : 'text-slate-400' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lg:w-[18px] lg:h-[18px]"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
            </span>
            <span class="text-[10px] font-medium lg:text-sm lg:font-medium whitespace-nowrap">Buku</span>
            @if($bukuCount > 0)
                <span class="absolute top-1 right-2 flex h-3 w-3 items-center justify-center rounded-full bg-indigo-600 border-2 border-white lg:static lg:ml-auto lg:bg-indigo-50 lg:border-0 lg:text-indigo-600 lg:text-[10px] lg:font-bold lg:h-auto lg:w-auto lg:px-2 lg:py-0.5">
                    <span class="hidden lg:inline">{{ number_format($bukuCount, 0, ',', '.') }}</span>
                </span>
            @endif
        </a>

        <!-- Kategori Buku -->
        <a href="{{ route('admin.kategori.index') }}" class="flex-shrink-0 flex flex-col items-center gap-1 px-3 py-2 rounded-xl transition-all lg:flex-row lg:gap-3 lg:w-full lg:py-2.5 {{ request()->routeIs('admin.kategori.*') ? 'text-indigo-600 bg-indigo-50/50 lg:bg-transparent lg:active' : 'text-slate-500 hover:bg-slate-50' }}">
            <span class="nav-icon flex-shrink-0 {{ request()->routeIs('admin.kategori.*') ? 'text-indigo-600' : 'text-slate-400' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lg:w-[18px] lg:h-[18px]"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" x2="7.01" y1="7" y2="7"/></svg>
            </span>
            <span class="text-[10px] font-medium lg:text-sm lg:font-medium whitespace-nowrap">Kategori</span>
        </a>

        <!-- Kelola Anggota -->
        <a href="{{ route('admin.anggota.index') }}" class="relative flex-shrink-0 flex flex-col items-center gap-1 px-3 py-2 rounded-xl transition-all lg:flex-row lg:gap-3 lg:w-full lg:py-2.5 {{ request()->routeIs('admin.anggota.*') ? 'text-indigo-600 bg-indigo-50/50 lg:bg-transparent lg:active' : 'text-slate-500 hover:bg-slate-50' }}">
            <span class="nav-icon flex-shrink-0 {{ request()->routeIs('admin.anggota.*') ? 'text-indigo-600' : 'text-slate-400' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lg:w-[18px] lg:h-[18px]"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <span class="text-[10px] font-medium lg:text-sm lg:font-medium whitespace-nowrap">Anggota</span>
            @if($anggotaCount > 0)
                <span class="absolute top-1 right-2 flex h-3 w-3 items-center justify-center rounded-full bg-emerald-500 border-2 border-white lg:static lg:ml-auto lg:bg-emerald-50 lg:border-0 lg:text-emerald-600 lg:text-[10px] lg:font-bold lg:h-auto lg:w-auto lg:px-2 lg:py-0.5">
                    <span class="hidden lg:inline">{{ number_format($anggotaCount, 0, ',', '.') }}</span>
                </span>
            @endif
        </a>

        <!-- Transaksi -->
        <a href="{{ route('admin.transaksi.index') }}" class="relative flex-shrink-0 flex flex-col items-center gap-1 px-3 py-2 rounded-xl transition-all lg:flex-row lg:gap-3 lg:w-full lg:py-2.5 {{ request()->routeIs('admin.transaksi.*') ? 'text-indigo-600 bg-indigo-50/50 lg:bg-transparent lg:active' : 'text-slate-500 hover:bg-slate-50' }}">
            <span class="nav-icon flex-shrink-0 {{ request()->routeIs('admin.transaksi.*') ? 'text-indigo-600' : 'text-slate-400' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lg:w-[18px] lg:h-[18px]"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
            </span>
            <span class="text-[10px] font-medium lg:text-sm lg:font-medium whitespace-nowrap">Transaksi</span>
            
            <!-- Logika Prioritas Badge Transaksi -->
            @if($trxTelat > 0)
                <span class="absolute top-1 right-2 flex h-3 w-3 items-center justify-center rounded-full bg-rose-500 border-2 border-white animate-pulse lg:static lg:ml-auto lg:bg-rose-50 lg:border-0 lg:text-rose-600 lg:text-[10px] lg:font-bold lg:h-auto lg:w-auto lg:px-2 lg:py-0.5 lg:animate-pulse">
                    <span class="hidden lg:inline">{{ $trxTelat }} telat</span>
                </span>
            @elseif($trxPending > 0)
                <span class="absolute top-1 right-2 flex h-3 w-3 items-center justify-center rounded-full bg-amber-500 border-2 border-white lg:static lg:ml-auto lg:bg-amber-50 lg:border-0 lg:text-amber-600 lg:text-[10px] lg:font-bold lg:h-auto lg:w-auto lg:px-2 lg:py-0.5">
                    <span class="hidden lg:inline">{{ $trxPending }} pending</span>
                </span>
            @elseif($trxAktif > 0)
                <span class="absolute top-1 right-2 flex h-3 w-3 items-center justify-center rounded-full bg-blue-500 border-2 border-white lg:static lg:ml-auto lg:bg-blue-50 lg:border-0 lg:text-blue-600 lg:text-[10px] lg:font-bold lg:h-auto lg:w-auto lg:px-2 lg:py-0.5">
                    <span class="hidden lg:inline">{{ $trxAktif }} aktif</span>
                </span>
            @endif
        </a>

        <!-- Denda -->
        <a href="{{ route('admin.denda.index') }}" class="flex-shrink-0 flex flex-col items-center gap-1 px-3 py-2 rounded-xl transition-all lg:flex-row lg:gap-3 lg:w-full lg:py-2.5 {{ request()->routeIs('admin.denda.*') ? 'text-indigo-600 bg-indigo-50/50 lg:bg-transparent lg:active' : 'text-slate-500 hover:bg-slate-50' }}">
            <span class="nav-icon flex-shrink-0 {{ request()->routeIs('admin.denda.*') ? 'text-indigo-600' : 'text-slate-400' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lg:w-[18px] lg:h-[18px]"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </span>
            <span class="text-[10px] font-medium lg:text-sm lg:font-medium whitespace-nowrap">Denda</span>
        </a>

    </nav>

    <!-- Logout Desktop (Hanya Muncul di Desktop) -->
    <div class="hidden lg:block px-3 py-4 border-t-2 border-slate-200">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-rose-500 hover:bg-rose-50 transition-all cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                <span class="nav-label">Logout</span>
            </button>
        </form>
    </div>
</aside>

<!-- CSS Tambahan untuk Mobile -->
<style>
    /* Sembunyikan scrollbar di mobile bottom nav tapi tetap bisa di-scroll */
    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .hide-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<!-- Spacer agar konten utama tidak tertutup bottom nav di mobile -->
<div class="h-20 lg:hidden"></div>
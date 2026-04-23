<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Siswa — PustakaDigital</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body { font-family: 'Plus Jakarta Sans', sans-serif; }
  
  /* Scrollbar Utama */
  ::-webkit-scrollbar { width: 8px; height: 8px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 10px; border: 2px solid #f8fafc; }
  ::-webkit-scrollbar-thumb:hover { background: #64748b; }
  
  /* Sembunyikan scrollbar untuk area yang bisa di-swipe */
  .no-scrollbar::-webkit-scrollbar { display: none; }
  .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

  /* Transisi Halaman */
  .page { display: none; opacity: 0; transform: translateY(15px); transition: all 0.4s ease; }
  .page.active { display: block; opacity: 1; transform: translateY(0); }
  @keyframes fadeInUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:none; } }
  .fade-in { animation: fadeInUp 0.5s cubic-bezier(0.16,1,0.3,1) both; }
  .delay-1 { animation-delay: 80ms; }
  .delay-2 { animation-delay: 160ms; }
  
  /* Ornamen Latar */
  .blob { position:fixed; filter:blur(80px); opacity:0.35; z-index:0; pointer-events:none; border-radius:50%; }
  
  /* Hover Efek Kartu */
  .book-card { transition: all 0.3s cubic-bezier(0.16,1,0.3,1); }
  .book-card:hover { transform: translateY(-8px); box-shadow: 0 24px 50px -12px rgba(79,70,229,0.3); border-color: #6366f1; }
  .book-card:hover .book-cover { transform: scale(1.06); }
  .book-cover { transition: transform 0.5s ease; }
  
  /* Navigasi Tab */
  .tab { cursor: pointer; transition: all 0.2s; border-bottom: 3px solid transparent; }
  .tab.active { border-bottom-color: #4f46e5; color: #4f46e5; font-weight: 800; }
  .tab:not(.active):hover { color: #4f46e5; }
  
  /* Filter Kategori */
  .cat-pill { transition: all 0.2s; cursor: pointer; }
  .cat-pill.active { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; box-shadow: 0 4px 15px rgba(79,70,229,0.4); border-color: #4f46e5; }
  .cat-pill:not(.active):hover { background: #e0e7ff; color: #4f46e5; border-color: #818cf8; }
  
  /* Badge Label (Dipertebal warnanya) */
  .badge-dipinjam { background:#eff6ff; color:#1d4ed8; border:2px solid #93c5fd; }
  .badge-terlambat { background:#fff1f2; color:#be123c; border:2px solid #fda4af; }
  .badge-kembali { background:#f0fdf4; color:#15803d; border:2px solid #86efac; }
  .stok-ada { background:#f0fdf4; color:#15803d; border:2px solid #86efac; }
  .stok-habis { background:#fff1f2; color:#be123c; border:2px solid #fda4af; }
  
  /* Efek Kaca */
  .glass { background: rgba(255,255,255,0.9); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 2px solid #cbd5e1; }
  
  /* Modal Overlay */
  .modal-overlay { display: none; opacity: 0; transition: opacity 0.3s ease; }
  .modal-overlay.active { display: flex; opacity: 1; }
  .modal-box { transform: scale(0.95); transition: transform 0.3s ease; }
  .modal-overlay.active .modal-box { transform: scale(1); }
</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

  <!-- Background Blobs -->
  <div class="blob bg-indigo-300 w-96 h-96" style="top:-10%;left:-8%"></div>
  <div class="blob bg-purple-300 w-[500px] h-[500px]" style="top:30%;right:-10%"></div>
  <div class="blob bg-emerald-200 w-72 h-72" style="bottom:10%;left:-5%"></div>

  <!-- ══════════ HEADER ══════════ -->
  <header class="sticky top-0 z-40 glass shadow-md">
    <div class="max-w-7xl mx-auto px-4 md:px-6 pt-3 md:pt-4 pb-0">
      
      <!-- Baris Atas Header (Logo & Profil) -->
      <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
          <div class="bg-gradient-to-tr from-indigo-600 to-purple-600 text-white p-2 md:p-2.5 rounded-xl shadow-lg shadow-indigo-200 border border-indigo-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 md:w-5 md:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
          </div>
          <span class="font-black text-lg md:text-xl tracking-tight text-slate-900">Pustaka<span class="text-indigo-600">Digital</span></span>
        </div>

        <div class="flex items-center gap-2 md:gap-3">
          <div class="flex items-center gap-2.5 bg-white border-2 border-slate-300 rounded-xl px-2.5 py-1.5 shadow-sm">
            <div class="w-7 h-7 md:w-8 md:h-8 rounded-lg bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white text-[11px] md:text-xs font-black shadow-sm border border-indigo-400">
              {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="hidden sm:block">
              <p class="text-xs font-bold text-slate-900 leading-none">{{ Auth::user()->name }}</p>
              <p class="text-[10px] font-semibold text-slate-600 mt-0.5">{{ Auth::user()->nis ?? 'Siswa' }}</p>
            </div>
          </div>
          <form method="POST" action="{{ route('logout') }}" id="form-logout">
              @csrf
              <button type="button" onclick="prosesLogout()" id="btn-logout" class="flex items-center gap-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 px-3 py-2 rounded-xl text-xs md:text-sm font-bold transition-colors border-2 border-rose-300 cursor-pointer shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                <span class="hidden md:block">Keluar</span>
              </button>
          </form>
        </div>
      </div>

      <!-- Baris Bawah Header (Tabs - Bisa di-swipe di HP) -->
      <nav class="flex items-center gap-5 md:gap-8 text-sm font-bold text-slate-500 overflow-x-auto no-scrollbar">
        <button id="tab-katalog" onclick="switchPage('katalog')" class="tab active pb-3 flex-shrink-0 whitespace-nowrap">📚 Katalog Koleksi</button>
        <button id="tab-pinjam" onclick="switchPage('pinjam')" class="tab pb-3 flex items-center gap-1.5 flex-shrink-0 whitespace-nowrap">
          🔄 Sirkulasi Saya
          @if($pinjamans->count() > 0)
            <span class="text-[10px] bg-blue-100 text-blue-700 font-black px-2 py-0.5 rounded-full border border-blue-300">{{ $pinjamans->count() }}</span>
          @endif
        </button>
        <button id="tab-riwayat" onclick="switchPage('riwayat')" class="tab pb-3 flex-shrink-0 whitespace-nowrap">📋 Riwayat Selesai</button>
      </nav>
    </div>
  </header>

  <!-- ══════════ KONTEN UTAMA ══════════ -->
  <main class="relative z-10 max-w-7xl mx-auto px-4 md:px-6 py-6 md:py-8 min-h-screen">

    <!-- 1. HALAMAN KATALOG BUKU -->
    <div id="page-katalog" class="page active">
      <!-- Banner -->
      <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-[2rem] p-6 md:p-8 mb-6 md:mb-8 relative overflow-hidden fade-in shadow-lg border-2 border-indigo-400">
        <div class="absolute -top-16 -right-16 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
        <div class="relative z-10">
          <p class="text-indigo-100 font-bold mb-1">Halo, {{ explode(' ', Auth::user()->name)[0] }} 👋</p>
          <h2 class="text-2xl md:text-4xl font-black text-white mb-5 md:mb-6 tracking-tight">Mau booking buku apa hari ini?</h2>
          <!-- Bar Pencarian Realtime JS -->
          <div class="w-full md:max-w-2xl">
            <div class="flex items-center gap-3 bg-white/20 backdrop-blur border-2 border-white/50 rounded-xl px-4 py-3 md:py-3.5 shadow-inner transition-colors focus-within:bg-white/30 focus-within:border-white">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="searchInput" placeholder="Ketik judul buku atau pengarang..." class="bg-transparent text-white placeholder-indigo-100 text-sm outline-none w-full font-bold">
            </div>
          </div>
        </div>
      </div>

      <!-- Filter Kategori Realtime JS (Bisa di-swipe di HP) -->
      <div class="flex items-center gap-2.5 overflow-x-auto no-scrollbar pb-4 mb-4 md:mb-6 fade-in delay-1">
        <button onclick="filterKategori('semua', this)" class="cat-pill active flex-shrink-0 text-xs font-bold px-5 py-2.5 rounded-full text-white bg-gradient-to-br border-2 border-indigo-500">Semua Buku</button>
        @foreach($kategoris as $kat)
            <button onclick="filterKategori('{{ $kat->id_kategori }}', this)" class="cat-pill flex-shrink-0 text-xs font-bold px-5 py-2.5 rounded-full bg-white border-2 border-slate-300 text-slate-700 shadow-sm">{{ $kat->nama_kategori }}</button>
        @endforeach
      </div>

      <!-- Grid Buku -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6 fade-in delay-2" id="katalog-grid">
        @forelse($bukus as $buku)
        <div class="book-card buku-item bg-white rounded-3xl border-2 border-slate-300 overflow-hidden flex flex-col shadow-md {{ $buku->stok_tersedia < 1 ? 'opacity-80' : '' }}" 
             data-kategori="{{ $buku->id_kategori }}" 
             data-judul="{{ strtolower($buku->judul) }}" 
             data-pengarang="{{ strtolower($buku->pengarang) }}">
          
          <div class="relative h-[260px] md:h-[280px] overflow-hidden bg-slate-100 border-b-2 border-slate-300">
            @if($buku->cover)
                <img src="{{ asset('storage/' . $buku->cover) }}" class="book-cover w-full h-full object-cover {{ $buku->stok_tersedia < 1 ? 'grayscale-[40%]' : '' }}">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode(substr($buku->judul, 0, 2)) }}&background=e2e8f0&color=475569&size=400&font-size=0.3" class="book-cover w-full h-full object-cover opacity-60">
            @endif
            
            <div class="absolute top-4 left-4 bg-white/95 backdrop-blur px-3.5 py-1.5 rounded-full text-[10px] font-black text-indigo-700 uppercase tracking-wider shadow-sm border border-slate-200">
                {{ $buku->kategori ? $buku->kategori->nama_kategori : 'Umum' }}
            </div>

            <!-- Jika buku sedang di-booking/dipinjam oleh user -->
            @if(in_array($buku->id_buku, $dipinjamIds))
                <div class="absolute bottom-3 left-3 bg-amber-500 text-white border-2 border-amber-300 text-[10px] font-bold px-3 py-1.5 rounded-full shadow-lg">Sedang Di-Booking</div>
            <!-- Jika buku habis -->
            @elseif($buku->stok_tersedia < 1)
                <div class="absolute inset-0 bg-slate-900/50 flex items-center justify-center backdrop-blur-[2px]">
                    <div class="bg-white border-2 border-rose-300 px-4 py-2 rounded-full text-xs font-black text-rose-600 shadow-xl">📦 Stok Kosong</div>
                </div>
            @endif
          </div>
          
          <div class="p-5 flex flex-col flex-grow">
            <h3 class="font-black text-slate-900 text-base md:text-lg mb-1 line-clamp-1" title="{{ $buku->judul }}">{{ $buku->judul }}</h3>
            <p class="text-xs text-slate-500 mb-5 font-semibold">{{ $buku->pengarang }}</p>
            <div class="mt-auto">
              <div class="flex justify-between items-center mb-4">
                @if($buku->stok_tersedia > 0)
                    <span class="stok-ada text-[11px] font-black px-2.5 py-1 rounded-lg">Sisa Stok: {{ $buku->stok_tersedia }}</span>
                @else
                    <span class="stok-habis text-[11px] font-black px-2.5 py-1 rounded-lg">Stok Habis</span>
                @endif
                <span class="text-[10px] text-slate-500 font-bold">Maks 7 hari</span>
              </div>
              
              <!-- Logika Tombol Action -->
              @if(in_array($buku->id_buku, $dipinjamIds))
                <button disabled class="w-full py-3 rounded-xl bg-slate-100 border-2 border-slate-300 text-slate-500 text-xs font-bold cursor-not-allowed">Sudah Di-Booking</button>
              @elseif($buku->stok_tersedia > 0)
                <button onclick="bukaModalPinjam('{{ $buku->id_buku }}', '{{ addslashes($buku->judul) }}', '{{ addslashes($buku->pengarang) }}', '{{ $buku->cover ? asset('storage/'.$buku->cover) : 'https://ui-avatars.com/api/?name='.urlencode(substr($buku->judul, 0, 2)).'&background=e2e8f0&color=475569&size=400&font-size=0.3' }}')" class="w-full py-3 rounded-xl bg-slate-900 text-white text-xs font-bold border-2 border-slate-900 hover:bg-indigo-600 hover:border-indigo-600 shadow-md hover:shadow-lg transition-all">Booking Buku Ini →</button>
              @else
                <button disabled class="w-full py-3 rounded-xl bg-slate-100 border-2 border-slate-300 text-slate-400 text-xs font-bold cursor-not-allowed">Tidak Tersedia</button>
              @endif
            </div>
          </div>
        </div>
        @empty
            <div class="col-span-full py-12 text-center text-slate-500 font-bold bg-white border-2 border-dashed border-slate-300 rounded-3xl">Belum ada koleksi buku di perpustakaan.</div>
        @endforelse
      </div>
    </div>


    <!-- 2. HALAMAN PINJAMAN SAYA (SIRKULASI) -->
    <div id="page-pinjam" class="page">
      <div class="mb-6 md:mb-8 fade-in">
        <h2 class="text-2xl md:text-3xl font-black text-slate-900">Sirkulasi & Pinjamanku</h2>
        <p class="text-sm text-slate-600 mt-1 font-medium">Daftar buku yang sedang kamu pesan (booking) atau sedang kamu baca.</p>
      </div>

      <!-- Hitung Ada yang Telat / Hampir Telat Gak? -->
      @php
        $adaPeringatan = false;
        foreach($pinjamans as $p) {
            if($p->status == 'dipinjam') {
                if(\Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($p->tgl_kembali_rencana)->startOfDay(), false) <= 2) {
                    $adaPeringatan = true;
                    break;
                }
            }
        }
      @endphp

      @if($adaPeringatan)
      <div class="bg-rose-50 border-2 border-rose-300 rounded-2xl p-4 md:p-5 mb-6 md:mb-8 flex items-start gap-3 md:gap-4 shadow-sm fade-in delay-1">
        <div class="w-10 h-10 md:w-12 md:h-12 bg-rose-200 rounded-xl flex items-center justify-center text-rose-700 flex-shrink-0 border border-rose-300 text-lg md:text-xl animate-pulse">⚠️</div>
        <div class="flex-1">
          <p class="font-black text-rose-800 text-sm md:text-base">Peringatan Jatuh Tempo!</p>
          <p class="text-rose-700 text-xs md:text-sm mt-1 leading-relaxed font-medium">Terdapat buku yang sudah mendekati atau melewati batas waktu pengembalian. Segera kembalikan ke Admin perpustakaan untuk menghindari denda.</p>
        </div>
      </div>
      @endif

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 md:gap-6 fade-in delay-2">
        @forelse($pinjamans as $pinjam)
            @php
                $isPending = $pinjam->status == 'pending';
                
                if ($isPending) {
                    // Logika Jika Sedang di-Booking (Belum Diambil)
                    $statusText = "Menunggu Diambil Admin";
                    $statusColor = "text-amber-700";
                    $barColor = "from-amber-400 to-amber-500";
                    $badge = ['text' => '⏳ Menunggu Diambil', 'bg' => 'bg-amber-500 text-white border-b-2 border-l-2 border-amber-600'];
                    $border = "border-2 border-amber-400 shadow-md";
                    $percent = 100;
                } else {
                    // Logika Jika Sudah Diserahkan Admin (Sedang Dipinjam)
                    $start = \Carbon\Carbon::parse($pinjam->tgl_pinjam)->startOfDay();
                    $end = \Carbon\Carbon::parse($pinjam->tgl_kembali_rencana)->startOfDay();
                    $now = \Carbon\Carbon::now()->startOfDay();
                    
                    $totalDays = $start->diffInDays($end) ?: 7;
                    $passedDays = $start->diffInDays($now);
                    $remaining = $now->diffInDays($end, false); // false = return negative if passed
    
                    $isLate = $remaining < 0;
                    $isWarning = $remaining >= 0 && $remaining <= 2;
                    
                    if ($isLate) {
                        $percent = 100;
                        $statusText = "Terlambat " . abs($remaining) . " Hari";
                        $statusColor = "text-rose-700";
                        $barColor = "from-rose-500 to-rose-600";
                        $badge = ['text' => 'Tenggat Terlewati', 'bg' => 'bg-rose-600 text-white border-b-2 border-l-2 border-rose-700'];
                        $border = "border-2 border-rose-400 shadow-md bg-rose-50/30";
                    } elseif ($isWarning) {
                        $percent = ($passedDays / $totalDays) * 100;
                        $statusText = "Sisa " . $remaining . " Hari";
                        $statusColor = "text-amber-700";
                        $barColor = "from-amber-400 to-amber-500";
                        $badge = ['text' => 'Hampir Telat', 'bg' => 'bg-amber-500 text-white border-b-2 border-l-2 border-amber-600'];
                        $border = "border-2 border-amber-400 shadow-md bg-amber-50/30";
                    } else {
                        $percent = ($passedDays / $totalDays) * 100;
                        $statusText = "Sisa " . $remaining . " Hari";
                        $statusColor = "text-indigo-700";
                        $barColor = "from-blue-500 to-indigo-600";
                        $badge = ['text' => 'Sedang Dipinjam', 'bg' => 'bg-indigo-600 text-white border-b-2 border-l-2 border-indigo-700'];
                        $border = "border-2 border-slate-300 shadow-md";
                    }
                }
            @endphp

            <div class="bg-white rounded-3xl {{ $border }} p-5 md:p-6 flex flex-col sm:flex-row gap-5 relative overflow-hidden transition-all hover:-translate-y-1">
                <div class="absolute top-0 right-0 {{ $badge['bg'] }} text-[10px] md:text-[11px] font-black px-4 py-1.5 rounded-bl-2xl shadow-sm z-10">{{ $badge['text'] }}</div>
                
                <div class="w-24 h-32 md:w-32 md:h-44 rounded-2xl overflow-hidden bg-slate-100 shadow-inner flex-shrink-0 border-2 border-slate-200 self-center sm:self-start mt-4 sm:mt-0">
                    @if($pinjam->buku->cover)
                        <img src="{{ asset('storage/' . $pinjam->buku->cover) }}" class="w-full h-full object-cover">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(substr($pinjam->buku->judul, 0, 2)) }}&background=e2e8f0&color=475569&size=200&font-size=0.3" class="w-full h-full object-cover opacity-60">
                    @endif
                </div>
                
                <div class="flex-1 min-w-0 flex flex-col pt-1">
                    <h4 class="font-black text-slate-900 text-base md:text-lg line-clamp-2 mb-1">{{ $pinjam->buku->judul ?? 'Buku Dihapus' }}</h4>
                    <p class="text-xs text-slate-600 mb-4 font-bold">{{ $pinjam->buku->pengarang ?? '-' }}</p>
                    
                    <div class="bg-white rounded-xl p-3 md:p-4 mb-4 text-xs space-y-2 border-2 border-slate-200 shadow-sm">
                        @if($isPending)
                            <div class="flex justify-between items-center"><span class="text-slate-600 font-bold">ID Booking:</span><span class="font-mono font-black text-amber-600 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">#TRX-{{ str_pad($pinjam->id_transaksi, 3, '0', STR_PAD_LEFT) }}</span></div>
                            <div class="flex justify-between items-center"><span class="text-slate-600 font-bold">Waktu Booking:</span><span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($pinjam->created_at)->format('d M Y - H:i') }}</span></div>
                            <div class="flex justify-between items-center"><span class="text-slate-600 font-bold">Batas Diambil:</span><span class="font-black text-amber-600">Maks. 1x24 Jam</span></div>
                        @else
                            <div class="flex justify-between items-center"><span class="text-slate-600 font-bold">ID TRX:</span><span class="font-mono font-black text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200">#TRX-{{ str_pad($pinjam->id_transaksi, 3, '0', STR_PAD_LEFT) }}</span></div>
                            <div class="flex justify-between items-center"><span class="text-slate-600 font-bold">Tgl Pinjam:</span><span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d M Y') }}</span></div>
                            <div class="flex justify-between items-center"><span class="text-slate-600 font-bold">Batas Kembali:</span><span class="font-black {{ $isLate ? 'text-rose-700' : 'text-slate-900' }}">{{ \Carbon\Carbon::parse($pinjam->tgl_kembali_rencana)->format('d M Y') }}</span></div>
                        @endif
                    </div>

                    <div class="mt-auto bg-slate-50 p-3 rounded-xl border border-slate-200">
                        <div class="flex justify-between text-[10px] md:text-xs font-black mb-1.5 text-slate-600 uppercase tracking-wider">
                            <span>Status Bar</span>
                            <span class="{{ $statusColor }}">{{ $statusText }}</span>
                        </div>
                        <div class="h-2.5 bg-slate-200 rounded-full overflow-hidden border border-slate-300 {{ $isPending ? 'animate-pulse' : '' }}">
                            <div class="h-full bg-gradient-to-r {{ $barColor }} rounded-full" style="width:{{ min(100, max(5, $percent)) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white rounded-3xl border-2 border-slate-300 border-dashed shadow-sm">
                <p class="text-4xl md:text-5xl mb-4">📦</p>
                <p class="text-slate-600 font-bold text-sm md:text-base">Kamu sedang tidak mem-booking atau meminjam buku apapun.</p>
                <button onclick="switchPage('katalog')" class="mt-5 px-6 py-3 bg-slate-900 border-2 border-slate-900 text-white font-bold rounded-xl text-sm hover:bg-indigo-600 hover:border-indigo-600 transition-colors shadow-md">Cari Buku di Katalog</button>
            </div>
        @endforelse
      </div>
    </div>


    <!-- 3. HALAMAN RIWAYAT -->
    <div id="page-riwayat" class="page">
      <div class="mb-6 md:mb-8 fade-in">
        <h2 class="text-2xl md:text-3xl font-black text-slate-900">Riwayat Transaksi</h2>
        <p class="text-sm text-slate-600 mt-1 font-medium">Histori peminjaman dan denda yang pernah kamu bayar.</p>
      </div>

      <div class="bg-white rounded-3xl border-2 border-slate-300 overflow-hidden shadow-md fade-in delay-1">
        <div class="px-5 md:px-6 py-4 md:py-5 border-b-2 border-slate-300 flex items-center justify-between bg-slate-100">
          <span class="text-[11px] md:text-xs font-black text-slate-700 uppercase tracking-wider">Total {{ $riwayats->count() }} Transaksi Selesai</span>
        </div>
        
        <!-- Wrapper table untuk HP (Bisa di-scroll ke samping) -->
        <div class="overflow-x-auto">
          <table class="w-full text-sm min-w-[650px]">
            <thead>
              <tr class="text-left text-[11px] md:text-xs text-slate-600 uppercase tracking-wider border-b-2 border-slate-300 bg-white">
                <th class="px-5 md:px-6 py-4 font-black">Buku & Pengarang</th>
                <th class="px-5 md:px-6 py-4 font-black">Tgl Pinjam</th>
                <th class="px-5 md:px-6 py-4 font-black">Dikembalikan</th>
                <th class="px-5 md:px-6 py-4 font-black">Status Akhir</th>
                <th class="px-5 md:px-6 py-4 font-black">Denda</th>
              </tr>
            </thead>
            <tbody class="divide-y-2 divide-slate-100">
              @forelse($riwayats as $riwayat)
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-5 md:px-6 py-4">
                  <p class="font-black text-slate-900 mb-0.5 line-clamp-1">{{ $riwayat->buku->judul ?? 'Buku Dihapus' }}</p>
                  <p class="text-xs text-slate-500 font-semibold">{{ $riwayat->buku->pengarang ?? '-' }}</p>
                </td>
                <td class="px-5 md:px-6 py-4 text-slate-600 text-xs font-bold">{{ \Carbon\Carbon::parse($riwayat->tgl_pinjam)->format('d M Y') }}</td>
                <td class="px-5 md:px-6 py-4 text-slate-800 text-xs font-black">{{ \Carbon\Carbon::parse($riwayat->tgl_kembali_aktual)->format('d M Y') }}</td>
                <td class="px-5 md:px-6 py-4">
                  @if($riwayat->denda)
                      <span class="badge-terlambat text-[10px] md:text-[11px] font-black px-3 py-1.5 rounded-lg whitespace-nowrap">Telat {{ $riwayat->denda->jumlah_hari_telat }} Hari</span>
                  @else
                      <span class="badge-kembali text-[10px] md:text-[11px] font-black px-3 py-1.5 rounded-lg whitespace-nowrap">Tepat Waktu</span>
                  @endif
                </td>
                <td class="px-5 md:px-6 py-4">
                  @if($riwayat->denda)
                      @if($riwayat->denda->status_bayar == 'lunas')
                          <span class="bg-emerald-50 text-emerald-700 border-2 border-emerald-300 text-[10px] md:text-[11px] font-black px-2.5 py-1.5 rounded whitespace-nowrap">Rp {{ number_format($riwayat->denda->total_denda, 0, ',', '.') }} (Lunas)</span>
                      @else
                          <span class="bg-rose-50 text-rose-700 border-2 border-rose-300 text-[10px] md:text-[11px] font-black px-2.5 py-1.5 rounded whitespace-nowrap">Rp {{ number_format($riwayat->denda->total_denda, 0, ',', '.') }} (Belum)</span>
                      @endif
                  @else
                      <span class="text-slate-400 font-black text-sm">–</span>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                  <td colspan="5" class="px-6 py-12 text-center text-slate-500 font-bold">Belum ada riwayat transaksi pengembalian.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </main>

  <!-- ══════════ MODALS (POP-UPS) ══════════ -->

  <!-- Modal Konfirmasi BOOKING -->
  <div id="modal-pinjam" class="modal-overlay fixed inset-0 bg-slate-900/70 backdrop-blur-sm z-[100] items-center justify-center p-4">
    <div class="modal-box bg-white w-full max-w-md rounded-3xl shadow-2xl border-2 border-slate-300 overflow-hidden flex flex-col">
      <form action="{{ route('user.pinjam') }}" method="POST" id="form-pinjam">
        @csrf
        <input type="hidden" name="id_buku" id="modal-input-id-buku">
        
        <div class="px-5 md:px-6 py-5 border-b-2 border-slate-300 flex justify-between items-center bg-slate-100">
          <h3 class="font-black text-slate-900 text-lg">Konfirmasi Booking</h3>
          <button type="button" onclick="closeModal('modal-pinjam')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 font-bold hover:bg-rose-100 hover:text-rose-600 transition-colors">✕</button>
        </div>
        <div class="p-5 md:p-6">
          <div class="flex gap-4 mb-6 bg-white p-4 rounded-2xl border-2 border-slate-300 shadow-sm">
            <img id="modal-book-img" src="" class="w-16 h-24 md:w-20 md:h-28 object-cover rounded-xl shadow-sm border border-slate-200 flex-shrink-0">
            <div>
              <h4 id="modal-book-title" class="font-black text-slate-900 text-sm md:text-base mb-1 line-clamp-2">Judul Buku</h4>
              <p id="modal-book-author" class="text-xs text-slate-600 font-bold mb-3">Pengarang</p>
              <span class="bg-indigo-50 text-indigo-700 border border-indigo-200 text-[10px] font-black px-2.5 py-1 rounded">Stok Tersedia</span>
            </div>
          </div>
          
          <div class="bg-amber-50 border-2 border-amber-200 rounded-2xl p-4 text-sm text-slate-800 space-y-3 mb-8">
            <p class="font-black text-amber-800">Aturan Reservasi:</p>
            <ul class="list-disc pl-5 text-[11px] md:text-xs space-y-2 font-semibold">
              <li>Sistem akan mengunci (reserve) 1 stok buku ini untuk kamu.</li>
              <li>Wajib datang ke perpustakaan untuk lapor ke Admin dan mengambil buku <b class="text-rose-600 font-black">maksimal 1x24 jam</b> sejak sekarang.</li>
              <li>Masa peminjaman (7 Hari) baru akan dihitung <b class="text-indigo-700 font-black">setelah buku fisik diserahkan oleh Admin</b>.</li>
            </ul>
          </div>

          <div class="flex gap-3">
            <button type="button" onclick="closeModal('modal-pinjam')" class="flex-1 py-3.5 rounded-xl font-bold text-slate-600 bg-white border-2 border-slate-300 hover:bg-slate-100 transition-colors">Batal</button>
            <button type="submit" onclick="this.innerHTML='Memproses...'" class="flex-1 py-3.5 rounded-xl font-bold text-white bg-indigo-600 border-2 border-indigo-700 hover:bg-indigo-700 shadow-md transition-colors">Booking Sekarang</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Sukses Pinjam -->
  <div id="modal-sukses" class="modal-overlay fixed inset-0 bg-slate-900/70 backdrop-blur-sm z-[110] items-center justify-center p-4">
    <div class="modal-box bg-white w-full max-w-sm rounded-3xl shadow-2xl border-2 border-slate-300 p-8 text-center">
      <div class="w-20 h-20 bg-emerald-100 border-4 border-white shadow-lg text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6 -mt-12">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
      </div>
      <h3 class="font-black text-slate-900 text-xl md:text-2xl mb-3">Booking Berhasil!</h3>
      <p class="text-xs md:text-sm text-slate-600 font-semibold mb-8 leading-relaxed">Stok buku telah dikunci. Segera tunjukkan ID Transaksi di menu sirkulasi kepada Admin untuk mengambil bukunya fisik.</p>
      <button onclick="tutupSuksesKePinjaman()" class="w-full py-4 rounded-xl font-bold text-white bg-slate-900 border-2 border-slate-900 hover:bg-indigo-600 hover:border-indigo-600 shadow-md transition-colors">
        Buka Sirkulasiku
      </button>
    </div>
  </div>

<!-- Panggil SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // ── LOGIKA SPA (Satu Halaman Ganti Konten) ──
  function switchPage(pageId) {
    document.querySelectorAll('.page').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
    document.getElementById('page-' + pageId).classList.add('active');
    document.getElementById('tab-' + pageId).classList.add('active');
  }

  // ── FUNGSI PENCARIAN REALTIME ──
  document.getElementById('searchInput').addEventListener('keyup', function(e) {
    let text = e.target.value.toLowerCase();
    let items = document.querySelectorAll('.buku-item');
    items.forEach(item => {
        let judul = item.getAttribute('data-judul');
        let pengarang = item.getAttribute('data-pengarang');
        if(judul.includes(text) || pengarang.includes(text)) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
  });

  // ── FUNGSI FILTER KATEGORI REALTIME ──
  function filterKategori(idKategori, btnElem) {
    document.querySelectorAll('.cat-pill').forEach(btn => {
        btn.classList.remove('active', 'text-white', 'bg-gradient-to-br', 'from-indigo-600', 'to-purple-700', 'border-indigo-500');
        btn.classList.add('bg-white', 'text-slate-700', 'border-slate-300');
    });
    btnElem.classList.add('active', 'text-white', 'bg-gradient-to-br', 'from-indigo-600', 'to-purple-700', 'border-indigo-500');
    btnElem.classList.remove('bg-white', 'text-slate-700', 'border-slate-300');

    document.querySelectorAll('.buku-item').forEach(item => {
        if(idKategori === 'semua' || item.getAttribute('data-kategori') === idKategori) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
  }

  // ── LOGIKA MODAL POP-UP PINJAM ──
  function openModal(id) { document.getElementById(id).classList.add('active'); }
  function closeModal(id) { document.getElementById(id).classList.remove('active'); }

  function bukaModalPinjam(idBuku, judul, pengarang, imgUrl) {
    document.getElementById('modal-input-id-buku').value = idBuku;
    document.getElementById('modal-book-title').innerText = judul;
    document.getElementById('modal-book-author').innerText = pengarang;
    document.getElementById('modal-book-img').src = imgUrl;
    openModal('modal-pinjam');
  }

  function tutupSuksesKePinjaman() {
    closeModal('modal-sukses');
    switchPage('pinjam');
  }

  // ── LOGIKA LOGOUT EKSEKUSI FORM ──
  function prosesLogout() {
    let btnElem = document.getElementById('btn-logout');
    btnElem.innerHTML = `<svg class="animate-spin -ml-1 mr-1.5 md:mr-2 h-4 w-4 text-rose-700 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> <span class="hidden md:block">Keluar...</span>`;
    
    setTimeout(() => {
        document.getElementById('form-logout').submit();
    }, 600);
  }

  // Trigger Modal Error & Success dari Controller
  document.addEventListener("DOMContentLoaded", function() {
    @if(session('success_pinjam'))
        openModal('modal-sukses');
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memproses',
            html: '{!! implode("<br>", $errors->all()) !!}',
            confirmButtonColor: '#4f46e5',
            customClass: { popup: 'rounded-3xl border-2 border-slate-300', confirmButton: 'rounded-xl font-bold px-6 py-2.5' }
        });
    @endif
  });
</script>
</body>
</html>
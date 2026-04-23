<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Siswa — PustakaDigital</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body { font-family: 'Plus Jakarta Sans', sans-serif; }
  ::-webkit-scrollbar { width: 5px; }
  ::-webkit-scrollbar-track { background: #f8fafc; }
  ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

  @keyframes fadeInUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:none; } }
  .fade-in { animation: fadeInUp 0.5s cubic-bezier(0.16,1,0.3,1) both; }
  .delay-1 { animation-delay: 80ms; }
  .delay-2 { animation-delay: 160ms; }
  .delay-3 { animation-delay: 240ms; }
  .delay-4 { animation-delay: 320ms; }

  @keyframes float { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-8px); } }
  .float { animation: float 5s ease-in-out infinite; }

  /* blob */
  .blob { position:fixed; filter:blur(80px); opacity:0.35; z-index:0; pointer-events:none; border-radius:50%; }

  /* Book card */
  .book-card { transition: all 0.3s cubic-bezier(0.16,1,0.3,1); }
  .book-card:hover { transform: translateY(-8px); box-shadow: 0 24px 50px -12px rgba(79,70,229,0.2); }
  .book-card:hover .book-cover { transform: scale(1.06); }
  .book-cover { transition: transform 0.5s ease; }

  /* Category filter pill */
  .cat-pill { transition: all 0.2s; cursor: pointer; }
  .cat-pill.active { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; box-shadow: 0 4px 15px rgba(79,70,229,0.3); }
  .cat-pill:not(.active):hover { background: #e0e7ff; color: #4f46e5; }

  /* Tab */
  .tab { cursor: pointer; transition: all 0.2s; }
  .tab.active { border-bottom: 2.5px solid #4f46e5; color: #4f46e5; font-weight: 700; }
  .tab:not(.active):hover { color: #4f46e5; }

  .tab-panel { display: none; }
  .tab-panel.active { display: block; }

  /* Status badge */
  .badge-dipinjam { background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; }
  .badge-terlambat { background:#fff1f2; color:#e11d48; border:1px solid #fecdd3; }
  .badge-kembali { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }

  /* Stok badge */
  .stok-ada { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }
  .stok-habis { background:#fff1f2; color:#e11d48; border:1px solid #fecdd3; }

  /* Glass */
  .glass { background: rgba(255,255,255,0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.6); }

  /* Alert card */
  @keyframes pulse-border { 0%,100%{border-color:rgba(239,68,68,0.4);} 50%{border-color:rgba(239,68,68,0.9);} }
  .alert-pulse { animation: pulse-border 2s ease-in-out infinite; }

  /* Search input */
  input:focus { outline: none; }
</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

  <!-- Background Blobs (sama persis dengan welcome) -->
  <div class="blob bg-indigo-300 w-96 h-96" style="top:-10%;left:-8%"></div>
  <div class="blob bg-purple-300 w-[500px] h-[500px]" style="top:30%;right:-10%"></div>
  <div class="blob bg-emerald-200 w-72 h-72" style="bottom:10%;left:-5%"></div>

  <!-- ══════════ NAVBAR ══════════ -->
  <header class="sticky top-0 z-50 glass border-b border-white/50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <!-- Logo -->
      <div class="flex items-center gap-3">
        <div class="bg-gradient-to-tr from-indigo-600 to-purple-600 text-white p-2 rounded-xl shadow-lg shadow-indigo-200">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
        </div>
        <span class="font-bold text-xl tracking-tight text-slate-900">Pustaka<span class="text-indigo-600">Digital</span></span>
      </div>

      <!-- Nav links -->
      <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
        <button onclick="setTab('katalog')" class="hover:text-indigo-600 transition-colors">Katalog</button>
        <button onclick="setTab('pinjam')" class="hover:text-indigo-600 transition-colors">Pinjaman Saya</button>
        <button onclick="setTab('riwayat')" class="hover:text-indigo-600 transition-colors">Riwayat</button>
      </nav>

      <!-- User -->
      <div class="flex items-center gap-3">
        <!-- Notif jatuh tempo -->
        <button class="relative p-2.5 rounded-xl hover:bg-white/60 text-slate-500 transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
          <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full border-2 border-white"></span>
        </button>
        <div class="flex items-center gap-2.5 bg-white/70 border border-white/60 rounded-xl px-3 py-2 shadow-sm cursor-pointer hover:bg-white/90 transition-colors">
          <div class="w-7 h-7 rounded-lg bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold">BS</div>
          <div class="hidden sm:block">
            <p class="text-xs font-bold text-slate-900 leading-none">Budi Santoso</p>
            <p class="text-[10px] text-slate-400">XII-A · 2024001</p>
          </div>
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><path d="m6 9 6 6 6-6"/></svg>
        </div>
      </div>
    </div>
  </header>

  <!-- ══════════ MAIN ══════════ -->
  <main class="relative z-10 max-w-7xl mx-auto px-6 py-8">

    <!-- ── ALERT: Jatuh Tempo ── -->
    <div class="alert-pulse bg-rose-50 border-2 rounded-2xl p-4 mb-6 flex items-start gap-3 fade-in">
      <div class="w-9 h-9 bg-rose-100 rounded-xl flex items-center justify-center text-rose-600 flex-shrink-0 float">⚠️</div>
      <div class="flex-1">
        <p class="font-bold text-rose-700 text-sm">Perhatian! Buku hampir jatuh tempo</p>
        <p class="text-rose-500 text-xs mt-0.5">"Mengenal Alam Semesta" harus dikembalikan dalam <span class="font-bold">2 hari</span> (27 Apr 2025). Segera kembalikan untuk menghindari denda.</p>
      </div>
      <button class="text-rose-300 hover:text-rose-500 transition-colors flex-shrink-0">✕</button>
    </div>

    <!-- ── TABS ── -->
    <div class="flex gap-6 border-b border-slate-200 mb-6 fade-in delay-1">
      <button id="tab-katalog" class="tab active pb-3 text-sm" onclick="setTab('katalog')">
        📚 Katalog Buku
      </button>
      <button id="tab-pinjam" class="tab pb-3 text-sm text-slate-500" onclick="setTab('pinjam')">
        🔄 Pinjaman Saya <span class="ml-1.5 text-[10px] bg-blue-100 text-blue-600 font-bold px-2 py-0.5 rounded-full">2</span>
      </button>
      <button id="tab-riwayat" class="tab pb-3 text-sm text-slate-500" onclick="setTab('riwayat')">
        📋 Riwayat
      </button>
    </div>

    <!-- ════════ TAB: KATALOG ════════ -->
    <div id="panel-katalog" class="tab-panel active">

      <!-- Hero greeting + search -->
      <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-[2rem] p-8 mb-6 relative overflow-hidden fade-in delay-1">
        <div class="absolute -top-16 -right-16 w-48 h-48 bg-white/10 rounded-full blur-2xl"></div>
        <div class="absolute -bottom-12 -left-12 w-36 h-36 bg-black/10 rounded-full blur-2xl"></div>
        <div class="relative z-10">
          <p class="text-indigo-200 text-sm font-medium mb-1">Halo, Budi 👋</p>
          <h2 class="text-2xl md:text-3xl font-extrabold text-white mb-4 tracking-tight">Mau baca buku apa hari ini?</h2>
          <!-- Search bar -->
          <div class="flex gap-3 max-w-xl">
            <div class="flex-1 flex items-center gap-3 bg-white/20 backdrop-blur border border-white/30 rounded-xl px-4 py-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white/70"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" placeholder="Cari judul, pengarang, ISBN..." class="bg-transparent text-white placeholder-white/60 text-sm outline-none w-full font-medium">
            </div>
            <button class="px-5 py-3 bg-white text-indigo-600 font-bold text-sm rounded-xl hover:bg-indigo-50 transition-colors shadow-lg">Cari</button>
          </div>
        </div>
      </div>

      <!-- Category Filter Pills -->
      <div class="flex items-center gap-2 flex-wrap mb-6 fade-in delay-2">
        <span class="text-xs font-semibold text-slate-500 mr-1">Filter:</span>
        <button class="cat-pill active text-xs font-semibold px-4 py-2 rounded-full bg-slate-200 text-slate-700">Semua</button>
        <button class="cat-pill text-xs font-semibold px-4 py-2 rounded-full bg-slate-100 text-slate-600">📖 Fiksi</button>
        <button class="cat-pill text-xs font-semibold px-4 py-2 rounded-full bg-slate-100 text-slate-600">🔬 Sains & Tech</button>
        <button class="cat-pill text-xs font-semibold px-4 py-2 rounded-full bg-slate-100 text-slate-600">🧠 Self Improve</button>
        <button class="cat-pill text-xs font-semibold px-4 py-2 rounded-full bg-slate-100 text-slate-600">🏛️ Sejarah</button>
        <button class="cat-pill text-xs font-semibold px-4 py-2 rounded-full bg-slate-100 text-slate-600">🎓 Pendidikan</button>
        <div class="flex items-center gap-2 ml-auto">
          <select class="text-xs border border-slate-200 rounded-xl px-3 py-2 text-slate-600 bg-white outline-none shadow-sm">
            <option>Terbaru</option>
            <option>A–Z</option>
            <option>Stok Terbanyak</option>
          </select>
          <button class="p-2 rounded-xl border border-slate-200 bg-white text-slate-500 hover:text-indigo-600 hover:border-indigo-200 transition-colors shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
          </button>
        </div>
      </div>

      <!-- Book Grid — 4 cols, desain konsisten dengan welcome page -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 fade-in delay-3">

        <!-- Card 1 -->
        <div class="book-card bg-white rounded-3xl border border-slate-100 overflow-hidden flex flex-col shadow-sm">
          <div class="relative h-[280px] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=600&auto=format&fit=crop" alt="" class="book-cover w-full h-full object-cover">
            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-full text-[10px] font-bold text-indigo-600 uppercase tracking-wider">Fiksi</div>
            <div class="absolute top-4 right-4 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-slate-400 hover:text-rose-500 transition-colors cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            </div>
          </div>
          <div class="p-5 flex flex-col flex-grow">
            <h3 class="font-bold text-slate-900 text-base mb-0.5 line-clamp-1">Kisah Hujan di Bulan Juni</h3>
            <p class="text-xs text-slate-400 mb-3 font-medium">Sapardi Djoko Damono</p>
            <div class="mt-auto">
              <div class="flex items-center justify-between mb-3">
                <span class="stok-ada text-[11px] font-bold px-2.5 py-1 rounded-lg">Stok: 5</span>
                <span class="text-[10px] text-slate-400">7 hari max</span>
              </div>
              <button class="w-full py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-indigo-600 hover:shadow-lg hover:shadow-indigo-200 transition-all">
                Pinjam Buku Ini →
              </button>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="book-card bg-white rounded-3xl border border-slate-100 overflow-hidden flex flex-col shadow-sm">
          <div class="relative h-[280px] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?q=80&w=600&auto=format&fit=crop" alt="" class="book-cover w-full h-full object-cover">
            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-full text-[10px] font-bold text-purple-600 uppercase tracking-wider">Sains & Tech</div>
            <div class="absolute top-4 right-4 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-rose-500 cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            </div>
            <!-- Currently borrowed tag -->
            <div class="absolute bottom-3 left-3 bg-blue-600/90 backdrop-blur text-white text-[10px] font-bold px-2.5 py-1 rounded-full">Sedang Kamu Pinjam</div>
          </div>
          <div class="p-5 flex flex-col flex-grow">
            <h3 class="font-bold text-slate-900 text-base mb-0.5 line-clamp-1">Mengenal Alam Semesta</h3>
            <p class="text-xs text-slate-400 mb-3 font-medium">Carl Sagan</p>
            <div class="mt-auto">
              <div class="flex items-center justify-between mb-3">
                <span class="bg-blue-50 text-blue-600 border border-blue-100 text-[11px] font-bold px-2.5 py-1 rounded-lg">Sedang dipinjam</span>
                <span class="text-[10px] text-rose-500 font-semibold">2 hari lagi ⚠</span>
              </div>
              <button disabled class="w-full py-2.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold cursor-not-allowed">
                Sedang Dipinjam
              </button>
            </div>
          </div>
        </div>

        <!-- Card 3 - Stok Habis -->
        <div class="book-card bg-white rounded-3xl border border-slate-100 overflow-hidden flex flex-col shadow-sm opacity-80">
          <div class="relative h-[280px] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1592496431122-2349e0fbc666?q=80&w=600&auto=format&fit=crop" alt="" class="book-cover w-full h-full object-cover grayscale-[30%]">
            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-full text-[10px] font-bold text-rose-600 uppercase tracking-wider">Self Improve</div>
            <!-- Stok habis overlay -->
            <div class="absolute inset-0 bg-slate-900/30 flex items-center justify-center">
              <div class="bg-white/95 backdrop-blur px-4 py-2 rounded-full text-xs font-bold text-slate-700">📦 Stok Habis</div>
            </div>
          </div>
          <div class="p-5 flex flex-col flex-grow">
            <h3 class="font-bold text-slate-900 text-base mb-0.5 line-clamp-1">Seni Berpikir Positif</h3>
            <p class="text-xs text-slate-400 mb-3 font-medium">Dr. Norman Vincent</p>
            <div class="mt-auto">
              <div class="flex items-center justify-between mb-3">
                <span class="stok-habis text-[11px] font-bold px-2.5 py-1 rounded-lg">Stok: 0</span>
                <span class="text-[10px] text-slate-400">–</span>
              </div>
              <button disabled class="w-full py-2.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold cursor-not-allowed">
                Stok Habis
              </button>
            </div>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="book-card bg-white rounded-3xl border border-slate-100 overflow-hidden flex flex-col shadow-sm">
          <div class="relative h-[280px] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1629196914275-c081e7d23d86?q=80&w=600&auto=format&fit=crop" alt="" class="book-cover w-full h-full object-cover">
            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-full text-[10px] font-bold text-sky-600 uppercase tracking-wider">Sejarah</div>
            <div class="absolute top-4 right-4 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-slate-400 hover:text-rose-500 transition-colors cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            </div>
          </div>
          <div class="p-5 flex flex-col flex-grow">
            <h3 class="font-bold text-slate-900 text-base mb-0.5 line-clamp-1">Nusantara Kala Itu</h3>
            <p class="text-xs text-slate-400 mb-3 font-medium">Pramoedya A. Toer</p>
            <div class="mt-auto">
              <div class="flex items-center justify-between mb-3">
                <span class="stok-ada text-[11px] font-bold px-2.5 py-1 rounded-lg">Stok: 12</span>
                <span class="text-[10px] text-slate-400">7 hari max</span>
              </div>
              <button class="w-full py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-indigo-600 hover:shadow-lg hover:shadow-indigo-200 transition-all">
                Pinjam Buku Ini →
              </button>
            </div>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="book-card bg-white rounded-3xl border border-slate-100 overflow-hidden flex flex-col shadow-sm">
          <div class="relative h-[280px] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d?q=80&w=600&auto=format&fit=crop" alt="" class="book-cover w-full h-full object-cover">
            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-full text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Pendidikan</div>
            <div class="absolute top-4 right-4 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-slate-400 hover:text-rose-500 transition-colors cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            </div>
          </div>
          <div class="p-5 flex flex-col flex-grow">
            <h3 class="font-bold text-slate-900 text-base mb-0.5 line-clamp-1">Matematika Asyik untuk Semua</h3>
            <p class="text-xs text-slate-400 mb-3 font-medium">Prof. Yohanes Surya</p>
            <div class="mt-auto">
              <div class="flex items-center justify-between mb-3">
                <span class="stok-ada text-[11px] font-bold px-2.5 py-1 rounded-lg">Stok: 7</span>
                <span class="text-[10px] text-slate-400">7 hari max</span>
              </div>
              <button class="w-full py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-indigo-600 hover:shadow-lg hover:shadow-indigo-200 transition-all">
                Pinjam Buku Ini →
              </button>
            </div>
          </div>
        </div>

        <!-- Card 6 -->
        <div class="book-card bg-white rounded-3xl border border-slate-100 overflow-hidden flex flex-col shadow-sm">
          <div class="relative h-[280px] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1532012197267-da84d127e765?q=80&w=600&auto=format&fit=crop" alt="" class="book-cover w-full h-full object-cover">
            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-full text-[10px] font-bold text-amber-600 uppercase tracking-wider">Fiksi</div>
            <div class="absolute top-4 right-4 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-slate-400 hover:text-rose-500 transition-colors cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            </div>
          </div>
          <div class="p-5 flex flex-col flex-grow">
            <h3 class="font-bold text-slate-900 text-base mb-0.5 line-clamp-1">Bumi Manusia</h3>
            <p class="text-xs text-slate-400 mb-3 font-medium">Pramoedya A. Toer</p>
            <div class="mt-auto">
              <div class="flex items-center justify-between mb-3">
                <span class="stok-ada text-[11px] font-bold px-2.5 py-1 rounded-lg">Stok: 3</span>
                <span class="text-[10px] text-slate-400">7 hari max</span>
              </div>
              <button class="w-full py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-indigo-600 hover:shadow-lg hover:shadow-indigo-200 transition-all">
                Pinjam Buku Ini →
              </button>
            </div>
          </div>
        </div>

        <!-- Card 7 -->
        <div class="book-card bg-white rounded-3xl border border-slate-100 overflow-hidden flex flex-col shadow-sm">
          <div class="relative h-[280px] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=600&auto=format&fit=crop" alt="" class="book-cover w-full h-full object-cover">
            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-full text-[10px] font-bold text-violet-600 uppercase tracking-wider">Self Improve</div>
            <div class="absolute top-4 right-4 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-slate-400 hover:text-rose-500 transition-colors cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            </div>
          </div>
          <div class="p-5 flex flex-col flex-grow">
            <h3 class="font-bold text-slate-900 text-base mb-0.5 line-clamp-1">Atomic Habits</h3>
            <p class="text-xs text-slate-400 mb-3 font-medium">James Clear</p>
            <div class="mt-auto">
              <div class="flex items-center justify-between mb-3">
                <span class="stok-ada text-[11px] font-bold px-2.5 py-1 rounded-lg">Stok: 4</span>
                <span class="text-[10px] text-slate-400">7 hari max</span>
              </div>
              <button class="w-full py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-indigo-600 hover:shadow-lg hover:shadow-indigo-200 transition-all">
                Pinjam Buku Ini →
              </button>
            </div>
          </div>
        </div>

        <!-- Card 8 -->
        <div class="book-card bg-white rounded-3xl border border-slate-100 overflow-hidden flex flex-col shadow-sm">
          <div class="relative h-[280px] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=600&auto=format&fit=crop" alt="" class="book-cover w-full h-full object-cover">
            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1.5 rounded-full text-[10px] font-bold text-cyan-600 uppercase tracking-wider">Sains</div>
            <div class="absolute top-4 right-4 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-slate-400 hover:text-rose-500 transition-colors cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            </div>
          </div>
          <div class="p-5 flex flex-col flex-grow">
            <h3 class="font-bold text-slate-900 text-base mb-0.5 line-clamp-1">A Brief History of Time</h3>
            <p class="text-xs text-slate-400 mb-3 font-medium">Stephen Hawking</p>
            <div class="mt-auto">
              <div class="flex items-center justify-between mb-3">
                <span class="stok-ada text-[11px] font-bold px-2.5 py-1 rounded-lg">Stok: 2</span>
                <span class="text-[10px] text-slate-400">7 hari max</span>
              </div>
              <button class="w-full py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-indigo-600 hover:shadow-lg hover:shadow-indigo-200 transition-all">
                Pinjam Buku Ini →
              </button>
            </div>
          </div>
        </div>

      </div>

      <!-- Load more -->
      <div class="text-center mt-10 fade-in delay-4">
        <button class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full border-2 border-slate-200 font-semibold text-slate-700 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50 transition-all text-sm">
          Muat Lebih Banyak Buku
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
        </button>
      </div>
    </div>

    <!-- ════════ TAB: PINJAMAN SAYA ════════ -->
    <div id="panel-pinjam" class="tab-panel">
      <div class="grid md:grid-cols-2 gap-4 fade-in">

        <!-- Pinjaman aktif card 1 -->
        <div class="bg-white rounded-2xl border-2 border-blue-100 p-5 flex gap-4">
          <div class="w-20 h-24 rounded-xl overflow-hidden flex-shrink-0 bg-slate-100">
            <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?q=80&w=200&auto=format&fit=crop" alt="" class="w-full h-full object-cover">
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-2 mb-2">
              <h4 class="font-bold text-slate-900 text-sm line-clamp-2">Mengenal Alam Semesta</h4>
              <span class="badge-terlambat text-[10px] font-bold px-2 py-1 rounded-lg flex-shrink-0">⚠ Hampir Telat</span>
            </div>
            <p class="text-xs text-slate-400 mb-3">Carl Sagan</p>
            <div class="space-y-1.5 text-xs">
              <div class="flex justify-between"><span class="text-slate-500">Dipinjam</span><span class="font-medium text-slate-700">20 Apr 2025</span></div>
              <div class="flex justify-between"><span class="text-slate-500">Kembali</span><span class="font-bold text-rose-600">27 Apr 2025 (2 hari lagi)</span></div>
            </div>
            <div class="mt-3 h-1.5 bg-slate-100 rounded-full overflow-hidden">
              <div class="h-full bg-gradient-to-r from-rose-400 to-rose-600 rounded-full" style="width:85%"></div>
            </div>
          </div>
        </div>

        <!-- Pinjaman aktif card 2 -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 flex gap-4">
          <div class="w-20 h-24 rounded-xl overflow-hidden flex-shrink-0 bg-slate-100">
            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=200&auto=format&fit=crop" alt="" class="w-full h-full object-cover">
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-2 mb-2">
              <h4 class="font-bold text-slate-900 text-sm line-clamp-2">Kisah Hujan di Bulan Juni</h4>
              <span class="badge-dipinjam text-[10px] font-bold px-2 py-1 rounded-lg flex-shrink-0">Dipinjam</span>
            </div>
            <p class="text-xs text-slate-400 mb-3">Sapardi Djoko Damono</p>
            <div class="space-y-1.5 text-xs">
              <div class="flex justify-between"><span class="text-slate-500">Dipinjam</span><span class="font-medium text-slate-700">18 Apr 2025</span></div>
              <div class="flex justify-between"><span class="text-slate-500">Kembali</span><span class="font-medium text-slate-700">25 Apr 2025 (5 hari lagi)</span></div>
            </div>
            <div class="mt-3 h-1.5 bg-slate-100 rounded-full overflow-hidden">
              <div class="h-full bg-gradient-to-r from-indigo-400 to-indigo-600 rounded-full" style="width:55%"></div>
            </div>
          </div>
        </div>

      </div>
      <div class="mt-4 bg-blue-50 border border-blue-100 rounded-2xl p-4 text-sm text-blue-700 fade-in">
        <p class="font-semibold mb-1">📋 Halaman "Pinjaman Saya" berisi:</p>
        <p class="text-blue-600 text-xs leading-relaxed">Daftar buku yang sedang aktif dipinjam oleh siswa. Tiap card menampilkan: cover buku, judul, pengarang, tanggal pinjam & kembali, progress bar sisa waktu, badge status (aman / hampir telat). Siswa bisa lihat ID Peminjaman untuk ditunjukkan ke admin saat ambil buku.</p>
      </div>
    </div>

    <!-- ════════ TAB: RIWAYAT ════════ -->
    <div id="panel-riwayat" class="tab-panel">
      <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden fade-in">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
          <h3 class="font-bold text-slate-900">Riwayat Peminjaman</h3>
          <span class="text-xs text-slate-400">12 total transaksi</span>
        </div>
        <table class="w-full text-sm">
          <thead><tr class="text-left text-[11px] text-slate-400 uppercase tracking-wider border-b border-slate-100 bg-slate-50/50">
            <th class="px-6 py-3 font-semibold">Buku</th>
            <th class="px-6 py-3 font-semibold">Tgl Pinjam</th>
            <th class="px-6 py-3 font-semibold">Tgl Kembali</th>
            <th class="px-6 py-3 font-semibold">Status</th>
            <th class="px-6 py-3 font-semibold">Denda</th>
          </tr></thead>
          <tbody class="divide-y divide-slate-50">
            <tr class="hover:bg-slate-50/60 transition-colors">
              <td class="px-6 py-4">
                <p class="font-semibold text-slate-900 text-sm">Nusantara Kala Itu</p>
                <p class="text-xs text-slate-400">Pramoedya A. Toer</p>
              </td>
              <td class="px-6 py-4 text-slate-500 text-sm">05 Apr 2025</td>
              <td class="px-6 py-4 text-slate-500 text-sm">12 Apr 2025</td>
              <td class="px-6 py-4"><span class="badge-kembali text-[11px] font-semibold px-2.5 py-1 rounded-lg">Dikembalikan</span></td>
              <td class="px-6 py-4 text-slate-400 text-sm">–</td>
            </tr>
            <tr class="hover:bg-slate-50/60 transition-colors">
              <td class="px-6 py-4">
                <p class="font-semibold text-slate-900 text-sm">Seni Berpikir Positif</p>
                <p class="text-xs text-slate-400">Dr. Norman Vincent</p>
              </td>
              <td class="px-6 py-4 text-slate-500 text-sm">20 Mar 2025</td>
              <td class="px-6 py-4 text-rose-500 text-sm font-medium">30 Mar 2025</td>
              <td class="px-6 py-4"><span class="badge-kembali text-[11px] font-semibold px-2.5 py-1 rounded-lg">Dikembalikan</span></td>
              <td class="px-6 py-4 text-rose-600 font-bold text-sm">Rp 15.000 ✓</td>
            </tr>
            <tr class="hover:bg-slate-50/60 transition-colors">
              <td class="px-6 py-4">
                <p class="font-semibold text-slate-900 text-sm">Atomic Habits</p>
                <p class="text-xs text-slate-400">James Clear</p>
              </td>
              <td class="px-6 py-4 text-slate-500 text-sm">01 Mar 2025</td>
              <td class="px-6 py-4 text-slate-500 text-sm">08 Mar 2025</td>
              <td class="px-6 py-4"><span class="badge-kembali text-[11px] font-semibold px-2.5 py-1 rounded-lg">Dikembalikan</span></td>
              <td class="px-6 py-4 text-slate-400 text-sm">–</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="mt-4 bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm text-slate-700 fade-in">
        <p class="font-semibold mb-1">📋 Halaman "Riwayat" berisi:</p>
        <p class="text-slate-500 text-xs leading-relaxed">Semua riwayat peminjaman siswa: buku, tanggal pinjam & kembali aktual, status akhir, dan denda yang pernah dikenakan (jika ada). Siswa bisa melihat track record peminjaman mereka secara lengkap.</p>
      </div>
    </div>

  </main>

<script>
  function setTab(name) {
    ['katalog','pinjam','riwayat'].forEach(t => {
      document.getElementById('tab-' + t).classList.remove('active');
      document.getElementById('panel-' + t).classList.remove('active');
    });
    document.getElementById('tab-' + name).classList.add('active');
    document.getElementById('panel-' + name).classList.add('active');
  }

  // Category filter pills
  document.querySelectorAll('.cat-pill').forEach(pill => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
    });
  });
</script>
</body>
</html>
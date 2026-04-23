<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PustakaDigital — Ekosistem Literasi Modern</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,800;1,900&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,700;1,9..144,800;1,9..144,900&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        :root {
            --indigo: #4F46E5;
            --purple: #7C3AED;
            --ink: #0A0F1E;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: #0a0f1e;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #c7d2fe; border-radius: 10px; }

        /* ── NOISE TEXTURE overlay ── */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0;
            pointer-events: none;
            opacity: 0.025;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
            background-size: 180px;
        }

        /* ── MESH BG ── */
        .bg-mesh {
            background-color: #f8fafc;
            background-image:
                radial-gradient(ellipse 80% 60% at 10% -10%, rgba(79,70,229,0.12) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 90% 10%, rgba(124,58,237,0.10) 0%, transparent 55%),
                radial-gradient(ellipse 50% 40% at 80% 90%, rgba(16,185,129,0.07) 0%, transparent 50%),
                radial-gradient(ellipse 40% 30% at 5% 90%, rgba(244,63,94,0.06) 0%, transparent 50%);
        }

        /* ── GLASS ── */
        .glass {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border: 1px solid rgba(255,255,255,0.5);
        }
        .glass-dark {
            background: rgba(10,15,30,0.75);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border: 1px solid rgba(255,255,255,0.08);
        }

        /* ── FRAUNCES (display font) ── */
        .font-display { font-family: 'Fraunces', serif; }

        /* ── PROGRESS BAR ── */
        #progress-bar {
            position: fixed; top: 0; left: 0; height: 2.5px;
            background: linear-gradient(90deg, #4F46E5, #7C3AED, #06b6d4);
            z-index: 999; transition: width 0.15s linear;
            box-shadow: 0 0 12px rgba(79,70,229,0.6);
        }

        /* ── NAV ── */
        #main-nav { transition: all 0.4s cubic-bezier(0.4,0,0.2,1); }
        #main-nav.scrolled {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(79,70,229,0.1);
            box-shadow: 0 4px 30px rgba(0,0,0,0.06);
        }

        /* ── REVEAL ANIMATIONS ── */
        .reveal-up {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s cubic-bezier(0.16,1,0.3,1), transform 0.8s cubic-bezier(0.16,1,0.3,1);
        }
        .reveal-up.visible { opacity: 1; transform: translateY(0); }

        .reveal-left {
            opacity: 0; transform: translateX(-40px);
            transition: opacity 0.9s cubic-bezier(0.16,1,0.3,1), transform 0.9s cubic-bezier(0.16,1,0.3,1);
        }
        .reveal-left.visible { opacity: 1; transform: translateX(0); }

        .reveal-scale {
            opacity: 0; transform: scale(0.92);
            transition: opacity 0.8s cubic-bezier(0.16,1,0.3,1), transform 0.8s cubic-bezier(0.16,1,0.3,1);
        }
        .reveal-scale.visible { opacity: 1; transform: scale(1); }

        .delay-100 { transition-delay: 100ms; }
        .delay-200 { transition-delay: 200ms; }
        .delay-300 { transition-delay: 300ms; }
        .delay-400 { transition-delay: 400ms; }
        .delay-500 { transition-delay: 500ms; }

        /* ── FLOATING CARDS ── */
        @keyframes float-a {
            0%,100% { transform: translateY(0px) rotate(-1deg); }
            50% { transform: translateY(-14px) rotate(1deg); }
        }
        @keyframes float-b {
            0%,100% { transform: translateY(0px) rotate(2deg); }
            50% { transform: translateY(-10px) rotate(-1deg); }
        }
        .float-a { animation: float-a 6s ease-in-out infinite; }
        .float-b { animation: float-b 8s ease-in-out infinite; }

        /* ── HERO GLOW ORBS ── */
        @keyframes orb-spin {
            0% { transform: rotate(0deg) translateX(160px) rotate(0deg); }
            100% { transform: rotate(360deg) translateX(160px) rotate(-360deg); }
        }
        .orb { position: absolute; border-radius: 50%; filter: blur(60px); pointer-events: none; }

        /* ── MARQUEE (book ticker) ── */
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .marquee-track { display: flex; width: max-content; animation: marquee 28s linear infinite; }
        .marquee-track:hover { animation-play-state: paused; }

        /* ── COUNTER ── */
        @keyframes countUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .count-anim { animation: countUp 0.7s cubic-bezier(0.16,1,0.3,1) both; }

        /* ── BOOK CARD ── */
        .book-card { transition: transform 0.45s cubic-bezier(0.16,1,0.3,1), box-shadow 0.45s; }
        .book-card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 40px 80px -20px rgba(79,70,229,0.22); }
        .book-card:hover .book-img { transform: scale(1.08); }
        .book-img { transition: transform 0.6s cubic-bezier(0.16,1,0.3,1); }
        .book-card:hover .book-cta { opacity: 1; transform: translateY(0); }
        .book-cta { opacity: 0; transform: translateY(12px); transition: all 0.35s cubic-bezier(0.16,1,0.3,1); }

        /* ── BENTO CARD ── */
        .bento-card { transition: transform 0.35s cubic-bezier(0.16,1,0.3,1), box-shadow 0.35s; }
        .bento-card:hover { transform: translateY(-4px); box-shadow: 0 24px 60px -10px rgba(0,0,0,0.12); }

        /* ── FILTER PILL ── */
        .filter-pill { transition: all 0.25s; }
        .filter-pill.active { background: #0a0f1e; color: #fff; box-shadow: 0 4px 20px rgba(10,15,30,0.25); }
        .filter-pill:not(.active):hover { border-color: #4F46E5; color: #4F46E5; background: #eef2ff; }

        /* ── CTA GRADIENT BORDER ── */
        .gradient-border {
            background: linear-gradient(#fff,#fff) padding-box,
                        linear-gradient(135deg,#4F46E5,#7C3AED,#06b6d4) border-box;
            border: 2px solid transparent;
        }

        /* ── STEP CONNECTOR ── */
        .step-line { background: linear-gradient(to right, #4F46E5 0%, transparent 100%); }

        /* ── GLOW BTN ── */
        .btn-glow {
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
            box-shadow: 0 0 0 0 rgba(79,70,229,0.5);
            transition: box-shadow 0.4s, transform 0.2s;
        }
        .btn-glow:hover { box-shadow: 0 0 0 8px rgba(79,70,229,0); transform: translateY(-2px); }
        .btn-glow::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 60%);
            pointer-events: none;
        }

        /* ── SCROLL INDICATOR ── */
        @keyframes scroll-bounce {
            0%,100% { transform: translateX(-50%) translateY(0); opacity: 1; }
            50% { transform: translateX(-50%) translateY(8px); opacity: 0.4; }
        }
        .scroll-ind { animation: scroll-bounce 2s ease-in-out infinite; }

        /* ── STAR RATING ── */
        .stars::before {
            content: '★★★★★';
            background: linear-gradient(90deg, #fbbf24, #f59e0b);
            -webkit-background-clip: text; background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 2px;
        }

        /* ── TICKER BADGE ── */
        .ticker-item {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 8px 20px;
            background: white; border: 1px solid #e2e8f0;
            border-radius: 100px;
            font-size: 13px; font-weight: 700; color: #0a0f1e;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin: 0 8px;
        }

        /* ── NO SCROLLBAR ── */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ── FEATURE ICON HOVER ── */
        .feat-icon { transition: transform 0.4s cubic-bezier(0.34,1.56,0.64,1); }
        .bento-card:hover .feat-icon { transform: scale(1.15) rotate(-6deg); }
    </style>
</head>
<body class="bg-mesh antialiased">

<!-- ─── PROGRESS BAR ─── -->
<div id="progress-bar" style="width:0%"></div>

<!-- ══════════════════════════════════════
     NAVIGATION
══════════════════════════════════════ -->
<header id="main-nav" class="fixed top-0 w-full z-50 py-4">
    <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">

        <!-- Logo -->
        <a href="#" class="flex items-center gap-3 group">
            <div class="relative">
                <div class="absolute inset-0 bg-indigo-600 blur-lg opacity-40 group-hover:opacity-70 transition-opacity rounded-xl"></div>
                <div class="relative bg-gradient-to-br from-indigo-500 to-purple-600 text-white p-2.5 rounded-xl shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                </div>
            </div>
            <span class="font-black text-xl tracking-tight text-slate-900 font-display italic">Pustaka<span class="text-indigo-600">Digital</span></span>
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-1 text-sm font-semibold">
            <a href="#katalog" class="px-4 py-2 rounded-lg text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Katalog</a>
            <a href="#cara-pinjam" class="px-4 py-2 rounded-lg text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Prosedur</a>
            <a href="#fitur" class="px-4 py-2 rounded-lg text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Fitur</a>
        </nav>

        <!-- Auth -->
        <div class="flex items-center gap-3">
            @if (Route::has('login'))
                @auth
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                       class="btn-glow px-5 py-2.5 rounded-full text-white text-sm font-bold">
                        Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-indigo-600 font-bold text-sm px-3 transition-colors">Masuk</a>
                    <a href="{{ route('register') }}"
                       class="btn-glow hidden sm:block px-5 py-2.5 rounded-full text-white text-sm font-bold">
                        Bergabung Gratis
                    </a>
                @endauth
            @endif
        </div>
    </div>
</header>


<!-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ -->
<section class="relative min-h-screen flex items-center pt-24 pb-20 overflow-hidden">

    <!-- Ambient orbs -->
    <div class="orb w-[600px] h-[600px] bg-indigo-200/50 top-[-200px] left-[-200px]"></div>
    <div class="orb w-[500px] h-[500px] bg-purple-200/40 bottom-[-150px] right-[-150px]"></div>
    <div class="orb w-[300px] h-[300px] bg-cyan-200/30 top-[40%] left-[40%]"></div>

    <!-- Grid pattern overlay -->
    <div class="absolute inset-0 z-0 pointer-events-none"
         style="background-image: linear-gradient(rgba(79,70,229,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(79,70,229,0.04) 1px, transparent 1px); background-size: 64px 64px;">
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 w-full grid lg:grid-cols-2 gap-20 items-center">

        <!-- LEFT: Text -->
        <div>
            <!-- Pill badge -->
            <div class="reveal-up visible inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white border border-indigo-100 shadow-sm shadow-indigo-100 text-indigo-700 font-bold text-[11px] uppercase tracking-widest mb-8">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                Perpustakaan Generasi Baru · Versi 2.0
            </div>

            <!-- Heading -->
            <h1 class="reveal-up delay-100 font-display italic font-black text-[clamp(3rem,6.5vw,5.5rem)] text-slate-900 leading-[0.92] tracking-tight mb-8">
                Temukan<br>
                <span class="relative inline-block">
                    <span class="relative z-10 text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-500">Inspirasi</span>
                    <svg class="absolute -bottom-2 left-0 w-full" height="10" viewBox="0 0 300 10" fill="none" preserveAspectRatio="none">
                        <path d="M2 8 C 80 2, 220 2, 298 8" stroke="url(#ul-grad)" stroke-width="3" stroke-linecap="round"/>
                        <defs><linearGradient id="ul-grad" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="#4F46E5"/><stop offset="100%" stop-color="#7C3AED"/></linearGradient></defs>
                    </svg>
                </span><br>
                Di Setiap Halaman.
            </h1>

            <!-- Subtext -->
            <p class="reveal-up delay-200 text-lg text-slate-500 font-medium leading-relaxed max-w-lg mb-10">
                Sistem peminjaman buku cerdas yang mempercepat akses literasi. Kelola koleksi, pantau denda, dan booking buku favorit dalam hitungan detik.
            </p>

            <!-- CTA Row -->
            <div class="reveal-up delay-300 flex flex-col sm:flex-row gap-4 mb-14">
                <a href="#katalog"
                   class="btn-glow inline-flex items-center justify-center gap-3 px-8 py-4 rounded-2xl text-white font-bold text-base group">
                    Jelajahi Perpustakaan
                    <svg class="group-hover:translate-x-1.5 transition-transform" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                </a>
                <div class="gradient-border flex items-center gap-3 px-5 py-4 rounded-2xl bg-white min-w-[260px]">
                    <svg class="text-slate-400 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="Cari judul atau penulis…" class="bg-transparent border-none outline-none text-sm w-full font-medium text-slate-700 placeholder-slate-400">
                </div>
            </div>

            <!-- Social proof -->
            <div class="reveal-up delay-400 flex items-center gap-6 pt-8 border-t border-slate-200/70">
                <div class="flex -space-x-3">
                    <img class="w-10 h-10 rounded-full border-2 border-white shadow-sm" src="https://ui-avatars.com/api/?name=Budi+S&background=6366f1&color=fff&bold=true" alt="">
                    <img class="w-10 h-10 rounded-full border-2 border-white shadow-sm" src="https://ui-avatars.com/api/?name=Siti+R&background=8b5cf6&color=fff&bold=true" alt="">
                    <img class="w-10 h-10 rounded-full border-2 border-white shadow-sm" src="https://ui-avatars.com/api/?name=Andi+P&background=06b6d4&color=fff&bold=true" alt="">
                    <div class="w-10 h-10 rounded-full border-2 border-white bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center text-[10px] font-black shadow-sm">+1K</div>
                </div>
                <div>
                    <div class="stars text-sm mb-0.5"></div>
                    <p class="text-sm text-slate-500 font-medium">Dipercaya <span class="font-black text-slate-900">1.247</span> pembaca aktif</p>
                </div>
            </div>
        </div>

        <!-- RIGHT: Visual -->
        <div class="reveal-scale delay-200 relative hidden lg:flex justify-center items-center">

            <!-- Main image frame -->
            <div class="relative w-[420px] h-[500px]">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-[3rem] opacity-10 blur-3xl scale-110"></div>
                <div class="relative w-full h-full rounded-[3rem] overflow-hidden border-[6px] border-white shadow-[0_60px_120px_-20px_rgba(79,70,229,0.3)]">
                    <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=1470&auto=format&fit=crop"
                         class="w-full h-full object-cover"
                         alt="Library">
                    <div class="absolute inset-0 bg-gradient-to-t from-indigo-900/60 via-transparent to-transparent"></div>
                    <!-- Bottom text inside image -->
                    <div class="absolute bottom-6 left-6 right-6">
                        <p class="text-white/60 text-xs font-bold uppercase tracking-widest mb-1">Perpustakaan Sekolah</p>
                        <p class="text-white font-black text-xl leading-tight">Ribuan Judul Tersedia,<br>Satu Klik untuk Meminjam.</p>
                    </div>
                </div>
            </div>

            <!-- Floating Card: Stok -->
            <div class="float-a absolute -top-6 -right-12 glass p-5 rounded-2xl shadow-xl max-w-[200px]">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                    </div>
                    <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Koleksi Aktif</p>
                <p class="text-2xl font-black text-slate-900">5,204</p>
                <p class="text-[10px] text-emerald-600 font-bold mt-1">▲ 12 buku baru minggu ini</p>
            </div>

            <!-- Floating Card: Status -->
            <div class="float-b absolute -bottom-4 -left-12 glass-dark p-5 rounded-2xl shadow-2xl text-white">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Live Status</p>
                </div>
                <p class="text-sm font-black">Peminjaman Diproses ✓</p>
                <p class="text-[10px] text-slate-400 mt-1.5 font-mono">#PSTK-992011 · Budi S.</p>
                <div class="mt-3 h-1 bg-slate-700 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-indigo-500 to-emerald-400 rounded-full" style="width:70%"></div>
                </div>
            </div>

            <!-- Floating badge: rating -->
            <div class="float-a absolute top-1/2 -right-16 glass p-3 rounded-xl shadow-lg" style="animation-delay:2s">
                <div class="stars text-xs mb-1"></div>
                <p class="text-[10px] font-black text-slate-700">4.9/5 · 380 ulasan</p>
            </div>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="scroll-ind absolute bottom-8 left-1/2 text-slate-400">
        <div class="flex flex-col items-center gap-2">
            <p class="text-[10px] font-bold uppercase tracking-widest">Scroll</p>
            <div class="w-5 h-8 rounded-full border-2 border-slate-300 flex items-start justify-center p-1">
                <div class="w-1 h-2 bg-indigo-500 rounded-full" style="animation: scroll-bounce 2s infinite"></div>
            </div>
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     MARQUEE — Buku Populer Ticker
══════════════════════════════════════ -->
<div class="relative py-5 bg-white border-y border-slate-100 overflow-hidden z-10">
    <div class="marquee-track">
        <!-- set 1 -->
        <span class="ticker-item"><span class="text-indigo-500">📚</span> Hujan Bulan Juni · Sapardi</span>
        <span class="ticker-item"><span class="text-purple-500">🔬</span> Cosmos · Carl Sagan</span>
        <span class="ticker-item"><span class="text-emerald-500">🏛️</span> Bumi Manusia · Pramoedya</span>
        <span class="ticker-item"><span class="text-rose-500">🧠</span> Atomic Habits · James Clear</span>
        <span class="ticker-item"><span class="text-amber-500">⭐</span> Sejarah Tuhan · Karen Armstrong</span>
        <span class="ticker-item"><span class="text-cyan-500">🌍</span> Sapiens · Yuval Noah Harari</span>
        <span class="ticker-item"><span class="text-violet-500">✍️</span> Laskar Pelangi · Andrea Hirata</span>
        <span class="ticker-item"><span class="text-indigo-500">📖</span> The Alchemist · Paulo Coelho</span>
        <!-- set 2 (clone for seamless loop) -->
        <span class="ticker-item"><span class="text-indigo-500">📚</span> Hujan Bulan Juni · Sapardi</span>
        <span class="ticker-item"><span class="text-purple-500">🔬</span> Cosmos · Carl Sagan</span>
        <span class="ticker-item"><span class="text-emerald-500">🏛️</span> Bumi Manusia · Pramoedya</span>
        <span class="ticker-item"><span class="text-rose-500">🧠</span> Atomic Habits · James Clear</span>
        <span class="ticker-item"><span class="text-amber-500">⭐</span> Sejarah Tuhan · Karen Armstrong</span>
        <span class="ticker-item"><span class="text-cyan-500">🌍</span> Sapiens · Yuval Noah Harari</span>
        <span class="ticker-item"><span class="text-violet-500">✍️</span> Laskar Pelangi · Andrea Hirata</span>
        <span class="ticker-item"><span class="text-indigo-500">📖</span> The Alchemist · Paulo Coelho</span>
    </div>
</div>


<!-- ══════════════════════════════════════
     STATS BANNER
══════════════════════════════════════ -->
<div class="max-w-7xl mx-auto px-6 -mt-1 py-8">
    <div class="reveal-up bg-[var(--ink)] rounded-[2.5rem] overflow-hidden">
        <div class="grid grid-cols-2 md:grid-cols-4">
            <div class="stat-item text-center py-12 px-6 border-r border-white/5 group cursor-default">
                <p class="text-5xl md:text-6xl font-black text-white mb-2 font-display italic" data-target="5204">5,204</p>
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Judul Buku</p>
                <div class="w-8 h-0.5 bg-indigo-500 mx-auto mt-4 group-hover:w-16 transition-all duration-500"></div>
            </div>
            <div class="stat-item text-center py-12 px-6 md:border-r border-white/5 group cursor-default">
                <p class="text-5xl md:text-6xl font-black text-indigo-400 mb-2 font-display italic">100%</p>
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Digital Record</p>
                <div class="w-8 h-0.5 bg-indigo-500 mx-auto mt-4 group-hover:w-16 transition-all duration-500"></div>
            </div>
            <div class="stat-item text-center py-12 px-6 border-r border-white/5 border-t md:border-t-0 group cursor-default">
                <p class="text-5xl md:text-6xl font-black text-white mb-2 font-display italic">12</p>
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kategori</p>
                <div class="w-8 h-0.5 bg-indigo-500 mx-auto mt-4 group-hover:w-16 transition-all duration-500"></div>
            </div>
            <div class="stat-item text-center py-12 px-6 border-t md:border-t-0 group cursor-default">
                <p class="text-5xl md:text-6xl font-black text-emerald-400 mb-2 font-display italic">24h</p>
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Akses Booking</p>
                <div class="w-8 h-0.5 bg-emerald-500 mx-auto mt-4 group-hover:w-16 transition-all duration-500"></div>
            </div>
        </div>
    </div>
</div>


<!-- ══════════════════════════════════════
     KATALOG
══════════════════════════════════════ -->
<section id="katalog" class="py-32 px-6 max-w-7xl mx-auto">

    <!-- Section header -->
    <div class="reveal-up flex flex-col md:flex-row justify-between items-end gap-8 mb-14">
        <div>
            <p class="text-[11px] font-black text-indigo-600 uppercase tracking-widest mb-3">📚 Koleksi Terpilih</p>
            <h2 class="font-display italic font-black text-5xl md:text-6xl text-slate-900 tracking-tight leading-none mb-5">
                Terpopuler<br><span class="text-indigo-600">Pekan Ini.</span>
            </h2>
            <p class="text-slate-500 font-medium max-w-md leading-relaxed">Buku-buku yang paling banyak dicari rekan-rekanmu. Jangan sampai kehabisan stok!</p>
        </div>
        <a href="#" class="group flex items-center gap-2 px-6 py-3.5 rounded-2xl border-2 border-slate-200 font-bold text-slate-900 hover:border-indigo-500 hover:text-indigo-600 hover:bg-indigo-50 transition-all">
            Seluruh Koleksi
            <svg class="group-hover:translate-x-1.5 transition-transform" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
        </a>
    </div>

    <!-- Filter pills -->
    <div class="reveal-up delay-100 flex gap-2.5 mb-10 overflow-x-auto no-scrollbar pb-2">
        <button class="filter-pill active whitespace-nowrap px-5 py-2.5 rounded-full border border-slate-200 text-[13px] font-bold transition-all">Semua</button>
        <button class="filter-pill whitespace-nowrap px-5 py-2.5 rounded-full border border-slate-200 text-slate-600 text-[13px] font-bold bg-white">📖 Sastra & Fiksi</button>
        <button class="filter-pill whitespace-nowrap px-5 py-2.5 rounded-full border border-slate-200 text-slate-600 text-[13px] font-bold bg-white">🔬 Sains & Tech</button>
        <button class="filter-pill whitespace-nowrap px-5 py-2.5 rounded-full border border-slate-200 text-slate-600 text-[13px] font-bold bg-white">🏛️ Sejarah</button>
        <button class="filter-pill whitespace-nowrap px-5 py-2.5 rounded-full border border-slate-200 text-slate-600 text-[13px] font-bold bg-white">🧠 Pengembangan Diri</button>
        <button class="filter-pill whitespace-nowrap px-5 py-2.5 rounded-full border border-slate-200 text-slate-600 text-[13px] font-bold bg-white">🎓 Pendidikan</button>
    </div>

    <!-- Book Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">

        <!-- Card 1 -->
        <div class="book-card reveal-up bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-sm">
            <div class="relative aspect-[3/4] overflow-hidden bg-slate-100">
                <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=600&auto=format&fit=crop"
                     class="book-img w-full h-full object-cover" alt="Book">
                <!-- Hover overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex flex-col justify-end p-5">
                    <a href="{{ route('login') }}" class="book-cta w-full py-3 rounded-xl bg-white text-slate-900 font-bold text-sm text-center shadow-xl">
                        Pinjam Sekarang →
                    </a>
                </div>
                <!-- Force show on mobile -->
                <style>.book-card:hover .book-img { transform: scale(1.08); } .book-card:hover .absolute { opacity: 1 !important; } .book-card:hover .book-cta { opacity: 1; transform: translateY(0); }</style>
                <!-- Category tag -->
                <div class="absolute top-4 left-4 glass px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wide text-indigo-700">Sastra</div>
                <!-- Stok badge -->
                <div class="absolute top-4 right-4 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                </div>
            </div>
            <div class="p-5">
                <h3 class="font-black text-slate-900 text-[17px] leading-tight mb-1">Hujan Bulan Juni</h3>
                <p class="text-slate-400 text-sm font-medium mb-4">Sapardi Djoko Damono</p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                        <span class="text-[11px] font-bold text-slate-500">Tersedia · 5 stok</span>
                    </div>
                    <a href="{{ route('login') }}" class="text-[12px] font-black text-indigo-600 hover:underline">Pinjam →</a>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="book-card reveal-up delay-100 bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-sm">
            <div class="relative aspect-[3/4] overflow-hidden bg-slate-100">
                <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?q=80&w=600&auto=format&fit=crop"
                     class="book-img w-full h-full object-cover" alt="Book">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 flex flex-col justify-end p-5">
                    <a href="{{ route('login') }}" class="book-cta w-full py-3 rounded-xl bg-white text-slate-900 font-bold text-sm text-center shadow-xl">
                        Pinjam Sekarang →
                    </a>
                </div>
                <div class="absolute top-4 left-4 glass px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wide text-purple-700">Sains</div>
                <!-- Hot badge -->
                <div class="absolute top-4 right-4 px-2.5 py-1 bg-rose-500 text-white text-[9px] font-black uppercase tracking-wide rounded-full">🔥 Hot</div>
            </div>
            <div class="p-5">
                <h3 class="font-black text-slate-900 text-[17px] leading-tight mb-1">Cosmos</h3>
                <p class="text-slate-400 text-sm font-medium mb-4">Carl Sagan</p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                        <span class="text-[11px] font-bold text-slate-500">Tersedia · 2 stok</span>
                    </div>
                    <a href="{{ route('login') }}" class="text-[12px] font-black text-indigo-600 hover:underline">Pinjam →</a>
                </div>
            </div>
        </div>

        <!-- Card 3 — Habis -->
        <div class="book-card reveal-up delay-200 bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-sm opacity-75">
            <div class="relative aspect-[3/4] overflow-hidden bg-slate-100 grayscale">
                <img src="https://images.unsplash.com/photo-1592496431122-2349e0fbc666?q=80&w=600&auto=format&fit=crop"
                     class="book-img w-full h-full object-cover" alt="Book">
                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[2px] flex items-center justify-center">
                    <span class="px-4 py-2 bg-white/95 rounded-full font-black text-[11px] uppercase tracking-widest text-slate-700">📦 Habis Dipinjam</span>
                </div>
                <div class="absolute top-4 left-4 glass px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wide text-slate-500">Self Dev</div>
            </div>
            <div class="p-5">
                <h3 class="font-black text-slate-400 text-[17px] leading-tight mb-1">Berpikir Positif</h3>
                <p class="text-slate-300 text-sm font-medium mb-4">Norman Vincent</p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <div class="w-2 h-2 rounded-full bg-rose-500"></div>
                        <span class="text-[11px] font-bold text-rose-500">Stok Kosong</span>
                    </div>
                    <span class="text-[12px] font-bold text-slate-300">Tidak Tersedia</span>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="book-card reveal-up delay-300 bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-sm">
            <div class="relative aspect-[3/4] overflow-hidden bg-slate-100">
                <img src="https://i.pinimg.com/1200x/a2/3c/32/a23c32d77b133701d392192eebbb2a15.jpg"
                     class="book-img w-full h-full object-cover" alt="Book">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 flex flex-col justify-end p-5">
                    <a href="{{ route('login') }}" class="book-cta w-full py-3 rounded-xl bg-white text-slate-900 font-bold text-sm text-center shadow-xl">
                        Pinjam Sekarang →
                    </a>
                </div>
                <div class="absolute top-4 left-4 glass px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wide text-amber-700">Sejarah</div>
                <div class="absolute top-4 right-4 px-2.5 py-1 bg-emerald-500 text-white text-[9px] font-black uppercase tracking-wide rounded-full">Stok Banyak</div>
            </div>
            <div class="p-5">
                <h3 class="font-black text-slate-900 text-[17px] leading-tight mb-1">Bumi Manusia</h3>
                <p class="text-slate-400 text-sm font-medium mb-4">Pramoedya A. Toer</p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                        <span class="text-[11px] font-bold text-slate-500">Tersedia · 12 stok</span>
                    </div>
                    <a href="{{ route('login') }}" class="text-[12px] font-black text-indigo-600 hover:underline">Pinjam →</a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     PROSEDUR — Bento Grid
══════════════════════════════════════ -->
<section id="cara-pinjam" class="py-28 bg-slate-50 border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-6">

        <div class="reveal-up text-center mb-20">
            <p class="text-[11px] font-black text-indigo-600 uppercase tracking-widest mb-3">⚡ Alur Peminjaman</p>
            <h2 class="font-display italic font-black text-5xl md:text-6xl text-slate-900 tracking-tight mb-5">
                Cerdas &amp; Tanpa<br>Birokrasi.
            </h2>
            <p class="text-slate-500 font-medium max-w-lg mx-auto leading-relaxed">Dirancang untuk memangkas waktu antri, sehingga kamu bisa fokus membaca.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5" style="grid-template-rows: auto auto;">

            <!-- Step 1 — Large, spans 2 rows -->
            <div class="bento-card reveal-left md:row-span-2 bg-gradient-to-br from-indigo-600 to-purple-700 rounded-[2.5rem] p-10 text-white relative overflow-hidden flex flex-col justify-between min-h-[380px]">
                <!-- BG decoration -->
                <div class="absolute -bottom-16 -right-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-400/30 rounded-full blur-2xl"></div>
                <!-- Watermark icon -->
                <div class="absolute bottom-10 right-10 text-white/8">
                    <svg xmlns="http://www.w3.org/2000/svg" width="140" height="140" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="relative z-10">
                    <span class="inline-block px-4 py-1.5 bg-white/20 backdrop-blur rounded-full text-[10px] font-black mb-8 tracking-widest uppercase">Langkah 01</span>
                    <h3 class="text-4xl font-black font-display italic leading-tight mb-5">Digital<br>Registration.</h3>
                    <p class="text-indigo-100 font-medium leading-relaxed text-sm">Cukup buat akun dengan nomor induk siswa. Sistem akan memverifikasi identitas kamu dalam hitungan detik — tanpa formulir kertas.</p>
                </div>
                <div class="relative z-10 mt-8">
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-indigo-700 font-black rounded-2xl text-sm hover:bg-indigo-50 transition-colors">
                        Daftar Sekarang
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="bento-card reveal-up delay-100 bg-white rounded-[2.5rem] p-9 border border-slate-200 group">
                <span class="inline-block px-4 py-1.5 bg-indigo-50 rounded-full text-[10px] font-black mb-7 tracking-widest text-indigo-600 uppercase">Langkah 02</span>
                <div class="feat-icon w-14 h-14 bg-slate-900 rounded-2xl flex items-center justify-center text-white mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </div>
                <h3 class="text-2xl font-black text-slate-900 mb-3 group-hover:text-indigo-600 transition-colors">Cari &amp; Booking</h3>
                <p class="text-slate-500 text-sm font-medium leading-relaxed">Jelajahi ribuan koleksi. Tekan 'Pinjam' dan sistem akan mengunci stok buku untukmu selama 24 jam.</p>
            </div>

            <!-- Step 3 -->
            <div class="bento-card reveal-up delay-200 bg-slate-900 rounded-[2.5rem] p-9 text-white group relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 text-white/5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="160" height="160" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </div>
                <span class="inline-block px-4 py-1.5 bg-white/10 rounded-full text-[10px] font-black mb-7 tracking-widest text-emerald-400 uppercase">Langkah 03</span>
                <div class="feat-icon w-14 h-14 bg-emerald-500/20 rounded-2xl flex items-center justify-center text-emerald-400 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <h3 class="text-2xl font-black mb-3">Ambil Fisik</h3>
                <p class="text-slate-400 text-sm font-medium leading-relaxed">Tunjukkan QR Code di Dashboard-mu ke petugas perpustakaan. Proses kurang dari 1 menit.</p>
            </div>

            <!-- Step 4 — Wide -->
            <div class="bento-card reveal-up delay-300 md:col-span-2 bg-white rounded-[2.5rem] p-9 border border-slate-200 flex flex-col md:flex-row items-center gap-8 group overflow-hidden">
                <div class="flex-1">
                    <span class="inline-block px-4 py-1.5 bg-rose-50 rounded-full text-[10px] font-black mb-7 tracking-widest text-rose-600 uppercase">Langkah 04</span>
                    <div class="feat-icon w-14 h-14 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-500 mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22v-5"/><path d="M9 8V2"/><path d="M15 8V2"/><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z"/></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 mb-3 group-hover:text-indigo-600 transition-colors">Kembali &amp; Ulasan</h3>
                    <p class="text-slate-500 text-sm font-medium leading-relaxed">Kembalikan sebelum tenggat. Beri ulasan bintang untuk membantu teman lain menemukan bacaan terbaik.</p>
                </div>
                <div class="w-full md:w-52 aspect-[4/3] rounded-2xl overflow-hidden flex-shrink-0">
                    <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?q=80&w=400&auto=format&fit=crop"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Reading">
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     FEATURES — Bento Premium
══════════════════════════════════════ -->
<section id="fitur" class="py-28 bg-white">
    <div class="max-w-7xl mx-auto px-6">

        <div class="reveal-up flex flex-col md:flex-row justify-between items-end gap-8 mb-20">
            <div>
                <p class="text-[11px] font-black text-indigo-600 uppercase tracking-widest mb-3">⚙️ Teknologi Platform</p>
                <h2 class="font-display italic font-black text-5xl md:text-[5rem] text-slate-900 tracking-tight leading-none">
                    Didukung<br>Teknologi <span class="text-indigo-600">Terbaik.</span>
                </h2>
            </div>
            <p class="text-slate-500 font-medium max-w-xs leading-relaxed border-l-4 border-indigo-600 pl-5 italic">
                "Memberikan pengalaman membaca mulus, dari rak virtual hingga sistem pelacakan otomatis."
            </p>
        </div>

        <div class="grid md:grid-cols-12 gap-5">

            <!-- Feature 1 — Wide -->
            <div class="bento-card reveal-up md:col-span-8 p-10 rounded-[2.5rem] bg-indigo-50 border border-indigo-100 flex flex-col md:flex-row gap-10 items-center overflow-hidden group">
                <div class="flex-1">
                    <div class="feat-icon w-16 h-16 bg-white rounded-[1.5rem] shadow-sm flex items-center justify-center text-indigo-600 mb-8">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22v-5"/><path d="M9 8V2"/><path d="M15 8V2"/><path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z"/></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 mb-4 tracking-tight group-hover:text-indigo-600 transition-colors">Pelacakan Stok Real-time</h3>
                    <p class="text-slate-500 font-medium leading-relaxed text-sm">Tidak ada lagi kekecewaan karena buku yang dicari sudah dipinjam. Status stok diperbarui setiap transaksi oleh server kami.</p>
                    <div class="mt-6 flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                        <span class="text-[11px] font-bold text-emerald-600">Live sync aktif</span>
                    </div>
                </div>
                <!-- Mini UI mockup -->
                <div class="w-full md:w-64 -mb-10 -mr-10 group-hover:translate-x-2 group-hover:-translate-y-2 transition-transform duration-500">
                    <div class="bg-white p-5 rounded-2xl shadow-xl border border-slate-100">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 text-xs font-black">1</div>
                                <div class="flex-1">
                                    <div class="h-2.5 w-3/4 bg-slate-100 rounded mb-1.5"></div>
                                    <div class="h-2 w-1/2 bg-emerald-100 rounded"></div>
                                </div>
                                <span class="text-[10px] font-black text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">5 stok</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-purple-100 flex items-center justify-center text-purple-600 text-xs font-black">2</div>
                                <div class="flex-1">
                                    <div class="h-2.5 w-2/3 bg-slate-100 rounded mb-1.5"></div>
                                    <div class="h-2 w-1/3 bg-rose-100 rounded"></div>
                                </div>
                                <span class="text-[10px] font-black text-rose-500 bg-rose-50 px-2 py-0.5 rounded-full">Habis</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 text-xs font-black">3</div>
                                <div class="flex-1">
                                    <div class="h-2.5 w-4/5 bg-slate-100 rounded mb-1.5"></div>
                                    <div class="h-2 w-2/5 bg-emerald-100 rounded"></div>
                                </div>
                                <span class="text-[10px] font-black text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">12 stok</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="bento-card reveal-up delay-100 md:col-span-4 p-10 rounded-[2.5rem] bg-slate-900 text-white border border-slate-800 group hover:border-indigo-500 transition-all">
                <div class="feat-icon w-16 h-16 bg-slate-800 rounded-[1.5rem] flex items-center justify-center text-indigo-400 mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h3 class="text-2xl font-black mb-4 tracking-tight">Kalkulasi Denda Akurat</h3>
                <p class="text-slate-400 text-sm font-medium leading-relaxed">Sistem transparan menghitung keterlambatan berdasarkan hari kalender. Tidak ada biaya tersembunyi.</p>
                <!-- Denda demo -->
                <div class="mt-8 bg-slate-800 rounded-2xl p-4">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Contoh Kalkulasi</p>
                    <div class="flex justify-between text-sm font-bold mb-1.5">
                        <span class="text-slate-400">Terlambat 3 hari</span>
                        <span class="text-rose-400">Rp 15.000</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold">
                        <span class="text-slate-400">Tarif/hari</span>
                        <span class="text-white">Rp 5.000</span>
                    </div>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="bento-card reveal-up delay-200 md:col-span-4 p-10 rounded-[2.5rem] bg-emerald-50 border border-emerald-100 group">
                <div class="feat-icon w-16 h-16 bg-white rounded-[1.5rem] shadow-sm flex items-center justify-center text-emerald-600 mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3 class="text-2xl font-black text-slate-900 mb-4 tracking-tight">Keamanan Data</h3>
                <p class="text-slate-500 text-sm font-medium leading-relaxed">Data pribadi dan riwayat peminjaman dienkripsi penuh untuk privasi kamu sepenuhnya.</p>
                <div class="mt-6 flex gap-2 flex-wrap">
                    <span class="px-3 py-1.5 bg-white rounded-lg text-[10px] font-black text-slate-600 border border-slate-100 shadow-sm">🔒 Encrypted</span>
                    <span class="px-3 py-1.5 bg-white rounded-lg text-[10px] font-black text-slate-600 border border-slate-100 shadow-sm">🛡️ HTTPS</span>
                    <span class="px-3 py-1.5 bg-white rounded-lg text-[10px] font-black text-slate-600 border border-slate-100 shadow-sm">👤 Private</span>
                </div>
            </div>

            <!-- Feature 4 — Wide -->
            <div class="bento-card reveal-up delay-300 md:col-span-8 p-10 rounded-[2.5rem] bg-slate-50 border border-slate-200 flex items-center gap-10 group overflow-hidden">
                <div class="flex-1">
                    <div class="feat-icon w-16 h-16 bg-white rounded-[1.5rem] shadow-sm flex items-center justify-center text-indigo-600 mb-8 border border-slate-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 mb-4 tracking-tight">Multi-Role Access</h3>
                    <p class="text-slate-500 font-medium leading-relaxed text-sm">Dashboard khusus Admin untuk mengelola sirkulasi buku, dan Dashboard intuitif bagi Siswa untuk melihat pencapaian literasi mereka.</p>
                </div>
                <!-- Role UI demo -->
                <div class="hidden md:flex gap-4 group-hover:translate-x-0 group-hover:opacity-100 opacity-50 translate-x-4 transition-all duration-500">
                    <div class="bg-white p-5 rounded-2xl shadow-xl w-36 border border-slate-100">
                        <p class="text-[9px] font-black text-indigo-600 uppercase mb-3 tracking-widest">👨‍💼 Admin</p>
                        <div class="space-y-2">
                            <div class="h-2 w-full bg-slate-100 rounded"></div>
                            <div class="h-2 w-3/4 bg-indigo-100 rounded"></div>
                            <div class="h-2 w-1/2 bg-slate-100 rounded"></div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-indigo-600 to-purple-600 p-5 rounded-2xl shadow-xl w-36 translate-y-5">
                        <p class="text-[9px] font-black text-indigo-200 uppercase mb-3 tracking-widest">🎓 Siswa</p>
                        <div class="space-y-2">
                            <div class="h-2 w-full bg-white/20 rounded"></div>
                            <div class="h-2 w-2/3 bg-white/30 rounded"></div>
                            <div class="h-2 w-3/4 bg-white/20 rounded"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     CTA
══════════════════════════════════════ -->
<section class="py-28 px-6">
    <div class="max-w-6xl mx-auto">
        <div class="reveal-scale relative bg-[var(--ink)] rounded-[4rem] px-10 py-24 md:p-24 overflow-hidden text-center shadow-[0_60px_120px_-30px_rgba(79,70,229,0.4)]">

            <!-- BG grid -->
            <div class="absolute inset-0 opacity-[0.04]"
                 style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 28px 28px;"></div>

            <!-- Glow orbs -->
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600/30 rounded-full blur-[100px]"></div>
            <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-purple-600/30 rounded-full blur-[100px]"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-cyan-500/10 rounded-full blur-[80px]"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-white/70 font-bold text-[11px] uppercase tracking-widest mb-8">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Bergabung Sekarang · Gratis
                </div>
                <h2 class="font-display italic font-black text-5xl md:text-7xl text-white mb-8 tracking-tight leading-[0.9]">
                    Nyalakan Api<br>Literasi Sekarang.
                </h2>
                <p class="text-slate-400 text-lg font-medium max-w-2xl mx-auto mb-14 leading-relaxed">
                    Bergabunglah dengan komunitas pembaca dan dapatkan akses penuh ke koleksi terbaik perpustakaan hari ini.
                </p>

                <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                    @auth
                        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                           class="px-10 py-5 rounded-3xl bg-white text-slate-900 font-black text-lg hover:bg-slate-100 transition-all hover:-translate-y-1 hover:shadow-2xl w-full sm:w-auto">
                            Buka Dashboard →
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="group px-10 py-5 rounded-3xl bg-white text-slate-900 font-black text-lg hover:bg-slate-100 transition-all hover:-translate-y-1 hover:shadow-2xl w-full sm:w-auto flex items-center justify-center gap-3">
                            Daftar Gratis
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-600 text-white group-hover:translate-x-1 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                            </span>
                        </a>
                        <a href="{{ route('login') }}"
                           class="px-10 py-5 rounded-3xl bg-white/10 border border-white/20 text-white font-bold text-lg hover:bg-white/20 transition-all w-full sm:w-auto">
                            Sudah Punya Akun?
                        </a>
                    @endauth
                </div>

                <!-- Trust badges -->
                <div class="mt-14 flex flex-wrap justify-center gap-6 text-slate-500 text-[12px] font-bold">
                    <span class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Tanpa biaya pendaftaran</span>
                    <span class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Verifikasi NIS otomatis</span>
                    <span class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Data 100% aman</span>
                    <span class="flex items-center gap-2"><span class="text-emerald-400">✓</span> Akses kapan saja</span>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════
     FOOTER
══════════════════════════════════════ -->
<footer class="bg-[var(--ink)] text-slate-500 pt-24 pb-12 border-t border-slate-900">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-12 gap-16 mb-16">

        <!-- Brand -->
        <div class="md:col-span-5">
            <div class="flex items-center gap-3 mb-6">
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 text-white p-2.5 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                </div>
                <span class="font-black text-2xl text-white tracking-tight font-display italic">PustakaDigital</span>
            </div>
            <p class="text-slate-400 font-medium leading-relaxed mb-8 max-w-sm">Transformasi digital perpustakaan sekolah untuk menciptakan ekosistem literasi yang lebih inklusif, cepat, dan menyenangkan.</p>
            <!-- Social -->
            <div class="flex gap-3">
                <a href="#" class="w-11 h-11 rounded-2xl bg-slate-900 flex items-center justify-center text-slate-400 hover:bg-indigo-600 hover:text-white transition-all border border-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
                </a>
                <a href="#" class="w-11 h-11 rounded-2xl bg-slate-900 flex items-center justify-center text-slate-400 hover:bg-indigo-600 hover:text-white transition-all border border-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="20" x="2" y="2" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                </a>
                <a href="#" class="w-11 h-11 rounded-2xl bg-slate-900 flex items-center justify-center text-slate-400 hover:bg-slate-700 hover:text-white transition-all border border-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>
                </a>
            </div>
        </div>

        <!-- Links -->
        <div class="md:col-span-2">
            <h4 class="text-white font-black text-[11px] uppercase tracking-widest mb-6">Navigasi</h4>
            <ul class="space-y-3 text-sm font-semibold">
                <li><a href="#" class="hover:text-indigo-400 transition-colors">Tentang Kami</a></li>
                <li><a href="#katalog" class="hover:text-indigo-400 transition-colors">Katalog Buku</a></li>
                <li><a href="#cara-pinjam" class="hover:text-indigo-400 transition-colors">Prosedur</a></li>
                <li><a href="#fitur" class="hover:text-indigo-400 transition-colors">Fitur</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition-colors">Pusat Bantuan</a></li>
            </ul>
        </div>

        <div class="md:col-span-2">
            <h4 class="text-white font-black text-[11px] uppercase tracking-widest mb-6">Layanan</h4>
            <ul class="space-y-3 text-sm font-semibold">
                <li><a href="#" class="hover:text-indigo-400 transition-colors">Peminjaman</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition-colors">Request Buku</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition-colors">Donasi Koleksi</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition-colors">Cek Status</a></li>
            </ul>
        </div>

        <!-- Newsletter -->
        <div class="md:col-span-3">
            <h4 class="text-white font-black text-[11px] uppercase tracking-widest mb-6">Update Literasi</h4>
            <p class="text-sm font-medium mb-5 leading-relaxed">Dapatkan info buku terbaru langsung ke emailmu.</p>
            <div class="relative">
                <input type="email" placeholder="email@sekolah.com"
                       class="w-full bg-slate-900 border border-slate-800 focus:border-indigo-500 rounded-2xl px-5 py-4 text-sm font-bold outline-none transition-colors text-white placeholder-slate-600">
                <button class="absolute right-2 top-2 bottom-2 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-[10px] font-black uppercase tracking-wider hover:opacity-90 transition-opacity">
                    Daftar
                </button>
            </div>
            <p class="text-[11px] text-slate-600 font-medium mt-3">🔒 Tidak ada spam. Unsubscribe kapan saja.</p>
        </div>
    </div>

    <!-- Bottom bar -->
    <div class="max-w-7xl mx-auto px-6 pt-8 border-t border-slate-900 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-[12px] font-bold">&copy; {{ date('Y') }} PustakaDigital. Dibuat dengan <span class="text-rose-500">♥</span> menggunakan Laravel &amp; Tailwind.</p>
        <div class="flex gap-8 text-[11px] font-black uppercase tracking-widest">
            <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
            <a href="#" class="hover:text-white transition-colors">Terms of Use</a>
        </div>
    </div>
</footer>


<!-- ═══════════════ SCRIPTS ═══════════════ -->
<script>
    // ── Progress Bar ──
    const bar = document.getElementById('progress-bar');
    window.addEventListener('scroll', () => {
        const total = document.body.scrollHeight - window.innerHeight;
        bar.style.width = (window.scrollY / total * 100) + '%';

        // Nav scroll class
        const nav = document.getElementById('main-nav');
        nav.classList.toggle('scrolled', window.scrollY > 60);
    });

    // ── Scroll Reveal ──
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal-up, .reveal-left, .reveal-scale').forEach(el => {
        revealObserver.observe(el);
    });

    // ── Filter Pills ──
    document.querySelectorAll('.filter-pill').forEach(pill => {
        pill.addEventListener('click', () => {
            document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
        });
    });
</script>

</body>
</html>
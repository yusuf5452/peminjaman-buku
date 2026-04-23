<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — PustakaDigital</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

        .sidebar { transition: width 0.3s cubic-bezier(0.4,0,0.2,1); }
        .nav-label { transition: opacity 0.2s, width 0.2s; }

        .nav-item.active { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; box-shadow: 0 4px 15px rgba(79,70,229,0.35); border: 2px solid rgba(255,255,255,0.3); }
        .nav-item.active .nav-icon { color: white; }
        .nav-item.active .nav-badge { background: rgba(255,255,255,0.25); color: white; }
        .nav-item:not(.active):hover { background: #f1f5f9; color: #1e293b; border: 2px solid #cbd5e1; }

        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.1); }
        .stat-card { transition: all 0.3s; border-width: 2px !important; }
        .tr-hover:hover { background: #f8faff; }

        .badge-dipinjam  { background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; }
        .badge-kembali   { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }
        .badge-terlambat { background:#fff1f2; color:#e11d48; border:1px solid #fecdd3; }
        .badge-aktif     { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }
        .badge-nonaktif  { background:#f1f5f9; color:#64748b; border:1px solid #e2e8f0; }

        @keyframes fadeInUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:none; } }
        .fade-in { animation: fadeInUp 0.4s cubic-bezier(0.16,1,0.3,1) both; }
        .delay-1 { animation-delay: 60ms; }
        .delay-2 { animation-delay: 120ms; }
        .delay-3 { animation-delay: 180ms; }
        .delay-4 { animation-delay: 240ms; }

        .bar          { transition: height 0.6s cubic-bezier(0.34,1.56,0.64,1); }
        .progress-bar { transition: width 1s ease; }

        /* ── Global Search ── */
        #search-backdrop {
            display: none;
            position: fixed; inset: 0; z-index: 40;
            background: rgba(15,23,42,0.45);
            backdrop-filter: blur(4px);
        }
        #search-backdrop.show { display: block; }

        #search-panel {
            position: fixed; top: 72px; left: 50%; z-index: 50;
            transform: translateX(-50%);
            width: min(640px, calc(100vw - 32px));
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 24px 60px -10px rgba(0,0,0,0.18);
            display: none;
            flex-direction: column;
            overflow: hidden;
            max-height: calc(100vh - 100px);
        }
        #search-panel.show { display: flex; }

        #search-panel-input {
            width: 100%; border: none; outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px; font-weight: 600;
            padding: 16px 20px 16px 48px;
            color: #0f172a;
            border-bottom: 1px solid #f1f5f9;
        }
        #search-panel-input::placeholder { color: #94a3b8; font-weight: 500; }

        #search-results {
            overflow-y: auto;
            max-height: 420px;
        }

        .search-result-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 20px;
            cursor: pointer;
            transition: background 0.15s;
            text-decoration: none;
            color: inherit;
        }
        .search-result-item:hover { background: #f8faff; }

        .search-result-icon {
            width: 36px; height: 36px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0;
        }

        .search-result-title { font-size: 13px; font-weight: 700; color: #0f172a; line-height: 1.3; }
        .search-result-sub   { font-size: 11px; color: #94a3b8; font-weight: 500; margin-top: 1px; }

        .search-category-label {
            padding: 10px 20px 4px;
            font-size: 10px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.08em;
            color: #94a3b8;
        }

        .search-empty {
            padding: 40px 20px; text-align: center;
            font-size: 13px; color: #94a3b8; font-weight: 600;
        }

        .search-loading {
            padding: 32px 20px; text-align: center;
            font-size: 13px; color: #94a3b8; font-weight: 600;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }

        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner {
            width: 16px; height: 16px; border-radius: 50%;
            border: 2px solid #e2e8f0;
            border-top-color: #4f46e5;
            animation: spin 0.7s linear infinite;
        }

        mark.hl {
            background: #eef2ff; color: #4f46e5;
            border-radius: 3px; padding: 0 2px;
            font-weight: 800;
        }

        /* Shortcut badge */
        .kbd {
            display: inline-flex; align-items: center;
            padding: 2px 6px; border-radius: 5px;
            background: #f1f5f9; border: 1px solid #e2e8f0;
            font-size: 10px; font-weight: 700; color: #64748b;
            font-family: monospace;
        }

        #search-footer {
            padding: 8px 20px;
            border-top: 1px solid #f1f5f9;
            display: flex; gap: 16px; align-items: center;
            font-size: 11px; color: #94a3b8; font-weight: 600;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex h-screen overflow-hidden">

    @include('layouts.sidebar')

    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- Topbar -->
        <header class="bg-white border-b-2 border-slate-200 px-4 md:px-6 py-3 md:py-4 flex items-center justify-between sticky top-0 z-20 shadow-sm">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" x2="21" y1="6" y2="6"/><line x1="3" x2="21" y1="12" y2="12"/><line x1="3" x2="21" y1="18" y2="18"/></svg>
                </button>
                <div>
                    <h1 class="font-bold text-slate-900 text-lg leading-none">@yield('header_title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-400 mt-0.5">@yield('header_subtitle', 'Selamat datang kembali, Admin 👋')</p>
                </div>
            </div>

            <div class="flex items-center gap-3">

                <!-- ── Search Trigger ── -->
                <button id="search-trigger"
                        onclick="openSearch()"
                        class="hidden md:flex items-center gap-2 bg-slate-50 border border-slate-200
                               rounded-xl px-4 py-2 w-56 hover:border-indigo-300 hover:bg-indigo-50
                               transition-all group cursor-text">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" class="text-slate-400 group-hover:text-indigo-500 transition-colors">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <span class="text-sm text-slate-400 font-medium flex-1 text-left group-hover:text-indigo-400 transition-colors">
                        Cari...
                    </span>
                    <span class="kbd">Ctrl K</span>
                </button>

                <!-- Bell -->
                <button class="relative p-2.5 rounded-xl hover:bg-slate-100 text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full border-2 border-white"></span>
                </button>

                <!-- Avatar -->
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm cursor-pointer">
                    {{ Auth::user() ? substr(Auth::user()->name, 0, 1) : 'A' }}
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto bg-slate-50 p-3 md:p-4 lg:p-6">
            @yield('content')
        </main>
    </div>

    <!-- ══════════════════════════════════
         GLOBAL SEARCH PANEL
    ══════════════════════════════════ -->
    <div id="search-backdrop" onclick="closeSearch()"></div>

    <div id="search-panel" role="dialog" aria-label="Pencarian global">

        <!-- Input row -->
        <div class="relative">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                 class="absolute left-16 top-1/2 -translate-y-1/2 text-indigo-500 pointer-events-none">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <input id="search-panel-input"
                   type="text"
                   placeholder="Cari buku, anggota, atau transaksi..."
                   autocomplete="off"
                   spellcheck="false">
            <button onclick="closeSearch()"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600
                           text-xs font-bold px-2 py-1 rounded-lg hover:bg-slate-100 transition-colors">
                ESC
            </button>
        </div>

        <!-- Results -->
        <div id="search-results">
            <!-- Default state: quick links -->
            <div id="search-default">
                <div class="search-category-label">Navigasi Cepat</div>
                <a href="{{ route('admin.dashboard') }}" class="search-result-item">
                    <div class="search-result-icon bg-indigo-50">📊</div>
                    <div>
                        <div class="search-result-title">Dashboard</div>
                        <div class="search-result-sub">Statistik & ringkasan perpustakaan</div>
                    </div>
                </a>
                <a href="{{ route('admin.buku.index') }}" class="search-result-item">
                    <div class="search-result-icon bg-amber-50">📚</div>
                    <div>
                        <div class="search-result-title">Kelola Buku</div>
                        <div class="search-result-sub">Tambah, edit, hapus koleksi</div>
                    </div>
                </a>
                <a href="{{ route('admin.anggota.index') }}" class="search-result-item">
                    <div class="search-result-icon bg-emerald-50">🎓</div>
                    <div>
                        <div class="search-result-title">Kelola Anggota</div>
                        <div class="search-result-sub">Data siswa terdaftar</div>
                    </div>
                </a>
                <a href="{{ route('admin.transaksi.index') }}" class="search-result-item">
                    <div class="search-result-icon bg-blue-50">🔄</div>
                    <div>
                        <div class="search-result-title">Transaksi</div>
                        <div class="search-result-sub">Peminjaman & pengembalian</div>
                    </div>
                </a>
                <a href="{{ route('admin.denda.index') }}" class="search-result-item">
                    <div class="search-result-icon bg-rose-50">💰</div>
                    <div>
                        <div class="search-result-title">Denda</div>
                        <div class="search-result-sub">Kelola denda keterlambatan</div>
                    </div>
                </a>
            </div>

            <!-- Dynamic results (hidden by default) -->
            <div id="search-dynamic" style="display:none;"></div>
        </div>

        <div id="search-footer">
            <span>&#8593;&#8595; navigasi</span>
            <span>&#9166; buka</span>
            <span>ESC tutup</span>
            <span class="ml-auto">Ctrl+K untuk buka</span>
        </div>
    </div>

    <script>
        // ── Sidebar toggle ──
        let sidebarOpen = true;
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebarOpen = !sidebarOpen;
            if (sidebarOpen) {
                sidebar.style.width = '256px';
                document.querySelectorAll('.nav-label').forEach(function(el) {
                    el.style.opacity = '1';
                    el.style.width = 'auto';
                });
            } else {
                sidebar.style.width = '72px';
                document.querySelectorAll('.nav-label').forEach(function(el) {
                    el.style.opacity = '0';
                    el.style.width = '0';
                    el.style.overflow = 'hidden';
                });
            }
        }

        // ── Search state ──
        var searchTimer   = null;
        var searchOpen    = false;
        var selectedIndex = -1;

        function openSearch() {
            searchOpen = true;
            document.getElementById('search-backdrop').classList.add('show');
            document.getElementById('search-panel').classList.add('show');
            setTimeout(function() {
                document.getElementById('search-panel-input').focus();
            }, 50);
            showDefault();
        }

        function closeSearch() {
            searchOpen = false;
            document.getElementById('search-backdrop').classList.remove('show');
            document.getElementById('search-panel').classList.remove('show');
            document.getElementById('search-panel-input').value = '';
            selectedIndex = -1;
        }

        function showDefault() {
            document.getElementById('search-default').style.display  = 'block';
            document.getElementById('search-dynamic').style.display  = 'none';
            document.getElementById('search-dynamic').innerHTML = '';
        }

        // ── Keyboard shortcut Ctrl+K ──
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchOpen ? closeSearch() : openSearch();
                return;
            }
            if (e.key === 'Escape' && searchOpen) {
                closeSearch();
                return;
            }
            if (!searchOpen) return;

            // Arrow navigation
            var items = document.querySelectorAll('#search-results .search-result-item');
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                selectedIndex = (selectedIndex + 1) % items.length;
                highlightItem(items);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                selectedIndex = (selectedIndex - 1 + items.length) % items.length;
                highlightItem(items);
            } else if (e.key === 'Enter' && selectedIndex >= 0) {
                e.preventDefault();
                if (items[selectedIndex]) {
                    window.location.href = items[selectedIndex].href;
                }
            }
        });

        function highlightItem(items) {
            items.forEach(function(item, i) {
                item.style.background = i === selectedIndex ? '#f0f4ff' : '';
            });
            if (items[selectedIndex]) {
                items[selectedIndex].scrollIntoView({ block: 'nearest' });
            }
        }

        // ── Live search input ──
        document.getElementById('search-panel-input').addEventListener('input', function() {
            var q = this.value.trim();
            selectedIndex = -1;

            if (q.length === 0) {
                showDefault();
                return;
            }

            // Debounce 300ms
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                doSearch(q);
            }, 300);
        });

        function doSearch(q) {
            var dynamic  = document.getElementById('search-dynamic');
            var defaults = document.getElementById('search-default');

            defaults.style.display  = 'none';
            dynamic.style.display   = 'block';
            dynamic.innerHTML = '<div class="search-loading"><div class="spinner"></div> Mencari...</div>';

            fetch('{{ route("admin.search") }}?q=' + encodeURIComponent(q), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                renderResults(data, q);
            })
            .catch(function() {
                dynamic.innerHTML = '<div class="search-empty">Terjadi kesalahan. Coba lagi.</div>';
            });
        }

        function highlight(text, q) {
            if (!q) return text;
            var escaped = q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return String(text).replace(new RegExp('(' + escaped + ')', 'gi'), '<mark class="hl">$1</mark>');
        }

        function renderResults(data, q) {
            var dynamic = document.getElementById('search-dynamic');
            var html    = '';
            var total   = 0;

            if (data.buku && data.buku.length > 0) {
                total += data.buku.length;
                html += '<div class="search-category-label">Buku (' + data.buku.length + ')</div>';
                data.buku.forEach(function(item) {
                    html += '<a href="' + item.url + '" class="search-result-item">'
                          + '<div class="search-result-icon bg-amber-50">📚</div>'
                          + '<div>'
                          + '<div class="search-result-title">' + highlight(item.judul, q) + '</div>'
                          + '<div class="search-result-sub">' + highlight(item.pengarang, q) + ' &middot; Stok: ' + item.stok_tersedia + '</div>'
                          + '</div>'
                          + '</a>';
                });
            }

            if (data.anggota && data.anggota.length > 0) {
                total += data.anggota.length;
                html += '<div class="search-category-label">Anggota (' + data.anggota.length + ')</div>';
                data.anggota.forEach(function(item) {
                    var badge = item.status === 'aktif'
                        ? '<span style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;font-size:9px;font-weight:800;padding:1px 7px;border-radius:6px;margin-left:6px;">Aktif</span>'
                        : '<span style="background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0;font-size:9px;font-weight:800;padding:1px 7px;border-radius:6px;margin-left:6px;">Non-aktif</span>';
                    html += '<a href="' + item.url + '" class="search-result-item">'
                          + '<div class="search-result-icon bg-emerald-50">🎓</div>'
                          + '<div>'
                          + '<div class="search-result-title">' + highlight(item.name, q) + badge + '</div>'
                          + '<div class="search-result-sub">NIS: ' + highlight(item.nis, q) + ' &middot; ' + item.kelas + '</div>'
                          + '</div>'
                          + '</a>';
                });
            }

            if (data.transaksi && data.transaksi.length > 0) {
                total += data.transaksi.length;
                html += '<div class="search-category-label">Transaksi (' + data.transaksi.length + ')</div>';
                data.transaksi.forEach(function(item) {
                    var statusColor = item.status === 'dipinjam' ? '#2563eb'
                                    : item.status === 'kembali'  ? '#16a34a' : '#e11d48';
                    html += '<a href="' + item.url + '" class="search-result-item">'
                          + '<div class="search-result-icon bg-blue-50">🔄</div>'
                          + '<div>'
                          + '<div class="search-result-title">' + highlight(item.buku, q) + '</div>'
                          + '<div class="search-result-sub">' + highlight(item.anggota, q)
                          + ' &middot; <span style="color:' + statusColor + ';font-weight:700;">' + item.status + '</span>'
                          + ' &middot; ' + item.tgl_pinjam + '</div>'
                          + '</div>'
                          + '</a>';
                });
            }

            if (total === 0) {
                html = '<div class="search-empty">'
                     + '🔍 Tidak ada hasil untuk "<strong>' + q + '</strong>"'
                     + '<br><span style="font-size:11px;font-weight:500;margin-top:6px;display:block;">Coba kata kunci lain atau periksa ejaan</span>'
                     + '</div>';
            }

            dynamic.innerHTML = html;
        }
    </script>
</body>
</html>
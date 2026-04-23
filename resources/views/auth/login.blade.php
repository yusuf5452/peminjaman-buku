<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Sistem — PustakaDigital</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .blob { position:fixed; filter:blur(80px); opacity:0.4; z-index:-1; pointer-events:none; border-radius:50%; }
        .glass-card { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center p-6 relative overflow-hidden">
    
    <!-- Latar Belakang Blobs -->
    <div class="blob bg-indigo-300 w-96 h-96 top-[-10%] left-[-10%]"></div>
    <div class="blob bg-purple-300 w-96 h-96 bottom-[-10%] right-[-10%]"></div>

    <!-- Kotak Login Utama -->
    <div class="w-full max-w-md glass-card rounded-[2rem] shadow-2xl border border-white p-8 sm:p-10 relative z-10">
        
        <!-- Status Sesi (Bawaan Laravel) -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center bg-gradient-to-tr from-indigo-600 to-purple-600 text-white p-3.5 rounded-2xl shadow-lg shadow-indigo-200 mb-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
            </div>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Selamat Datang Kembali</h2>
            <p class="text-sm text-slate-500 mt-1">Masuk ke akun PustakaDigital Anda</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            
            <!-- Email Akses -->
            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Email Akses</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-500 text-xs font-bold" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Lupa Password?</a>
                    @endif
                </div>
                <input id="password" type="password" name="password" required placeholder="••••••••" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-500 text-xs font-bold" />
            </div>

            <!-- Ingat Saya -->
            <div class="flex items-center pt-1">
                <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-indigo-600 bg-slate-100 border-slate-300 rounded focus:ring-indigo-500 focus:ring-2 cursor-pointer">
                <label for="remember_me" class="ml-2 block text-sm font-medium text-slate-600 cursor-pointer select-none">Ingat saya di perangkat ini</label>
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 hover:shadow-indigo-300 hover:-translate-y-0.5 transition-all transform flex justify-center items-center gap-2 mt-2">
                Masuk ke Sistem
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
            </button>

            <!-- Navigasi ke Register -->
            <p class="text-center text-sm font-medium text-slate-500 mt-6 pt-4 border-t border-slate-100">
                Belum punya akun perpustakaan? 
                <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Daftar Anggota</a>
            </p>
        </form>
    </div>
</body>
</html>
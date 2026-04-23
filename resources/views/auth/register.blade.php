<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Anggota — PustakaDigital</title>
    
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
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4 sm:p-6 relative overflow-x-hidden">
    
    <!-- Latar Belakang Blobs -->
    <div class="blob bg-indigo-300 w-[500px] h-[500px] top-[-10%] left-[-10%]"></div>
    <div class="blob bg-emerald-200 w-96 h-96 bottom-[-10%] right-[-10%]"></div>

    <!-- Kotak Register Utama -->
    <div class="w-full max-w-2xl glass-card rounded-[2rem] shadow-2xl border border-white p-6 sm:p-10 relative z-10 my-8">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center bg-gradient-to-tr from-indigo-600 to-purple-600 text-white p-3.5 rounded-2xl shadow-lg shadow-indigo-200 mb-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Anggota Perpustakaan</h2>
            <p class="text-sm text-slate-500 mt-1">Lengkapi data diri kamu untuk mulai meminjam buku</p>
        </div>

        <!-- FORM REGISTRASI -->
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Dibuat sistem grid 2 kolom agar tidak terlalu panjang ke bawah -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                
                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Sesuai kartu pelajar" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-rose-500 text-xs font-bold" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Email Aktif <span class="text-rose-500">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="siswa@sekolah.id" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-500 text-xs font-bold" />
                </div>

                <!-- Username (BARU) -->
                <div>
                    <label for="username" class="block text-sm font-bold text-slate-700 mb-1.5">Email Login <span class="text-rose-500">*</span></label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required placeholder="Tanpa spasi" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    <x-input-error :messages="$errors->get('username')" class="mt-2 text-rose-500 text-xs font-bold" />
                </div>

                <!-- NIS (BARU) -->
                <div>
                    <label for="nis" class="block text-sm font-bold text-slate-700 mb-1.5">Nomor Induk Siswa (NIS) <span class="text-rose-500">*</span></label>
                    <input id="nis" type="text" name="nis" value="{{ old('nis') }}" required placeholder="Contoh: 2024001" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    <x-input-error :messages="$errors->get('nis')" class="mt-2 text-rose-500 text-xs font-bold" />
                </div>

                <!-- Kelas (BARU) -->
                <div class="md:col-span-2">
                    <label for="kelas" class="block text-sm font-bold text-slate-700 mb-1.5">Kelas <span class="text-rose-500">*</span></label>
                    <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}" required placeholder="Contoh: XII RPL 1" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    <x-input-error :messages="$errors->get('kelas')" class="mt-2 text-rose-500 text-xs font-bold" />
                </div>

                <div class="md:col-span-2 border-t border-slate-100 my-2"></div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Password <span class="text-rose-500">*</span></label>
                    <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-500 text-xs font-bold" />
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-1.5">Ulangi Password <span class="text-rose-500">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ketik ulang password" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-rose-500 text-xs font-bold" />
                </div>
            </div>

            <!-- Tombol Daftar -->
            <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 hover:shadow-indigo-300 hover:-translate-y-0.5 transition-all transform mt-6">
                Buat Akun Siswa
            </button>

            <!-- Navigasi ke Login -->
            <p class="text-center text-sm font-medium text-slate-500 mt-6 pt-4 border-t border-slate-100">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Masuk di sini</a>
            </p>
        </form>
    </div>
</body>
</html>
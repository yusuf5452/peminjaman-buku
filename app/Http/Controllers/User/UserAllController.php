<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserAllController extends Controller
{
    // 1. Tampilkan Halaman Utama Dashboard Siswa
    public function index()
    {
        $user = Auth::user();
        
        // --- DATA KATALOG BUKU ---
        $kategoris = Kategori::all();
        $bukus = Buku::with('kategori')->latest()->get();

        // --- DATA PINJAMAN (Sedang Di-Booking / Dipinjam) ---
        $pinjamans = Transaksi::with('buku')
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'dipinjam']) // Tarik data pending & dipinjam
            ->latest()
            ->get();
        
        // Ambil array ID buku yang sedang dipinjam (untuk mendisable tombol "Pinjam")
        $dipinjamIds = $pinjamans->pluck('id_buku')->toArray();

        // --- DATA RIWAYAT (Sudah Dikembalikan) ---
        $riwayats = Transaksi::with(['buku', 'denda'])
            ->where('user_id', $user->id)
            ->where('status', 'kembali')
            ->latest()
            ->get();

        return view('dashboard', compact('kategoris', 'bukus', 'pinjamans', 'riwayats', 'dipinjamIds'));
    }

    // 2. Fungsi Proses Peminjaman Buku dari Pop-Up (Booking System)
    public function pinjam(Request $request)
    {
        $request->validate([
            'id_buku' => 'required|exists:bukus,id_buku'
        ]);

        $buku = Buku::findOrFail($request->id_buku);

        // Validasi 1: Apakah stok masih ada?
        if ($buku->stok_tersedia < 1) {
            return back()->withErrors(['Maaf, stok buku ini sedang kosong atau sedang di-booking siswa lain.']);
        }

        // Validasi 2: Apakah user masih meminjam/mem-booking buku yang sama?
        $sudahPinjam = Transaksi::where('user_id', Auth::id())
            ->where('id_buku', $request->id_buku)
            ->whereIn('status', ['pending', 'dipinjam'])
            ->exists();

        if ($sudahPinjam) {
            return back()->withErrors(['Kamu sedang mem-booking atau meminjam buku ini.']);
        }

        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            return back()->withErrors(['Sistem belum memiliki Admin untuk memproses transaksi.']);
        }

        // Buat record Transaksi baru sebagai PENDING
        Transaksi::create([
            'user_id'             => Auth::id(),
            'admin_id'            => $admin->id, 
            'id_buku'             => $request->id_buku,
            'tgl_pinjam'          => Carbon::now(), // Tanggal pengajuan
            'tgl_kembali_rencana' => Carbon::now()->addDays(7), // Akan direset saat di-acc Admin
            'status'              => 'pending' // Status diset ke pending
        ]);

        // Kurangi stok buku secara realtime agar tidak direbut orang lain
        $buku->decrement('stok_tersedia');

        return back()->with('success_pinjam', 'Buku berhasil di-booking!');
    }
}
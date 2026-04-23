<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminTransaksiController extends Controller
{
    // 1. Tampilkan Halaman & Data
    public function index()
    {
        $transaksis = Transaksi::with(['siswa', 'buku', 'admin'])->latest()->get();
        $anggotas = User::where('role', 'siswa')->where('status_anggota', 'aktif')->get();
        $bukus = Buku::where('stok_tersedia', '>', 0)->get();

        $terlambatCount = Transaksi::where('status', 'dipinjam')
            ->whereDate('tgl_kembali_rencana', '<', Carbon::now()->startOfDay())
            ->count();

        return view('admin.transaksi', compact('transaksis', 'anggotas', 'bukus', 'terlambatCount'));
    }

    // 2. Simpan Catatan Peminjaman Manual oleh Admin (Langsung Dipinjam)
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'id_buku' => 'required|exists:bukus,id_buku',
        ]);

        $buku = Buku::findOrFail($request->id_buku);

        if ($buku->stok_tersedia < 1) {
            return back()->withErrors(['Buku ini sedang kehabisan stok!']);
        }

        Transaksi::create([
            'user_id'             => $request->user_id,
            'admin_id'            => Auth::id(), 
            'id_buku'             => $request->id_buku,
            'tgl_pinjam'          => Carbon::now(),
            'tgl_kembali_rencana' => Carbon::now()->addDays(7), 
            'status'              => 'dipinjam', // Langsung dipinjam karena admin yg nginput
        ]);

        $buku->decrement('stok_tersedia');

        return back()->with('success', 'Catatan peminjaman berhasil ditambahkan.');
    }

    // 3. Proses Persetujuan Booking & Pengembalian Buku
    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        
        // AKSI: ADMIN MENYETUJUI BOOKING (PENDING -> DIPINJAM)
        if ($request->action == 'setujui') {
            $transaksi->update([
                'status'              => 'dipinjam',
                'admin_id'            => Auth::id(), // Set admin yang meng-acc
                'tgl_pinjam'          => Carbon::now(), // Reset argo waktu dari hari ini
                'tgl_kembali_rencana' => Carbon::now()->addDays(7), // +7 Hari dari hari ini
            ]);
            
            return back()->with('success', 'Booking disetujui! Buku fisik telah diserahkan dan masa pinjam mulai dihitung.');
        }

        // AKSI: BUKU DIKEMBALIKAN (DIPINJAM -> KEMBALI)
        if ($request->action == 'kembalikan') {
            $transaksi->update([
                'tgl_kembali_aktual' => Carbon::now(),
                'status'             => 'kembali',
            ]);
            
            // Kembalikan stok buku
            if ($transaksi->buku) {
                $transaksi->buku->increment('stok_tersedia');
            }
            
            return back()->with('success', 'Buku berhasil dikembalikan dan stok ditambahkan kembali!');
        }

        return back();
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\Denda;
use App\Models\Kategori;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        // 1. Widget Statistik Atas
        $totalJudulBuku = Buku::count();
        $bukuBaru       = Buku::whereMonth('created_at', $bulanIni)->whereYear('created_at', $tahunIni)->count();

        $totalAnggota   = User::where('role', 'siswa')->where('status_anggota', 'aktif')->count();
        $anggotaBaru    = User::where('role', 'siswa')->whereMonth('created_at', $bulanIni)->whereYear('created_at', $tahunIni)->count();

        $bukuDipinjam   = Transaksi::whereIn('status', ['dipinjam', 'pending'])->count();

        $totalDendaBulanIni = Denda::whereMonth('created_at', $bulanIni)->whereYear('created_at', $tahunIni)->sum('total_denda');
        $dendaBelumLunas    = Denda::where('status_bayar', 'belum')->count();

        // 2. Data Grafik Peminjaman 7 Hari Terakhir
        $chartData = [];
        $maxPinjam = 1; 
        $totalPeminjaman7Hari = 0;
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            // Hitung transaksi di hari itu
            $count = Transaksi::whereDate('created_at', $date->toDateString())->count();
            $totalPeminjaman7Hari += $count;
            
            $chartData[] = [
                'day'   => $date->locale('id')->isoFormat('DD MMM'), // Format: 22 Apr
                'count' => $count
            ];
            
            if ($count > $maxPinjam) {
                $maxPinjam = $count;
            }
        }

        // [FITUR DEMO] Jika belum ada transaksi sama sekali di 7 hari terakhir, tampilkan data preview
        $isPreview = false;
        if ($totalPeminjaman7Hari == 0) {
            $isPreview = true;
            $dummyCounts = [2, 5, 3, 8, 4, 7, 3]; // Angka buatan agar grafik terlihat hidup
            $maxPinjam = 8;
            foreach($chartData as $index => &$data) {
                $data['count'] = $dummyCounts[$index];
            }
        }

        // 3. Top Kategori
        $topKategoris = Kategori::withCount('bukus')
                                ->having('bukus_count', '>', 0)
                                ->orderByDesc('bukus_count')
                                ->take(4)
                                ->get();

        // 4. Transaksi Terbaru
        $transaksiTerbaru = Transaksi::with(['siswa', 'buku'])
                                     ->latest()
                                     ->take(5)
                                     ->get();

        return view('admin.dashboard', compact(
            'totalJudulBuku', 'bukuBaru',
            'totalAnggota', 'anggotaBaru',
            'bukuDipinjam',
            'totalDendaBulanIni', 'dendaBelumLunas',
            'chartData', 'maxPinjam', 'isPreview',
            'topKategoris',
            'transaksiTerbaru'
        ));
    }
}
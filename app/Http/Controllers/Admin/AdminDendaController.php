<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Denda;
use App\Models\Transaksi; // Wajib import model Transaksi
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDendaController extends Controller
{
    // 1. Tampilkan Halaman & Data Denda
    public function index()
    {
        // Panggil fungsi sinkronisasi otomatis sebelum nampilin data
        // Ini berguna banget buat nangkep perubahan tanggal manual di database saat simulasi
        $this->syncDendaOtomatis();

        // Ambil semua data denda beserta relasi transaksi, siswa, dan bukunya
        $dendas = Denda::with(['transaksi.siswa', 'transaksi.buku'])->latest()->get();

        // Hitung Statistik Widget Atas
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        // Total denda yang di-generate bulan ini (baik lunas maupun belum)
        $totalBulanIni = Denda::whereMonth('created_at', $bulanIni)
                              ->whereYear('created_at', $tahunIni)
                              ->sum('total_denda');

        // Total denda yang statusnya masih 'belum'
        $belumDibayar = Denda::where('status_bayar', 'belum')->sum('total_denda');
        
        // Total denda yang statusnya sudah 'lunas'
        $sudahLunas = Denda::where('status_bayar', 'lunas')->sum('total_denda');

        return view('admin.denda', compact('dendas', 'totalBulanIni', 'belumDibayar', 'sudahLunas'));
    }

    // 2. Proses Pelunasan Denda
    public function update(Request $request, $id)
    {
        $denda = Denda::findOrFail($id);

        // Ubah status jadi lunas dan catat tanggal hari ini
        $denda->update([
            'status_bayar' => 'lunas',
            'tgl_bayar'    => Carbon::now()
        ]);

        return back()->with('success', 'Pembayaran denda berhasil diverifikasi dan ditandai lunas!');
    }

    // 3. Private Function untuk Sinkronisasi Denda Otomatis (Fix untuk Simulasi DB)
    private function syncDendaOtomatis()
    {
        // Set tarif denda per hari (Silakan disesuaikan dengan aturan perpus lu)
        $tarifPerHari = 2000; 

        // Cari transaksi yang sudah dikembalikan dan aktualnya melewati rencana
        $transaksis = Transaksi::whereNotNull('tgl_kembali_aktual')
            ->whereColumn('tgl_kembali_aktual', '>', 'tgl_kembali_rencana')
            ->get();

        // Loop untuk mengecek setiap transaksi yang telat
        foreach ($transaksis as $trx) {
            // Hitung selisih hari telat
            $hariTelat = $trx->tgl_kembali_rencana->diffInDays($trx->tgl_kembali_aktual);

            if ($hariTelat > 0) {
                // Cek apakah denda untuk transaksi ini sudah ada di tabel dendas
                $dendaExist = Denda::where('id_transaksi', $trx->id_transaksi)->first();

                if (!$dendaExist) {
                    // Jika belum ada di tabel denda, otomatis buatkan datanya
                    Denda::create([
                        'id_transaksi'      => $trx->id_transaksi,
                        'jumlah_hari_telat' => $hariTelat,
                        'tarif_per_hari'    => $tarifPerHari,
                        'total_denda'       => $hariTelat * $tarifPerHari,
                        'status_bayar'      => 'belum'
                    ]);
                } elseif ($dendaExist->status_bayar === 'belum') {
                    // Jika sudah ada tapi belum lunas (kasus lu ngubah lagi tanggalnya di DB)
                    // Maka update totalnya agar sinkron dengan perubahan di DB
                    $dendaExist->update([
                        'jumlah_hari_telat' => $hariTelat,
                        'total_denda'       => $hariTelat * $tarifPerHari,
                    ]);
                }
            }
        }
    }
}
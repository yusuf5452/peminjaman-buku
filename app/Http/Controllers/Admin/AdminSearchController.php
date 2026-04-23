<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\User;
use App\Models\Transaksi;

class AdminSearchController extends Controller
{
    public function search(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 2) {
            return response()->json([
                'buku'      => [],
                'anggota'   => [],
                'transaksi' => [],
            ]);
        }

        // Buku
        $buku = Buku::where('judul', 'like', "%{$q}%")
            ->orWhere('pengarang', 'like', "%{$q}%")
            ->orWhere('isbn', 'like', "%{$q}%")
            ->limit(5)
            ->get()
            ->map(function ($b) {
                return [
                    'judul'         => $b->judul,
                    'pengarang'     => $b->pengarang,
                    'stok_tersedia' => $b->stok_tersedia,
                    // Diarahkan ke halaman index karena kita pakai Modal
                    'url'           => route('admin.buku.index') . '?q=' . urlencode($b->judul),
                ];
            });

        // Anggota
        $anggota = User::where('role', 'siswa')
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('nis', 'like', "%{$q}%")
                      ->orWhere('kelas', 'like', "%{$q}%");
            })
            ->limit(5)
            ->get()
            ->map(function ($u) {
                return [
                    'name'   => $u->name,
                    'nis'    => $u->nis,
                    'kelas'  => $u->kelas,
                    'status' => $u->status_anggota,
                    // Diarahkan ke halaman index
                    'url'    => route('admin.anggota.index') . '?q=' . urlencode($u->name),
                ];
            });

        // Transaksi
        $transaksi = Transaksi::with(['buku', 'siswa'])
            ->whereHas('buku', function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%");
            })
            ->orWhereHas('siswa', function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('nis', 'like', "%{$q}%");
            })
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($t) {
                return [
                    'buku'      => $t->buku->judul ?? '-',
                    'anggota'   => $t->siswa->name ?? '-',
                    'status'    => $t->status,
                    'tgl_pinjam'=> \Carbon\Carbon::parse($t->created_at)->format('d M Y'),
                    // Diarahkan ke halaman index
                    'url'       => route('admin.transaksi.index') . '?q=' . urlencode($t->siswa->name ?? ''),
                ];
            });

        return response()->json([
            'buku'      => $buku,
            'anggota'   => $anggota,
            'transaksi' => $transaksi,
        ]);
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBukuController extends Controller
{
    // 1. Tampilkan Data
    public function index()
    {
        // Ambil data buku beserta nama kategorinya (Eager Loading)
        $bukus = Buku::with('kategori')->latest()->get();
        // Ambil data kategori untuk ditampilkan di opsi Dropdown "Tambah/Edit Buku"
        $kategoris = Kategori::all();
        
        return view('admin.buku', compact('bukus', 'kategoris'));
    }

    // 2. Simpan Buku Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori'   => 'required|exists:kategoris,id_kategori',
            'judul'         => 'required|string|max:200',
            'pengarang'     => 'required|string|max:100',
            'penerbit'      => 'required|string|max:100',
            'isbn'          => 'nullable|string|max:20',
            'tahun_terbit'  => 'required|numeric|digits:4',
            'stok_total'    => 'required|numeric|min:1',
            'cover'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validasi file gambar maks 2MB
        ]);

        // Upload Cover jika ada
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // Stok tersedia di awal pasti sama dengan stok total
        $validated['stok_tersedia'] = $validated['stok_total'];

        Buku::create($validated);

        return back()->with('success', 'Buku baru berhasil ditambahkan ke katalog!');
    }

    // 3. Update Buku
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'id_kategori'   => 'required|exists:kategoris,id_kategori',
            'judul'         => 'required|string|max:200',
            'pengarang'     => 'required|string|max:100',
            'penerbit'      => 'required|string|max:100',
            'isbn'          => 'nullable|string|max:20',
            'tahun_terbit'  => 'required|numeric|digits:4',
            'stok_total'    => 'required|numeric|min:1',
            'cover'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Jika upload cover baru
        if ($request->hasFile('cover')) {
            // Hapus file lama jika ada
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // Hitung penyesuaian stok tersedia jika admin mengubah stok total
        $selisih_stok = $validated['stok_total'] - $buku->stok_total;
        $validated['stok_tersedia'] = $buku->stok_tersedia + $selisih_stok;

        // Cegah error jika stok_tersedia malah jadi minus (misal buku lagi dipinjam 5, tapi stok total diubah jadi 2)
        if($validated['stok_tersedia'] < 0) {
            return back()->withErrors(['stok_total' => 'Stok total tidak bisa kurang dari jumlah buku yang sedang dipinjam!']);
        }

        $buku->update($validated);

        return back()->with('success', 'Informasi buku berhasil diperbarui!');
    }

    // 4. Hapus Buku
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        
        // Hapus file gambar fisiknya
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }
        
        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus dari sistem!');
    }
}
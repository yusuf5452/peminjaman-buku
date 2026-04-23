<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AdminKategoriController extends Controller
{
    // 1. READ: Tampilkan halaman beserta data kategorinya
    public function index()
    {
        // Narik semua kategori sekaligus menghitung jumlah buku di tiap kategori (berdasarkan relasi 'bukus')
        $kategoris = Kategori::withCount('bukus')->latest()->get();
        
        return view('admin.kategori', compact('kategoris'));
    }

    // 2. CREATE: Simpan kategori baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:50|unique:kategoris,nama_kategori',
            'deskripsi'     => 'nullable|string'
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi!',
            'nama_kategori.unique'   => 'Kategori ini sudah ada sebelumnya.'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi'     => $request->deskripsi,
        ]);

        // Lempar kembali dengan notif sukses
        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    // 3. UPDATE: Simpan perubahan data kategori
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:50|unique:kategoris,nama_kategori,' . $id . ',id_kategori',
            'deskripsi'     => 'nullable|string'
        ], [
            'nama_kategori.required' => 'Nama kategori tidak boleh kosong!'
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi'     => $request->deskripsi,
        ]);

        return back()->with('success', 'Data kategori berhasil diperbarui!');
    }

    // 4. DELETE: Hapus kategori dari database
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminAnggotaController extends Controller
{
    // 1. READ: Tampilkan daftar anggota (siswa)
    public function index()
    {
        // Hanya ambil user yang role-nya 'siswa'
        $anggotas = User::where('role', 'siswa')->latest()->get();
        return view('admin.anggota', compact('anggotas'));
    }

    // 2. CREATE: Simpan anggota baru
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'email'          => 'required|string|email|max:255|unique:users',
            'username'       => 'required|string|max:50|unique:users',
            'password'       => 'required|string|min:8',
            'nis'            => 'required|string|max:20|unique:users',
            'kelas'          => 'required|string|max:20',
            'status_anggota' => 'required|in:aktif,nonaktif',
        ], [
            'email.unique'    => 'Email sudah terdaftar!',
            'username.unique' => 'Username sudah dipakai, pilih yang lain.',
            'nis.unique'      => 'NIS sudah terdaftar dalam sistem!'
        ]);

        User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'username'       => $request->username,
            'password'       => Hash::make($request->password),
            'role'           => 'siswa',
            'nis'            => $request->nis,
            'kelas'          => $request->kelas,
            'status_anggota' => $request->status_anggota,
            'tgl_daftar'     => Carbon::now(), // Set tanggal otomatis hari ini
        ]);

        return back()->with('success', 'Anggota baru berhasil ditambahkan!');
    }

    // 3. UPDATE: Edit data anggota
    public function update(Request $request, $id)
    {
        $anggota = User::findOrFail($id);

        $rules = [
            'name'           => 'required|string|max:100',
            'email'          => 'required|string|email|max:255|unique:users,email,' . $id,
            'username'       => 'required|string|max:50|unique:users,username,' . $id,
            'nis'            => 'required|string|max:20|unique:users,nis,' . $id,
            'kelas'          => 'required|string|max:20',
            'status_anggota' => 'required|in:aktif,nonaktif',
        ];

        // Validasi password HANYA jika admin mengisi form password (ingin mengubahnya)
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8';
        }

        $request->validate($rules);

        $data = [
            'name'           => $request->name,
            'email'          => $request->email,
            'username'       => $request->username,
            'nis'            => $request->nis,
            'kelas'          => $request->kelas,
            'status_anggota' => $request->status_anggota,
        ];

        // Update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $anggota->update($data);

        return back()->with('success', 'Data anggota berhasil diperbarui!');
    }

    // 4. DELETE: Hapus data anggota
    public function destroy($id)
    {
        $anggota = User::findOrFail($id);
        $anggota->delete();

        return back()->with('success', 'Anggota berhasil dihapus dari sistem!');
    }
}
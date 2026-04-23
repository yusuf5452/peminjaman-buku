@extends('layouts.admin')

@section('title', 'Kelola Anggota')
@section('header_title', 'Kelola Anggota')
@section('header_subtitle', 'Manajemen akun siswa dan anggota perpustakaan')

@section('content')
<style>
  .modal-overlay { display: none; opacity: 0; transition: opacity 0.3s ease; }
  .modal-overlay.active { display: flex; opacity: 1; }
  .modal-box { transform: scale(0.95); transition: transform 0.3s ease; }
  .modal-overlay.active .modal-box { transform: scale(1); }
</style>

<div class="fade-in">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Data Siswa</h2>
            <p class="text-sm text-slate-500 mt-0.5">Total: {{ $anggotas->count() }} Anggota Terdaftar</p>
        </div>
        <button onclick="openModal('modal-tambah')" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
            Tambah Anggota
        </button>
    </div>

    <!-- Data Anggota Kosong -->
    @if($anggotas->isEmpty())
    <div class="bg-white rounded-3xl border-2 border-slate-200 p-8 md:p-12 text-center shadow-sm">
        <div class="w-20 h-20 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">🎓</div>
        <h3 class="font-bold text-slate-900 text-lg">Belum Ada Anggota</h3>
        <p class="text-slate-500 text-sm mt-2 mb-6">Sistem belum memiliki data anggota siswa. Tambahkan secara manual sekarang.</p>
        <button onclick="openModal('modal-tambah')" class="px-6 py-2.5 bg-indigo-50 text-indigo-600 font-semibold rounded-xl hover:bg-indigo-100 transition-colors">Tambah Siswa Baru</button>
    </div>
    @else
    <!-- Tabel Data Anggota -->
    <div class="bg-white rounded-2xl border-2 border-slate-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b-2 border-slate-200 flex gap-3">
            <div class="flex items-center gap-2 bg-slate-50 border-2 border-slate-200 rounded-xl px-4 py-2.5 flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" placeholder="Cari nama / NIS / kelas..." class="bg-transparent text-sm text-slate-600 placeholder-slate-400 outline-none w-full">
            </div>
        </div>
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="text-[11px] text-slate-400 uppercase tracking-wider border-b-2 border-slate-200 bg-slate-50/50">
                    <th class="px-6 py-3 font-semibold">Nama Anggota</th>
                    <th class="px-6 py-3 font-semibold">NIS</th>
                    <th class="px-6 py-3 font-semibold">Kelas</th>
                    <th class="px-6 py-3 font-semibold">Tgl Daftar</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-slate-200">
                @foreach($anggotas as $anggota)
                <tr class="hover:bg-slate-50/60 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-400 to-purple-400 flex items-center justify-center text-white text-xs font-bold shadow-sm">
                                {{ strtoupper(substr($anggota->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-900">{{ $anggota->name }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $anggota->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 font-mono text-xs text-slate-600 font-semibold">{{ $anggota->nis }}</td>
                    <td class="px-6 py-4 text-slate-600 font-medium">{{ $anggota->kelas }}</td>
                    <td class="px-6 py-4 text-slate-500 text-xs">
                        {{ $anggota->tgl_daftar ? \Carbon\Carbon::parse($anggota->tgl_daftar)->format('d M Y') : '-' }}
                    </td>
                    <td class="px-6 py-4">
                        @if($anggota->status_anggota == 'aktif')
                            <span class="bg-emerald-50 text-emerald-600 border-2 border-emerald-200 text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wide">Aktif</span>
                        @else
                            <span class="bg-rose-50 text-rose-600 border-2 border-rose-200 text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wide">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <!-- Tombol Edit -->
                            <button onclick="editAnggota(this)" 
                                data-id="{{ $anggota->id }}"
                                data-name="{{ addslashes($anggota->name) }}"
                                data-email="{{ $anggota->email }}"
                                data-username="{{ $anggota->username }}"
                                data-nis="{{ $anggota->nis }}"
                                data-kelas="{{ $anggota->kelas }}"
                                data-status="{{ $anggota->status_anggota }}"
                                class="p-2 rounded-lg text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                            </button>
                            <!-- Tombol Hapus -->
                            <button onclick="deleteAnggota({{ $anggota->id }})" class="p-2 rounded-lg text-rose-500 hover:bg-rose-50 transition-colors" title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/></svg>
                            </button>

                            <!-- Form Delete Tersembunyi -->
                            <form id="delete-form-{{ $anggota->id }}" action="{{ route('admin.anggota.destroy', $anggota->id) }}" method="POST" class="hidden">
                                @csrf @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<!-- ════════ MODAL TAMBAH ANGGOTA ════════ -->
<div id="modal-tambah" class="modal-overlay fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] items-center justify-center p-4">
    <div class="modal-box bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        <form action="{{ route('admin.anggota.store') }}" method="POST" class="flex flex-col h-full">
            @csrf
            <div class="px-6 py-5 border-b-2 border-slate-200 flex justify-between items-center bg-slate-50/50 flex-shrink-0">
                <h3 class="font-bold text-slate-900 text-lg">Tambah Siswa / Anggota Baru</h3>
                <button type="button" onclick="closeModal('modal-tambah')" class="text-slate-400 hover:text-rose-500 bg-white p-1 rounded-md shadow-sm border border-slate-200">✕</button>
            </div>
            
            <div class="p-6 overflow-y-auto space-y-5">
                <!-- Info Akun -->
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Informasi Akun Login</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white" placeholder="Sesuai KTP/Kartu Pelajar">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Email Aktif <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white" placeholder="siswa@sekolah.id">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Email Login <span class="text-rose-500">*</span></label>
                            <input type="text" name="username" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white" placeholder="Tanpa spasi">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Password Sementara <span class="text-rose-500">*</span></label>
                            <input type="password" name="password" required minlength="8" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white" placeholder="Min. 8 karakter">
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <!-- Detail Siswa -->
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Detail Identitas Siswa</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">No. Induk (NIS) <span class="text-rose-500">*</span></label>
                            <input type="text" name="nis" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white" placeholder="Cth: 2024001">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Kelas <span class="text-rose-500">*</span></label>
                            <input type="text" name="kelas" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white" placeholder="Cth: XII-RPL">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Status Anggota</label>
                            <select name="status_anggota" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white">
                                <option value="aktif">Aktif Meminjam</option>
                                <option value="nonaktif">Akun Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-6 py-4 border-t-2 border-slate-200 bg-slate-50/50 flex justify-end gap-3 flex-shrink-0">
                <button type="button" onclick="closeModal('modal-tambah')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">Simpan Anggota</button>
            </div>
        </form>
    </div>
</div>

<!-- ════════ MODAL EDIT ANGGOTA ════════ -->
<div id="modal-edit" class="modal-overlay fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] items-center justify-center p-4">
    <div class="modal-box bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        <form id="form-edit" method="POST" class="flex flex-col h-full">
            @csrf @method('PUT')
            <div class="px-6 py-5 border-b-2 border-slate-200 flex justify-between items-center bg-slate-50/50 flex-shrink-0">
                <h3 class="font-bold text-slate-900 text-lg">Edit Data Anggota</h3>
                <button type="button" onclick="closeModal('modal-edit')" class="text-slate-400 hover:text-rose-500 bg-white p-1 rounded-md shadow-sm border border-slate-200">✕</button>
            </div>
            
            <div class="p-6 overflow-y-auto space-y-5">
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Informasi Akun Login</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" id="e_name" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Email Aktif <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" id="e_email" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Username Login <span class="text-rose-500">*</span></label>
                            <input type="text" name="username" id="e_username" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Ganti Password</label>
                            <input type="password" name="password" minlength="8" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white" placeholder="Isi untuk ganti baru">
                            <p class="text-[10px] text-slate-400 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Detail Identitas Siswa</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">No. Induk (NIS) <span class="text-rose-500">*</span></label>
                            <input type="text" name="nis" id="e_nis" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Kelas <span class="text-rose-500">*</span></label>
                            <input type="text" name="kelas" id="e_kelas" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Status Anggota</label>
                            <select name="status_anggota" id="e_status" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-6 py-4 border-t-2 border-slate-200 bg-slate-50/50 flex justify-end gap-3 flex-shrink-0">
                <button type="button" onclick="closeModal('modal-edit')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ════════ SCRIPTS ════════ -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    // Lempar data ke form Edit
    function editAnggota(btn) {
        const id = btn.getAttribute('data-id');
        document.getElementById('e_name').value = btn.getAttribute('data-name');
        document.getElementById('e_email').value = btn.getAttribute('data-email');
        document.getElementById('e_username').value = btn.getAttribute('data-username');
        document.getElementById('e_nis').value = btn.getAttribute('data-nis');
        document.getElementById('e_kelas').value = btn.getAttribute('data-kelas');
        document.getElementById('e_status').value = btn.getAttribute('data-status');

        // Ubah URL action ke user id yang bersangkutan
        document.getElementById('form-edit').action = "{{ url('admin/anggota') }}/" + id;
        openModal('modal-edit');
    }

    // Fungsi Hapus Anggota dengan SweetAlert
    function deleteAnggota(id) {
        Swal.fire({
            title: 'Hapus Anggota?',
            text: "Akun siswa beserta riwayat loginnya akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl font-bold px-5 py-2.5', cancelButton: 'rounded-xl font-bold px-5 py-2.5 mr-3' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    // Flash Messages Session dari Laravel
    document.addEventListener("DOMContentLoaded", function() {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#4f46e5',
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl font-bold px-6' }
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Memproses',
                html: '{!! implode("<br>", $errors->all()) !!}',
                confirmButtonColor: '#4f46e5',
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl font-bold px-6' }
            });
        @endif
    });
</script>
@endsection
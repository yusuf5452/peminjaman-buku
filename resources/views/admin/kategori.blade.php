@extends('layouts.admin')

@section('title', 'Kategori Buku')
@section('header_title', 'Kategori Buku')
@section('header_subtitle', 'Pengelompokan genre koleksi buku perpustakaan')

@section('content')
<!-- Tambahan CSS Khusus Modal (Biar Animasinya Mulus) -->
<style>
  .modal-overlay { display: none; opacity: 0; transition: opacity 0.3s ease; }
  .modal-overlay.active { display: flex; opacity: 1; }
  .modal-box { transform: scale(0.95); transition: transform 0.3s ease; }
  .modal-overlay.active .modal-box { transform: scale(1); }
</style>

<div class="fade-in">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-900">List Kategori</h2>
            <p class="text-sm text-slate-500 mt-1">Total: {{ $kategoris->count() }} Kategori</p>
        </div>
        <!-- Tombol Buka Modal Tambah -->
        <button onclick="openModal('modal-tambah')" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
            Tambah Kategori
        </button>
    </div>

    <!-- Data Kategori Kosong -->
    @if($kategoris->isEmpty())
    <div class="bg-white rounded-3xl border-2 border-slate-200 p-8 md:p-12 text-center shadow-sm">
        <div class="w-20 h-20 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">🏷️</div>
        <h3 class="font-bold text-slate-900 text-lg">Belum ada kategori</h3>
        <p class="text-slate-500 text-sm mt-2 mb-6">Mulai tambahkan kategori pertama Anda untuk mengelompokkan buku.</p>
        <button onclick="openModal('modal-tambah')" class="px-6 py-2.5 bg-indigo-50 text-indigo-600 font-semibold rounded-xl hover:bg-indigo-100 transition-colors">Tambah Sekarang</button>
    </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($kategoris as $kategori)
            <!-- Styling warna warni yang diulang secara urut -->
            @php
                $styles = [
                    ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'border-indigo-200', 'hover_border' => 'hover:border-indigo-300', 'hover_shadow' => 'hover:shadow-indigo-50'],
                    ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'border' => 'border-purple-200', 'hover_border' => 'hover:border-purple-300', 'hover_shadow' => 'hover:shadow-purple-50'],
                    ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-200', 'hover_border' => 'hover:border-emerald-300', 'hover_shadow' => 'hover:shadow-emerald-50'],
                    ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'border' => 'border-rose-200', 'hover_border' => 'hover:border-rose-300', 'hover_shadow' => 'hover:shadow-rose-50'],
                ];
                $style = $styles[$loop->index % 4];
            @endphp

            <div class="bg-white rounded-2xl border-2 {{ $style['border'] }} p-5 {{ $style['hover_border'] }} hover:shadow-lg {{ $style['hover_shadow'] }} transition-all group flex flex-col">
                <div class="w-12 h-12 {{ $style['bg'] }} rounded-xl flex items-center justify-center {{ $style['text'] }} text-xl mb-4 group-hover:scale-110 transition-transform">🏷️</div>
                <h4 class="font-bold text-slate-900 text-lg mb-1 line-clamp-1" title="{{ $kategori->nama_kategori }}">{{ $kategori->nama_kategori }}</h4>
                <p class="text-xs text-slate-400 mb-4 line-clamp-2 flex-grow min-h-[2rem]">
                    {{ $kategori->deskripsi ?: 'Tidak ada deskripsi.' }}
                </p>
                <div class="flex items-center justify-between mt-auto pt-4 border-t-2 {{ str_replace('border-', 'border-t-2 ', $style['border']) }}">
                    <span class="text-sm font-bold {{ $style['text'] }}">{{ $kategori->bukus_count }} buku</span>
                    
                    <div class="flex gap-1">
                        <!-- Tombol Edit -->
                        <button onclick="editKategori('{{ $kategori->id_kategori }}', '{{ addslashes($kategori->nama_kategori) }}', '{{ addslashes($kategori->deskripsi) }}')" class="p-2 rounded-lg text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                        </button>
                        <!-- Tombol Hapus -->
                        <button onclick="deleteKategori({{ $kategori->id_kategori }})" class="p-2 rounded-lg text-rose-500 hover:bg-rose-50 transition-colors" title="Hapus">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/></svg>
                        </button>

                        <!-- Form Delete (Tersembunyi) -->
                        <form id="delete-form-{{ $kategori->id_kategori }}" action="{{ route('admin.kategori.destroy', $kategori->id_kategori) }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- ════════ MODAL TAMBAH KATEGORI ════════ -->
<div id="modal-tambah" class="modal-overlay fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] items-center justify-center p-4">
    <div class="modal-box bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden flex flex-col">
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            <div class="px-6 py-5 border-b-2 border-slate-200 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-bold text-slate-900 text-lg">Tambah Kategori Baru</h3>
                <button type="button" onclick="closeModal('modal-tambah')" class="text-slate-400 hover:text-rose-500 bg-white p-1 rounded-md shadow-sm border border-slate-200">✕</button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_kategori" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-colors" placeholder="Misal: Fiksi Sastra">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="3" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-colors resize-none" placeholder="Jelaskan sedikit tentang kategori ini..."></textarea>
                </div>
            </div>
            <div class="px-6 py-4 border-t-2 border-slate-200 bg-slate-50/50 flex justify-end gap-3">
                <button type="button" onclick="closeModal('modal-tambah')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- ════════ MODAL EDIT KATEGORI ════════ -->
<div id="modal-edit" class="modal-overlay fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] items-center justify-center p-4">
    <div class="modal-box bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden flex flex-col">
        <!-- Form action akan diisi lewat JS -->
        <form id="form-edit" method="POST">
            @csrf
            @method('PUT')
            <div class="px-6 py-5 border-b-2 border-slate-200 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-bold text-slate-900 text-lg">Edit Kategori</h3>
                <button type="button" onclick="closeModal('modal-edit')" class="text-slate-400 hover:text-rose-500 bg-white p-1 rounded-md shadow-sm border border-slate-200">✕</button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_kategori" id="edit-nama" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                    <textarea name="deskripsi" id="edit-deskripsi" rows="3" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-colors resize-none"></textarea>
                </div>
            </div>
            <div class="px-6 py-4 border-t-2 border-slate-200 bg-slate-50/50 flex justify-end gap-3">
                <button type="button" onclick="closeModal('modal-edit')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ════════ SCRIPTS UNTUK SWEETALERT & MODAL ════════ -->
<!-- Panggil SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // FUNGSI MODAL
    function openModal(id) {
        document.getElementById(id).classList.add('active');
    }
    
    function closeModal(id) {
        document.getElementById(id).classList.remove('active');
    }

    // Modal Edit dinamis dilempar data dari parameter button
    function editKategori(id, nama, deskripsi) {
        // Isi inputan modal sesuai data yang di-klik
        document.getElementById('edit-nama').value = nama;
        document.getElementById('edit-deskripsi').value = deskripsi;
        
        // Buat url action dinamis berdasarkan ID
        // Note: di Laravel, URL aslinya itu /admin/kategori/{id}
        let url = "{{ url('admin/kategori') }}/" + id;
        document.getElementById('form-edit').action = url;
        
        openModal('modal-edit');
    }

    // FUNGSI SWEETALERT UNTUK DELETE
    function deleteKategori(id) {
        Swal.fire({
            title: 'Hapus Kategori?',
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48', // rose-600
            cancelButtonColor: '#94a3b8',  // slate-400
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-3xl',
                confirmButton: 'rounded-xl px-5 py-2.5 font-bold',
                cancelButton: 'rounded-xl px-5 py-2.5 font-bold mr-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Eksekusi form delete tersembunyi
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    // SWEETALERT FLASH MESSAGES (Dari Controller)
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

        // Kalau validasi controller gagal
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan',
                html: '{!! implode("<br>", $errors->all()) !!}',
                confirmButtonColor: '#4f46e5',
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl font-bold px-6' }
            });
        @endif
    });
</script>
@endsection
@extends('layouts.admin')

@section('title', 'Kelola Buku')
@section('header_title', 'Kelola Buku')
@section('header_subtitle', 'Tambah, edit, dan pantau stok buku perpustakaan')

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
            <h2 class="text-xl font-bold text-slate-900">Koleksi Buku</h2>
            <p class="text-sm text-slate-500 mt-0.5">Total: {{ $bukus->count() }} Judul Buku Tersedia</p>
        </div>
        <button onclick="openModal('modal-tambah')" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
            Tambah Buku
        </button>
    </div>

    <!-- Data Kosong -->
    @if($bukus->isEmpty())
    <div class="bg-white rounded-3xl border-2 border-slate-200 p-8 md:p-12 text-center shadow-sm">
        <div class="w-20 h-20 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">📚</div>
        <h3 class="font-bold text-slate-900 text-lg">Katalog Kosong</h3>
        <p class="text-slate-500 text-sm mt-2 mb-6">Belum ada buku yang ditambahkan ke dalam sistem.</p>
        <button onclick="openModal('modal-tambah')" class="px-6 py-2.5 bg-indigo-50 text-indigo-600 font-semibold rounded-xl hover:bg-indigo-100 transition-colors">Tambah Buku Pertama</button>
    </div>
    @else
    <!-- Table Data Buku -->
    <div class="bg-white rounded-2xl border-2 border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="text-[11px] text-slate-400 uppercase tracking-wider border-b-2 border-slate-200 bg-slate-50/50">
                    <th class="px-6 py-4 font-semibold">Detail Buku</th>
                    <th class="px-6 py-4 font-semibold">Kategori</th>
                    <th class="px-6 py-4 font-semibold">Tahun / ISBN</th>
                    <th class="px-6 py-4 font-semibold">Stok (Sedia/Total)</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-slate-200">
                @foreach($bukus as $buku)
                <tr class="hover:bg-slate-50/60 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-20 rounded-md overflow-hidden bg-slate-100 border-2 border-slate-200 flex-shrink-0 shadow-sm relative">
                                @if($buku->cover)
                                    <img src="{{ asset('storage/' . $buku->cover) }}" class="w-full h-full object-cover">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(substr($buku->judul, 0, 2)) }}&background=e2e8f0&color=64748b&size=200&font-size=0.3" class="w-full h-full object-cover opacity-60">
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-slate-900 text-base line-clamp-1" title="{{ $buku->judul }}">{{ $buku->judul }}</p>
                                <p class="text-xs text-slate-500 mt-1">Oleh: <span class="font-medium text-slate-700">{{ $buku->pengarang }}</span></p>
                                <p class="text-[10px] text-slate-400 mt-0.5">Penerbit: {{ $buku->penerbit }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-indigo-50 text-indigo-600 text-[11px] font-bold px-2.5 py-1 rounded-lg border-2 border-indigo-200">
                            {{ $buku->kategori ? $buku->kategori->nama_kategori : 'Tanpa Kategori' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-700">{{ $buku->tahun_terbit }}</p>
                        <p class="text-[11px] font-mono text-slate-400 mt-0.5">{{ $buku->isbn ?? '-' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold {{ $buku->stok_tersedia > 0 ? 'text-emerald-600' : 'text-rose-500' }}">
                                {{ $buku->stok_tersedia }}
                            </span>
                            <span class="text-xs text-slate-400">/ {{ $buku->stok_total }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            
                            <!-- 1. Tombol Detail (Mata) -->
                            <button onclick="detailBuku(this)" 
                                data-cover="{{ $buku->cover ? asset('storage/' . $buku->cover) : 'https://ui-avatars.com/api/?name='.urlencode(substr($buku->judul, 0, 2)).'&background=e2e8f0&color=64748b&size=400&font-size=0.3' }}"
                                data-judul="{{ addslashes($buku->judul) }}"
                                data-kategori="{{ $buku->kategori ? $buku->kategori->nama_kategori : 'Tanpa Kategori' }}"
                                data-pengarang="{{ addslashes($buku->pengarang) }}"
                                data-penerbit="{{ addslashes($buku->penerbit) }}"
                                data-isbn="{{ $buku->isbn ?? '-' }}"
                                data-tahun="{{ $buku->tahun_terbit }}"
                                data-stok="{{ $buku->stok_total }}"
                                data-sedia="{{ $buku->stok_tersedia }}"
                                class="p-2 rounded-lg text-sky-600 hover:bg-sky-50 transition-colors" title="Detail">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>

                            <!-- 2. Tombol Edit -->
                            <button onclick="editBuku(this)" 
                                data-id="{{ $buku->id_buku }}"
                                data-judul="{{ addslashes($buku->judul) }}"
                                data-kategori="{{ $buku->id_kategori }}"
                                data-pengarang="{{ addslashes($buku->pengarang) }}"
                                data-penerbit="{{ addslashes($buku->penerbit) }}"
                                data-isbn="{{ $buku->isbn }}"
                                data-tahun="{{ $buku->tahun_terbit }}"
                                data-stok="{{ $buku->stok_total }}"
                                class="p-2 rounded-lg text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                            </button>

                            <!-- 3. Tombol Hapus -->
                            <button onclick="deleteBuku({{ $buku->id_buku }})" class="p-2 rounded-lg text-rose-500 hover:bg-rose-50 transition-colors" title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/></svg>
                            </button>

                            <!-- Form Delete Tersembunyi -->
                            <form id="delete-form-{{ $buku->id_buku }}" action="{{ route('admin.buku.destroy', $buku->id_buku) }}" method="POST" class="hidden">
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

<!-- ════════ MODAL DETAIL BUKU ════════ -->
<div id="modal-detail" class="modal-overlay fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] items-center justify-center p-4">
    <div class="modal-box bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 flex-shrink-0">
            <h3 class="font-bold text-slate-900 text-lg">Informasi Detail Buku</h3>
            <button type="button" onclick="closeModal('modal-detail')" class="text-slate-400 hover:text-rose-500 bg-white p-1 rounded-md shadow-sm border border-slate-200 transition-colors">✕</button>
        </div>
            <div class="p-6 overflow-y-auto">
            <div class="flex flex-col sm:flex-row gap-6 items-start">
                <!-- Cover Besar -->
                <div class="w-full sm:w-36 h-48 sm:h-52 rounded-xl overflow-hidden bg-slate-100 border-2 border-slate-200 flex-shrink-0 shadow-md">
                    <img id="d_cover" src="" class="w-full h-full object-cover">
                </div>
                <!-- Data Teks -->
                <div class="flex-1 space-y-4 w-full">
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Judul Buku</p>
                        <p id="d_judul" class="font-extrabold text-slate-900 text-xl leading-snug"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Pengarang</p>
                            <p id="d_pengarang" class="font-medium text-slate-700 text-sm"></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Penerbit</p>
                            <p id="d_penerbit" class="font-medium text-slate-700 text-sm"></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Kategori</p>
                            <span id="d_kategori" class="bg-indigo-50 text-indigo-600 text-xs font-bold px-2.5 py-1 rounded-lg border-2 border-indigo-200 inline-block"></span>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Tahun / ISBN</p>
                            <p class="font-medium text-slate-700 text-sm"><span id="d_tahun"></span> <span class="text-slate-300 font-normal">|</span> <span id="d_isbn" class="font-mono text-xs"></span></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Bar Status Stok Bawah -->
            <div class="mt-6 pt-5 border-t-2 border-slate-200">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-3">Status Ketersediaan</p>
                <div class="flex items-center gap-3">
                    <div class="bg-emerald-50 border-2 border-emerald-200 rounded-xl px-4 py-3 flex-1 text-center">
                        <p class="text-xs text-emerald-600 font-semibold mb-0.5">Stok Tersedia</p>
                        <p id="d_sedia" class="font-extrabold text-emerald-700 text-2xl"></p>
                    </div>
                    <div class="bg-slate-50 border-2 border-slate-200 rounded-xl px-4 py-3 flex-1 text-center">
                        <p class="text-xs text-slate-500 font-semibold mb-0.5">Total Keseluruhan</p>
                        <p id="d_total" class="font-extrabold text-slate-700 text-2xl"></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t-2 border-slate-200 bg-slate-50/50 flex justify-end flex-shrink-0">
            <button type="button" onclick="closeModal('modal-detail')" class="px-6 py-2.5 rounded-xl text-sm font-bold text-slate-700 bg-white border border-slate-300 hover:bg-slate-100 shadow-sm transition-all">Tutup Jendela</button>
        </div>
    </div>
</div>

<!-- ════════ MODAL TAMBAH BUKU ════════ -->
<div id="modal-tambah" class="modal-overlay fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] items-center justify-center p-4">
    <div class="modal-box bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col h-full">
            @csrf
            <div class="px-6 py-5 border-b-2 border-slate-200 flex justify-between items-center bg-slate-50/50 flex-shrink-0">
                <h3 class="font-bold text-slate-900 text-lg">Tambah Buku Baru</h3>
                <button type="button" onclick="closeModal('modal-tambah')" class="text-slate-400 hover:text-rose-500 bg-white p-1 rounded-md shadow-sm border border-slate-200">✕</button>
            </div>
            
            <div class="p-6 overflow-y-auto space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Judul -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Judul Buku <span class="text-rose-500">*</span></label>
                        <input type="text" name="judul" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-colors" placeholder="Misal: Bumi Manusia">
                    </div>
                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                        <select name="id_kategori" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-colors">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Pengarang -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Pengarang <span class="text-rose-500">*</span></label>
                        <input type="text" name="pengarang" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white" placeholder="Nama Penulis">
                    </div>
                    <!-- Penerbit -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Penerbit <span class="text-rose-500">*</span></label>
                        <input type="text" name="penerbit" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white">
                    </div>
                    <!-- ISBN -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">ISBN</label>
                        <input type="text" name="isbn" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white" placeholder="Opsional">
                    </div>
                    <!-- Tahun & Stok -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Tahun <span class="text-rose-500">*</span></label>
                            <input type="number" name="tahun_terbit" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white" placeholder="YYYY">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Stok Awal <span class="text-rose-500">*</span></label>
                            <input type="number" name="stok_total" required min="1" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white" placeholder="0">
                        </div>
                    </div>
                    <!-- Upload Cover -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Cover Buku (Gambar)</label>
                        <input type="file" name="cover" accept="image/*" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-2 text-sm outline-none focus:border-indigo-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                    </div>
                </div>
            </div>
            
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex justify-end gap-3 flex-shrink-0">
                <button type="button" onclick="closeModal('modal-tambah')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">Simpan Buku</button>
            </div>
        </form>
    </div>
</div>

<!-- ════════ MODAL EDIT BUKU ════════ -->
<div id="modal-edit" class="modal-overlay fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] items-center justify-center p-4">
    <div class="modal-box bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        <form id="form-edit" method="POST" enctype="multipart/form-data" class="flex flex-col h-full">
            @csrf @method('PUT')
            <div class="px-6 py-5 border-b-2 border-slate-200 flex justify-between items-center bg-slate-50/50 flex-shrink-0">
                <h3 class="font-bold text-slate-900 text-lg">Edit Data Buku</h3>
                <button type="button" onclick="closeModal('modal-edit')" class="text-slate-400 hover:text-rose-500 bg-white p-1 rounded-md shadow-sm border border-slate-200">✕</button>
            </div>
            
            <div class="p-6 overflow-y-auto space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Judul Buku <span class="text-rose-500">*</span></label>
                        <input type="text" name="judul" id="e_judul" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                        <select name="id_kategori" id="e_kategori" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Pengarang <span class="text-rose-500">*</span></label>
                        <input type="text" name="pengarang" id="e_pengarang" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Penerbit <span class="text-rose-500">*</span></label>
                        <input type="text" name="penerbit" id="e_penerbit" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">ISBN</label>
                        <input type="text" name="isbn" id="e_isbn" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Tahun <span class="text-rose-500">*</span></label>
                            <input type="number" name="tahun_terbit" id="e_tahun" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Total Stok <span class="text-rose-500">*</span></label>
                            <input type="number" name="stok_total" id="e_stok" required min="1" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm focus:bg-white">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Ganti Cover</label>
                        <input type="file" name="cover" accept="image/*" class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                        <p class="text-[10px] text-slate-400 mt-1">Abaikan jika tidak ingin mengganti cover lama.</p>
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

    // FUNGSI UNTUK MODAL DETAIL BUKU (BARU)
    function detailBuku(btn) {
        document.getElementById('d_cover').src = btn.getAttribute('data-cover');
        document.getElementById('d_judul').innerText = btn.getAttribute('data-judul');
        document.getElementById('d_kategori').innerText = btn.getAttribute('data-kategori');
        document.getElementById('d_pengarang').innerText = btn.getAttribute('data-pengarang');
        document.getElementById('d_penerbit').innerText = btn.getAttribute('data-penerbit');
        document.getElementById('d_isbn').innerText = btn.getAttribute('data-isbn');
        document.getElementById('d_tahun').innerText = btn.getAttribute('data-tahun');
        document.getElementById('d_total').innerText = btn.getAttribute('data-stok');
        
        let sedia = btn.getAttribute('data-sedia');
        let elSedia = document.getElementById('d_sedia');
        elSedia.innerText = sedia;
        
        // Ubah warna indikator jika stok habis
        if(parseInt(sedia) === 0) {
            elSedia.classList.replace('text-emerald-700', 'text-rose-600');
            elSedia.parentElement.classList.replace('bg-emerald-50', 'bg-rose-50');
            elSedia.parentElement.classList.replace('border-emerald-100', 'border-rose-100');
            elSedia.previousElementSibling.innerText = "Stok Habis";
            elSedia.previousElementSibling.classList.replace('text-emerald-600', 'text-rose-500');
        } else {
            elSedia.classList.replace('text-rose-600', 'text-emerald-700');
            elSedia.parentElement.classList.replace('bg-rose-50', 'bg-emerald-50');
            elSedia.parentElement.classList.replace('border-rose-100', 'border-emerald-100');
            elSedia.previousElementSibling.innerText = "Stok Tersedia";
            elSedia.previousElementSibling.classList.replace('text-rose-500', 'text-emerald-600');
        }

        openModal('modal-detail');
    }

    // Fungsi Melempar Data ke Form Edit
    function editBuku(btn) {
        const id = btn.getAttribute('data-id');
        document.getElementById('e_judul').value = btn.getAttribute('data-judul');
        document.getElementById('e_kategori').value = btn.getAttribute('data-kategori');
        document.getElementById('e_pengarang').value = btn.getAttribute('data-pengarang');
        document.getElementById('e_penerbit').value = btn.getAttribute('data-penerbit');
        document.getElementById('e_isbn').value = btn.getAttribute('data-isbn');
        document.getElementById('e_tahun').value = btn.getAttribute('data-tahun');
        document.getElementById('e_stok').value = btn.getAttribute('data-stok');

        // Set action url
        document.getElementById('form-edit').action = "{{ url('admin/buku') }}/" + id;
        openModal('modal-edit');
    }

    // Fungsi Delete SweetAlert
    function deleteBuku(id) {
        Swal.fire({
            title: 'Hapus Buku?',
            text: "Data buku dan gambar cover akan dihapus permanen!",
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

    // Flash Messages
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
                title: 'Validasi Gagal',
                html: '{!! implode("<br>", $errors->all()) !!}',
                confirmButtonColor: '#4f46e5',
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl font-bold px-6' }
            });
        @endif
    });
</script>
@endsection
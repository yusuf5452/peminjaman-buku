@extends('layouts.admin')

@section('title', 'Data Transaksi')
@section('header_title', 'Manajemen Transaksi')
@section('header_subtitle', 'Pantau aktivitas sirkulasi dan pengembalian')

@section('content')
<style>
  .modal-overlay { display: none; opacity: 0; transition: opacity 0.3s ease; }
  .modal-overlay.active { display: flex; opacity: 1; }
  .modal-box { transform: scale(0.95); transition: transform 0.3s ease; }
  .modal-overlay.active .modal-box { transform: scale(1); }
</style>

<div class="fade-in">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Histori Peminjaman</h2>
        </div>
        <button onclick="openModal('modal-tambah')" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
            Catat Peminjaman
        </button>
    </div>

    <!-- Alert Notifikasi Terlambat -->
    @if($terlambatCount > 0)
    <div class="bg-rose-50 border-2 border-rose-300 rounded-2xl p-4 mb-4 flex items-start gap-3">
        <div class="w-8 h-8 bg-rose-100 rounded-xl flex items-center justify-center text-rose-600 flex-shrink-0 mt-0.5 animate-pulse">⚠️</div>
        <div>
            <p class="text-sm font-bold text-rose-700">{{ $terlambatCount }} Peminjaman Terlambat!</p>
            <p class="text-xs text-rose-500 mt-0.5">Ada peminjaman yang telah melewati batas tanggal pengembalian dan belum diselesaikan.</p>
        </div>
    </div>
    @endif

    <!-- Data Transaksi Kosong -->
    @if($transaksis->isEmpty())
    <div class="bg-white rounded-3xl border-2 border-slate-200 p-8 md:p-12 text-center shadow-sm">
        <div class="w-20 h-20 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">🔄</div>
        <h3 class="font-bold text-slate-900 text-lg">Belum Ada Transaksi</h3>
        <p class="text-slate-500 text-sm mt-2 mb-6">Belum ada aktivitas peminjaman buku yang tercatat di sistem.</p>
        <button onclick="openModal('modal-tambah')" class="px-6 py-2.5 bg-indigo-50 text-indigo-600 font-semibold rounded-xl hover:bg-indigo-100 transition-colors">Buat Transaksi Baru</button>
    </div>
    @else
    <!-- Tabel Data Transaksi -->
    <div class="bg-white rounded-2xl border-2 border-slate-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b-2 border-slate-200 flex flex-wrap gap-3">
            <div class="flex items-center gap-2 bg-slate-50 border-2 border-slate-200 rounded-xl px-4 py-2.5 flex-1 min-w-48">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" placeholder="Cari Anggota / Judul Buku..." class="bg-transparent text-sm text-slate-600 placeholder-slate-400 outline-none w-full">
            </div>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-[11px] text-slate-400 uppercase tracking-wider border-b-2 border-slate-200 bg-slate-50/50">
                    <th class="px-6 py-3 font-semibold">ID / Admin</th>
                    <th class="px-6 py-3 font-semibold">Anggota</th>
                    <th class="px-6 py-3 font-semibold">Buku</th>
                    <th class="px-6 py-3 font-semibold">Waktu Pinjam</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-slate-200">
                @foreach($transaksis as $trx)
                
                @php
                    $isTerlambat = false;
                    if($trx->status == 'dipinjam') {
                        $batasKembali = \Carbon\Carbon::parse($trx->tgl_kembali_rencana)->startOfDay();
                        $hariIni = \Carbon\Carbon::now()->startOfDay();
                        if($hariIni->gt($batasKembali)) {
                            $isTerlambat = true;
                        }
                    }
                @endphp

                <!-- Baris Highlight Jika Pending atau Terlambat -->
                <tr class="hover:bg-slate-50 transition-colors {{ $isTerlambat ? 'bg-rose-50/20' : ($trx->status == 'pending' ? 'bg-amber-50/20' : '') }}">
                    <td class="px-6 py-3.5">
                        <p class="font-mono text-xs font-bold text-slate-500">#TRX-{{ str_pad($trx->id_transaksi, 3, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-[10px] text-slate-400 mt-1">Oleh: {{ $trx->admin->name ?? 'Sistem' }}</p>
                    </td>
                    <td class="px-6 py-3.5">
                        <p class="font-bold {{ $isTerlambat ? 'text-rose-600' : 'text-slate-900' }} line-clamp-1">{{ $trx->siswa->name ?? 'Anggota Dihapus' }}</p>
                        <p class="text-xs text-slate-400">{{ $trx->siswa->kelas ?? '-' }}</p>
                    </td>
                    <td class="px-6 py-3.5">
                        <p class="text-slate-700 font-medium line-clamp-1" title="{{ $trx->buku->judul ?? '' }}">{{ $trx->buku->judul ?? 'Buku Dihapus' }}</p>
                    </td>
                    <td class="px-6 py-3.5">
                        <div class="text-xs">
                            @if($trx->status == 'pending')
                                <p class="text-amber-600 font-bold">Booking: {{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y - H:i') }}</p>
                                <p class="text-slate-400">Belum diserahkan</p>
                            @else
                                <p class="text-slate-500 mb-0.5"><span class="font-semibold">Pinjam:</span> {{ \Carbon\Carbon::parse($trx->tgl_pinjam)->format('d M Y') }}</p>
                                @if($trx->status == 'kembali' && $trx->tgl_kembali_aktual)
                                    <p class="text-emerald-600"><span class="font-semibold">Dikembalikan:</span> {{ \Carbon\Carbon::parse($trx->tgl_kembali_aktual)->format('d M Y') }}</p>
                                @else
                                    <p class="{{ $isTerlambat ? 'text-rose-500 font-bold' : 'text-slate-500' }}"><span class="font-semibold">Batas:</span> {{ \Carbon\Carbon::parse($trx->tgl_kembali_rencana)->format('d M Y') }} {{ $isTerlambat ? '⚠' : '' }}</p>
                                @endif
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-3.5">
                        @if($trx->status == 'kembali')
                            <span class="bg-emerald-50 text-emerald-600 border-2 border-emerald-200 text-[10px] font-bold px-2.5 py-1 rounded-lg">Selesai</span>
                        @elseif($trx->status == 'pending')
                            <span class="bg-amber-50 text-amber-600 border-2 border-amber-200 text-[10px] font-bold px-2.5 py-1 rounded-lg animate-pulse">Booking</span>
                        @elseif($isTerlambat)
                            <span class="bg-rose-50 text-rose-600 border-2 border-rose-200 text-[10px] font-bold px-2.5 py-1 rounded-lg">Terlambat</span>
                        @else
                            <span class="bg-blue-50 text-blue-600 border-2 border-blue-200 text-[10px] font-bold px-2.5 py-1 rounded-lg">Dipinjam</span>
                        @endif
                    </td>
                    <td class="px-6 py-3.5 text-right">
                        @if($trx->status == 'kembali')
                            <span class="text-[11px] font-bold text-slate-300">✓ Tuntas</span>
                        @elseif($trx->status == 'pending')
                            <!-- Tombol Setujui Booking -->
                            <form id="approve-form-{{ $trx->id_transaksi }}" action="{{ route('admin.transaksi.update', $trx->id_transaksi) }}" method="POST" class="hidden">
                                @csrf @method('PUT')
                                <input type="hidden" name="action" value="setujui">
                            </form>
                            <button type="button" onclick="confirmSetujui({{ $trx->id_transaksi }}, '{{ $trx->siswa->name }}')" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg transition-colors shadow-sm">
                                Setujui Booking
                            </button>
                        @else
                            <!-- Tombol Kembalikan Buku -->
                            <form id="return-form-{{ $trx->id_transaksi }}" action="{{ route('admin.transaksi.update', $trx->id_transaksi) }}" method="POST" class="hidden">
                                @csrf @method('PUT')
                                <input type="hidden" name="action" value="kembalikan">
                            </form>
                            <button type="button" onclick="confirmKembali({{ $trx->id_transaksi }}, {{ $isTerlambat ? 'true' : 'false' }})" class="px-3 py-1.5 {{ $isTerlambat ? 'bg-rose-600 hover:bg-rose-700' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white text-xs font-bold rounded-lg transition-colors shadow-sm">
                                {{ $isTerlambat ? 'Proses Kembali' : 'Buku Kembali' }}
                            </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<!-- ════════ MODAL CATAT PEMINJAMAN ════════ -->
<div id="modal-tambah" class="modal-overlay fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] items-center justify-center p-4">
    <div class="modal-box bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        <form action="{{ route('admin.transaksi.store') }}" method="POST" class="flex flex-col h-full">
            @csrf
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 flex-shrink-0">
                <h3 class="font-bold text-slate-900 text-lg">Catat Peminjaman Manual</h3>
                <button type="button" onclick="closeModal('modal-tambah')" class="text-slate-400 hover:text-rose-500 bg-white p-1 rounded-md shadow-sm border border-slate-200">✕</button>
            </div>
            
            <div class="p-6 overflow-y-auto space-y-5">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Pilih Anggota <span class="text-rose-500">*</span></label>
                    <select name="user_id" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-colors">
                        <option value="">-- Cari Nama atau NIS Siswa --</option>
                        @foreach($anggotas as $siswa)
                            <option value="{{ $siswa->id }}">{{ $siswa->name }} (NIS: {{ $siswa->nis }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Buku yang Dipinjam <span class="text-rose-500">*</span></label>
                    <select name="id_buku" required class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:bg-white transition-colors">
                        <option value="">-- Cari Judul Buku --</option>
                        @foreach($bukus as $buku)
                            <option value="{{ $buku->id_buku }}">{{ $buku->judul }} (Sisa Stok: {{ $buku->stok_tersedia }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 mt-2">
                    <div class="flex items-center gap-2 mb-2 text-indigo-700 font-bold text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                        Info Sistem
                    </div>
                    <ul class="list-disc pl-5 text-xs text-indigo-600/80 space-y-1">
                        <li>Peminjaman manual oleh admin akan langsung berstatus <b>Dipinjam</b>.</li>
                        <li>Batas maksimal pengembalian adalah <b>7 Hari</b> dari sekarang.</li>
                    </ul>
                </div>
            </div>
            
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex justify-end gap-3 flex-shrink-0">
                <button type="button" onclick="closeModal('modal-tambah')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">Simpan Peminjaman</button>
            </div>
        </form>
    </div>
</div>

<!-- ════════ SCRIPTS ════════ -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    // SweetAlert: Konfirmasi Approve Booking
    function confirmSetujui(id, namaSiswa) {
        Swal.fire({
            title: 'Setujui Peminjaman?',
            html: `Pastikan siswa bernama <b>${namaSiswa}</b> ada di depan Anda dan fisik buku telah diserahkan.`,
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Serahkan Buku!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl font-bold px-5 py-2.5', cancelButton: 'rounded-xl font-bold px-5 py-2.5 mr-3' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('approve-form-' + id).submit();
            }
        });
    }

    // SweetAlert: Konfirmasi Buku Kembali
    function confirmKembali(id, isTerlambat) {
        let textMsg = isTerlambat 
            ? "Peminjaman ini terlambat! Lanjutkan memproses pengembalian buku?" 
            : "Pastikan fisik buku sudah diterima kembali dalam kondisi baik.";
        
        let confirmBtn = isTerlambat ? 'Ya, Proses!' : 'Ya, Kembalikan!';
        let confirmColor = isTerlambat ? '#e11d48' : '#059669';

        Swal.fire({
            title: 'Konfirmasi Pengembalian',
            text: textMsg,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#94a3b8',
            confirmButtonText: confirmBtn,
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl font-bold px-5 py-2.5', cancelButton: 'rounded-xl font-bold px-5 py-2.5 mr-3' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('return-form-' + id).submit();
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
                title: 'Gagal Memproses',
                html: '{!! implode("<br>", $errors->all()) !!}',
                confirmButtonColor: '#4f46e5',
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl font-bold px-6' }
            });
        @endif
    });
</script>
@endsection
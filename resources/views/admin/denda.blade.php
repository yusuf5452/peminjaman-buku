@extends('layouts.admin')

@section('title', 'Manajemen Denda')
@section('header_title', 'Manajemen Denda')
@section('header_subtitle', 'Verifikasi status pembayaran tagihan denda siswa')

@section('content')
<div class="fade-in">
    <!-- WIDGET STATISTIK (Dinamis dari Controller) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-rose-500 text-white rounded-2xl p-5 shadow-sm">
            <p class="text-rose-100 text-xs font-medium mb-2">Total Denda Bulan Ini</p>
            <p class="text-3xl font-extrabold">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <p class="text-slate-500 text-xs font-medium mb-2">Belum Dibayar (Piutang)</p>
            <p class="text-3xl font-extrabold text-rose-600">Rp {{ number_format($belumDibayar, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <p class="text-slate-500 text-xs font-medium mb-2">Sudah Lunas</p>
            <p class="text-3xl font-extrabold text-emerald-600">Rp {{ number_format($sudahLunas, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Data Kosong -->
    @if($dendas->isEmpty())
    <div class="bg-white rounded-3xl border border-slate-100 p-12 text-center shadow-sm mt-6">
        <div class="w-20 h-20 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">🎉</div>
        <h3 class="font-bold text-slate-900 text-lg">Bebas Denda!</h3>
        <p class="text-slate-500 text-sm mt-2">Tidak ada catatan denda keterlambatan di dalam sistem saat ini.</p>
    </div>
    @else
    
    <!-- TABEL DATA DENDA -->
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h3 class="font-bold text-slate-900 text-sm">Daftar Tagihan Denda</h3>
        </div>
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="text-[11px] text-slate-400 uppercase tracking-wider border-b border-slate-100 bg-slate-50/50">
                    <th class="px-6 py-3 font-semibold">Anggota</th>
                    <th class="px-6 py-3 font-semibold">Buku Terlambat</th>
                    <th class="px-6 py-3 font-semibold">Waktu Telat</th>
                    <th class="px-6 py-3 font-semibold">Total Tagihan</th>
                    <th class="px-6 py-3 font-semibold">Status Bayar</th>
                    <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($dendas as $denda)
                <!-- Jika sudah lunas, baris agak transparan -->
                <tr class="hover:bg-slate-50 transition-colors {{ $denda->status_bayar == 'lunas' ? 'opacity-60 bg-slate-50/50' : '' }}">
                    <td class="px-6 py-4">
                        <p class="font-semibold {{ $denda->status_bayar == 'belum' ? 'text-rose-600' : 'text-slate-900' }}">
                            {{ $denda->transaksi->siswa->name ?? 'Anggota Dihapus' }}
                        </p>
                        <p class="text-[10px] text-slate-400 font-mono mt-0.5">TRX: #{{ str_pad($denda->id_transaksi, 3, '0', STR_PAD_LEFT) }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-slate-600 font-medium line-clamp-1" title="{{ $denda->transaksi->buku->judul ?? '' }}">
                            {{ $denda->transaksi->buku->judul ?? 'Buku Dihapus' }}
                        </p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-bold {{ $denda->status_bayar == 'belum' ? 'text-rose-600' : 'text-slate-500' }}">
                            {{ $denda->jumlah_hari_telat }} Hari
                        </p>
                        <p class="text-[10px] text-slate-400 mt-0.5">Rp {{ number_format($denda->tarif_per_hari, 0, ',', '.') }} /hari</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-bold text-slate-900 text-base">Rp {{ number_format($denda->total_denda, 0, ',', '.') }}</p>
                    </td>
                    <td class="px-6 py-4">
                        @if($denda->status_bayar == 'belum')
                            <span class="bg-rose-50 text-rose-600 border border-rose-100 text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wide">Belum Lunas</span>
                        @else
                            <span class="bg-emerald-50 text-emerald-600 border border-emerald-100 text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wide">Lunas</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($denda->status_bayar == 'belum')
                            <!-- Tombol Pelunasan -->
                            <button onclick="konfirmasiLunas({{ $denda->id_denda }}, '{{ $denda->transaksi->siswa->name ?? 'Siswa' }}', {{ $denda->total_denda }})" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg hover:bg-emerald-700 transition-colors shadow-sm">
                                Tandai Lunas
                            </button>

                            <!-- Form Update Tersembunyi -->
                            <form id="lunas-form-{{ $denda->id_denda }}" action="{{ route('admin.denda.update', $denda->id_denda) }}" method="POST" class="hidden">
                                @csrf @method('PUT')
                            </form>
                        @else
                            <!-- Jika sudah lunas, tampilkan tanggal -->
                            <div class="text-right">
                                <span class="text-emerald-500 font-bold text-xs">✓ Selesai</span>
                                <p class="text-[10px] text-slate-400 mt-0.5">Tgl: {{ \Carbon\Carbon::parse($denda->tgl_bayar)->format('d M Y') }}</p>
                            </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<!-- ════════ SCRIPTS SWEETALERT ════════ -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Fungsi Konfirmasi Pelunasan
    function konfirmasiLunas(id_denda, nama_siswa, total_rupiah) {
        // Format rupiah untuk nampilin di Pop Up
        let rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(total_rupiah);

        Swal.fire({
            title: 'Verifikasi Pembayaran',
            html: `Terima pembayaran tunai sebesar <b>${rupiah}</b> dari <b>${nama_siswa}</b>?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669', // Emerald 600
            cancelButtonColor: '#94a3b8',  // Slate 400
            confirmButtonText: 'Ya, Tandai Lunas',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: { 
                popup: 'rounded-3xl', 
                confirmButton: 'rounded-xl font-bold px-5 py-2.5', 
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 mr-3' 
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Eksekusi form update tersembunyi
                document.getElementById('lunas-form-' + id_denda).submit();
            }
        });
    }

    // Tangkap Flash Message (Success) dari Controller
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
    });
</script>
@endsection
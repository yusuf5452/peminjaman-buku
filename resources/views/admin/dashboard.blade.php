@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard Utama')
@section('header_subtitle', 'Ringkasan data perpustakaan hari ini')

@section('content')
<div class="fade-in">

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-6">

        <div class="stat-card bg-white rounded-2xl p-5 border-2 border-slate-200 cursor-default">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                </div>
                <span class="text-[10px] font-bold text-emerald-500 bg-emerald-50 px-2 py-1 rounded-full">+{{ $bukuBaru }} bln ini</span>
            </div>
            <p class="text-3xl font-extrabold text-slate-900">{{ number_format($totalJudulBuku, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1 font-medium">Total Judul Buku</p>
        </div>

        <div class="stat-card bg-white rounded-2xl p-5 border-2 border-slate-200 cursor-default delay-1">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <span class="text-[10px] font-bold text-emerald-500 bg-emerald-50 px-2 py-1 rounded-full">+{{ $anggotaBaru }} bln ini</span>
            </div>
            <p class="text-3xl font-extrabold text-slate-900">{{ number_format($totalAnggota, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1 font-medium">Anggota Aktif</p>
        </div>

        <div class="stat-card bg-white rounded-2xl p-5 border-2 border-slate-200 cursor-default delay-2">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                </div>
                <span class="text-[10px] font-bold text-blue-500 bg-blue-50 px-2 py-1 rounded-full">Live</span>
            </div>
            <p class="text-3xl font-extrabold text-slate-900">{{ number_format($bukuDipinjam, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1 font-medium">Sirkulasi Berjalan</p>
        </div>

        <div class="stat-card bg-white rounded-2xl p-5 border-2 border-slate-200 cursor-default delay-3">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center text-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <span class="text-[10px] font-bold text-rose-500 bg-rose-50 px-2 py-1 rounded-full">{{ $dendaBelumLunas }} blm lunas</span>
            </div>
            <p class="text-3xl font-extrabold text-slate-900 overflow-hidden text-ellipsis whitespace-nowrap"
               title="Rp {{ number_format($totalDendaBulanIni, 0, ',', '.') }}">
                @if($totalDendaBulanIni >= 1000000)
                    Rp{{ number_format($totalDendaBulanIni / 1000000, 1, ',', '.') }}Jt
                @elseif($totalDendaBulanIni >= 1000)
                    Rp{{ number_format($totalDendaBulanIni / 1000, 0, ',', '.') }}K
                @else
                    Rp{{ number_format($totalDendaBulanIni, 0, ',', '.') }}
                @endif
            </p>
            <p class="text-xs text-slate-500 mt-1 font-medium">Denda Bulan Ini</p>
        </div>
    </div>

    {{-- Chart + Top Kategori --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 md:gap-4 mb-6">

        {{-- Bar Chart --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border-2 border-slate-200 p-5 md:p-6 delay-2 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Aktivitas Peminjaman</h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        7 Hari Terakhir
                        @if($isPreview)
                            <span class="text-amber-500 font-semibold">&middot; Preview</span>
                        @endif
                    </p>
                </div>
                <span class="text-[11px] font-bold text-slate-300">Max: {{ $maxPinjam }}</span>
            </div>

            @php
                $chartAreaH = 160;
                $labelAreaH = 24;
                $minBarPx   = 6;
            @endphp

            <div class="relative" style="height: {{ $chartAreaH + $labelAreaH }}px;">

                {{-- Dashed grid lines --}}
                <div class="absolute inset-x-0 top-0 pointer-events-none flex flex-col justify-between"
                     style="height: {{ $chartAreaH }}px;">
                    @for($g = 0; $g < 5; $g++)
                        <div class="border-t-2 border-dashed border-slate-200 w-full"></div>
                    @endfor
                </div>

                {{-- Bar columns --}}
                <div class="absolute inset-x-0 flex items-end gap-2 sm:gap-3"
                     style="bottom: {{ $labelAreaH }}px; height: {{ $chartAreaH }}px;">

                    @foreach($chartData as $data)
                        @php
                            $isEmpty = $data['count'] == 0;
                            $barH    = $isEmpty
                                ? $minBarPx
                                : (int) max($minBarPx, round(($data['count'] / $maxPinjam) * $chartAreaH));
                            $isToday = $loop->last;
                        @endphp

                        <div class="flex-1 flex flex-col items-center justify-end h-full group relative">

                            {{-- Tooltip --}}
                            <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2
                                        bg-slate-800 text-white text-[10px] font-bold
                                        px-2 py-1 rounded-md shadow-lg whitespace-nowrap
                                        opacity-0 group-hover:opacity-100 transition-opacity
                                        pointer-events-none z-20">
                                {{ $data['count'] }} pinjaman
                                <div class="absolute top-full left-1/2 -translate-x-1/2
                                            border-4 border-transparent border-t-slate-800"></div>
                            </div>

                            {{-- Bar --}}
                            <div class="w-full rounded-t-lg chart-bar
                                        {{ $isEmpty   ? 'bg-slate-100'
                                           : ($isToday ? 'bg-gradient-to-t from-indigo-600 to-purple-500 shadow-md shadow-indigo-200'
                                                       : 'bg-indigo-200 group-hover:bg-indigo-400') }}"
                                 style="height: 0px;"
                                 data-bar="{{ $barH }}">
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Day labels --}}
                <div class="absolute inset-x-0 bottom-0 flex gap-2 sm:gap-3"
                     style="height: {{ $labelAreaH }}px;">
                    @foreach($chartData as $data)
                        <div class="flex-1 flex items-center justify-center">
                            <span class="text-[10px] sm:text-[11px] whitespace-nowrap
                                         {{ $loop->last ? 'font-bold text-indigo-600' : 'text-slate-400 font-medium' }}">
                                {{ $data['day'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Top Kategori --}}
        <div class="bg-white rounded-2xl border-2 border-slate-200 p-5 md:p-6 delay-3 shadow-sm">
            <h3 class="font-bold text-slate-900 text-base mb-1">Kategori Terbanyak</h3>
            <p class="text-xs text-slate-400 mb-6">Distribusi stok berdasarkan genre</p>

            <div class="space-y-5">
                @forelse($topKategoris as $index => $kat)
                    @php
                        $palettes = [
                            ['from-indigo-500', 'to-purple-500'],
                            ['from-emerald-400', 'to-teal-500'],
                            ['from-rose-400',    'to-pink-500'],
                            ['from-amber-400',   'to-orange-400'],
                        ];
                        $palette    = $palettes[$index % 4];
                        $percentage = $totalJudulBuku > 0
                            ? round(($kat->bukus_count / $totalJudulBuku) * 100)
                            : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-2">
                            <span class="text-slate-700">{{ $kat->nama_kategori }}</span>
                            <span class="text-slate-500">{{ $kat->bukus_count }} ({{ $percentage }}%)</span>
                        </div>
                        <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="progress-bar h-full bg-gradient-to-r {{ $palette[0] }} {{ $palette[1] }} rounded-full"
                                 style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 text-center py-4">Belum ada data kategori.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Transaksi Terbaru --}}
    <div class="bg-white rounded-2xl border-2 border-slate-200 delay-4 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 md:px-6 py-3 md:py-4 border-b-2 border-slate-200 bg-slate-50/50">
            <h3 class="font-bold text-slate-900">Transaksi Peminjaman Terbaru</h3>
            <a href="{{ route('admin.transaksi.index') }}"
               class="text-indigo-600 text-xs font-semibold hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[11px] text-slate-400 uppercase tracking-wider
                                border-b-2 border-slate-200 bg-slate-50/50">
                        <th class="px-6 py-3 font-semibold">Anggota</th>
                        <th class="px-6 py-3 font-semibold">Buku</th>
                        <th class="px-6 py-3 font-semibold">Tgl Pinjam</th>
                        <th class="px-6 py-3 font-semibold">Tgl Kembali</th>
                        <th class="px-6 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-slate-200">
                    @forelse($transaksiTerbaru as $trx)
                        @php
                            $isTerlambat = false;
                            if ($trx->status === 'dipinjam') {
                                $batas       = \Carbon\Carbon::parse($trx->tgl_kembali_rencana)->startOfDay();
                                $hariIni     = \Carbon\Carbon::now()->startOfDay();
                                $isTerlambat = $hariIni->gt($batas);
                            }
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors
                                   {{ $isTerlambat ? 'bg-rose-50/30' : ($trx->status === 'pending' ? 'bg-amber-50/20' : '') }}">

                            <td class="px-6 py-3.5 font-medium {{ $isTerlambat ? 'text-rose-600' : 'text-slate-900' }}">
                                {{ $trx->siswa->name ?? 'Anggota Dihapus' }}
                            </td>

                            <td class="px-6 py-3.5 text-slate-600 max-w-[180px] truncate"
                                title="{{ $trx->buku->judul ?? '' }}">
                                {{ $trx->buku->judul ?? 'Buku Dihapus' }}
                            </td>

                            <td class="px-6 py-3.5 text-slate-500 text-xs">
                                {{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y') }}
                            </td>

                            <td class="px-6 py-3.5 text-xs font-semibold
                                       {{ $isTerlambat ? 'text-rose-600' : 'text-slate-500' }}">
                                {{ \Carbon\Carbon::parse($trx->tgl_kembali_rencana)->format('d M Y') }}
                                @if($isTerlambat) &#9888; @endif
                            </td>

                            <td class="px-6 py-3.5">
                                @if($trx->status === 'kembali')
                                    <span class="bg-emerald-50 text-emerald-600 border border-emerald-100
                                                 text-[10px] font-bold px-2.5 py-1 rounded-lg">Selesai</span>
                                @elseif($trx->status === 'pending')
                                    <span class="bg-amber-50 text-amber-600 border border-amber-100
                                                 text-[10px] font-bold px-2.5 py-1 rounded-lg animate-pulse">Booking</span>
                                @elseif($isTerlambat)
                                    <span class="bg-rose-50 text-rose-600 border border-rose-100
                                                 text-[10px] font-bold px-2.5 py-1 rounded-lg">Terlambat</span>
                                @else
                                    <span class="bg-blue-50 text-blue-600 border border-blue-100
                                                 text-[10px] font-bold px-2.5 py-1 rounded-lg">Dipinjam</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400 text-sm">
                                Belum ada transaksi tercatat di dalam sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var bars = document.querySelectorAll('.chart-bar');
    bars.forEach(function (bar) {
        bar.style.height = '0px';
        bar.style.transition = 'height 0.65s cubic-bezier(0.34, 1.56, 0.64, 1)';
    });
    requestAnimationFrame(function () {
        requestAnimationFrame(function () {
            bars.forEach(function (bar, i) {
                setTimeout(function () {
                    bar.style.height = bar.getAttribute('data-bar') + 'px';
                }, i * 80);
            });
        });
    });
});
</script>
@endsection
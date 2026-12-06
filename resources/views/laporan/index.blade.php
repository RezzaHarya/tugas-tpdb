@extends('layouts.app')

@section('title', 'Rekap Keuangan')

@section('content')
<div class="space-y-6 animate-fade-in">

    {{-- ═══ Page header ═══ --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[12px] font-semibold text-[#64748B] mb-1">Laporan</p>
            <h1 class="font-bold text-[30px] text-[#0F172A] leading-none">Rekap keuangan</h1>
        </div>
        <div class="text-[13px] text-[#64748B] font-mono tabular-nums">
            {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
        </div>
    </div>

    {{-- ═══ Filter periode & cabang ═══ --}}
    <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4">
        <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-center gap-3">
            <select name="bulan"
                class="h-10 px-4 pr-8 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#475569]
                       focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none cursor-pointer">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($bulan === $m)>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>

            <select name="tahun"
                class="h-10 px-4 pr-8 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#475569]
                       focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none cursor-pointer">
                @for($y = now()->year; $y >= now()->year - 3; $y--)
                    <option value="{{ $y }}" @selected($tahun === $y)>{{ $y }}</option>
                @endfor
            </select>

            @if($isOwner)
                <select name="cabang"
                    class="h-10 px-4 pr-8 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#475569]
                           focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none cursor-pointer">
                    <option value="">Semua cabang (konsolidasi)</option>
                    @foreach($cabangs as $c)
                        <option value="{{ $c->id_cabang }}" @selected($cabangId == $c->id_cabang)>{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            @endif

            <button type="submit"
                class="h-10 px-5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold cursor-pointer">
                Tampilkan
            </button>

            <a href="{{ route('laporan.pdf', ['bulan' => $bulan, 'tahun' => $tahun, 'cabang' => $cabangId]) }}"
                class="ml-auto h-10 px-5 inline-flex items-center gap-1.5 rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[13px] font-semibold">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v12m0 0l-4-4m4 4l4-4"/><path d="M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                </svg>
                Ekspor PDF
            </a>
        </form>
    </div>

    {{-- ═══ KPI cards (style Tend: ikon + angka jumbo) ═══ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total pesanan & qty --}}
        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between">
                <p class="text-[12px] font-semibold text-[#64748B]">Total pesanan &amp; qty</p>
                <div class="w-8 h-8 rounded-xl bg-[#EFF6FF] flex items-center justify-center">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.613 4.5 4.698V18a2.25 2.25 0 002.25 2.25h10.5A2.25 2.25 0 0019.5 18V4.698c0-1.085-.807-1.998-1.907-2.126A48.507 48.507 0 0012 2.25z"/>
                    </svg>
                </div>
            </div>
            <p class="font-mono font-bold tabular-nums text-[#0F172A] text-[26px] leading-none tracking-tight mt-3">
                {{ number_format($ringkasan['total_pesanan']) }}
            </p>
            <p class="text-[12px] text-[#64748B] font-mono tabular-nums mt-1.5">{{ number_format($ringkasan['total_kaos']) }} pcs kaos</p>
        </div>

        {{-- Total omzet --}}
        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between">
                <p class="text-[12px] font-semibold text-[#64748B]">Total omzet</p>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20m5-17H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                    </svg>
                </div>
            </div>
            <p class="font-mono font-bold tabular-nums text-[#0F172A] text-[26px] leading-none tracking-tight mt-3">
                Rp {{ number_format($ringkasan['total_omzet'], 0, ',', '.') }}
            </p>
            <p class="text-[12px] text-emerald-600 font-mono tabular-nums mt-1.5">Terbayar: Rp {{ number_format($ringkasan['total_terbayar'], 0, ',', '.') }}</p>
        </div>

        {{-- Sisa piutang --}}
        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between">
                <p class="text-[12px] font-semibold text-[#64748B]">Sisa piutang</p>
                <div class="w-8 h-8 rounded-xl bg-rose-50 flex items-center justify-center">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#e11d48" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v18h18"/><path d="M7 15l4-6 4 3 5-8"/>
                    </svg>
                </div>
            </div>
            <p class="font-mono font-bold tabular-nums text-rose-600 text-[26px] leading-none tracking-tight mt-3">
                Rp {{ number_format($ringkasan['total_piutang'], 0, ',', '.') }}
            </p>
            <p class="text-[12px] text-[#64748B] mt-1.5">Tagihan belum lunas</p>
        </div>

        {{-- Estimasi laba kotor --}}
        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5">
            <div class="flex items-center justify-between">
                <p class="text-[12px] font-semibold text-[#64748B]">Estimasi laba kotor</p>
                <div class="w-8 h-8 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M13 2L3 14h7l-1 8 10-12h-7l1-8z"/>
                    </svg>
                </div>
            </div>
            <p class="font-mono font-bold tabular-nums text-emerald-600 text-[26px] leading-none tracking-tight mt-3">
                Rp {{ number_format($ringkasan['estimasi_laba'], 0, ',', '.') }}
            </p>
            <p class="text-[12px] text-[#64748B] font-mono tabular-nums mt-1.5">HPP dasar: Rp {{ number_format($ringkasan['estimasi_hpp'], 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- ═══ Tabel transaksi ═══ --}}
    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
            <div>
                <h3 class="font-bold text-[15px] text-[#0F172A]">Rincian transaksi</h3>
                <p class="text-[12px] text-[#64748B] mt-0.5">Semua pesanan pada periode terpilih</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Tanggal &amp; no. order</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Pelanggan &amp; cabang</th>
                        <th class="px-5 py-3.5 text-center text-[11px] font-semibold text-[#64748B]">Qty</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-semibold text-[#64748B]">Total tagihan</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-semibold text-[#64748B]">Sisa piutang</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Status bayar</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Status produksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($pesananList as $p)
                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="px-5 py-4">
                                <div class="font-mono font-bold tabular-nums text-[12.5px] text-[#0F172A]">{{ $p->nomor_pesanan }}</div>
                                <div class="text-[11px] text-[#64748B] font-mono tabular-nums mt-0.5">{{ $p->tanggal_pesan->format('d M Y') }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-[#0F172A]">{{ $p->customer->nama }}</div>
                                <div class="text-[12px] text-[#64748B] mt-0.5">{{ $p->cabang->nama_cabang }}</div>
                            </td>
                            <td class="px-5 py-4 text-center font-mono font-bold tabular-nums text-[#0F172A]">{{ $p->jumlah }}</td>
                            <td class="px-5 py-4 text-right font-mono font-bold tabular-nums text-[#0F172A]">
                                Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-right font-mono font-bold tabular-nums {{ $p->sisa_piutang > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                Rp {{ number_format($p->sisa_piutang, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                @if($p->status_pembayaran === 'Lunas')
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Lunas
                                    </span>
                                @elseif($p->status_pembayaran === 'DP 50%')
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>DP 50%
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-rose-50 text-rose-700 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>{{ $p->status_pembayaran }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $statusWarna = match($p->status_pesanan) {
                                        'Menunggu Bahan'  => ['bg-amber-50', 'text-amber-700', 'bg-amber-500'],
                                        'Produksi Sablon' => ['bg-[#EFF6FF]', 'text-[#1D4ED8]', 'bg-[#EFF6FF]0'],
                                        'Selesai Sablon'  => ['bg-blue-50', 'text-blue-700', 'bg-blue-500'],
                                        'Siap Diambil'    => ['bg-emerald-50', 'text-emerald-700', 'bg-emerald-500'],
                                        'Selesai'         => ['bg-[#F8FAFC]', 'text-[#475569]', 'bg-[#8b81a3]'],
                                        default           => ['bg-[#F8FAFC]', 'text-[#475569]', 'bg-[#8b81a3]'],
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full {{ $statusWarna[0] }} {{ $statusWarna[1] }} text-[11px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusWarna[2] }}"></span>{{ $p->status_pesanan }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <div class="text-[13px] text-[#64748B]">Tidak ada transaksi pada periode ini.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pesananList->hasPages())
            <div class="px-5 py-4 border-t border-[#E2E8F0] bg-[#F8FAFC]/50">
                {{ $pesananList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

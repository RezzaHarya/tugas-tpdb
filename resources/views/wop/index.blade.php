@extends('layouts.app')

@section('title', 'SPK Sablon — Work Order Produksi')

@section('content')
<div class="space-y-6 animate-fade-in">

    {{-- ═══ Page header ═══ --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[12px] font-semibold text-[#64748B] mb-1">Work Order Produksi</p>
            <h1 class="font-bold text-[30px] text-[#0F172A] leading-none">SPK sablon</h1>
        </div>
        <div class="text-[13px] text-[#64748B] font-mono tabular-nums">
            {{ $pesananList->total() }} work order
        </div>
    </div>

    {{-- ═══ Catatan keamanan dokumen (tanpa nominal harga) ═══ --}}
    <div class="bg-[#EFF6FF] border border-[#DBEAFE] rounded-2xl px-4 py-3 text-[12.5px] text-[#1D4ED8]">
        <span class="font-semibold">Keamanan dokumen WOP:</span>
        Work order hanya memuat spesifikasi teknis produksi — bahan, ukuran, jenis sablon, titik sablon, dan deadline —
        <span class="font-semibold">tanpa nominal harga, HPP, atau margin</span>.
    </div>

    {{-- ═══ Filter card ═══ --}}
    <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4">
        <form method="GET" action="{{ route('wop.index') }}" class="flex flex-wrap items-center gap-3">
            {{-- Search pill --}}
            <div class="flex-1 min-w-[240px] flex items-center gap-2 bg-[#F8FAFC] border border-[#CBD5E1] rounded-xl px-4 h-10
                        focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/15 transition-colors">
                <svg class="text-[#64748B] shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. pesanan atau pelanggan…"
                    class="bg-transparent text-[13px] text-[#475569] placeholder-[#64748B] focus:outline-none w-full">
            </div>

            {{-- Filter status produksi --}}
            <select name="status"
                class="h-10 px-4 pr-8 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#475569]
                       focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none cursor-pointer">
                <option value="">Semua status produksi</option>
                @foreach(['Menunggu Bahan', 'Produksi Sablon', 'Selesai Sablon', 'Siap Diambil', 'Selesai'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>

            {{-- Filter cabang --}}
            @if($isOwner)
                <select name="cabang"
                    class="h-10 px-4 pr-8 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#475569]
                           focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none cursor-pointer">
                    <option value="">Semua cabang</option>
                    @foreach($cabangs as $c)
                        <option value="{{ $c->id_cabang }}" @selected(request('cabang') == $c->id_cabang)>{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            @endif

            <button type="submit"
                class="h-10 px-5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold cursor-pointer">
                Filter
            </button>
            @if(request()->hasAny(['search', 'cabang', 'status']))
                <a href="{{ route('wop.index') }}"
                    class="h-10 px-4 inline-flex items-center rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[13px] font-medium">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- ═══ Tabel WOP ═══ --}}
    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">No. WOP / order</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Pelanggan &amp; cabang</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Spesifikasi</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Deadline</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Status produksi</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-semibold text-[#64748B]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($pesananList as $p)
                        @php
                            $nomorWop = str_replace('ORD-', 'WOP-', $p->nomor_pesanan);
                            $statusWarna = match($p->status_pesanan) {
                                'Menunggu Bahan'  => ['bg-amber-50', 'text-amber-700', 'bg-amber-500'],
                                'Produksi Sablon' => ['bg-[#EFF6FF]', 'text-[#1D4ED8]', 'bg-[#EFF6FF]0'],
                                'Selesai Sablon'  => ['bg-blue-50', 'text-blue-700', 'bg-blue-500'],
                                'Siap Diambil'    => ['bg-emerald-50', 'text-emerald-700', 'bg-emerald-500'],
                                'Selesai'         => ['bg-[#F8FAFC]', 'text-[#475569]', 'bg-[#8b81a3]'],
                                default           => ['bg-[#F8FAFC]', 'text-[#475569]', 'bg-[#8b81a3]'],
                            };
                            $deadlineLewat = $p->deadline->isPast() && $p->status_pesanan !== 'Selesai';
                        @endphp
                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="px-5 py-4">
                                <div class="font-mono font-bold tabular-nums text-[13px] text-[#0F172A]">{{ $nomorWop }}</div>
                                <div class="font-mono text-[11px] text-[#64748B] tabular-nums mt-0.5">{{ $p->nomor_pesanan }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-[#0F172A]">{{ $p->customer->nama }}</div>
                                <div class="text-[12px] text-[#64748B] mt-0.5">{{ $p->cabang->nama_cabang }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-[#0F172A] text-[12.5px]">{{ $p->jumlah }} pcs &middot; {{ $p->bahan->nama_bahan }} ({{ $p->ukuran->nama_ukuran }})</div>
                                <div class="text-[12px] text-[#64748B] mt-0.5">{{ $p->jenisSablon->nama_sablon }} &middot; {{ $p->titik_sablon }} titik sablon</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-mono font-bold tabular-nums text-[12.5px] {{ $deadlineLewat ? 'text-rose-600' : 'text-[#0F172A]' }}">
                                    {{ $p->deadline->format('d M Y') }}
                                </div>
                                @if($deadlineLewat)
                                    <div class="text-[11px] font-semibold text-rose-500 mt-0.5">Terlewat</div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full {{ $statusWarna[0] }} {{ $statusWarna[1] }} text-[11px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusWarna[2] }}"></span>{{ $p->status_pesanan }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('wop.preview', $p->id_pesanan) }}"
                                        class="inline-flex items-center h-8 px-3.5 rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[12px] font-semibold">
                                        Lihat WOP
                                    </a>
                                    <a href="{{ route('wop.pdf', $p->id_pesanan) }}"
                                        class="inline-flex items-center gap-1.5 h-8 px-3.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[12px] font-semibold">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 3v12m0 0l-4-4m4 4l4-4"/><path d="M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                                        </svg>
                                        Unduh PDF
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <div class="text-[13px] text-[#64748B]">Belum ada work order produksi.</div>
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

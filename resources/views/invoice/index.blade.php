@extends('layouts.app')

@section('title', 'Invoice Pelanggan')

@section('content')
<div class="space-y-6 animate-fade-in">

    {{-- ═══ Page header ═══ --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[12px] font-semibold text-[#64748B] mb-1">Faktur &amp; pengiriman</p>
            <h1 class="font-bold text-[30px] text-[#0F172A] leading-none">Invoice</h1>
        </div>
        <div class="text-[13px] text-[#64748B] font-mono tabular-nums">
            {{ $pesananList->total() }} pesanan
        </div>
    </div>

    {{-- ═══ Filter card ═══ --}}
    <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4">
        <form method="GET" action="{{ route('invoice.index') }}" class="flex flex-wrap items-center gap-3">
            {{-- Search pill --}}
            <div class="flex-1 min-w-[240px] flex items-center gap-2 bg-[#F8FAFC] border border-[#CBD5E1] rounded-xl px-4 h-10
                        focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/15 transition-colors">
                <svg class="text-[#64748B] shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. invoice, pesanan, atau pelanggan…"
                    class="bg-transparent text-[13px] text-[#475569] placeholder-[#64748B] focus:outline-none w-full">
            </div>

            {{-- Filter status pembayaran --}}
            <select name="status_pembayaran"
                class="h-10 px-4 pr-8 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#475569]
                       focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none cursor-pointer">
                <option value="">Semua status bayar</option>
                @foreach(['Belum Bayar', 'DP 50%', 'Lunas'] as $st)
                    <option value="{{ $st }}" @selected(request('status_pembayaran') === $st)>{{ $st }}</option>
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
            @if(request()->hasAny(['search', 'cabang', 'status_pembayaran']))
                <a href="{{ route('invoice.index') }}"
                    class="h-10 px-4 inline-flex items-center rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[13px] font-medium">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- ═══ Tabel invoice ═══ --}}
    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">No. invoice / pesanan</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Pelanggan &amp; cabang</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-semibold text-[#64748B]">Total tagihan</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-semibold text-[#64748B]">Sisa piutang</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Status bayar</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Log kirim terakhir</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-semibold text-[#64748B]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($pesananList as $p)
                        @php $lastLog = $p->invoice?->pengiriman?->sortByDesc('id_pengiriman')->first(); @endphp
                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="px-5 py-4">
                                <div class="font-mono font-bold tabular-nums text-[13px] text-[#0F172A]">
                                    {{ $p->invoice?->nomor_invoice ?? '— belum terbit —' }}
                                </div>
                                <div class="font-mono text-[11px] text-[#64748B] tabular-nums mt-0.5">{{ $p->nomor_pesanan }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-[#0F172A]">{{ $p->customer->nama }}</div>
                                <div class="text-[12px] text-[#64748B] mt-0.5">{{ $p->cabang->nama_cabang }} &middot; {{ $p->jumlah }} pcs</div>
                            </td>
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
                                @if($lastLog)
                                    <span class="text-[12px] font-semibold {{ $lastLog->status_kirim === 'Terkirim' ? 'text-emerald-600' : ($lastLog->status_kirim === 'Gagal' ? 'text-rose-600' : 'text-amber-600') }}">
                                        {{ $lastLog->channel }} &middot; {{ $lastLog->status_kirim }}
                                    </span>
                                    <div class="text-[11px] text-[#64748B] font-mono tabular-nums mt-0.5">{{ $lastLog->waktu_kirim?->format('d M Y, H:i') }}</div>
                                @else
                                    <span class="text-[12px] text-[#64748B]">Belum dikirim</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('invoice.preview', $p->id_pesanan) }}" title="Lihat invoice"
                                        class="inline-flex items-center h-8 px-3 rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[12px] font-semibold">
                                        Lihat
                                    </a>
                                    <a href="{{ route('invoice.pdf', $p->id_pesanan) }}" title="Unduh PDF"
                                        class="inline-flex items-center gap-1.5 h-8 px-3 rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[12px] font-semibold">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 3v12m0 0l-4-4m4 4l4-4"/><path d="M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                                        </svg>
                                        PDF
                                    </a>
                                    @if($p->invoice && $p->customer->no_whatsapp)
                                        <button class="cursor-pointer" type="button" onclick="openKirimInvoiceModal({{ $p->invoice->id_invoice }}, '{{ addslashes($p->invoice->nomor_invoice) }}', '{{ addslashes($p->customer->no_whatsapp) }}', '{{ addslashes((string) $p->customer->email) }}')"
                                            class="inline-flex items-center gap-1.5 h-8 px-3.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[12px] font-semibold">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m22 2-7 20-4-9-9-4z"/><path d="M22 2 11 13"/>
                                            </svg>
                                            Kirim
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <div class="text-[13px] text-[#64748B]">Belum ada pesanan untuk dibuatkan invoice.</div>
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

{{-- ═══ Modal kirim invoice ═══ --}}
<div id="kirimInvoiceModal" class="hidden fixed inset-0 z-50 bg-[#2563EB]/60 backdrop-blur-sm items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 border border-[#E2E8F0] shadow-lg animate-slide-up">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-[12px] font-semibold text-[#64748B] mb-1">Kirim faktur</p>
                <h3 class="font-bold text-[18px] text-[#0F172A]">Kirim invoice</h3>
                <p class="font-mono text-[12px] text-[#2563EB] font-bold tabular-nums mt-1" id="kirim_modal_nomor">—</p>
            </div>
            <button type="button" onclick="closeKirimInvoiceModal()"
                class="text-[#64748B] hover:text-[#475569] text-xl leading-none transition-colors cursor-pointer">&times;</button>
        </div>

        <form method="POST" id="kirim_invoice_form" action="" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-[12px] font-semibold text-[#475569] mb-1.5">Channel pengiriman</label>
                <select name="channel" id="kirim_modal_channel"
                    class="w-full h-11 px-4 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#0F172A]
                           focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none cursor-pointer">
                    <option value="WhatsApp">WhatsApp</option>
                    <option value="Email">Email</option>
                </select>
            </div>
            <div>
                <label class="block text-[12px] font-semibold text-[#475569] mb-1.5">Tujuan</label>
                <input type="text" name="tujuan" id="kirim_modal_tujuan" required
                    class="w-full h-11 px-4 text-[13px] font-mono rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#0F172A]
                           focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none">
            </div>
            <div class="rounded-xl bg-[#EFF6FF] border border-[#DBEAFE] px-3.5 py-2.5 text-[12px] text-[#1D4ED8]">
                Gateway eksternal dibatasi 10 detik — bila gagal, unduh PDF manual sebagai fallback.
            </div>
            <div class="pt-1 flex justify-end gap-2">
                <button type="button" onclick="closeKirimInvoiceModal()"
                    class="h-10 px-5 rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[13px] font-semibold cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="h-10 px-5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold cursor-pointer">
                    Kirim sekarang
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const waTujuan = { whatsapp: '', email: '' };

    function kirimUpdateTujuan() {
        const channel = document.getElementById('kirim_modal_channel').value;
        document.getElementById('kirim_modal_tujuan').value = channel === 'Email' ? (waTujuan.email || '') : waTujuan.whatsapp;
    }

    function openKirimInvoiceModal(idInvoice, nomorInvoice, noWa, email) {
        waTujuan.whatsapp = noWa;
        waTujuan.email = email;

        document.getElementById('kirim_modal_nomor').textContent = nomorInvoice;
        document.getElementById('kirim_modal_channel').value = 'WhatsApp';
        document.getElementById('kirim_invoice_form').action = `{{ url('/invoice') }}/${idInvoice}/kirim`;
        kirimUpdateTujuan();

        const m = document.getElementById('kirimInvoiceModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }

    function closeKirimInvoiceModal() {
        const m = document.getElementById('kirimInvoiceModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }

    document.getElementById('kirim_modal_channel').addEventListener('change', kirimUpdateTujuan);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeKirimInvoiceModal();
    });
</script>
@endpush
@endsection

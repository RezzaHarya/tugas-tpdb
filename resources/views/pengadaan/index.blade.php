@extends('layouts.app')

@section('title', 'Pengadaan Kaos')

@section('content')
<div class="space-y-6 animate-fade-in">

    {{-- ═══ Page header ═══ --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[12px] font-semibold text-[#64748B] mb-1">Purchasing</p>
            <h1 class="font-bold text-[30px] text-[#0F172A] leading-none">Pengadaan kaos</h1>
        </div>
        <div class="text-[13px] text-[#64748B] font-mono tabular-nums">
            {{ $pengadaanList->total() }} PO
        </div>
    </div>

    {{-- ═══ FR-21: Alert pesanan Menunggu Bahan tanpa PO ═══ --}}
    @if($pesananTanpaPo->count() > 0)
        <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-5">
            <div class="mb-4 flex items-start justify-between gap-4">
                <div>
                    <h3 class="font-bold text-[14px] text-amber-900">Pengadaan kaos diperlukan</h3>
                    <p class="text-[12.5px] text-amber-800 mt-0.5">
                        {{ $pesananTanpaPo->count() }} pesanan berstatus <span class="font-semibold">Menunggu Bahan</span> belum memiliki Purchase Order (PO) ke vendor.
                    </p>
                </div>
                <div class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-semibold shrink-0">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Perlu aksi
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($pesananTanpaPo as $p)
                    <div class="bg-white border border-amber-200 rounded-2xl p-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-mono font-bold tabular-nums text-[12px] text-[#0F172A]">{{ $p->nomor_pesanan }}</p>
                            <p class="text-[13px] font-semibold text-[#0F172A] truncate mt-0.5">{{ $p->customer->nama }}</p>
                            <p class="text-[12px] text-[#64748B] tabular-nums mt-0.5">{{ $p->bahan->nama_bahan }} ({{ $p->ukuran->nama_ukuran }}) &middot; {{ $p->jumlah }} pcs</p>
                            <p class="text-[11px] text-rose-600 font-semibold font-mono tabular-nums mt-1">Deadline: {{ $p->deadline->format('d M Y') }}</p>
                        </div>
                        <button class="cursor-pointer" type="button"
                            onclick="openCreatePoModal({{ $p->id_pesanan }}, '{{ addslashes($p->nomor_pesanan) }}', {{ $p->jumlah }}, {{ $p->id_bahan }})"
                            class="shrink-0 h-9 px-4 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[12px] font-semibold">
                            Buat PO
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ═══ Filter card ═══ --}}
    <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4">
        <form method="GET" action="{{ route('pengadaan.index') }}" class="flex flex-wrap items-center gap-3">
            {{-- Search pill --}}
            <div class="flex-1 min-w-[240px] flex items-center gap-2 bg-[#F8FAFC] border border-[#CBD5E1] rounded-xl px-4 h-10
                        focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/15 transition-colors">
                <svg class="text-[#64748B] shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari PO, pemasok, atau no. pesanan…"
                    class="bg-transparent text-[13px] text-[#475569] placeholder-[#64748B] focus:outline-none w-full">
            </div>

            {{-- Filter status --}}
            <select name="status"
                class="h-10 px-4 pr-8 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#475569]
                       focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none cursor-pointer">
                <option value="">Semua status</option>
                @foreach(['Dipesan ke Vendor', 'Dalam Pengiriman', 'Tiba di Cabang'] as $st)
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
                <a href="{{ route('pengadaan.index') }}"
                    class="h-10 px-4 inline-flex items-center rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[13px] font-medium">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- ═══ Tabel pengadaan ═══ --}}
    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[13px]">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">No. PO</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">No. pesanan</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Pemasok</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Bahan &amp; qty</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Tanggal</th>
                        <th class="px-5 py-3.5 text-[11px] font-semibold text-[#64748B]">Status</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-semibold text-[#64748B]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($pengadaanList as $po)
                        @php
                            $poWarna = match($po->status_pengadaan) {
                                'Tiba di Cabang'    => ['bg-emerald-50', 'text-emerald-700', 'bg-emerald-500'],
                                'Dalam Pengiriman'  => ['bg-amber-50', 'text-amber-700', 'bg-amber-500'],
                                default             => ['bg-[#EFF6FF]', 'text-[#1D4ED8]', 'bg-[#EFF6FF]0'],
                            };
                        @endphp
                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="px-5 py-4 font-mono font-bold tabular-nums text-[12.5px] text-[#0F172A]">{{ $po->nomor_po }}</td>
                            <td class="px-5 py-4">
                                <a href="{{ route('pesanan.show', $po->id_pesanan) }}"
                                    class="font-mono font-bold tabular-nums text-[12px] text-[#0F172A] hover:text-[#0F172A] transition-colors">
                                    {{ $po->pesanan->nomor_pesanan }}
                                </a>
                                <div class="text-[11px] text-[#64748B] mt-0.5">
                                    {{ $po->pesanan->customer->nama }} &middot; {{ $po->pesanan->cabang->nama_cabang }}
                                </div>
                            </td>
                            <td class="px-5 py-4 font-semibold text-[#0F172A]">{{ $po->pemasok }}</td>
                            <td class="px-5 py-4">
                                <div class="font-medium text-[#0F172A] text-[12.5px]">{{ $po->pesanan->bahan->nama_bahan }} ({{ $po->pesanan->ukuran->nama_ukuran }})</div>
                                <div class="font-mono font-bold tabular-nums text-[12px] text-[#0F172A] mt-0.5">{{ number_format($po->jumlah) }} pcs</div>
                            </td>
                            <td class="px-5 py-4 font-mono tabular-nums text-[12px] text-[#475569]">{{ $po->tanggal_pengadaan->format('d M Y') }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full {{ $poWarna[0] }} {{ $poWarna[1] }} text-[11px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $poWarna[2] }}"></span>{{ $po->status_pengadaan }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button class="cursor-pointer" type="button" onclick="openUpdateStatusModal({{ $po->id_pengadaan }}, {{ $po->status_pengadaan === 'Dipesan ke Vendor' ? 0 : ($po->status_pengadaan === 'Dalam Pengiriman' ? 1 : 2) }}, '{{ addslashes($po->nomor_po) }}')"
                                        class="inline-flex items-center h-8 px-3.5 rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[12px] font-semibold">
                                        Update status
                                    </button>
                                    @if($po->status_pengadaan === 'Dipesan ke Vendor')
                                        <button class="cursor-pointer" type="button" onclick="confirmHapusPo({{ $po->id_pengadaan }}, '{{ addslashes($po->nomor_po) }}')"
                                            class="inline-flex items-center h-8 px-3.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-[12px] font-semibold">
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <div class="text-[13px] text-[#64748B]">Belum ada data pengadaan kaos.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pengadaanList->hasPages())
            <div class="px-5 py-4 border-t border-[#E2E8F0] bg-[#F8FAFC]/50">
                {{ $pengadaanList->links() }}
            </div>
        @endif
    </div>
</div>

{{-- ═══ Modal buat PO baru ═══ --}}
<div id="createPoModal" class="hidden fixed inset-0 z-50 bg-[#2563EB]/60 backdrop-blur-sm items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 border border-[#E2E8F0] shadow-lg animate-slide-up">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-[12px] font-semibold text-[#64748B] mb-1">Purchasing</p>
                <h3 class="font-bold text-[18px] text-[#0F172A]">Buat PO pengadaan kaos</h3>
            </div>
            <button type="button" onclick="closeCreatePoModal()"
                class="text-[#64748B] hover:text-[#475569] text-xl leading-none transition-colors cursor-pointer">&times;</button>
        </div>

        <form method="POST" action="{{ route('pengadaan.store') }}" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="id_pesanan" id="modal_id_pesanan">
            <div>
                <label class="block text-[12px] font-semibold text-[#475569] mb-1.5">Nomor pesanan</label>
                <input type="text" id="modal_nomor_pesanan" readonly
                    class="w-full h-11 px-4 text-[13px] font-mono font-bold rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#475569]">
            </div>
            <div>
                <label class="block text-[12px] font-semibold text-[#475569] mb-1.5">Nama pemasok / vendor kaos</label>
                <input type="text" name="pemasok" required placeholder="Contoh: CV Kaos Polos Nusantara"
                    class="w-full h-11 px-4 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#0F172A]
                           focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-semibold text-[#475569] mb-1.5">Jumlah (pcs)</label>
                    <input type="number" name="jumlah" id="modal_jumlah" min="1" required
                        class="w-full h-11 px-4 text-[13px] font-mono font-bold rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#0F172A]
                               focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none">
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-[#475569] mb-1.5">Tanggal PO</label>
                    <input type="date" name="tanggal_pengadaan" value="{{ now()->toDateString() }}" required
                        class="w-full h-11 px-4 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#0F172A]
                               focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none">
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-semibold text-[#475569] mb-1.5">Referensi harga beli kaos</label>
                <select name="id_harga_beli" id="modal_id_harga_beli"
                    class="w-full h-11 px-4 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#0F172A]
                           focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none cursor-pointer">
                    @foreach($hargaBeliList as $hb)
                        <option value="{{ $hb->id_harga_beli }}" data-bahan="{{ $hb->id_bahan }}">
                            {{ $hb->bahan->nama_bahan }} — Rp {{ number_format($hb->nilai_harga, 0, ',', '.') }}/pcs
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="pt-1 flex justify-end gap-2">
                <button type="button" onclick="closeCreatePoModal()"
                    class="h-10 px-5 rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[13px] font-semibold cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="h-10 px-5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold cursor-pointer">
                    Simpan PO
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══ Modal update status pengadaan ═══ --}}
<div id="updateStatusModal" class="hidden fixed inset-0 z-50 bg-[#2563EB]/60 backdrop-blur-sm items-center justify-center p-4">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 border border-[#E2E8F0] shadow-lg animate-slide-up">
        <p class="text-[12px] font-semibold text-[#64748B] mb-1">Purchasing</p>
        <h3 class="font-bold text-[18px] text-[#0F172A]">Update status PO</h3>
        <p class="font-mono font-bold tabular-nums text-[12px] text-[#0F172A] mt-1" id="update_status_nomor">—</p>

        <form method="POST" id="update_status_form" action="" class="mt-5 space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-[12px] font-semibold text-[#475569] mb-1.5">Status pengadaan</label>
                <select name="status_pengadaan" id="update_status_select"
                    class="w-full h-11 px-4 text-[13px] rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-[#0F172A]
                           focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 focus:outline-none cursor-pointer">
                    @foreach(['Dipesan ke Vendor', 'Dalam Pengiriman', 'Tiba di Cabang'] as $st)
                        <option value="{{ $st }}">{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pt-1 flex justify-end gap-2">
                <button type="button" onclick="closeUpdateStatusModal()"
                    class="h-10 px-5 rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[13px] font-semibold cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="h-10 px-5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-[13px] font-semibold cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══ Form hapus PO (dikonfirmasi via modal) ═══ --}}
<form id="hapus_po_form" method="POST" action="" class="hidden">
    @csrf
    @method('DELETE')
</form>

{{-- ═══ Modal konfirmasi hapus ═══ --}}
<div id="hapusPoModal" class="hidden fixed inset-0 z-50 bg-[#2563EB]/60 backdrop-blur-sm items-center justify-center p-4">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 border border-[#E2E8F0] shadow-lg animate-slide-up">
        <h3 class="font-bold text-[16px] text-[#0F172A]">Hapus PO ini?</h3>
        <p class="mt-1.5 text-[13px] text-[#475569]">
            PO <span class="font-mono font-bold text-[#0F172A]" id="hapus_po_nomor">—</span> akan dihapus permanen dan bahan bisa di-PO ulang.
        </p>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" onclick="closeHapusPoModal()"
                class="h-10 px-5 rounded-xl border border-[#CBD5E1] text-[#475569] hover:bg-[#F8FAFC] text-[13px] font-semibold cursor-pointer">
                Batal
            </button>
            <button type="button" onclick="document.getElementById('hapus_po_form').submit()"
                class="h-10 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-[13px] font-semibold cursor-pointer">
                Ya, hapus
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function __toggleModal(id, show) {
        const m = document.getElementById(id);
        if (show) { m.classList.remove('hidden'); m.classList.add('flex'); }
        else     { m.classList.add('hidden');    m.classList.remove('flex'); }
    }

    /* ── Buat PO ── */
    function openCreatePoModal(idPesanan, nomorPesanan, jumlah, idBahan) {
        document.getElementById('modal_id_pesanan').value = idPesanan;
        document.getElementById('modal_nomor_pesanan').value = nomorPesanan;
        document.getElementById('modal_jumlah').value = jumlah;
        const select = document.getElementById('modal_id_harga_beli');
        for (const opt of select.options) {
            if (parseInt(opt.dataset.bahan) === idBahan) { opt.selected = true; break; }
        }
        __toggleModal('createPoModal', true);
    }
    function closeCreatePoModal() { __toggleModal('createPoModal', false); }

    /* ── Update status ── */
    const STATUSES = ['Dipesan ke Vendor', 'Dalam Pengiriman', 'Tiba di Cabang'];
    function openUpdateStatusModal(idPengadaan, index, nomorPo) {
        document.getElementById('update_status_nomor').textContent = nomorPo;
        document.getElementById('update_status_select').value = STATUSES[index];
        document.getElementById('update_status_form').action = `{{ url('/pengadaan-kaos') }}/${idPengadaan}/status`;
        __toggleModal('updateStatusModal', true);
    }
    function closeUpdateStatusModal() { __toggleModal('updateStatusModal', false); }

    /* ── Hapus PO ── */
    function confirmHapusPo(idPengadaan, nomorPo) {
        document.getElementById('hapus_po_nomor').textContent = nomorPo;
        document.getElementById('hapus_po_form').action = `{{ url('/pengadaan-kaos') }}/${idPengadaan}`;
        __toggleModal('hapusPoModal', true);
    }
    function closeHapusPoModal() { __toggleModal('hapusPoModal', false); }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeCreatePoModal(); closeUpdateStatusModal(); closeHapusPoModal();
        }
    });
</script>
@endpush
@endsection

@extends('layouts.app')
@section('title', 'Master Komponen')

@section('content')

<div class="mb-6 animate-fade-in">
    <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Sistem</p>
    <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight mb-5">Master komponen</h1>

    {{-- Tab pills ala Tend --}}
    <div class="flex flex-wrap gap-2">
        @foreach(['bahan' => 'Bahan & HPP kaos', 'ukuran' => 'Ukuran & surcharge', 'sablon' => 'Jenis & tarif sablon', 'potongan' => 'Potongan member'] as $key => $label)
            <a href="{{ route('master.index', ['tab' => $key]) }}"
               class="h-8 px-4 inline-flex items-center rounded-full text-[13px] font-semibold transition-all
                      {{ $tab === $key
                          ? 'bg-accent-600 text-white'
                          : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <form action="{{ route('master.index') }}" method="GET" class="mt-4 flex flex-wrap items-center gap-2">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="flex items-center gap-2 bg-white border border-gray-200 rounded-full px-4 h-9 w-full sm:w-72
                    focus-within:border-[#e5253b] focus-within:ring-2 focus-within:ring-accent-500/15 transition-all">
            <svg class="text-gray-400 shrink-0" width="13" height="13" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari data master…"
                   class="bg-transparent text-[13px] text-gray-700 placeholder-gray-400 focus:outline-none w-full">
        </div>
        <button type="submit"
                class="h-9 px-4 rounded-full bg-[#e5253b] hover:bg-[#c51d31] text-white text-[12px] font-semibold transition-all">
            Cari
        </button>
        @if($q !== '')
            <a href="{{ route('master.index', ['tab' => $tab]) }}"
               class="h-9 px-4 inline-flex items-center rounded-full border border-gray-200 text-[12px] font-semibold text-gray-600 hover:bg-gray-50">
                Reset
            </a>
        @endif
    </form>
</div>

@php
    $masterChartColors = ['#7c3aed', '#2563eb', '#f59e0b', '#16a34a'];
    $masterChartTotal = array_sum($masterCounts);
    $masterChartStart = 0;
    $masterChartColorIndex = 0;
    $masterChartSlices = [];
    foreach ($masterCounts as $label => $count) {
        $end = $masterChartTotal > 0 ? $masterChartStart + ((int) $count / $masterChartTotal * 360) : $masterChartStart;
        if ($end > $masterChartStart) $masterChartSlices[] = $masterChartColors[$masterChartColorIndex] . ' ' . $masterChartStart . 'deg ' . $end . 'deg';
        $masterChartStart = $end;
        $masterChartColorIndex++;
    }
    $masterPieBackground = $masterChartSlices ? 'conic-gradient(' . implode(', ', $masterChartSlices) . ')' : '#e5e7eb';
    $maxTarifSablon = max(1, (int) $tarifSablonChart->max('tarif'));
@endphp
<div class="analytics-panel-grid mb-5">
    <section class="analytics-panel-card" aria-labelledby="master-mix-title">
        <div class="analytics-panel-heading">
            <div><h2 id="master-mix-title">Komposisi master data</h2><p>Jumlah data di setiap kelompok komponen</p></div>
            <span class="analytics-total">{{ number_format($masterChartTotal) }} data</span>
        </div>
        <div class="analytics-chart-content">
            <div class="analytics-pie" role="img" aria-label="Komposisi master data: {{ collect($masterCounts)->map(fn ($value, $label) => $label . ' ' . $value)->implode(', ') }}"
                 style="background:{{ $masterPieBackground }}"><div><strong>{{ number_format($masterChartTotal) }}</strong><span>komponen</span></div></div>
            <ul class="analytics-legend">
                @foreach($masterCounts as $label => $count)
                    <li><i style="background:{{ $masterChartColors[$loop->index] }}"></i><span>{{ $label }}</span><strong>{{ $count }}</strong></li>
                @endforeach
            </ul>
        </div>
    </section>
    <section class="analytics-panel-card" aria-labelledby="master-tarif-title">
        <div class="analytics-panel-heading">
            <div><h2 id="master-tarif-title">Tarif jenis sablon</h2><p>Perbandingan tarif pada master komponen</p></div>
            <a href="{{ route('kalkulator.index') }}" class="analytics-total">Buka kalkulator ↗</a>
        </div>
        <div class="analytics-horizontal-bars">
            @forelse($tarifSablonChart as $sablon)
                <div class="analytics-horizontal-row">
                    <div><span>{{ $sablon->nama_sablon }}</span><strong>Rp {{ number_format($sablon->tarif, 0, ',', '.') }}</strong></div>
                    <div class="analytics-horizontal-track"><i style="width:{{ round($sablon->tarif / $maxTarifSablon * 100) }}%; background:#7c3aed"></i></div>
                </div>
            @empty
                <p class="analytics-empty">Belum ada data tarif sablon.</p>
            @endforelse
        </div>
    </section>
</div>

@if($tab === 'bahan')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-bold text-[14px] text-gray-900">Bahan kain &amp; harga modal aktif</h2>
            </div>
            <table class="w-full text-left mobile-card-table">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Nama bahan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Gramasi</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide text-right">HPP kaos</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($bahans as $b)
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td data-label="Nama bahan" class="px-5 py-3.5 text-[13px] font-semibold text-gray-900">{{ $b->nama_bahan }}</td>
                            <td data-label="Gramasi" class="px-5 py-3.5 text-[12px] text-gray-500">{{ $b->gramasi ?? '—' }}</td>
                            <td data-label="HPP kaos" class="px-5 py-3.5 text-right font-mono font-bold text-[13px] text-gray-900 tabular-nums">
                                Rp {{ number_format($b->hargaAktif->nilai_harga ?? 0, 0, ',', '.') }}
                            </td>
                            <td data-label="Aksi" class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="toggleMasterEdit('bahan-edit-{{ $b->id_bahan }}')"
                                            class="action-icon action-icon-edit" title="Ubah" aria-label="Ubah">@include('components.action-icon', ['type' => 'edit'])</button>
                                    <form action="{{ route('master.bahan.destroy', $b->id_bahan) }}" method="POST"
                                          onsubmit="return confirm('Hapus bahan ini?')" class="">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="action-icon action-icon-delete" title="Hapus" aria-label="Hapus">@include('components.action-icon', ['type' => 'delete'])</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="bahan-edit-{{ $b->id_bahan }}" class="hidden bg-gray-50/70">
                            <td colspan="4" class="px-5 py-4">
                                <form action="{{ route('master.bahan.update', $b->id_bahan) }}" method="POST"
                                      class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-end">
                                    @csrf @method('PUT')
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Nama bahan</label>
                                        <input name="nama_bahan" type="text" required value="{{ $b->nama_bahan }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Gramasi</label>
                                        <input name="gramasi" type="text" value="{{ $b->gramasi }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">HPP kaos (Rp)</label>
                                        <input name="nilai_harga" type="number" min="1000" required value="{{ $b->hargaAktif->nilai_harga ?? '' }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] font-mono text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <button type="submit"
                                            class="h-9 px-4 rounded-full bg-[#e5253b] hover:bg-[#c51d31] text-white text-[12px] font-semibold transition-all">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{-- Riwayat harga --}}
            <div class="px-5 py-3 bg-gray-50 border-t border-b border-gray-100">
                <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Riwayat perubahan harga beli</span>
            </div>
            <table class="w-full text-left">
                <tbody class="divide-y divide-gray-50">
                    @foreach($riwayatHarga as $rh)
                        <tr class="hover:bg-gray-50/60">
                            <td class="px-5 py-2.5 text-[13px] font-semibold text-gray-900">{{ $rh->bahan->nama_bahan ?? '—' }}</td>
                            <td class="px-5 py-2.5 font-mono font-bold text-[13px] text-gray-900 tabular-nums">Rp {{ number_format($rh->nilai_harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-2.5 font-mono text-[11px] text-gray-400 tabular-nums">
                                {{ $rh->tanggal_mulai->format('d-m-Y') }} s/d {{ $rh->tanggal_akhir ? $rh->tanggal_akhir->format('d-m-Y') : 'Sekarang' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-5 h-fit animate-slide-up stagger-1">
            <h3 class="font-bold text-[14px] text-gray-900 mb-4">Tambah bahan &amp; HPP</h3>
            <form action="{{ route('master.bahan.store') }}" method="POST" class="space-y-3">
                @csrf
                <input name="nama_bahan" type="text" required placeholder="Cotton Combed 20s"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                <input name="gramasi" type="text" placeholder="190-200 gsm"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                <input name="nilai_harga" type="number" min="1000" required placeholder="HPP (Rp)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                <button type="submit"
                        class="w-full h-10 rounded-full bg-accent-600 hover:bg-accent-700 text-white text-[13px] font-semibold
                               shadow-md shadow-accent-500/25 transition-all">
                    Simpan bahan
                </button>
            </form>
        </div>
    </div>

@elseif($tab === 'ukuran')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Ukuran</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide text-right">Biaya tambahan</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($ukurans as $u)
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-900">{{ $u->nama_ukuran }}</td>
                            <td class="px-5 py-3.5 text-right font-mono font-bold text-[13px] text-gray-900 tabular-nums">Rp {{ number_format($u->biaya_tambahan, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="toggleMasterEdit('ukuran-edit-{{ $u->id_ukuran }}')"
                                            class="action-icon action-icon-edit" title="Ubah" aria-label="Ubah">@include('components.action-icon', ['type' => 'edit'])</button>
                                    <form action="{{ route('master.ukuran.destroy', $u->id_ukuran) }}" method="POST"
                                          onsubmit="return confirm('Hapus ukuran ini?')" class="">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="action-icon action-icon-delete" title="Hapus" aria-label="Hapus">@include('components.action-icon', ['type' => 'delete'])</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="ukuran-edit-{{ $u->id_ukuran }}" class="hidden bg-gray-50/70">
                            <td colspan="3" class="px-5 py-4">
                                <form action="{{ route('master.ukuran.update', $u->id_ukuran) }}" method="POST"
                                      class="grid grid-cols-1 sm:grid-cols-3 gap-2 items-end">
                                    @csrf @method('PUT')
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Nama ukuran</label>
                                        <input name="nama_ukuran" type="text" required value="{{ $u->nama_ukuran }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Biaya tambahan (Rp)</label>
                                        <input name="biaya_tambahan" type="number" min="0" required value="{{ $u->biaya_tambahan }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] font-mono text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <button type="submit"
                                            class="h-9 px-4 rounded-full bg-[#e5253b] hover:bg-[#c51d31] text-white text-[12px] font-semibold transition-all">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-5 h-fit animate-slide-up stagger-1">
            <h3 class="font-bold text-[14px] text-gray-900 mb-4">Tambah ukuran</h3>
            <form action="{{ route('master.ukuran.store') }}" method="POST" class="space-y-3">
                @csrf
                <input name="nama_ukuran" type="text" required placeholder="Nama ukuran (mis. 4XL)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                <input name="biaya_tambahan" type="number" min="0" value="0" required placeholder="Biaya tambahan (Rp)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                <button type="submit"
                        class="w-full h-10 rounded-full bg-accent-600 hover:bg-accent-700 text-white text-[13px] font-semibold
                               shadow-md shadow-accent-500/25 transition-all">
                    Simpan ukuran
                </button>
            </form>
        </div>
    </div>

@elseif($tab === 'sablon')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Jenis sablon</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Area cetak</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide text-right">Tarif / titik</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($sablons as $s)
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5 text-[13px] font-semibold text-gray-900">{{ $s->nama_sablon }}</td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-500">{{ $s->area_cetak ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-right font-mono font-bold text-[13px] text-gray-900 tabular-nums">Rp {{ number_format($s->tarif, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="toggleMasterEdit('sablon-edit-{{ $s->id_jenis_sablon }}')"
                                            class="action-icon action-icon-edit" title="Ubah" aria-label="Ubah">@include('components.action-icon', ['type' => 'edit'])</button>
                                    <form action="{{ route('master.sablon.destroy', $s->id_jenis_sablon) }}" method="POST"
                                          onsubmit="return confirm('Hapus jenis sablon?')" class="">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="action-icon action-icon-delete" title="Hapus" aria-label="Hapus">@include('components.action-icon', ['type' => 'delete'])</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="sablon-edit-{{ $s->id_jenis_sablon }}" class="hidden bg-gray-50/70">
                            <td colspan="4" class="px-5 py-4">
                                <form action="{{ route('master.sablon.update', $s->id_jenis_sablon) }}" method="POST"
                                      class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-end">
                                    @csrf @method('PUT')
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Jenis sablon</label>
                                        <input name="nama_sablon" type="text" required value="{{ $s->nama_sablon }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Area cetak</label>
                                        <input name="area_cetak" type="text" value="{{ $s->area_cetak }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Tarif / titik (Rp)</label>
                                        <input name="tarif" type="number" min="1000" required value="{{ $s->tarif }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] font-mono text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <button type="submit"
                                            class="h-9 px-4 rounded-full bg-[#e5253b] hover:bg-[#c51d31] text-white text-[12px] font-semibold transition-all">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-5 h-fit animate-slide-up stagger-1">
            <h3 class="font-bold text-[14px] text-gray-900 mb-4">Tambah jenis sablon</h3>
            <form action="{{ route('master.sablon.store') }}" method="POST" class="space-y-3">
                @csrf
                <input name="nama_sablon" type="text" required placeholder="Nama teknik sablon"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                <input name="area_cetak" type="text" placeholder="Area cetak (A3 / A4 / Logo)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                <input name="tarif" type="number" min="1000" required placeholder="Tarif (Rp)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                <button type="submit"
                        class="w-full h-10 rounded-full bg-accent-600 hover:bg-accent-700 text-white text-[13px] font-semibold
                               shadow-md shadow-accent-500/25 transition-all">
                    Simpan sablon
                </button>
            </form>
        </div>
    </div>

@else {{-- potongan --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Min. nilai pesanan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Potongan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Masa berlaku</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($potongans as $pt)
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5 font-mono font-bold text-[13px] text-gray-900 tabular-nums">Rp {{ number_format($pt->batas_min_nilai_pesanan, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 font-mono font-bold text-[13px] text-accent-600 tabular-nums">{{ $pt->persentase_potongan }}%</td>
                            <td class="px-5 py-3.5 font-mono text-[12px] text-gray-500 tabular-nums">
                                {{ $pt->tanggal_mulai->format('d-m-Y') }} s/d {{ $pt->tanggal_akhir ? $pt->tanggal_akhir->format('d-m-Y') : 'Aktif terus' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="toggleMasterEdit('potongan-edit-{{ $pt->id_potongan }}')"
                                            class="action-icon action-icon-edit" title="Ubah" aria-label="Ubah">@include('components.action-icon', ['type' => 'edit'])</button>
                                    <form action="{{ route('master.potongan.destroy', $pt->id_potongan) }}" method="POST"
                                          onsubmit="return confirm('Hapus aturan potongan?')" class="">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="action-icon action-icon-delete" title="Hapus" aria-label="Hapus">@include('components.action-icon', ['type' => 'delete'])</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr id="potongan-edit-{{ $pt->id_potongan }}" class="hidden bg-gray-50/70">
                            <td colspan="4" class="px-5 py-4">
                                <form action="{{ route('master.potongan.update', $pt->id_potongan) }}" method="POST"
                                      class="grid grid-cols-1 sm:grid-cols-5 gap-2 items-end">
                                    @csrf @method('PUT')
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Min. nilai (Rp)</label>
                                        <input name="batas_min_nilai_pesanan" type="number" min="0" required value="{{ $pt->batas_min_nilai_pesanan }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] font-mono text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Diskon (%)</label>
                                        <input name="persentase_potongan" type="number" min="1" max="50" required value="{{ $pt->persentase_potongan }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] font-mono text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Mulai</label>
                                        <input name="tanggal_mulai" type="date" required value="{{ $pt->tanggal_mulai->format('Y-m-d') }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-500 mb-1">Akhir (opsional)</label>
                                        <input name="tanggal_akhir" type="date" value="{{ $pt->tanggal_akhir?->format('Y-m-d') }}"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-gray-200 text-[12px] text-gray-900 focus:outline-none focus:border-[#e5253b]">
                                    </div>
                                    <button type="submit"
                                            class="h-9 px-4 rounded-full bg-[#e5253b] hover:bg-[#c51d31] text-white text-[12px] font-semibold transition-all">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-5 h-fit animate-slide-up stagger-1">
            <h3 class="font-bold text-[14px] text-gray-900 mb-4">Tambah aturan potongan</h3>
            <form action="{{ route('master.potongan.store') }}" method="POST" class="space-y-3">
                @csrf
                <input name="batas_min_nilai_pesanan" type="number" min="0" required placeholder="Batas minimal nilai (Rp)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                <input name="persentase_potongan" type="number" min="1" max="50" required placeholder="Diskon (%)"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-600 mb-1">Mulai</label>
                        <input name="tanggal_mulai" type="date" value="{{ date('Y-m-d') }}" required
                               class="w-full h-9 px-2.5 rounded-xl bg-gray-50 border border-gray-200 text-[12px]
                                      focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-600 mb-1">Akhir (opsional)</label>
                        <input name="tanggal_akhir" type="date"
                               class="w-full h-9 px-2.5 rounded-xl bg-gray-50 border border-gray-200 text-[12px]
                                      focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                    </div>
                </div>
                <button type="submit"
                        class="w-full h-10 rounded-full bg-accent-600 hover:bg-accent-700 text-white text-[13px] font-semibold
                               shadow-md shadow-accent-500/25 transition-all">
                    Simpan aturan
                </button>
            </form>
        </div>
    </div>
@endif

@push('scripts')
<script>
    function toggleMasterEdit(id) {
        const row = document.getElementById(id);
        if (row) row.classList.toggle('hidden');
    }
</script>
@endpush
@endsection

@extends('layouts.app')
@section('title', 'Pelanggan')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">CRM</p>
        <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight">Pelanggan</h1>
    </div>
    <button type="button" onclick="openCustomerModal()"
            class="inline-flex items-center gap-1.5 h-9 px-5 rounded-full bg-accent-600 hover:bg-accent-700
                   text-white text-[13px] font-semibold shadow-md shadow-accent-500/25 transition-all shrink-0">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Tambah pelanggan
    </button>
</div>

{{-- Search --}}
<div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm mb-4 px-4 py-3 animate-slide-up">
    <form action="{{ route('customer.index') }}" method="GET"
          class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-full px-4 h-9 w-full sm:w-80
                 focus-within:bg-white focus-within:border-accent-600 focus-within:ring-2 focus-within:ring-accent-500/15 transition-all">
        <svg class="text-gray-400 shrink-0" width="13" height="13" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau nomor WhatsApp…"
               class="bg-transparent text-[13px] text-gray-700 placeholder-gray-400 focus:outline-none w-full">
    </form>
</div>

@php
    $memberChartCount = (int) ($customerCategoryChart['Member'] ?? 0);
    $nonMemberChartCount = (int) ($customerCategoryChart['Non-Member'] ?? 0);
    $customerChartTotal = $memberChartCount + $nonMemberChartCount;
    $memberChartShare = $customerChartTotal > 0 ? round($memberChartCount / $customerChartTotal * 100) : 0;
    $maxCustomerOrders = max(1, (int) $topCustomersChart->max('pesanan_count'));
@endphp
<div class="analytics-panel-grid mb-4">
    <section class="analytics-panel-card" aria-labelledby="customer-mix-title">
        <div class="analytics-panel-heading">
            <div><h2 id="customer-mix-title">Komposisi pelanggan</h2><p>{{ $q ? 'Hasil pencarian saat ini' : 'Kategori seluruh pelanggan' }}</p></div>
            <span class="analytics-total">{{ number_format($customerChartTotal) }} orang</span>
        </div>
        <div class="analytics-chart-content">
            <div class="analytics-pie" role="img" aria-label="{{ $memberChartCount }} member dan {{ $nonMemberChartCount }} non-member"
                 style="background:conic-gradient(#7c3aed 0 {{ $memberChartShare }}%, #2563eb {{ $memberChartShare }}% 100%)">
                <div><strong>{{ $customerChartTotal }}</strong><span>pelanggan</span></div>
            </div>
            <ul class="analytics-legend">
                <li><i style="background:#7c3aed"></i><span>Member</span><strong>{{ $memberChartCount }}</strong></li>
                <li><i style="background:#2563eb"></i><span>Non-member</span><strong>{{ $nonMemberChartCount }}</strong></li>
            </ul>
        </div>
    </section>
    <section class="analytics-panel-card" aria-labelledby="customer-orders-title">
        <div class="analytics-panel-heading">
            <div><h2 id="customer-orders-title">Pelanggan aktif</h2><p>5 pelanggan dengan order terbanyak</p></div>
            <span class="analytics-total">{{ $customers->total() }} terdaftar</span>
        </div>
        <div class="analytics-horizontal-bars">
            @forelse($topCustomersChart as $customerChart)
                <div class="analytics-horizontal-row">
                    <div><span>{{ $customerChart->nama }}</span><strong>{{ $customerChart->pesanan_count }} order</strong></div>
                    <div class="analytics-horizontal-track"><i style="width:{{ round($customerChart->pesanan_count / $maxCustomerOrders * 100) }}%; background:{{ $loop->index % 2 === 0 ? '#7c3aed' : '#2563eb' }}"></i></div>
                </div>
            @empty
                <p class="analytics-empty">Belum ada data pelanggan.</p>
            @endforelse
        </div>
    </section>
</div>

@php
    $customerTrendMax = max(1, (int) $pelangganAktifTahunan->max());
    $customerTrendPoints = $pelangganAktifTahunan->map(fn ($value, $index) => [
        'x' => 42 + ($index * 82),
        'y' => 198 - (($value / $customerTrendMax) * 150),
        'value' => $value,
    ]);
    $customerTrendLine = $customerTrendPoints->map(fn ($point) => $point['x'].','.round($point['y'], 1))->implode(' ');
    $customerTrendArea = '42,205 '.$customerTrendLine.' 944,205';
@endphp
<section class="report-trend-card mb-4" aria-labelledby="customer-trend-title">
    <div class="report-visual-heading">
        <div>
            <h2 id="customer-trend-title">Tren pelanggan aktif {{ $tahunAktif }}</h2>
            <p>Jumlah pelanggan unik yang membuat pesanan setiap bulan</p>
        </div>
        <span class="report-chart-tag">{{ number_format($pelangganBulanIni) }} pelanggan bulan ini</span>
    </div>
    <div class="report-trend-summary">
        <strong>{{ number_format($pelangganBulanIni) }} pelanggan</strong>
        <span class="{{ $perubahanPelanggan >= 0 ? 'is-up' : 'is-down' }}">
            {{ $perubahanPelanggan >= 0 ? '↗' : '↘' }} {{ abs($perubahanPelanggan) }} pelanggan
            @if($persenPerubahanPelanggan !== null) ({{ $perubahanPelanggan >= 0 ? '+' : '' }}{{ $persenPerubahanPelanggan }}%) @endif
            dibanding bulan lalu · bulan lalu {{ number_format($pelangganBulanLalu) }}
        </span>
    </div>
    <div class="report-trend-chart">
        <svg viewBox="0 0 986 242" role="img" aria-label="Grafik jumlah pelanggan aktif bulanan sepanjang tahun {{ $tahunAktif }}">
            <defs>
                <linearGradient id="customerTrendFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stop-color="#2563eb" stop-opacity=".2"/><stop offset="100%" stop-color="#2563eb" stop-opacity="0"/></linearGradient>
            </defs>
            @foreach([48, 98, 148, 198] as $gridY)
                <line x1="42" x2="944" y1="{{ $gridY }}" y2="{{ $gridY }}" stroke="#e7ebf0" stroke-width="1" />
            @endforeach
            <polygon points="{{ $customerTrendArea }}" fill="url(#customerTrendFill)" />
            <polyline points="{{ $customerTrendLine }}" fill="none" stroke="#2563eb" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" />
            @foreach($customerTrendPoints as $index => $point)
                <circle cx="{{ $point['x'] }}" cy="{{ round($point['y'], 1) }}" r="{{ $index + 1 === now()->month ? 6 : 3.5 }}" fill="{{ $index + 1 === now()->month ? '#2563eb' : '#fff' }}" stroke="#2563eb" stroke-width="2"><title>{{ \Carbon\Carbon::create()->month($index + 1)->translatedFormat('F') }}: {{ $point['value'] }} pelanggan</title></circle>
                <text x="{{ $point['x'] }}" y="228" text-anchor="middle" class="report-trend-month">{{ \Carbon\Carbon::create()->month($index + 1)->translatedFormat('M') }}</text>
            @endforeach
        </svg>
    </div>
</section>

{{-- Tabel --}}
<div class="bg-white rounded-2xl border border-black/[0.06] overflow-hidden shadow-sm animate-slide-up stagger-1">
    @if($customers->isEmpty())
        <div class="py-16 text-center text-[13px] text-gray-400">
            {{ $q ? 'Pelanggan tidak ditemukan.' : 'Belum ada data pelanggan.' }}
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Pelanggan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">WhatsApp &amp; email</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Alamat</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Kategori</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">Order</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($customers as $c)
                        @php
                            $avColors=['#7c3aed','#2563eb','#059669','#d97706','#dc2626','#0891b2'];
                            $avBg=$avColors[$c->id_customer%count($avColors)];
                            $words=explode(' ',$c->nama);
                            $av=strtoupper(substr($words[0],0,1).(isset($words[1])?substr($words[1],0,1):''));
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition-colors group">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full text-white text-[11px] font-bold
                                                flex items-center justify-center shrink-0 select-none"
                                         style="background:{{ $avBg }}">{{ $av }}</div>
                                    <span class="text-[13px] font-semibold text-gray-900">{{ $c->nama }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-mono text-[12px] font-semibold text-gray-900 tabular-nums">{{ $c->no_whatsapp }}</div>
                                <div class="text-[11px] text-gray-400">{{ $c->email ?? '—' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-[12px] text-gray-500 max-w-xs truncate">{{ $c->alamat ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                @if($c->isMember())
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-accent-50 text-accent-600 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-accent-600"></span>Member
                                    </span>
                                @else
                                    <span class="text-[12px] text-gray-400">Non-Member</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-mono text-[12px] font-semibold text-gray-700 tabular-nums">
                                {{ $c->pesanan_count }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5 ">
                                    <button type="button" onclick='editCustomer(@json($c))'
                                            class="action-icon action-icon-edit" title="Ubah" aria-label="Ubah">@include('components.action-icon', ['type' => 'edit'])</button>
                                    <form action="{{ route('customer.destroy', $c->id_customer) }}" method="POST"
                                          class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="action-icon action-icon-delete" title="Hapus" aria-label="Hapus">@include('components.action-icon', ['type' => 'delete'])</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3.5 border-t border-gray-100 text-[13px]">{{ $customers->links() }}</div>
    @endif
</div>

{{-- Modal tambah/ubah --}}
<div id="customer-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl animate-slide-up">
        <h3 id="cust-modal-title" class="font-bold text-[16px] text-gray-900 mb-5">Tambah pelanggan</h3>
        <form id="cust-form" action="{{ route('customer.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" id="cust-method" name="_method" value="POST">
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Nama pelanggan</label>
                <input id="cu-nama" name="nama" type="text" required
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 focus:ring-2 focus:ring-accent-500/15 transition-all">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Nomor WhatsApp</label>
                <input id="cu-wa" name="no_whatsapp" type="text" required placeholder="081234567890"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 focus:ring-2 focus:ring-accent-500/15 transition-all">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Email</label>
                <input id="cu-email" name="email" type="email"
                       class="w-full h-10 px-3.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                              focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Alamat</label>
                <textarea id="cu-alamat" name="alamat" rows="2"
                          class="w-full px-3.5 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-900
                                 focus:outline-none focus:bg-white focus:border-accent-600 transition-all resize-none"></textarea>
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-gray-700 mb-1.5">Kategori</label>
                <select id="cu-kat" name="kategori"
                        class="w-full h-10 px-3 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-700
                               focus:outline-none focus:bg-white focus:border-accent-600 transition-all">
                    <option value="Non-Member">Non-Member</option>
                    <option value="Member">Member (diskon otomatis)</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCustomerModal()"
                        class="h-9 px-4 rounded-full border border-gray-200 text-[13px] font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="h-9 px-5 rounded-full bg-accent-600 hover:bg-accent-700 text-white text-[13px] font-semibold
                               shadow-sm shadow-accent-500/20 transition-all">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openCustomerModal() {
    document.getElementById('cust-modal-title').innerText = 'Tambah pelanggan';
    document.getElementById('cust-form').action = "{{ route('customer.store') }}";
    document.getElementById('cust-method').value = 'POST';
    ['cu-nama','cu-wa','cu-email','cu-alamat'].forEach(id=>document.getElementById(id).value='');
    document.getElementById('cu-kat').value = 'Non-Member';
    const m=document.getElementById('customer-modal'); m.classList.remove('hidden'); m.classList.add('flex');
}
function closeCustomerModal() {
    const m=document.getElementById('customer-modal'); m.classList.add('hidden'); m.classList.remove('flex');
}
function editCustomer(c) {
    document.getElementById('cust-modal-title').innerText = 'Ubah data pelanggan';
    document.getElementById('cust-form').action = `/customer/${c.id_customer}`;
    document.getElementById('cust-method').value = 'PUT';
    document.getElementById('cu-nama').value = c.nama;
    document.getElementById('cu-wa').value = c.no_whatsapp;
    document.getElementById('cu-email').value = c.email||'';
    document.getElementById('cu-alamat').value = c.alamat||'';
    document.getElementById('cu-kat').value = c.kategori;
    const m=document.getElementById('customer-modal'); m.classList.remove('hidden'); m.classList.add('flex');
}
</script>
@endpush
@endsection

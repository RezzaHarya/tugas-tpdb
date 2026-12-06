@extends('layouts.app')
@section('title', 'Ringkasan')

@section('content')

{{-- Header: Date/Branch context + Heading + Quick Actions (Tend Today style) --}}
<div class="mb-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <div>
        <p class="text-[12px] mb-1" style="color:var(--color-text-secondary)">
            <span id="live-date">{{ now()->translatedFormat('l, d F Y') }}</span>
            @if($user->isOwner())
                · {{ $cabangId ? ($cabangs->firstWhere('id_cabang', $cabangId)?->nama_cabang ?? 'Cabang') : 'Semua cabang' }}
            @else
                · {{ $user->cabang->nama_cabang ?? 'Cabang aktif' }}
            @endif
        </p>
        <h1 class="font-display font-bold text-[28px] leading-tight" style="color:var(--color-text-primary)">
            Dashboard
        </h1>
    </div>

    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
        @if($user->isOwner())
            <form method="GET" action="{{ route('dashboard') }}">
                <select name="cabang_id" onchange="this.form.submit()"
                        class="h-9 pl-3.5 pr-8 rounded-xl border text-[13px] font-medium focus:outline-none"
                        style="background:var(--color-surface-base); border-color:var(--color-border-strong); color:var(--color-text-primary)">
                    <option value="">Semua cabang</option>
                    @foreach($cabangs as $c)
                        <option value="{{ $c->id_cabang }}" {{ (string)$cabangId === (string)$c->id_cabang ? 'selected' : '' }}>{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            </form>
        @endif

        <a href="{{ route('pesanan.create') }}"
           class="inline-flex items-center gap-2 h-9 px-4 rounded-xl border text-[13px] font-semibold hover:bg-[#F8FAFC] transition-colors"
           style="background:var(--color-surface-base); border-color:var(--color-border-strong); color:var(--color-text-primary)">
            Buat pesanan
        </a>

        <a href="{{ route('pesanan.index', ['filter' => 'deadline']) }}"
           class="inline-flex items-center gap-2 h-9 px-4 rounded-xl text-[13px] font-semibold transition-colors"
           style="background:#FEE2E2; color:#DC2626"
           onmouseover="this.style.background='#FECACA'"
           onmouseout="this.style.background='#FEE2E2'">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
            Deadline kritis · <span class="font-mono tabular-nums">{{ $tenggatKritis }}</span>
        </a>
    </div>
</div>

{{-- 4 KPI Stat Cards (Featured Blue #1 + 3 Clean White Cards with top-right ↗) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
    @php
        $aktifTotal = $tahapanProduksi->except('Selesai')->sum();
        $cards = [
            [
                'label' => 'Total omzet',
                'value' => 'Rp '.number_format($totalOmset, 0, ',', '.'),
                'pill'  => number_format($totalPesanan).' order',
                'pillStyle' => 'badge-brand',
                'mono'  => true,
                'href'  => route('laporan.index'),
            ],
            [
                'label' => 'Sisa piutang',
                'value' => 'Rp '.number_format($sisaPiutang, 0, ',', '.'),
                'pill'  => $jumlahPiutangInvoice.' belum lunas',
                'pillStyle' => $jumlahPiutangInvoice > 0 ? 'badge-warning' : 'badge-success',
                'mono'  => true,
                'href'  => route('invoice.index'),
            ],
            [
                'label' => 'Aktif produksi',
                'value' => (string) $aktifTotal,
                'pill'  => number_format($totalPcs).' total pcs',
                'pillStyle' => 'badge-brand',
                'mono'  => false,
                'href'  => route('pesanan.index'),
            ],
            [
                'label' => 'Deadline kritis',
                'value' => (string) $tenggatKritis,
                'pill'  => $tahapanProduksi['Selesai'].' selesai',
                'pillStyle' => $tenggatKritis > 0 ? 'badge-danger' : 'badge-success',
                'mono'  => false,
                'href'  => route('pesanan.index', ['filter' => 'deadline']),
            ],
        ];
    @endphp
    @foreach($cards as $idx => $c)
        @php $featured = $idx === 0; @endphp
        <div data-motion="card"
             class="rounded-[20px] border px-5 py-4 flex flex-col justify-between transition-colors"
             style="{{ $featured
                ? 'background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); border-color: #1D4ED8; color: #FFFFFF;'
                : 'background: var(--color-surface-base); border-color: var(--color-border);' }}">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-[12px] font-medium"
                      style="color:{{ $featured ? '#DBEAFE' : 'var(--color-text-secondary)' }}">{{ $c['label'] }}</span>
                <a href="{{ $c['href'] }}" title="Lihat {{ strtolower($c['label']) }}"
                   class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-colors {{ $featured ? 'bg-white/20 text-white hover:bg-white/30' : 'border border-[#E2E8F0] text-[#4B5C70] hover:bg-[#EBF2FA]' }}">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 17 17 7M7 7h10v10"/>
                    </svg>
                </a>
            </div>
            <div class="flex items-baseline gap-2.5 flex-wrap">
                <span class="stat-value {{ $c['mono'] ? 'font-mono tabular-nums text-[21px]' : 'tabular-nums' }}"
                      style="{{ $featured ? 'color:#FFFFFF;' : '' }}">{{ $c['value'] }}</span>
                @if($featured)
                    <span class="badge bg-white/20 text-white tabular-nums">{{ $c['pill'] }}</span>
                @else
                    <span class="badge {{ $c['pillStyle'] }} tabular-nums">{{ $c['pill'] }}</span>
                @endif
            </div>
            @if($idx === 3)
                <svg viewBox="0 0 180 34" class="w-full h-8 mt-2 overflow-visible" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="kpiSparkGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#2563EB" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#2563EB" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <path d="M0,28 C25,26 35,10 55,16 C75,22 90,6 115,14 C135,20 155,8 180,12 L180,34 L0,34 Z" fill="url(#kpiSparkGrad)"/>
                    <path d="M0,28 C25,26 35,10 55,16 C75,22 90,6 115,14 C135,20 155,8 180,12" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round"/>
                </svg>
            @endif
        </div>
    @endforeach
</div>

@php
    $kanbanStages = [
        "Menunggu Bahan"  => ["dot" => "#94A3B8", "next" => "Produksi Sablon", "btn" => "Mulai sablon", "btnOutline" => true],
        "Produksi Sablon" => ["dot" => "#A3E635", "next" => "Selesai Sablon",  "btn" => "Selesai sablon", "btnOutline" => false],
        "Selesai Sablon"  => ["dot" => "#2563EB", "next" => "Siap Diambil",    "btn" => "Siap diambil", "btnOutline" => false],
        "Siap Diambil"    => ["dot" => "#16A34A", "next" => "Selesai",         "btn" => "Selesaikan", 'btnOutline' => false],
    ];
    $groupedOrders = $pesananAktif->groupBy("status_pesanan");
    $avPalette = ["#2563EB", "#1D4ED8", "#10B981", "#F59E0B", "#6366F1"];
@endphp

{{-- Row 2: Sales Report (Omzet Bulanan) + Sales Activity (Aktivitas Produksi Donut) --}}
<div class="grid grid-cols-1 xl:grid-cols-12 gap-5 mb-5">
    <div class="xl:col-span-7 rounded-3xl border px-6 py-5" style="background:var(--color-surface-base); border-color:var(--color-border)">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display font-bold text-[15px]" style="color:var(--color-text-primary)">Omzet bulanan</h2>
            <span class="text-[12px] font-mono tabular-nums" style="color:var(--color-text-secondary)">6 bulan terakhir</span>
        </div>
        @php
            $maxBulan = max(1, $omzetBulanan->max("omzet") ?? 1);
            $peakKey = $omzetBulanan->sortByDesc("omzet")->first()["key"] ?? null;
            $latestMonth = $omzetBulanan->last();
        @endphp
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5 pt-2">
            <div class="flex-1 h-44 flex items-end justify-between gap-3">
                @foreach($omzetBulanan as $bIdx => $m)
                    @php
                        $pct = $m['omzet'] > 0 ? max(24, (int) round(($m['omzet'] / $maxBulan) * 100)) : 18;
                        $isPeak = $m['key'] === $peakKey && $m['omzet'] > 0;
                        $barBg = $isPeak
                            ? 'background: linear-gradient(180deg, #2563EB 0%, #60A5FA 100%);'
                            : ($bIdx % 2 === 0
                                ? 'background: linear-gradient(180deg, #A3E635 0%, #ECFCCB 100%);'
                                : 'background: linear-gradient(180deg, #93C5FD 0%, #EFF6FF 100%);');
                    @endphp
                    <div class="flex-1 h-full flex flex-col items-center justify-end gap-2"
                         title="{{ $m["full"] }}: Rp {{ number_format($m["omzet"], 0, ",", ".") }}">
                        <div class="w-full flex-1 flex items-end justify-center">
                            <div class="w-full max-w-[44px] rounded-t-xl rounded-b-md transition-colors"
                                 style="height:{{ $pct }}%; {{ $barBg }}">
                            </div>
                        </div>
                        <span class="font-mono text-[11px] tabular-nums {{ $isPeak ? "font-semibold" : "" }}"
                              style="color:{{ $isPeak ? "var(--color-text-primary)" : "var(--color-text-muted)" }}">
                            {{ $m["label"] }}
                        </span>
                    </div>
                @endforeach
            </div>
            <div class="sm:text-right shrink-0 pb-1">
                <div class="font-display font-bold text-[22px] tabular-nums leading-tight" style="color:var(--color-text-primary)">
                    Rp {{ number_format($latestMonth["omzet"] ?? 0, 0, ",", ".") }}
                </div>
                <div class="text-[11px] mt-1" style="color:var(--color-text-muted)">{{ $latestMonth["full"] ?? "-" }}</div>
            </div>
        </div>
    </div>

    <div class="xl:col-span-5 rounded-3xl border px-6 py-5 flex flex-col justify-between" style="background:var(--color-surface-base); border-color:var(--color-border)">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-display font-bold text-[15px]" style="color:var(--color-text-primary)">Aktivitas produksi</h2>
            <span class="text-[12px] font-mono tabular-nums" style="color:var(--color-text-secondary)">{{ $aktifTotal }} aktif</span>
        </div>
        @php
            $ringTotal = max(1, $aktifTotal);
            $s1 = $tahapanProduksi["Menunggu Bahan"] ?? 0;
            $s2 = $tahapanProduksi["Produksi Sablon"] ?? 0;
            $s3 = $tahapanProduksi["Selesai Sablon"] ?? 0;
            $s4 = $tahapanProduksi["Siap Diambil"] ?? 0;
            $cCirc = 2 * M_PI * 42;
            $d1 = ($s1 / $ringTotal) * $cCirc;
            $d2 = ($s2 / $ringTotal) * $cCirc;
            $d3 = ($s3 / $ringTotal) * $cCirc;
            $d4 = ($s4 / $ringTotal) * $cCirc;
        @endphp
        <div class="flex items-center justify-between gap-5 my-auto py-2">
            <div class="relative w-36 h-36 shrink-0 flex items-center justify-center">
                <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90">
                    <circle cx="50" cy="50" r="40" fill="none" stroke="#F1F5F9" stroke-width="13"/>
                    @if($s1 > 0)<circle cx="50" cy="50" r="40" fill="none" stroke="#CBD5E1" stroke-width="13" stroke-linecap="round" stroke-dasharray="{{ $d1 }} {{ $cCirc }}" stroke-dashoffset="0"/>@endif
                    @if($s2 > 0)<circle cx="50" cy="50" r="40" fill="none" stroke="#A3E635" stroke-width="13" stroke-linecap="round" stroke-dasharray="{{ $d2 }} {{ $cCirc }}" stroke-dashoffset="-{{ $d1 }}"/>@endif
                    @if($s3 > 0)<circle cx="50" cy="50" r="40" fill="none" stroke="#2563EB" stroke-width="13" stroke-linecap="round" stroke-dasharray="{{ $d3 }} {{ $cCirc }}" stroke-dashoffset="-{{ $d1 + $d2 }}"/>@endif
                    @if($s4 > 0)<circle cx="50" cy="50" r="40" fill="none" stroke="#16A34A" stroke-width="13" stroke-linecap="round" stroke-dasharray="{{ $d4 }} {{ $cCirc }}" stroke-dashoffset="-{{ $d1 + $d2 + $d3 }}"/>@endif
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="font-display font-bold text-[22px] leading-none tabular-nums" style="color:var(--color-text-primary)">{{ $aktifTotal }}</span>
                    <span class="text-[10px] mt-1" style="color:var(--color-text-muted)">Order aktif</span>
                </div>
            </div>
            <div class="flex-1 space-y-3">
                @foreach($kanbanStages as $stName => $stMeta)
                    <div>
                        <div class="font-display font-bold text-[16px] leading-none tabular-nums" style="color:var(--color-text-primary)">{{ $tahapanProduksi[$stName] ?? 0 }}</div>
                        <div class="flex items-center gap-1.5 mt-1 text-[11px]" style="color:var(--color-text-secondary)">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background:{{ $stMeta["dot"] }}"></span>
                            <span class="truncate">{{ $stName }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Row 3: Pelanggan Teratas + Kontribusi Cabang --}}
<div class="grid grid-cols-1 xl:grid-cols-12 gap-5 mb-5">
    <div class="{{ ($user->isOwner() && $bebanCabang->isNotEmpty()) ? "xl:col-span-6" : "xl:col-span-12" }} rounded-3xl border px-6 py-5" style="background:var(--color-surface-base); border-color:var(--color-border)">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-bold text-[14px]" style="color:var(--color-text-primary)">Pelanggan teratas</h3>
            <a href="{{ route("customer.index") }}" class="text-[12px] font-semibold" style="color:var(--color-text-brand)">Pelanggan &rsaquo;</a>
        </div>
        <div class="grid grid-cols-12 items-center rounded-xl px-3 py-2 text-[11px] font-medium mb-2"
             style="background:var(--color-surface-subtle); color:var(--color-text-muted)">
            <div class="col-span-6">Pelanggan</div>
            <div class="col-span-3 text-center">Order</div>
            <div class="col-span-3 text-right">Total</div>
        </div>
        <div class="divide-y" style="border-color:var(--color-border)">
            @forelse($pelangganTeratas as $cust)
                @php
                    $cWords = explode(" ", trim($cust->nama ?? "CS"));
                    $cAv = strtoupper(substr($cWords[0], 0, 1).(isset($cWords[1]) ? substr($cWords[1], 0, 1) : ""));
                    $cCol = $avPalette[$cust->id_customer % 5];
                @endphp
                <div class="grid grid-cols-12 items-center gap-2 py-2.5 px-1">
                    <div class="col-span-6 flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full text-white text-[11px] font-bold flex items-center justify-center shrink-0 select-none"
                             style="background:{{ $cCol }}">{{ $cAv }}</div>
                        <div class="min-w-0">
                            <div class="text-[12.5px] font-semibold truncate" style="color:var(--color-text-primary)">{{ $cust->nama }}</div>
                            <div class="text-[11px] truncate" style="color:var(--color-text-muted)">{{ $cust->kategori }}</div>
                        </div>
                    </div>
                    <div class="col-span-3 text-center">
                        <span class="badge {{ $cust->kategori === "Member" ? "badge-success" : "badge-brand" }} tabular-nums">
                            {{ (int) $cust->pesanan_count }}x
                        </span>
                    </div>
                    <div class="col-span-3 text-right font-mono text-[11.5px] font-semibold tabular-nums truncate"
                         style="color:var(--color-text-primary)">
                        Rp {{ number_format((int) ($cust->pesanan_sum_total_harga ?? 0), 0, ",", ".") }}
                    </div>
                </div>
            @empty
                <div class="py-6 text-center text-[12px]" style="color:var(--color-text-muted)">Belum ada data pelanggan.</div>
            @endforelse
        </div>
    </div>

    @if($user->isOwner() && $bebanCabang->isNotEmpty())
        <div class="xl:col-span-6 rounded-3xl border px-6 py-5" style="background:var(--color-surface-base); border-color:var(--color-border)">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-display font-bold text-[14px]" style="color:var(--color-text-primary)">Kontribusi cabang</h3>
                <a href="{{ route("laporan.index") }}" class="text-[12px] font-semibold" style="color:var(--color-text-brand)">Laporan &rsaquo;</a>
            </div>
            @php $maxOmzet = max(1, $bebanCabang->max("pesanan_sum_total_harga") ?? 1); @endphp
            <div class="space-y-4">
                @foreach($bebanCabang as $cb)
                    @php $omzet = (int)($cb->pesanan_sum_total_harga ?? 0); @endphp
                    <div>
                        <div class="flex justify-between text-[12.5px] mb-1.5">
                            <span class="font-medium truncate" style="color:var(--color-text-primary)">{{ $cb->nama_cabang }}</span>
                            <span class="font-mono font-semibold tabular-nums shrink-0 ml-2" style="color:var(--color-text-primary)">
                                Rp {{ number_format($omzet, 0, ",", ".") }}
                            </span>
                        </div>
                        <div class="h-2 w-full rounded-full overflow-hidden" style="background:var(--color-surface-muted)">
                            <div data-motion="bar" class="h-full rounded-full"
                                 style="width:{{ round(($omzet/$maxOmzet)*100) }}%; background:var(--color-brand); transform-origin:left"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

{{-- Row 4: Alur Produksi Kanban + Antrean & Tenggat --}}
<div class="space-y-5">
    <div class="rounded-3xl border p-5" style="background:var(--color-surface-base); border-color:var(--color-border)">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 class="font-display font-bold text-[15px]" style="color:var(--color-text-primary)">Alur produksi</h2>
            <div class="flex items-center gap-3">
                <span class="text-[12px] font-mono tabular-nums" style="color:var(--color-text-secondary)">
                    {{ $aktifTotal }} aktif · {{ $tahapanProduksi["Selesai"] }} selesai
                </span>
                <a href="{{ route("pesanan.index") }}" title="Lihat semua pesanan"
                   class="w-8 h-8 rounded-full border flex items-center justify-center hover:bg-[#EBF2FA] transition-colors"
                   style="border-color:var(--color-border-strong); color:var(--color-text-primary)">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 17 17 7M7 7h10v10"/>
                    </svg>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($kanbanStages as $stageName => $meta)
                @php
                    $items = $groupedOrders->get($stageName, collect());
                    $stageCount = $tahapanProduksi[$stageName] ?? $items->count();
                @endphp
                <div class="rounded-2xl p-2.5 flex flex-col gap-2.5" style="background:var(--color-surface-subtle); border:1px solid var(--color-border)">
                    <div class="flex items-center justify-between px-1 pt-0.5">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="w-2 h-2 rounded-full shrink-0" style="background:{{ $meta["dot"] }}"></span>
                            <span class="text-[12px] font-semibold truncate" style="color:var(--color-text-primary)">{{ $stageName }}</span>
                        </div>
                        <span class="px-1.5 py-0.5 rounded-md text-[11px] font-mono font-semibold tabular-nums"
                              style="background:var(--color-surface-base); color:var(--color-text-secondary); border:1px solid var(--color-border)">
                            {{ $stageCount }}
                        </span>
                    </div>

                    <div class="space-y-2">
                        @forelse($items->take(3) as $p)
                            @php
                                $words = explode(" ", trim($p->customer->nama ?? "CS"));
                                $av = strtoupper(substr($words[0], 0, 1).(isset($words[1]) ? substr($words[1], 0, 1) : ""));
                                $avCol = $avPalette[$p->id_customer % 5];
                                $isUrgent = $p->deadline && $p->deadline->lte(now()->addDays(3));
                            @endphp
                            <div data-motion="flow-card" class="rounded-xl border p-3"
                                 style="background:var(--color-surface-base); border-color:var(--color-border)">
                                <div class="flex items-start gap-2.5 mb-2.5">
                                    <div class="w-7 h-7 rounded-full text-white text-[10px] font-bold flex items-center justify-center shrink-0 select-none"
                                         style="background:{{ $avCol }}">{{ $av }}</div>
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route("pesanan.show", $p->id_pesanan) }}"
                                           class="block text-[12px] font-semibold truncate hover:underline"
                                           style="color:var(--color-text-primary)">
                                            {{ $p->customer->nama }}
                                        </a>
                                        <div class="text-[11px] truncate mt-0.5" style="color:var(--color-text-secondary)">
                                            <span class="font-mono tabular-nums">{{ $p->jumlah }} pcs</span> · {{ $p->bahan->nama_bahan }}
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-2 border-t" style="border-color:var(--color-border)">
                                    <span class="font-mono text-[11px] font-medium tabular-nums whitespace-nowrap"
                                          style="color:{{ $isUrgent ? "var(--color-status-danger)" : "var(--color-text-secondary)" }}">
                                        {{ $p->deadline ? $p->deadline->format("d M") : "-" }}
                                    </span>

                                    <form action="{{ route("pesanan.status", $p->id_pesanan) }}" method="POST" class="shrink-0">
                                        @csrf
                                        @method("PATCH")
                                        <input type="hidden" name="status_pesanan" value="{{ $meta["next"] }}">
                                        <button type="submit"
                                                class="h-7 px-2.5 rounded-xl text-[11px] font-medium whitespace-nowrap cursor-pointer transition-colors"
                                                style="{{ $meta["btnOutline"]
                                                    ? "background:#EFF6FF; color:#1D4ED8;"
                                                    : "background:#2563EB; color:#FFFFFF;" }}"
                                                onmouseover="this.style.background='{{ $meta["btnOutline"] ? "#DBEAFE" : "#1D4ED8" }}'"
                                                onmouseout="this.style.background='{{ $meta["btnOutline"] ? "#EFF6FF" : "#2563EB" }}'">
                                            {{ $meta["btn"] }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center text-[11px]" style="color:var(--color-text-muted)">
                                Kosong
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="rounded-3xl border overflow-hidden" style="background:var(--color-surface-base); border-color:var(--color-border)">
        <div class="flex items-center justify-between px-5 py-4 border-b" style="border-color:var(--color-border)">
            <div>
                <h2 class="font-display font-bold text-[15px]" style="color:var(--color-text-primary)">Antrean &amp; tenggat</h2>
                <p class="text-[11px] mt-0.5" style="color:var(--color-text-muted)">Urutan prioritas pengerjaan berdasarkan tenggat terdekat</p>
            </div>
            <span class="text-[12px] font-mono tabular-nums shrink-0" style="color:var(--color-text-secondary)">{{ $pesananAktif->count() }} terbaru</span>
        </div>

        <div class="divide-y" style="border-color:var(--color-border)">
            @forelse($pesananAktif->take(6) as $p)
                @php
                    $words = explode(" ", trim($p->customer->nama ?? "CS"));
                    $av = strtoupper(substr($words[0], 0, 1).(isset($words[1]) ? substr($words[1], 0, 1) : ""));
                    $avCol = $avPalette[$p->id_customer % 5];
                    $overdue = $p->deadline && $p->status_pesanan !== "Selesai" && $p->deadline->lt(now()->startOfDay());
                    $near = $p->deadline && $p->status_pesanan !== "Selesai" && $p->deadline->lte(now()->addDays(3));
                    $sisaHari = $p->deadline ? (int) now()->startOfDay()->diffInDays($p->deadline->copy()->startOfDay(), false) : null;
                @endphp
                <a href="{{ route("pesanan.show", $p->id_pesanan) }}"
                   class="flex items-start gap-3 px-5 py-3.5 transition-colors hover:bg-[#F8FAFC]"
                   style="{{ $overdue || $near ? "background:rgba(247, 221, 125, 0.18);" : "" }}">
                    <div class="w-8 h-8 rounded-full text-white text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5 select-none"
                         style="background:{{ $avCol }}">{{ $av }}</div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[13px] font-semibold truncate" style="color:var(--color-text-primary)">{{ $p->customer->nama }}</span>
                            <span class="font-mono text-[11px] shrink-0 tabular-nums"
                                  style="color:{{ $near ? "var(--color-status-danger)" : "var(--color-text-secondary)" }}">
                                {{ $p->deadline ? $p->deadline->format("d M") : "-" }}
                                @if($sisaHari !== null)
                                    · {{ $sisaHari < 0 ? "Telat ".abs($sisaHari)."h" : ($sisaHari === 0 ? "Hari ini" : "H-".$sisaHari) }}
                                @endif
                            </span>
                        </div>
                        <div class="text-[12px] truncate mt-0.5" style="color:var(--color-text-secondary)">
                            <span class="font-mono tabular-nums">{{ $p->nomor_pesanan }}</span> · <span class="font-mono tabular-nums">{{ $p->jumlah }} pcs</span> {{ $p->bahan->nama_bahan }}
                        </div>
                        <div class="mt-1.5 flex items-center gap-1.5 flex-wrap">
                            @if($overdue)
                                <span class="badge badge-danger">Terlambat</span>
                            @elseif($near)
                                <span class="badge badge-warning">Tenggat dekat</span>
                            @endif
                            <span class="badge {{ $p->status_pembayaran === "Lunas" ? "badge-success" : "badge-neutral" }}">
                                {{ $p->status_pembayaran }}
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="py-10 text-center text-[13px]" style="color:var(--color-text-muted)">
                    Belum ada pesanan aktif.
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function startLiveDate() {
    const el = document.getElementById('live-date');
    if (!el) return;
    const fmt = new Intl.DateTimeFormat('id-ID', {
        weekday: 'long', day: '2-digit', month: 'long', year: 'numeric',
        timeZone: 'Asia/Jakarta'
    });
    const update = () => { el.textContent = fmt.format(new Date()); };
    update();
    const dateTimer = setInterval(update, 1000);
    window.addEventListener('pagehide', () => clearInterval(dateTimer), { once: true });
})();
</script>
@endpush

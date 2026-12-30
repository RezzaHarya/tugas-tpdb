@extends('layouts.app')
@section('title', __('ui.dashboard'))

@section('content')
<div class="dashboard-layout">

{{-- Header: Date/Branch context + Heading + Quick Actions (Tend Today style) --}}
<div class="dashboard-heading mb-6">
    <div>
        <p class="text-sm mb-1" style="color:var(--color-text-secondary)">
            {{ now()->translatedFormat('l, d F Y') }}
            @if($user->isOwner())
                · {{ $cabangId ? ($cabangs->firstWhere('id_cabang', $cabangId)?->nama_cabang ?? __('ui.branches')) : __('ui.all_branches_option') }}
            @else
                · {{ $user->cabang->nama_cabang ?? __('ui.active_branch') }}
            @endif
        </p>
        <h1 class="font-display font-bold text-[28px] leading-tight tracking-tight" style="color:var(--color-text-primary)">
            {{ __('ui.dashboard') }}
        </h1>
    </div>

    <div class="dashboard-actions flex flex-wrap items-center gap-2.5">
        @if($user->isOwner())
            <form method="GET" action="{{ route('dashboard') }}">
                <select name="cabang_id" onchange="this.form.submit()"
                        class="h-9 pl-3.5 pr-8 rounded-full border text-sm font-medium focus:outline-none"
                        style="background:var(--color-surface-base); border-color:var(--color-border-strong); color:var(--color-text-primary)">
                    <option value="">{{ __('ui.all_branches_option') }}</option>
                    @foreach($cabangs as $c)
                        <option value="{{ $c->id_cabang }}" {{ (string)$cabangId === (string)$c->id_cabang ? 'selected' : '' }}>{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            </form>
        @endif

        <a href="{{ route('pesanan.create') }}"
           class="inline-flex items-center gap-2 h-9 px-4 rounded-full border text-sm font-semibold hover:bg-accent-50/60"
           style="background:var(--color-surface-base); border-color:var(--color-border-strong); color:var(--color-text-primary)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-brand)">
                <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
            {{ __('ui.new_order') }}
        </a>

        <a href="{{ route('pesanan.index', ['filter' => 'deadline']) }}"
           class="inline-flex items-center gap-2 h-9 px-4 rounded-full text-white text-sm font-semibold"
           style="background:var(--color-brand)"
           onmouseover="this.style.background='var(--color-brand-hover)'"
           onmouseout="this.style.background='var(--color-brand)'">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
            {{ __('ui.critical_deadline') }} · {{ $tenggatKritis }}
        </a>
    </div>
</div>

{{-- 4 KPI Stat Cards (Tend layout: icon + label top, big value + pill badge inline) --}}
<div class="dashboard-stats mb-6">
    @php
        $aktifTotal = $tahapanProduksi->except('Selesai')->sum();
        $cards = [
            [
                'label' => __('ui.total_revenue'),
                'value' => 'Rp '.number_format($totalOmset, 0, ',', '.'),
                'pill'  => number_format($totalPesanan).' '.__('ui.order_count'),
                'pillStyle' => 'badge-brand',
                'mono'  => true,
                'icon'  => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z',
            ],
            [
                'label' => __('ui.receivables'),
                'value' => 'Rp '.number_format($sisaPiutang, 0, ',', '.'),
                'pill'  => $jumlahPiutangInvoice.' '.__('ui.unpaid'),
                'pillStyle' => $jumlahPiutangInvoice > 0 ? 'badge-warning' : 'badge-success',
                'mono'  => true,
                'icon'  => 'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            ],
            [
                'label' => __('ui.active_production'),
                'value' => (string) $aktifTotal,
                'pill'  => number_format($totalPcs).' '.__('ui.total_pcs'),
                'pillStyle' => 'badge-brand',
                'mono'  => false,
                'icon'  => 'M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085',
            ],
            [
                'label' => __('ui.critical_deadline'),
                'value' => (string) $tenggatKritis,
                'pill'  => $tahapanProduksi['Selesai'].' '.__('ui.finished'),
                'pillStyle' => $tenggatKritis > 0 ? 'badge-danger' : 'badge-success',
                'mono'  => false,
                'icon'  => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
            ],
        ];
    @endphp
    @foreach($cards as $c)
        <div data-motion="card"
             class="rounded-2xl border px-5 py-4"
             style="background:var(--color-surface-base); border-color:var(--color-border)">
            <div class="flex items-center gap-2 mb-3">
                <span class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0" style="background:var(--color-surface-muted); color:var(--color-text-brand)">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $c['icon'] }}"/>
                    </svg>
                </span>
                <span class="text-sm font-medium" style="color:var(--color-text-secondary)">{{ $c['label'] }}</span>
            </div>
            <div class="flex items-baseline gap-2.5 flex-wrap">
                <span class="stat-value {{ $c['mono'] ? 'font-mono tabular-nums text-[21px]' : '' }}">{{ $c['value'] }}</span>
                <span class="badge {{ $c['pillStyle'] }}">{{ $c['pill'] }}</span>
            </div>
        </div>
    @endforeach
</div>

{{-- Main 2-column split (Tend Today layout: 8 cols Production Flow Kanban + 4 cols Priority Queue & Branch Summary) --}}
@include('dashboard.charts')

<div class="dashboard-panels">

    {{-- Left 8 cols: Alur Produksi (4 Kanban Columns like Tend Patient Flow) --}}
    <div class="dashboard-production rounded-2xl border p-5"
         style="background:var(--color-surface-base); border-color:var(--color-border)">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div class="flex items-center gap-2">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-brand)">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                </svg>
                <h2 class="font-display font-bold text-base" style="color:var(--color-text-primary)">{{ __('ui.production_flow') }}</h2>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm" style="color:var(--color-text-secondary)">
                    {{ $aktifTotal }} {{ __('ui.active') }} · {{ $tahapanProduksi['Selesai'] }} {{ __('ui.finished') }}
                </span>
                <a href="{{ route('pesanan.index') }}"
                   title="{{ __('ui.view_all_orders') }}"
                   class="w-8 h-8 rounded-full border flex items-center justify-center hover:bg-accent-50"
                   style="border-color:var(--color-border-strong); color:var(--color-text-primary)">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 17 17 7M7 7h10v10"/>
                    </svg>
                </a>
            </div>
        </div>

        @php
            $kanbanStages = [
                'Menunggu Bahan'  => ['label' => __('ui.stage_waiting'), 'dot' => '#9ca3af', 'next' => 'Produksi Sablon', 'btn' => __('ui.start_print'), 'btnOutline' => true],
                'Produksi Sablon' => ['label' => __('ui.stage_printing'), 'dot' => '#d97706', 'next' => 'Selesai Sablon',  'btn' => __('ui.finish_print'), 'btnOutline' => false],
                'Selesai Sablon'  => ['label' => __('ui.stage_printed'), 'dot' => '#2563eb', 'next' => 'Siap Diambil',    'btn' => __('ui.ready_pickup'), 'btnOutline' => false],
                'Siap Diambil'    => ['label' => __('ui.stage_pickup'), 'dot' => '#16a34a', 'next' => 'Selesai',         'btn' => __('ui.complete'), 'btnOutline' => false],
            ];
            $groupedOrders = $pesananAktif->groupBy('status_pesanan');
            $avPalette = ['#7c3aed', '#6d28d9', '#2563eb', '#059669', '#b45309'];
        @endphp

        <p class="production-help">{{ __('ui.drag_help') }}</p>
        <div id="production-feedback" data-updating="{{ __('ui.updating') }}" data-failed="{{ __('ui.update_failed') }}" role="status" aria-live="polite"></div>
        <div class="dashboard-stages">
            @foreach($kanbanStages as $stageName => $meta)
                @php
                    $items = $groupedOrders->get($stageName, collect());
                    $stageCount = $tahapanProduksi[$stageName] ?? $items->count();
                @endphp
                <div data-stage="{{ $stageName }}" class="production-column rounded-xl p-2.5 flex flex-col gap-2.5" style="background:var(--color-surface-subtle); border:1px solid var(--color-border)">
                    <div class="flex items-center justify-between gap-2 px-1 pt-0.5">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="w-2 h-2 rounded-full shrink-0" style="background:{{ $meta['dot'] }}"></span>
                            <span class="text-sm font-semibold" style="color:var(--color-text-primary)">{{ $meta['label'] }}</span>
                        </div>
                        <span class="px-1.5 py-0.5 rounded-md text-xs font-mono font-semibold tabular-nums"
                              style="background:var(--color-surface-base); color:var(--color-text-secondary); border:1px solid var(--color-border)">
                            {{ $stageCount }}
                        </span>
                    </div>

                    <div class="space-y-2">
                        @forelse($items as $p)
                            @php
                                $words = explode(' ', trim($p->customer->nama ?? 'CS'));
                                $av = strtoupper(substr($words[0], 0, 1).(isset($words[1]) ? substr($words[1], 0, 1) : ''));
                                $avCol = $avPalette[$p->id_customer % 5];
                                $isUrgent = $p->deadline && $p->deadline->lte(now()->addDays(3));
                            @endphp
                            <div id="production-order-{{ $p->id_pesanan }}" data-motion="flow-card" data-production-card data-current="{{ $stageName }}" draggable="true" class="production-card rounded-xl border p-3"
                                 style="background:var(--color-surface-base); border-color:var(--color-border)">
                                <div class="flex items-start gap-2.5 mb-2.5">
                                    <div class="w-7 h-7 rounded-full text-white text-[10px] font-bold flex items-center justify-center shrink-0 select-none"
                                         style="background:{{ $avCol }}">{{ $av }}</div>
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('pesanan.show', $p->id_pesanan) }}"
                                           class="block text-sm font-semibold hover:underline"
                                           style="color:var(--color-text-primary)">
                                            {{ $p->customer->nama }}
                                        </a>
                                        <div class="text-xs mt-0.5" style="color:var(--color-text-secondary)">
                                            {{ $p->jumlah }} pcs · {{ $p->bahan->nama_bahan }}
                                        </div>
                                    </div>
                                </div>

                                <div class="dashboard-card-actions flex flex-wrap items-center justify-between gap-2 pt-2 border-t" style="border-color:var(--color-border)">
                                    <span class="font-mono text-xs font-medium tabular-nums"
                                          style="color:{{ $isUrgent ? 'var(--color-status-danger)' : 'var(--color-text-secondary)' }}">
                                        {{ $p->deadline ? $p->deadline->format('d M') : '-' }}
                                    </span>

                                    <form data-production-form action="{{ route('pesanan.status', $p->id_pesanan) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pesanan" value="{{ $meta['next'] }}">
                                        <input type="hidden" name="current_status" value="{{ $stageName }}">
                                        <button type="submit"
                                                class="dashboard-stage-button px-2.5 rounded-full text-xs font-semibold cursor-pointer"
                                                style="{{ $meta['btnOutline']
                                                    ? 'background:var(--color-surface-muted); color:var(--color-text-brand);'
                                                    : 'background:var(--color-surface-brand); color:#ffffff;' }}">
                                            {{ $meta['btn'] }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center text-xs" style="color:var(--color-text-muted)">
                                {{ __('ui.empty') }}
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Right 4 cols: Antrean & Tenggat (Tend right-hand feed) + Kontribusi Cabang --}}
    <div class="dashboard-aside space-y-5">

        @if($user->isOwner() && $bebanCabang->isNotEmpty())
            <div class="dashboard-branch-card rounded-2xl border px-5 py-4" style="background:var(--color-surface-base); border-color:var(--color-border)">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display font-bold text-base" style="color:var(--color-text-primary)">{{ __('ui.branch_contribution') }}</h3>
                    <a href="{{ route('laporan.index') }}" class="text-sm font-semibold" style="color:var(--color-text-brand)">{{ __('ui.report') }} &rsaquo;</a>
                </div>
                @php $maxOmzet = max(1, $bebanCabang->max('pesanan_sum_total_harga') ?? 1); @endphp
                <div class="dashboard-branch-list space-y-3.5">
                    @foreach($bebanCabang as $cb)
                        @php $omzet = (int)($cb->pesanan_sum_total_harga ?? 0); @endphp
                        <div>
                            <div class="flex flex-wrap justify-between gap-1 text-sm mb-1">
                                <span class="font-medium" style="color:var(--color-text-primary)">{{ $cb->nama_cabang }}</span>
                                <span class="font-mono font-semibold tabular-nums shrink-0 ml-2" style="color:var(--color-text-primary)">
                                    Rp {{ number_format($omzet, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="h-1.5 w-full rounded-full overflow-hidden" style="background:var(--color-surface-muted)">
                                <div data-motion="bar" class="h-full rounded-full"
                                     style="width:{{ round(($omzet/$maxOmzet)*100) }}%; background:var(--color-brand); transform-origin:left"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

</div>
@endsection

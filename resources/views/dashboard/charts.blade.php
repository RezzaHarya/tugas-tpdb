@php
    $chartColors = [
        'Menunggu Bahan' => '#94a3b8',
        'Produksi Sablon' => '#d97706',
        'Selesai Sablon' => '#2563eb',
        'Siap Diambil' => '#16a34a',
        'Selesai' => 'var(--color-brand)',
    ];
    $stageDisplay = [
        'Menunggu Bahan' => __('ui.stage_waiting'),
        'Produksi Sablon' => __('ui.stage_printing'),
        'Selesai Sablon' => __('ui.stage_printed'),
        'Siap Diambil' => __('ui.stage_pickup'),
        'Selesai' => __('ui.stage_done'),
    ];
    $chartTotal = $tahapanProduksi->sum();
    $activeTotal = $tahapanProduksi->except('Selesai')->sum();
    $offset = 0;
    $segments = [];
    foreach ($chartColors as $stage => $color) {
        $length = $chartTotal ? 100 * ($tahapanProduksi[$stage] ?? 0) / $chartTotal : 0;
        if ($length > 0) $segments[] = ['color' => $color, 'length' => $length, 'offset' => $offset];
        $offset += $length;
    }
    $peak = max(1, $trenOmzet->max('total'));
    $points = $trenOmzet->values()->map(fn ($item, $i) => [
        'x' => 8 + 584 * $i / 5,
        'y' => 146 - 132 * $item['total'] / $peak,
    ]);
    $line = 'M '.$points[0]['x'].' '.$points[0]['y'];
    for ($i = 1; $i < $points->count(); $i++) {
        $prev = $points[$i - 1];
        $point = $points[$i];
        $mid = ($prev['x'] + $point['x']) / 2;
        $line .= " C {$mid} {$prev['y']}, {$mid} {$point['y']}, {$point['x']} {$point['y']}";
    }
    $area = $line.' L 592 146 L 8 146 Z';
    $shortRupiah = function ($value) {
        if ($value >= 1000000) return 'Rp '.number_format($value / 1000000, 1, ',', '.').' jt';
        if ($value >= 1000) return 'Rp '.number_format($value / 1000, 0, ',', '.').' rb';
        return 'Rp '.number_format($value, 0, ',', '.');
    };
    $queueTabs = [
        __('ui.all') => null,
        __('ui.waiting') => 'Menunggu Bahan',
        __('ui.production_tab') => 'Produksi Sablon',
        __('ui.finishing') => 'Selesai Sablon',
        __('ui.ready_pickup') => 'Siap Diambil',
    ];
@endphp
<div class="dashboard-overview-grid mb-6">
    <section class="dashboard-chart-card performance-card" aria-labelledby="performance-title">
        <div class="chart-heading">
            <div>
                <h2 id="performance-title">{{ __('ui.production') }}</h2>
                <p>{{ $activeTotal }} {{ __('ui.processing_orders') }}</p>
            </div>
            <a class="chart-link" href="{{ route('pesanan.index') }}" aria-label="{{ __('ui.view_all_orders') }}">↗</a>
        </div>
        <div class="performance-list">
            @foreach($chartColors as $stage => $color)
                @php
                    $count = (int) ($tahapanProduksi[$stage] ?? 0);
                    $share = $chartTotal > 0 ? (int) round($count / $chartTotal * 100) : 0;
                @endphp
                <div class="performance-row">
                    <span class="performance-icon" style="--performance-color:{{ $color }}">
                        <i></i>
                    </span>
                    <div class="performance-copy">
                        <div><span>{{ $stageDisplay[$stage] ?? $stage }}</span><strong>{{ $count }}</strong></div>
                        <div class="performance-track" role="progressbar" aria-label="{{ $stageDisplay[$stage] ?? $stage }}" aria-valuenow="{{ $share }}" aria-valuemin="0" aria-valuemax="100">
                            <span data-motion="bar" style="width:{{ $share }}%; --performance-color:{{ $color }}"></span>
                        </div>
                    </div>
                    <span class="performance-share">{{ $share }}%</span>
                </div>
            @endforeach
        </div>
        <div class="performance-footer">
            <span>{{ __('ui.critical_deadlines') }}</span>
            <strong>{{ $tenggatKritis }} {{ __('ui.order_count') }}</strong>
        </div>
    </section>

    <section class="dashboard-chart-card distribution-card" aria-labelledby="distribution-title">
        <div class="chart-heading">
            <div>
                <h2 id="distribution-title">{{ __('ui.distribution') }}</h2>
                <p>{{ __('ui.current_production_mix') }}</p>
            </div>
        </div>
        <div class="distribution-content">
            <div class="donut-wrap" role="img" aria-label="{{ __('ui.distribution_alt', ['count' => $chartTotal]) }}">
                <svg viewBox="0 0 120 120" aria-hidden="true">
                    <circle cx="60" cy="60" r="46" fill="none" stroke="#e5e7eb" stroke-width="15"/>
                    @foreach($segments as $segment)
                        <circle cx="60" cy="60" r="46" fill="none" stroke="{{ $segment['color'] }}" stroke-width="15"
                            pathLength="100" stroke-dasharray="{{ $segment['length'] }} {{ 100 - $segment['length'] }}"
                            stroke-dashoffset="{{ -$segment['offset'] }}" transform="rotate(-90 60 60)"/>
                    @endforeach
                </svg>
                <div class="donut-center"><strong>{{ $chartTotal }}</strong><span>{{ __('ui.order_count') }}</span></div>
            </div>
            <ul class="distribution-legend">
                @foreach($chartColors as $stage => $color)
                    <li><span class="chart-dot" style="background:{{ $color }}"></span><span>{{ $stageDisplay[$stage] ?? $stage }}</span><strong>{{ $tahapanProduksi[$stage] ?? 0 }}</strong></li>
                @endforeach
            </ul>
        </div>
        <div class="distribution-footnote">{{ __('ui.current_branch_data') }}</div>
    </section>

    <section class="dashboard-chart-card orders-country-card" aria-labelledby="orders-country-title">
        <div class="chart-heading orders-country-heading">
            <div>
                <h2 id="orders-country-title">{{ __('ui.queue_deadline') }}</h2>
                <p>{{ $pesananTerbaru->count() }} {{ __('ui.active_recent_orders') }}</p>
            </div>
            <span class="orders-live"><i></i> Live</span>
        </div>
        <div class="order-tabs" role="tablist" aria-label="{{ __('ui.filter_order_stage') }}">
            @foreach($queueTabs as $label => $stage)
                <button type="button" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                    class="order-tab {{ $loop->first ? 'is-active' : '' }}" data-order-filter="{{ $stage ?? 'all' }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="country-order-list">
            @forelse($pesananTerbaru as $order)
                @php
                    $customerName = trim($order->customer->nama ?? __('ui.copy_128'));
                    $initials = collect(explode(' ', $customerName))->filter()->take(2)->map(fn ($word) => mb_substr($word, 0, 1))->implode('');
                    $overdue = $order->deadline && $order->deadline->lt(now()->startOfDay());
                    $near = $order->deadline && $order->deadline->lte(now()->addDays(3));
                @endphp
                <a href="{{ route('pesanan.show', $order->id_pesanan) }}" class="country-order" data-order-stage="{{ $order->status_pesanan }}">
                    <div class="country-order-top">
                        <span class="country-avatar">{{ mb_strtoupper($initials) }}</span>
                        <span class="country-order-id">{{ $order->nomor_pesanan }}</span>
                        <span class="country-deadline {{ $overdue ? 'is-overdue' : ($near ? 'is-near' : '') }}">{{ $order->deadline?->translatedFormat('d M') ?? __('ui.no_deadline') }}</span>
                    </div>
                    <strong class="country-customer">{{ $customerName }}</strong>
                    <span class="country-product">{{ $order->jumlah }} {{ __('ui.pieces') }} · {{ $order->bahan->nama_bahan ?? __('ui.material_generic') }}</span>
                    <div class="country-route">
                        <span class="route-symbol route-start">✓</span>
                        <div><small>{{ __('ui.order_origin') }}</small><strong>{{ $order->cabang->nama_cabang ?? __('ui.copy_159') }}</strong></div>
                        <span class="route-symbol route-end">⌖</span>
                        <div><small>{{ __('ui.current_stage') }}</small><strong>{{ $stageDisplay[$order->status_pesanan] ?? $order->status_pesanan }}</strong></div>
                    </div>
                    <div class="country-order-footer">
                        <span class="order-status-pill" style="--performance-color:{{ $chartColors[$order->status_pesanan] ?? '#94a3b8' }}">{{ $stageDisplay[$order->status_pesanan] ?? $order->status_pesanan }}</span>
                        @if($overdue)
                            <span class="badge badge-danger">{{ __('ui.overdue') }}</span>
                        @elseif($near)
                            <span class="badge badge-warning">{{ __('ui.deadline_near') }}</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="orders-empty">{{ __('ui.no_active_orders') }}</div>
            @endforelse
            <div class="orders-filter-empty" hidden>{{ __('ui.no_filtered_orders') }}</div>
        </div>
        <div class="queue-footer">
            <a href="{{ route('pesanan.index', array_filter(['urut' => 'terbaru', 'cabang_id' => $cabangId], fn ($value) => $value !== null && $value !== '')) }}">
                {{ __('ui.show_more') }} <span aria-hidden="true">→</span><span class="sr-only">{{ __('ui.view_all_orders') }}</span>
            </a>
        </div>
    </section>
</div>

<section class="dashboard-chart-card revenue-card mb-6" aria-labelledby="trend-title">
    <div class="chart-heading">
        <div>
            <h2 id="trend-title">{{ __('ui.revenue_trend') }}</h2>
            <p>{{ __('ui.monthly_order_value') }}</p>
        </div>
        <span class="chart-key"><i></i> {{ __('ui.revenue') }}</span>
    </div>
    <div class="trend-plot">
        <div class="trend-axis" aria-hidden="true">
            @foreach([1, 0.75, 0.5, 0.25, 0] as $tick)
                <span>{{ $shortRupiah($trenOmzet->max('total') ? $peak * $tick : 0) }}</span>
            @endforeach
        </div>
        <div class="trend-graph">
            <svg viewBox="0 0 600 150" preserveAspectRatio="none" role="img" aria-label="{{ __('ui.revenue_chart') }}">
                <defs><linearGradient id="trend-fill" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="var(--color-brand)" stop-opacity=".24"/><stop offset="100%" stop-color="var(--color-brand)" stop-opacity=".02"/></linearGradient></defs>
                @foreach([14, 47, 80, 113, 146] as $y)
                    <line x1="0" x2="600" y1="{{ $y }}" y2="{{ $y }}" class="trend-gridline"/>
                @endforeach
                <path d="{{ $area }}" fill="url(#trend-fill)" class="trend-area"/>
                <path d="{{ $line }}" class="trend-line" pathLength="1"/>
                @foreach($points as $i => $point)
                    <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4" class="trend-point"><title>{{ $trenOmzet[$i]['label'] }} · Rp {{ number_format($trenOmzet[$i]['total'], 0, ',', '.') }}</title></circle>
                @endforeach
            </svg>
            <div class="trend-labels">@foreach($trenOmzet as $month)<span>{{ $month['label'] }}</span>@endforeach</div>
        </div>
    </div>
    <details class="chart-data">
        <summary>{{ __('ui.revenue_data') }}</summary>
        <ul>@foreach($trenOmzet as $month)<li><span>{{ $month['label'] }}</span><strong>Rp {{ number_format($month['total'], 0, ',', '.') }}</strong></li>@endforeach</ul>
    </details>
</section>

@php
    $paymentTotal = $ringkasanPembayaran['terbayar'] + $ringkasanPembayaran['piutang'];
    $paidShare = $paymentTotal > 0 ? round($ringkasanPembayaran['terbayar'] / $paymentTotal * 100) : 0;
    $memberCount = (int) ($kategoriCustomer['Member'] ?? 0);
    $nonMemberCount = (int) ($kategoriCustomer['Non-Member'] ?? 0);
    $customerTotal = $memberCount + $nonMemberCount;
    $memberShare = $customerTotal > 0 ? round($memberCount / $customerTotal * 100) : 0;
    $maxMonthlyOrders = max(1, $trenPesanan->max('total'));
    $maxMaterialUse = max(1, (int) $penggunaanBahan->max('total'));
@endphp
<div class="dashboard-insights-grid mb-6">
    <section class="dashboard-chart-card insight-card" aria-labelledby="payment-chart-title">
        <div class="chart-heading">
            <div>
                <h2 id="payment-chart-title">{{ __('ui.financial_summary') }}</h2>
                <p>{{ __('ui.paid_and_receivables') }}</p>
            </div>
            <a class="chart-link" href="{{ route('laporan.index') }}" aria-label="{{ __('ui.copy_161') }}">↗</a>
        </div>
        <div class="insight-pie-row">
            <div class="insight-pie insight-pie-donut" role="img" aria-label="{{ $paidShare }}% {{ __('ui.paid') }}"
                 style="--pie-share:{{ $paidShare }}%; --pie-primary:#16a34a; --pie-secondary:#f59e0b">
                <span>{{ $paidShare }}<small>%</small></span>
            </div>
            <ul class="insight-legend">
                <li><i style="background:#16a34a"></i><span>{{ __('ui.paid') }}</span><strong>Rp {{ number_format($ringkasanPembayaran['terbayar'], 0, ',', '.') }}</strong></li>
                <li><i style="background:#f59e0b"></i><span>{{ __('ui.outstanding') }}</span><strong>Rp {{ number_format($ringkasanPembayaran['piutang'], 0, ',', '.') }}</strong></li>
            </ul>
        </div>
    </section>

    <section class="dashboard-chart-card insight-card" aria-labelledby="orders-chart-title">
        <div class="chart-heading">
            <div>
                <h2 id="orders-chart-title">{{ __('ui.order_activity') }}</h2>
                <p>{{ __('ui.orders_per_month') }}</p>
            </div>
            <a class="chart-link" href="{{ route('pesanan.index') }}" aria-label="{{ __('ui.copy_162') }}">↗</a>
        </div>
        <div class="monthly-bars" role="img" aria-label="{{ __('ui.copy_163') }}">
            @foreach($trenPesanan as $month)
                <div class="monthly-bar-column" title="{{ $month['label'] }}: {{ $month['total'] }} {{ __('ui.order_count') }}">
                    <strong>{{ $month['total'] }}</strong>
                    <div class="monthly-bar-track"><i style="height:{{ max(5, round($month['total'] / $maxMonthlyOrders * 100)) }}%"></i></div>
                    <span>{{ $month['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="dashboard-chart-card insight-card" aria-labelledby="components-chart-title">
        <div class="chart-heading">
            <div>
                <h2 id="components-chart-title">{{ __('ui.components') }}</h2>
                <p>{{ __('ui.component_usage') }}</p>
            </div>
            @if(auth()->user()?->isOwner())
                <a class="chart-link" href="{{ route('master.index') }}" aria-label="{{ __('ui.copy_164') }}">↗</a>
            @endif
        </div>
        <div class="component-bars">
            @forelse($penggunaanBahan as $material)
                <div class="component-bar-row">
                    <span title="{{ $material->label }}">{{ $material->label }}</span>
                    <div class="component-bar-track"><i style="width:{{ round($material->total / $maxMaterialUse * 100) }}%"></i></div>
                    <strong>{{ number_format($material->total) }} pcs</strong>
                </div>
            @empty
                <p class="insight-empty">{{ __('ui.no_material_usage') }}</p>
            @endforelse
        </div>
        <div class="component-counts">
            @foreach($jumlahKomponenMaster as $label => $total)
                <span>{{ (['Bahan' => __('ui.fabric_label'), 'Ukuran' => __('ui.copy_160'), 'Jenis sablon' => __('ui.print_type')])[$label] ?? $label }} <strong>{{ $total }}</strong></span>
            @endforeach
        </div>
    </section>

    <section class="dashboard-chart-card insight-card" aria-labelledby="customers-chart-title">
        <div class="chart-heading">
            <div>
                <h2 id="customers-chart-title">{{ __('ui.customer_members') }}</h2>
                <p>{{ __('ui.customers_with_orders') }}</p>
            </div>
            <a class="chart-link" href="{{ route('customer.index') }}" aria-label="{{ __('ui.copy_165') }}">↗</a>
        </div>
        <div class="insight-pie-row">
            <div class="insight-pie" role="img" aria-label="{{ $memberCount }} {{ __('ui.member') }} · {{ $nonMemberCount }} {{ __('ui.non_member') }}"
                 style="--pie-share:{{ $memberShare }}%; --pie-primary:var(--color-brand); --pie-secondary:#2563eb">
                <span>{{ $customerTotal }}<small>{{ __('ui.people') }}</small></span>
            </div>
            <ul class="insight-legend">
                <li><i style="background:var(--color-brand)"></i><span>{{ __('ui.member') }}</span><strong>{{ $memberCount }}</strong></li>
                <li><i style="background:#2563eb"></i><span>{{ __('ui.non_member') }}</span><strong>{{ $nonMemberCount }}</strong></li>
            </ul>
        </div>
    </section>
</div>

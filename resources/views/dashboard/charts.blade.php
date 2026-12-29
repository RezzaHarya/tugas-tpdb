@php
    $chartColors = [
        'Menunggu Bahan' => '#94a3b8',
        'Produksi Sablon' => '#d97706',
        'Selesai Sablon' => '#2563eb',
        'Siap Diambil' => '#16a34a',
        'Selesai' => 'var(--color-brand)',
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
        'Semua' => null,
        'Menunggu' => 'Menunggu Bahan',
        'Produksi' => 'Produksi Sablon',
        'Finishing' => 'Selesai Sablon',
        'Siap diambil' => 'Siap Diambil',
    ];
@endphp
<div class="dashboard-overview-grid mb-6">
    <section class="dashboard-chart-card performance-card" aria-labelledby="performance-title">
        <div class="chart-heading">
            <div>
                <h2 id="performance-title">{{ __('ui.production') }}</h2>
                <p>{{ $activeTotal }} pesanan sedang diproses</p>
            </div>
            <a class="chart-link" href="{{ route('pesanan.index') }}" aria-label="Buka semua pesanan">↗</a>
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
                        <div><span>{{ $stage }}</span><strong>{{ $count }}</strong></div>
                        <div class="performance-track" role="progressbar" aria-label="{{ $stage }}" aria-valuenow="{{ $share }}" aria-valuemin="0" aria-valuemax="100">
                            <span data-motion="bar" style="width:{{ $share }}%; --performance-color:{{ $color }}"></span>
                        </div>
                    </div>
                    <span class="performance-share">{{ $share }}%</span>
                </div>
            @endforeach
        </div>
        <div class="performance-footer">
            <span>Deadline kritis</span>
            <strong>{{ $tenggatKritis }} pesanan</strong>
        </div>
    </section>

    <section class="dashboard-chart-card distribution-card" aria-labelledby="distribution-title">
        <div class="chart-heading">
            <div>
                <h2 id="distribution-title">{{ __('ui.distribution') }}</h2>
                <p>Komposisi tahap produksi saat ini</p>
            </div>
        </div>
        <div class="distribution-content">
            <div class="donut-wrap" role="img" aria-label="Distribusi {{ $chartTotal }} pesanan berdasarkan tahap produksi">
                <svg viewBox="0 0 120 120" aria-hidden="true">
                    <circle cx="60" cy="60" r="46" fill="none" stroke="#e5e7eb" stroke-width="15"/>
                    @foreach($segments as $segment)
                        <circle cx="60" cy="60" r="46" fill="none" stroke="{{ $segment['color'] }}" stroke-width="15"
                            pathLength="100" stroke-dasharray="{{ $segment['length'] }} {{ 100 - $segment['length'] }}"
                            stroke-dashoffset="{{ -$segment['offset'] }}" transform="rotate(-90 60 60)"/>
                    @endforeach
                </svg>
                <div class="donut-center"><strong>{{ $chartTotal }}</strong><span>pesanan</span></div>
            </div>
            <ul class="distribution-legend">
                @foreach($chartColors as $stage => $color)
                    <li><span class="chart-dot" style="background:{{ $color }}"></span><span>{{ $stage }}</span><strong>{{ $tahapanProduksi[$stage] ?? 0 }}</strong></li>
                @endforeach
            </ul>
        </div>
        <div class="distribution-footnote">Data mengikuti cabang yang dipilih</div>
    </section>

    <section class="dashboard-chart-card orders-country-card" aria-labelledby="orders-country-title">
        <div class="chart-heading orders-country-heading">
            <div>
                <h2 id="orders-country-title">Antrean &amp; tenggat</h2>
                <p>{{ $pesananTerbaru->count() }} pesanan aktif terbaru</p>
            </div>
            <span class="orders-live"><i></i> Live</span>
        </div>
        <div class="order-tabs" role="tablist" aria-label="Filter tahap pesanan">
            @foreach($queueTabs as $label => $stage)
                <button type="button" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                    class="order-tab {{ $loop->first ? 'is-active' : '' }}" data-order-filter="{{ $stage ?? 'all' }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="country-order-list">
            @forelse($pesananTerbaru as $order)
                @php
                    $customerName = trim($order->customer->nama ?? 'Pelanggan');
                    $initials = collect(explode(' ', $customerName))->filter()->take(2)->map(fn ($word) => mb_substr($word, 0, 1))->implode('');
                    $overdue = $order->deadline && $order->deadline->lt(now()->startOfDay());
                    $near = $order->deadline && $order->deadline->lte(now()->addDays(3));
                @endphp
                <a href="{{ route('pesanan.show', $order->id_pesanan) }}" class="country-order" data-order-stage="{{ $order->status_pesanan }}">
                    <div class="country-order-top">
                        <span class="country-avatar">{{ mb_strtoupper($initials) }}</span>
                        <span class="country-order-id">{{ $order->nomor_pesanan }}</span>
                        <span class="country-deadline {{ $overdue ? 'is-overdue' : ($near ? 'is-near' : '') }}">{{ $order->deadline?->format('d M') ?? 'Tanpa deadline' }}</span>
                    </div>
                    <strong class="country-customer">{{ $customerName }}</strong>
                    <span class="country-product">{{ $order->jumlah }} pcs · {{ $order->bahan->nama_bahan ?? 'Bahan' }}</span>
                    <div class="country-route">
                        <span class="route-symbol route-start">✓</span>
                        <div><small>ASAL PESANAN</small><strong>{{ $order->cabang->nama_cabang ?? 'Cabang' }}</strong></div>
                        <span class="route-symbol route-end">⌖</span>
                        <div><small>TAHAP SEKARANG</small><strong>{{ $order->status_pesanan }}</strong></div>
                    </div>
                    <div class="country-order-footer">
                        <span class="order-status-pill" style="--performance-color:{{ $chartColors[$order->status_pesanan] ?? '#94a3b8' }}">{{ $order->status_pesanan }}</span>
                        @if($overdue)
                            <span class="badge badge-danger">Terlambat</span>
                        @elseif($near)
                            <span class="badge badge-warning">Tenggat dekat</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="orders-empty">Belum ada pesanan aktif.</div>
            @endforelse
            <div class="orders-filter-empty" hidden>Tidak ada pesanan terbaru pada tahap ini.</div>
        </div>
        <div class="queue-footer">
            <a href="{{ route('pesanan.index', array_filter(['urut' => 'terbaru', 'cabang_id' => $cabangId], fn ($value) => $value !== null && $value !== '')) }}">
                Show more <span aria-hidden="true">→</span><span class="sr-only">lihat semua pesanan</span>
            </a>
        </div>
    </section>
</div>

<section class="dashboard-chart-card revenue-card mb-6" aria-labelledby="trend-title">
    <div class="chart-heading">
        <div>
            <h2 id="trend-title">Grafik omzet</h2>
            <p>Nilai pesanan per bulan · 6 bulan terakhir</p>
        </div>
        <span class="chart-key"><i></i> Omzet</span>
    </div>
    <div class="trend-plot">
        <div class="trend-axis" aria-hidden="true">
            @foreach([1, 0.75, 0.5, 0.25, 0] as $tick)
                <span>{{ $shortRupiah($trenOmzet->max('total') ? $peak * $tick : 0) }}</span>
            @endforeach
        </div>
        <div class="trend-graph">
            <svg viewBox="0 0 600 150" preserveAspectRatio="none" role="img" aria-label="Grafik omzet enam bulan terakhir">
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
        <summary>Lihat data omzet</summary>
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
                <h2 id="payment-chart-title">Rekap keuangan</h2>
                <p>Terbayar dan sisa piutang</p>
            </div>
            <a class="chart-link" href="{{ route('laporan.index') }}" aria-label="Buka rekap keuangan">↗</a>
        </div>
        <div class="insight-pie-row">
            <div class="insight-pie insight-pie-donut" role="img" aria-label="{{ $paidShare }} persen omzet terbayar"
                 style="--pie-share:{{ $paidShare }}%; --pie-primary:#16a34a; --pie-secondary:#f59e0b">
                <span>{{ $paidShare }}<small>%</small></span>
            </div>
            <ul class="insight-legend">
                <li><i style="background:#16a34a"></i><span>Terbayar</span><strong>Rp {{ number_format($ringkasanPembayaran['terbayar'], 0, ',', '.') }}</strong></li>
                <li><i style="background:#f59e0b"></i><span>Sisa piutang</span><strong>Rp {{ number_format($ringkasanPembayaran['piutang'], 0, ',', '.') }}</strong></li>
            </ul>
        </div>
    </section>

    <section class="dashboard-chart-card insight-card" aria-labelledby="orders-chart-title">
        <div class="chart-heading">
            <div>
                <h2 id="orders-chart-title">Aktivitas pesanan</h2>
                <p>Jumlah pesanan per bulan · 6 bulan</p>
            </div>
            <a class="chart-link" href="{{ route('pesanan.index') }}" aria-label="Buka data pesanan">↗</a>
        </div>
        <div class="monthly-bars" role="img" aria-label="Grafik jumlah pesanan enam bulan terakhir">
            @foreach($trenPesanan as $month)
                <div class="monthly-bar-column" title="{{ $month['label'] }}: {{ $month['total'] }} pesanan">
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
                <h2 id="components-chart-title">Master komponen</h2>
                <p>Pemakaian bahan dari pesanan</p>
            </div>
            @if(auth()->user()?->isOwner())
                <a class="chart-link" href="{{ route('master.index') }}" aria-label="Buka master komponen">↗</a>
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
                <p class="insight-empty">Belum ada pemakaian bahan.</p>
            @endforelse
        </div>
        <div class="component-counts">
            @foreach($jumlahKomponenMaster as $label => $total)
                <span>{{ $label }} <strong>{{ $total }}</strong></span>
            @endforeach
        </div>
    </section>

    <section class="dashboard-chart-card insight-card" aria-labelledby="customers-chart-title">
        <div class="chart-heading">
            <div>
                <h2 id="customers-chart-title">Pelanggan &amp; member</h2>
                <p>Komposisi pelanggan dengan pesanan</p>
            </div>
            <a class="chart-link" href="{{ route('customer.index') }}" aria-label="Buka pelanggan dan member">↗</a>
        </div>
        <div class="insight-pie-row">
            <div class="insight-pie" role="img" aria-label="{{ $memberCount }} member dan {{ $nonMemberCount }} non-member"
                 style="--pie-share:{{ $memberShare }}%; --pie-primary:var(--color-brand); --pie-secondary:#2563eb">
                <span>{{ $customerTotal }}<small>orang</small></span>
            </div>
            <ul class="insight-legend">
                <li><i style="background:var(--color-brand)"></i><span>Member</span><strong>{{ $memberCount }}</strong></li>
                <li><i style="background:#2563eb"></i><span>Non-member</span><strong>{{ $nonMemberCount }}</strong></li>
            </ul>
        </div>
    </section>
</div>

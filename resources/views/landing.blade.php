<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Duta Media Digital, pusat sablon kaos Jogja, konveksi, merchandise, dan percetakan. Katalog bahan kain & sablon, estimasi harga mandiri, dan pendaftaran member online">
    <title>Duta Media Digital — Sablon Kaos Jogja, Konveksi &amp; Merchandise</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css', 'resources/js/app.js'])
</head>
<body id="beranda" class="bg-white text-[var(--color-ink)]">
    @php
        $waLink = 'https://wa.me/6283104278639?text=' . rawurlencode('Halo Duta Media Digital, saya ingin memesan.');
        $cartIcon = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>';
        $searchIcon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>';
    @endphp

    {{-- ─── HEADER ─── --}}
    <header class="site-header" id="site-header">
        <div class="container-x">
            <div class="navbar">
                <a href="#beranda" class="nav-brand" aria-label="Duta Media Digital, kembali ke beranda">
                    <img class="brand-logo" src="{{ asset('images/duta-media-logo.png') }}" alt="Logo Duta Media Digital" width="40" height="40">
                    <span class="nav-brand-name">Duta Media</span>
                </a>

                <nav class="navbar-nav" aria-label="Navigasi utama">
                    <a href="#tentang" class="nav-link">Tentang</a>
                    <a href="#layanan" class="nav-link">Layanan</a>
                    <a href="#katalog" class="nav-link">Katalog</a>
                    <a href="#estimasi" class="nav-link">Estimasi</a>
                    <div class="nav-dropdown" id="nav-more-dropdown">
                        <button type="button"
                                class="nav-link nav-dropdown-btn"
                                id="nav-more-btn"
                                aria-expanded="false"
                                aria-haspopup="true"
                                aria-controls="nav-more-panel">
                            <span>Info</span>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div class="nav-dropdown-panel" id="nav-more-panel" role="menu">
                            <a href="{{ route('galeri.index') }}" class="nav-dropdown-link" role="menuitem">Hasil Produksi</a>
                            <a href="#cabang" class="nav-dropdown-link" role="menuitem">Lokasi Cabang</a>
                            <a href="#alur" class="nav-dropdown-link" role="menuitem">Alur Pemesanan</a>
                            <a href="{{ route('member.create') }}" class="nav-dropdown-link" role="menuitem">Daftar Member</a>
                            <a href="#faq" class="nav-dropdown-link" role="menuitem">Pertanyaan Umum</a>
                        </div>
                    </div>
                </nav>

                <button type="button" id="open-search-btn" class="nav-search-btn" aria-label="Cari layanan, bahan, atau FAQ">
                    {!! $searchIcon !!}
                    <span class="hidden md:inline">Cari</span>
                </button>

                <div class="navbar-actions">
                    <span class="hidden sm:inline-flex items-center gap-2">
                        <a href="{{ route('member.create') }}" class="btn btn-secondary btn-sm whitespace-nowrap">
                            Daftar member
                        </a>
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm whitespace-nowrap">
                            Pesan
                        </a>
                    </span>

                    <button id="mobile-menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu" class="menu-toggle">
                        <svg id="menu-icon-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="7" y2="7"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="17" y2="17"/></svg>
                        <svg id="menu-icon-close" class="hidden" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="mobile-menu lg:hidden">
            <nav aria-label="Navigasi mobile">
                <a href="#tentang" class="mobile-link">Tentang</a>
                <a href="#layanan" class="mobile-link">Layanan</a>
                <a href="#katalog" class="mobile-link">Katalog bahan &amp; sablon</a>
                <a href="#estimasi" class="mobile-link">Estimasi harga</a>
                <a href="{{ route('galeri.index') }}" class="mobile-link">Hasil produksi</a>
                <a href="#alur" class="mobile-link">Alur pemesanan</a>
                <a href="#member" class="mobile-link">Daftar member</a>
                <a href="#faq" class="mobile-link">FAQ</a>
                <a href="{{ route('member.create') }}" class="btn btn-secondary mt-2 w-full">
                    Daftar member online
                </a>
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary mt-1.5 w-full">
                    Pesan via WhatsApp
                </a>
            </nav>
        </div>
    </header>

    {{-- ─── QUICK SEARCH OVERLAY (Ctrl+K / Klik Cari) ─── --}}
    <div id="search-overlay" class="search-overlay" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Pencarian cepat">
        <div class="search-modal">
            <div class="search-modal-head">
                {!! $searchIcon !!}
                <input id="global-search-input" type="search" class="search-modal-input" placeholder="Cari layanan, bahan (Combed 30s), sablon, atau FAQ..." autocomplete="off">
                <button type="button" id="close-search-btn" class="text-[12px] font-medium text-[var(--color-ink-muted)] px-2 py-1 rounded-md hover:bg-slate-100 cursor-pointer" aria-label="Tutup pencarian">
                    Esc
                </button>
            </div>
            <div id="search-results" class="search-modal-body" aria-live="polite"></div>
        </div>
    </div>

    <main>
        {{-- ─── 1. HERO ─── --}}
        <section class="hero" aria-label="Produk Duta Media">
            <div class="hero-bg" aria-hidden="true">
                <svg viewBox="0 0 1440 900" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="heroWave1" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#f4efff" /><stop offset="100%" stop-color="#fbf9ff" /></linearGradient><linearGradient id="heroWave2" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#ede4ff" /><stop offset="100%" stop-color="#f7f3ff" /></linearGradient><linearGradient id="heroWave3" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#e4d8ff" /><stop offset="100%" stop-color="#f1ebff" /></linearGradient><linearGradient id="heroWave4" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#f0eaff" /><stop offset="100%" stop-color="#fcfbff" /></linearGradient><linearGradient id="heroWave5" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#e9dfff" /><stop offset="100%" stop-color="#f6f2ff" /></linearGradient></defs><rect width="1440" height="900" fill="#f8f5ff" /><path d="M0,283.5 C20,283 80,284 120,282 C160,280 200,274 240,272 C280,270 320,271 360,269 C400,267 440,267 480,260 C520,254 560,241 600,232 C640,222 680,207 720,202 C760,198 800,199 840,205 C880,211 920,228 960,239 C1000,250 1040,265 1080,271 C1120,278 1160,278 1200,279 C1240,279 1280,275 1320,274 C1360,274 1420,275 1440,276 L1440,900 L0,900 Z" fill="url(#heroWave1)" /><path d="M0,436.3 C20,435 80,434 120,426 C160,419 200,404 240,391 C280,378 320,360 360,350 C400,340 440,333 480,333 C520,333 560,341 600,349 C640,357 680,372 720,381 C760,390 800,399 840,404 C880,408 920,408 960,410 C1000,412 1040,412 1080,415 C1120,419 1160,425 1200,430 C1240,435 1280,443 1320,444 C1360,445 1420,437 1440,436 L1440,900 L0,900 Z" fill="url(#heroWave2)" /><path d="M0,523.6 C20,523 80,523 120,521 C160,518 200,512 240,509 C280,506 320,501 360,501 C400,501 440,504 480,510 C520,516 560,528 600,539 C640,550 680,565 720,575 C760,585 800,595 840,599 C880,602 920,601 960,597 C1000,592 1040,581 1080,572 C1120,563 1160,550 1200,541 C1240,533 1280,525 1320,521 C1360,517 1420,518 1440,518 L1440,900 L0,900 Z" fill="url(#heroWave3)" /><path d="M0,672.0 C20,672 80,667 120,669 C160,671 200,676 240,684 C280,692 320,708 360,717 C400,726 440,737 480,739 C520,741 560,736 600,729 C640,722 680,707 720,698 C760,689 800,679 840,675 C880,671 920,673 960,673 C1000,673 1040,676 1080,674 C1120,673 1160,668 1200,665 C1240,661 1280,654 1320,654 C1360,655 1420,665 1440,667 L1440,900 L0,900 Z" fill="url(#heroWave4)" /><path d="M0,834.1 C20,832 80,827 120,820 C160,813 200,802 240,792 C280,782 320,770 360,761 C400,752 440,744 480,740 C520,736 560,736 600,738 C640,741 680,749 720,757 C760,766 800,779 840,790 C880,801 920,814 960,824 C1000,833 1040,841 1080,845 C1120,849 1160,850 1200,847 C1240,845 1280,838 1320,830 C1360,823 1420,807 1440,803 L1440,900 L0,900 Z" fill="url(#heroWave5)" /></svg>
            </div>

            <div class="container-x">
                <div class="hero-stage reveal reveal-delay-2">
                    <p class="hero-backword" aria-hidden="true">DUTA MEDIA</p>
                    <figure class="hero-figure">
                        <img class="hero-person hero-product"
                             src="{{ asset('images/hero-kaos-glass.svg') }}"
                             alt="Kaos putih dengan desain grafis glass dan blur khas Duta Media"
                             width="1000" height="1200" fetchpriority="high" decoding="async">
                    </figure>

                    <div class="hero-actions mt-8 reveal reveal-delay-3">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary">
                            Pesan via WhatsApp
                        </a>
                        <a href="#estimasi" class="btn btn-secondary">
                            Hitung estimasi harga
                        </a>
                    </div>

                    <dl class="hero-facts">
                        <div class="hero-fact">
                            <dt>Cabang store</dt>
                            <dd>
                                <svg class="hero-fact-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l2-5h14l2 5"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M5 12v8h14v-8"/><path d="M10 20v-5h4v5"/></svg>
                                <span data-count="9">9</span>
                            </dd>
                        </div>
                        <div class="hero-fact">
                            <dt>Pilihan bahan</dt>
                            <dd>
                                <svg class="hero-fact-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 17 9 5 9-5"/></svg>
                                <span data-count="4">4</span>
                            </dd>
                        </div>
                        <div class="hero-fact">
                            <dt>Jenis sablon</dt>
                            <dd>
                                <svg class="hero-fact-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                                <span data-count="4">4</span>
                            </dd>
                        </div>
                        <div class="hero-fact">
                            <dt>Maks. diskon member</dt>
                            <dd>
                                <svg class="hero-fact-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 5 5 19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
                                <span data-count="8" data-suffix="%">8%</span>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        {{-- ─── TRUST STRIP ─── --}}
        <section class="trust-strip" aria-label="Sektor yang dilayani Duta Media Digital">
            <div class="container-x">
                <p class="trust-label reveal">Dipercaya untuk kebutuhan pakaian dan cetak di Yogyakarta</p>
            </div>
            <div class="trust-marquee reveal reveal-delay-1" aria-hidden="true">
                <div class="trust-track">
                    @php
                        $trustItems = ['Komunitas & Angkatan', 'Sekolah & Kampus', 'UMKM & Brand Lokal', 'Instansi & Organisasi', 'Event & Kepanitiaan', 'Wisuda & Souvenir', 'Club Olahraga', 'Toko & Reseller'];
                    @endphp
                    @foreach ([1, 2] as $loop)
                        @foreach ($trustItems as $item)
                            <span class="trust-item">{{ $item }}<span class="trust-sep" aria-hidden="true">·</span></span>
                        @endforeach
                    @endforeach
                </div>
            </div>
            <span class="sr-only">Melayani komunitas, angkatan, sekolah, kampus, UMKM, instansi, event, wisuda, club olahraga, toko, dan reseller</span>
        </section>

        {{-- ─── 2. LAYANAN & PRODUK ─── --}}
        <section id="layanan" class="section">
            <div class="container-x">
                <div class="reveal">
                    <h2 class="section-title">
                        Layanan sablon &amp; produksi
                    </h2>
                    <p class="section-subtitle mt-4 max-w-xl">
                        Pilih layanan yang dibutuhkan, lalu tombol pesan mengisi detail formulir pemesanan
                    </p>
                </div>

                @php
                    $serviceCards = [
                        [
                            'title' => 'Sablon',
                            'desc' => 'Satuan sampai partai dengan plastisol doff, DTF premium, hingga discharge waterbased',
                            'img' => asset('images/portfolio-sablon.jpg'),
                            'alt' => 'Layanan sablon kaos manual dan DTF di Duta Media Digital',
                            'prefill' => 'Sablon kaos, mohon info estimasi untuk desain dan jumlah berikut: ',
                        ],
                        [
                            'title' => 'Percetakan',
                            'desc' => 'Digital printing untuk promosi, banner, atribut event, kado wisuda, dan souvenir',
                            'img' => asset('images/about-workshop.jpg'),
                            'alt' => 'Layanan percetakan dan digital printing Duta Media Digital',
                            'prefill' => 'Percetakan dan digital printing, saya ingin memesan: ',
                        ],
                        [
                            'title' => 'Merchandise',
                            'desc' => 'Totebag, topi, tumbler, mug, gantungan kunci, ID card, dan aneka souvenir custom',
                            'img' => asset('images/portfolio-merch.jpg'),
                            'alt' => 'Produk merchandise totebag dan label pakaian custom',
                            'prefill' => 'Merchandise custom, jenis produk dan jumlah: ',
                        ],
                        [
                            'title' => 'Konveksi',
                            'desc' => 'Kaos polos, polo shirt, hoodie, kemeja, jaket, dan seragam komunitas atau perusahaan',
                            'img' => asset('images/portfolio-apparel.jpg'),
                            'alt' => 'Produksi konveksi kaos custom dan seragam',
                            'prefill' => 'Konveksi (kaos, polo, hoodie, seragam), detail pesanan: ',
                        ],
                    ];
                @endphp

                <div class="service-flex-grid mt-10">
                    @foreach ($serviceCards as $i => $card)
                        <article class="service-card reveal-scale reveal-delay-{{ ($i % 4) + 1 }}" data-searchable="{{ strtolower($card['title'] . ' ' . $card['desc']) }}">
                            <div class="service-card-media">
                                <img src="{{ $card['img'] }}" alt="{{ $card['alt'] }}" width="1152" height="864" loading="lazy">
                            </div>
                            <div class="service-card-body">
                                <h3>{{ $card['title'] }}</h3>
                                <p>{{ $card['desc'] }}</p>
                            </div>
                            <button type="button" class="service-card-btn" data-order-prefill="{{ $card['prefill'] }}">
                                {!! $cartIcon !!}
                                <span>Pesan sekarang</span>
                            </button>
                        </article>
                    @endforeach
                </div>

                @php
                    $categories = [
                        ['Kaos', 'Sablon plastisol, DTF, discharge, bordir', 'Kaos custom, mohon info estimasi untuk desain dan jumlah berikut: '],
                        ['Polo Shirt', 'Lacoste CVC, kerah rajut, bordir dada', 'Polo shirt custom, detail pesanan: '],
                        ['Kemeja & Seragam', 'Seragam komunitas, instansi, dan sekolah', 'Kemeja atau seragam custom, detail pesanan: '],
                        ['Jaket & Hoodie', 'Bomber, hoodie, varsity, bordir komputer', 'Jaket atau hoodie custom, detail pesanan: '],
                        ['Jas & Almamater', 'Almamater kampus, jas formal, rompi', 'Jas atau almamater custom, detail pesanan: '],
                        ['Topi & Merchandise', 'Topi bordir, totebag, tumbler, mug, ID card', 'Topi atau merchandise custom, detail pesanan: '],
                        ['Percetakan', 'Banner, atribut event, kado wisuda, souvenir', 'Percetakan atau digital printing, saya ingin memesan: '],
                        ['Partai Besar', 'Satuan sampai partai, pembayaran DP atau lunas', 'Konveksi partai besar, detail pesanan: '],
                    ];
                @endphp

                <div class="category-strip reveal mt-10">
                    <span class="category-strip-label">Konsultasi cepat:</span>
                    <div class="category-chips">
                        @foreach ($categories as [$catTitle, $catDesc, $catPrefill])
                            <button type="button"
                                    class="category-chip"
                                    title="{{ $catDesc }}"
                                    data-order-prefill="{{ $catPrefill }}">
                                {{ $catTitle }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ─── 3. TENTANG ─── --}}
        <section id="tentang" class="section">
            <div class="container-x grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-16">
                <div class="reveal-left lg:col-span-5">
                    <figure class="video-card m-0">
                        <div class="video-cover" data-yt-embed="2b7oJdz4N2E">
                            <img src="https://i.ytimg.com/vi/2b7oJdz4N2E/hqdefault.jpg"
                                 alt="Sampul video perbandingan sablon plastisol dan sablon DTF"
                                 width="480" height="360" loading="lazy" decoding="async">
                            <button type="button" class="video-play-btn" aria-label="Putar video perbandingan sablon plastisol dan DTF">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v14l11-7-11-7z"/></svg>
                            </button>
                        </div>
                        <figcaption class="video-meta mt-4">
                            <div class="video-meta-head">
                                <p class="video-meta-title">Sablon Plastisol vs DTF: mana yang lebih awet?</p>
                                <a href="https://youtube.com/@gayatexkonveksijogja?si=mNqDYIRFEXXOwjwW"
                                   target="_blank"
                                   rel="noopener"
                                   class="video-meta-link">
                                    Kanal YouTube
                                </a>
                            </div>
                            <p class="video-meta-desc">
                                Penjelasan perbedaan tekstur, daya tahan cuci, dan hasil cetak antara sablon plastisol dan DTF untuk membantu Anda memilih teknik yang tepat.
                            </p>
                        </figcaption>
                    </figure>
                </div>

                <div class="reveal-right lg:col-span-7">
                    <h2 class="section-title">
                        Pusat sablon kaos, konveksi &amp; merchandise di Jogja
                    </h2>
                    <p class="section-subtitle mt-4 max-w-[38rem]">
                        Duta Media Digital bergerak di bidang konveksi, digital printing, dan merchandise di Jogja, dengan layanan utama sablon kaos untuk pesanan satuan maupun jumlah besar dan harga terjangkau
                    </p>

                    <ul class="fact-list mt-8">
                        <li class="fact-row reveal reveal-delay-1">
                            Sablon satuan maupun partai untuk komunitas, club, dan organisasi
                        </li>
                        <li class="fact-row reveal reveal-delay-2">
                            9 cabang store tersebar di Yogyakarta, Sleman, dan Bantul
                        </li>
                        <li class="fact-row reveal reveal-delay-3">
                            Melayani pemesanan online ke seluruh Indonesia
                        </li>
                        <li class="fact-row reveal reveal-delay-4">
                            Pendaftaran member online tanpa membuat akun, potongan dihitung dari nilai pesanan
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- ─── 4. FAQ ─── --}}
        <section id="faq" class="section">
            <div class="container-x grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="reveal lg:col-span-5">
                    <h2 class="section-title max-w-md">
                        Pertanyaan yang sering muncul
                    </h2>
                    <p class="section-subtitle mt-4 max-w-sm">
                        Belum menemukan jawabannya? Chat admin langsung via WhatsApp
                    </p>
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-outline mt-6">
                        Tanya admin
                    </a>
                </div>

                <div class="reveal lg:col-span-7">
                    <div class="faq-list">
                        <details class="faq-item" open>
                            <summary>
                                Bahan kaos apa yang digunakan?
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                Tersedia Cotton Combed 30s (140–150 gsm), Cotton Combed 24s (180–190 gsm), Cotton Bamboo 30s (150–160 gsm), dan Lacoste CVC (Polo) 210–220 gsm
                            </p>
                        </details>
                        <details class="faq-item">
                            <summary>
                                Jenis sablon apa yang tersedia?
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                Sablon Plastisol, Sablon DTF (Transfer Film), Sablon Cabut Warna, dan Bordir Komputer
                            </p>
                        </details>
                        <details class="faq-item">
                            <summary>
                                Apakah menerima pesanan satuan?
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                Ya, kami melayani sablon kaos satuan maupun partai untuk komunitas, club, organisasi, dan perusahaan
                            </p>
                        </details>
                        <details class="faq-item">
                            <summary>
                                Bagaimana cara daftar member dan berapa potongannya?
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                Klik Daftar member lalu isi data singkat tanpa membuat akun, potongan aktif 5% mulai Rp 1.000.000 dan 8% mulai Rp 5.000.000
                            </p>
                        </details>
                        <details class="faq-item">
                            <summary>
                                Apakah estimasi di website sudah harga final?
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                Belum, kalkulator estimasi hanya simulasi awal dan harga final dihitung admin berdasarkan spesifikasi lengkap lalu dikonfirmasi via WhatsApp
                            </p>
                        </details>
                        <details class="faq-item">
                            <summary>
                                Bagaimana pembayaran dan invoice?
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                Pembayaran bisa DP atau lunas, pesanan diproduksi berdasarkan WOP, lalu invoice PDF dikirim melalui WhatsApp atau email
                            </p>
                        </details>
                    </div>
                </div>
            </div>
        </section>

        {{-- ─── 5. KATALOG BAHAN & SABLON ─── --}}
        <section id="katalog" class="section">
            <div class="container-x">
                <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between reveal">
                    <div>
                        <h2 class="section-title max-w-xl">
                            Pilih bahan kain &amp; jenis sablon
                        </h2>
                        <p class="section-subtitle mt-4 max-w-xl">
                            Geser ke kanan untuk ganti bahan, klik bahannya untuk langsung masuk ke kalkulator harga
                        </p>
                    </div>
                    <div class="inline-search">
                        {!! $searchIcon !!}
                        <input id="catalog-filter-input" type="search" placeholder="Filter bahan atau sablon" aria-label="Filter bahan kain atau jenis sablon">
                    </div>
                </div>

                @php
                    $fabrics = [
                        [
                            'name' => 'Cotton Combed 30s',
                            'gsm' => '140–150 gsm',
                            'image' => 'images/fabric-combed-30s.svg',
                            'alt' => 'Kaos crewneck putih bahan Cotton Combed 30s yang ringan dan adem',
                            'detail' => 'Ringan, adem, dan jatuh rapi di badan untuk kaos komunitas harian maupun event',
                            'estimator' => 'Cotton Combed 30s',
                            'filter' => 'cotton combed 30s 140 150 gsm ringan adem kaos',
                        ],
                        [
                            'name' => 'Cotton Combed 24s',
                            'gsm' => '180–190 gsm',
                            'image' => 'images/fabric-combed-24s.svg',
                            'alt' => 'Kaos crewneck bahan Cotton Combed 24s yang lebih tebal dan kokoh',
                            'detail' => 'Lebih tebal dan kokoh, pas untuk kaos partai, seragam angkatan, dan kaos oblong',
                            'estimator' => 'Cotton Combed 24s',
                            'filter' => 'cotton combed 24s 180 190 gsm tebal kaos partai seragam',
                        ],
                        [
                            'name' => 'Cotton Bamboo 30s',
                            'gsm' => '150–160 gsm',
                            'image' => 'images/fabric-bamboo-30s.svg',
                            'alt' => 'Kaos crewneck bahan Cotton Bamboo 30s yang lembut dan jatuh halus',
                            'detail' => 'Serat bambu yang lembut dan antibakteri, nyaman dipakai lama untuk souvenir premium',
                            'estimator' => 'Cotton Bamboo 30s',
                            'filter' => 'cotton bamboo 30s 150 160 gsm lembut antibakteri souvenir',
                        ],
                        [
                            'name' => 'Lacoste CVC (Polo)',
                            'gsm' => '210–220 gsm',
                            'image' => 'images/fabric-lacoste-cvc.svg',
                            'alt' => 'Kaos polo berkerah bahan Lacoste CVC dengan tekstur piqué',
                            'detail' => 'Permukaan berpori khas polo shirt dengan kerah tegas untuk seragam kantor dan komunitas',
                            'estimator' => 'Lacoste CVC (Polo)',
                            'filter' => 'lacoste cvc polo 210 220 gsm berpori kerah seragam',
                        ],
                    ];
                @endphp

                <div class="lookbook reveal reveal-delay-1">
                    <div class="lookbook-stage">
                        <div class="lookbook-rail" id="lookbook-rail" role="group" aria-label="Pilihan bahan kain, geser ke kanan untuk melihat bahan lain">
                            @foreach ($fabrics as $i => $fabric)
                                <article class="fabric-look fabric-look--tone-{{ $i + 1 }} {{ $i === 0 ? 'is-active' : '' }}"
                                         data-catalog-item="{{ $fabric['filter'] }}"
                                         data-fabric-look="{{ $i }}"
                                         data-name="{{ $fabric['name'] }}"
                                         data-detail="{{ $fabric['detail'] }}"
                                         data-estimator-label="{{ $fabric['estimator'] }}"
                                         role="button"
                                         tabindex="0"
                                         aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                         aria-label="Pakai bahan {{ $fabric['name'] }}, {{ $fabric['gsm'] }}, langsung ke kalkulator harga">
                                    <img class="fabric-photo"
                                         src="{{ asset($fabric['image']) }}"
                                         alt="{{ $fabric['alt'] }}"
                                         width="900" height="1200" loading="lazy" decoding="async">
                                    <span class="fabric-look-meta">
                                        <span class="fabric-index">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="fabric-name">{{ $fabric['name'] }}</span>
                                        <span class="fabric-gsm">{{ $fabric['gsm'] }}</span>
                                        <span class="fabric-cta">Klik untuk hitung harga
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                                        </span>
                                    </span>
                                </article>
                            @endforeach
                        </div>

                        <button type="button" id="fabric-prev" class="lookbook-arrow lookbook-arrow--prev" aria-label="Bahan sebelumnya">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
                        </button>
                        <button type="button" id="fabric-next" class="lookbook-arrow lookbook-arrow--next" aria-label="Bahan berikutnya">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                        </button>
                    </div>
                    <div class="lookbook-floor" aria-hidden="true"></div>

                    <div class="lookbook-controls">
                        <div class="fabric-dots" id="fabric-dots" role="group" aria-label="Pilih bahan kain">
                            @foreach ($fabrics as $i => $fabric)
                                <button type="button"
                                        class="fabric-dot fabric-dot--tone-{{ $i + 1 }} {{ $i === 0 ? 'is-active' : '' }}"
                                        data-fabric-dot="{{ $i }}"
                                        aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                        aria-label="Pilih {{ $fabric['name'] }}"></button>
                            @endforeach
                        </div>

                        <div class="fabric-detail" aria-live="polite">
                            <p class="fabric-detail-name" id="fabric-detail-name">{{ $fabrics[0]['name'] }}</p>
                            <p class="fabric-detail-text" id="fabric-detail-text">{{ $fabrics[0]['detail'] }}</p>
                        </div>

                        <button type="button" id="fabric-use-btn" class="btn btn-secondary fabric-use-btn" data-estimator-label="{{ $fabrics[0]['estimator'] }}">
                            Pakai di estimasi
                        </button>
                    </div>
                </div>

                <div class="print-block reveal">
                    <div class="print-head">
                        <h3 class="catalog-heading">Pilihan sablon &amp; bordir</h3>
                        <span class="caption">Teknik cetak dan jahit yang tersedia</span>
                    </div>
                    <dl class="print-list">
                        @foreach ([
                            ['Sablon Plastisol', 'Tebal, tahan lama, hasil tidak mengilap · Area hingga A3 (30×42 cm)'],
                            ['Sablon DTF (Transfer Film)', 'Warna penuh untuk gambar detail atau foto · Area hingga A3'],
                            ['Sablon Cabut Warna', 'Tinta meresap ke serat kain, terasa ringan · Area hingga A3'],
                            ['Bordir Komputer', 'Jahitan benang rapat dan rapi · Posisi dada kiri atau punggung'],
                        ] as [$nama, $detail])
                            <div class="print-item" data-catalog-item="{{ strtolower($nama . ' ' . $detail) }}">
                                <dt class="catalog-name">{{ $nama }}</dt>
                                <dd class="catalog-meta">{{ $detail }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <p id="catalog-empty" class="hidden mt-4 text-[13.5px] text-[var(--color-ink-muted)]">
                    Tidak ada bahan atau sablon yang cocok dengan pencarian
                </p>
            </div>
        </section>

        {{-- ─── 6. KALKULATOR ESTIMASI MANDIRI ─── --}}
        <section id="estimasi" class="section">
            <div class="container-x">
                <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between reveal">
                    <div>
                        <h2 class="section-title max-w-xl">
                            Cek perkiraan harga sebelum order
                        </h2>
                    </div>
                    <p class="section-subtitle max-w-sm">
                        Hitung perkiraan sebelum admin konfirmasi
                    </p>
                </div>

                <div class="estimator reveal mt-10">
                    <div class="estimator-grid">
                        <div class="estimator-controls">
                            <div>
                                <div class="field-label"><span>Bahan kaos</span></div>
                                <div class="option-group" role="group" aria-label="Pilihan bahan kaos">
                                    <button type="button" class="option-btn" data-fabric="48000" data-label="Cotton Combed 30s" aria-pressed="true">Combed 30s</button>
                                    <button type="button" class="option-btn" data-fabric="54000" data-label="Cotton Combed 24s" aria-pressed="false">Combed 24s</button>
                                    <button type="button" class="option-btn" data-fabric="62000" data-label="Cotton Bamboo 30s" aria-pressed="false">Bamboo 30s</button>
                                    <button type="button" class="option-btn" data-fabric="68000" data-label="Lacoste CVC (Polo)" aria-pressed="false">Lacoste CVC</button>
                                </div>
                            </div>

                            <div>
                                <div class="field-label"><span>Jenis sablon</span></div>
                                <div class="option-group" role="group" aria-label="Pilihan jenis sablon">
                                    <button type="button" class="option-btn" data-print="12000" data-print-label="Sablon Plastisol Doff" aria-pressed="true">Plastisol Doff</button>
                                    <button type="button" class="option-btn" data-print="15000" data-print-label="Sablon DTF Premium" aria-pressed="false">DTF Premium</button>
                                    <button type="button" class="option-btn" data-print="14000" data-print-label="Discharge Waterbased" aria-pressed="false">Discharge</button>
                                    <button type="button" class="option-btn" data-print="16000" data-print-label="Bordir Komputer Presisi" aria-pressed="false">Bordir</button>
                                </div>
                            </div>

                            <div>
                                <div class="field-label"><span>Status pelanggan</span></div>
                                <div class="option-group" role="group" aria-label="Pilihan status pelanggan">
                                    <button type="button" class="option-btn" data-member="false" aria-pressed="true">Non-member</button>
                                    <button type="button" class="option-btn" data-member="true" aria-pressed="false">Member</button>
                                </div>
                            </div>

                            <div>
                                <div class="field-label">
                                    <label for="est-qty">Jumlah pesanan</label>
                                    <span id="est-qty-label" class="qty-value">24 pcs</span>
                                </div>
                                <input id="est-qty" type="range" min="12" max="200" step="4" value="24" class="range">
                                <div class="mt-2 flex justify-between font-mono text-[11px] text-[var(--color-ink-muted)]">
                                    <span>12 pcs</span>
                                    <span>100 pcs</span>
                                    <span>200 pcs</span>
                                </div>
                            </div>
                        </div>

                        <aside class="estimator-summary" aria-label="Ringkasan estimasi harga">
                            <p class="summary-label">
                                Perkiraan total (simulasi)
                            </p>
                            <div id="est-total" class="summary-total">Rp 1.440.000</div>

                            <dl class="summary-list">
                                <div class="summary-row">
                                    <dt>Bahan</dt>
                                    <dd id="est-summary-fabric">Cotton Combed 30s</dd>
                                </div>
                                <div class="summary-row">
                                    <dt>Sablon</dt>
                                    <dd id="est-summary-print">Sablon Plastisol Doff</dd>
                                </div>
                                <div class="summary-row">
                                    <dt>Status</dt>
                                    <dd id="est-summary-status">Non-member</dd>
                                </div>
                                <div class="summary-row">
                                    <dt>Potongan member</dt>
                                    <dd id="est-summary-discount" class="mono">—</dd>
                                </div>
                                <div class="summary-row">
                                    <dt>Estimasi satuan</dt>
                                    <dd id="est-unit" class="mono">Rp 60.000 / pcs</dd>
                                </div>
                            </dl>

                            <button type="button" id="use-estimate-btn" class="btn btn-light mt-7 w-full">
                                Lanjut pesan dengan estimasi ini
                            </button>
                            <p class="summary-note">
                                Perkiraan awal, potongan member 5% mulai Rp 1.000.000 dan 8% mulai Rp 5.000.000, dikonfirmasi admin
                            </p>
                        </aside>
                    </div>
                </div>
            </div>
        </section>

        {{-- ─── 7. GALERI HASIL PRODUKSI ─── --}}
        <section id="galeri" class="section">
            <div class="container-x">
                <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between reveal">
                    <div>
                        <h2 class="section-title max-w-xl">
                            Hasil produksi yang rapi
                        </h2>
                        <p class="section-subtitle mt-2 max-w-md">
                            Contoh sablon kaos, konveksi, dan merchandise dari workshop kami
                        </p>
                    </div>
                    <a href="{{ route('galeri.index') }}" class="btn btn-secondary self-start md:self-auto whitespace-nowrap">
                        Lihat semua hasil produksi →
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-12 md:gap-6">
                    <figure class="gallery-item reveal-left m-0 md:col-span-7">
                        <div class="media-frame aspect-[4/3] parallax-media">
                            <img src="{{ asset('images/portfolio-apparel.jpg') }}"
                                 data-parallax="0.05"
                                 alt="Kaos custom hasil produksi sablon Duta Media Digital"
                                 width="1152" height="864" loading="lazy">
                        </div>
                        <figcaption class="gallery-caption">
                            <span class="gallery-title">Kaos komunitas &amp; seragam</span>
                            <span class="gallery-meta">Sablon &amp; konveksi</span>
                        </figcaption>
                    </figure>

                    <figure class="gallery-item reveal-right m-0 md:col-span-5 md:mt-14">
                        <div class="media-frame aspect-[4/3] parallax-media">
                            <img src="{{ asset('images/portfolio-merch.jpg') }}"
                                 data-parallax="0.035"
                                 alt="Produk merchandise totebag dan label pakaian custom"
                                 width="1152" height="864" loading="lazy">
                        </div>
                        <figcaption class="gallery-caption">
                            <span class="gallery-title">Merchandise &amp; totebag</span>
                            <span class="gallery-meta">Cenderamata custom</span>
                        </figcaption>
                    </figure>

                    <figure class="gallery-item reveal-left m-0 md:col-span-5">
                        <div class="media-frame aspect-[4/3] parallax-media">
                            <img src="{{ asset('images/portfolio-sablon.jpg') }}"
                                 data-parallax="0.04"
                                 alt="Proses pengerjaan sablon kaos manual di Duta Media Digital"
                                 width="1152" height="864" loading="lazy">
                        </div>
                        <figcaption class="gallery-caption">
                            <span class="gallery-title">Sablon plastisol &amp; DTF</span>
                            <span class="gallery-meta">Cetak presisi</span>
                        </figcaption>
                    </figure>

                    <figure class="gallery-item reveal-right m-0 md:col-span-7 md:mt-10">
                        <div class="media-frame aspect-[4/3] parallax-media">
                            <img src="{{ asset('images/about-workshop.jpg') }}"
                                 data-parallax="0.035"
                                 alt="Tim Duta Media Digital memeriksa bahan kain dan hasil produksi"
                                 width="1152" height="864" loading="lazy">
                        </div>
                        <figcaption class="gallery-caption">
                            <span class="gallery-title">Kontrol bahan &amp; jahitan</span>
                            <span class="gallery-meta">Workshop Yogyakarta</span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        {{-- ─── 8. ALUR PEMESANAN ─── --}}
        <section id="alur" class="section">
            <div class="container-x">
                <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end reveal">
                    <div>
                        <h2 class="section-title max-w-xl">
                            Empat langkah mudah memesan
                        </h2>
                    </div>
                    <p class="section-subtitle max-w-md">
                        Pesan via WhatsApp atau datang ke cabang
                    </p>
                </div>

                <ol class="steps mt-10">
                    <li class="step reveal reveal-delay-1">
                        <span class="step-num">01</span>
                        <h3>Spesifikasi pesanan</h3>
                        <p>Sampaikan bahan, ukuran, jenis sablon, jumlah, dan tenggat waktu lewat WhatsApp atau datang ke cabang</p>
                    </li>
                    <li class="step reveal reveal-delay-2">
                        <span class="step-num">02</span>
                        <h3>Estimasi &amp; member</h3>
                        <p>Admin menghitung estimasi berdasarkan spesifikasi, status member, dan tarif aktif lalu mengonfirmasi harga</p>
                    </li>
                    <li class="step reveal reveal-delay-3">
                        <span class="step-num">03</span>
                        <h3>Pembayaran DP / lunas</h3>
                        <p>Setelah harga disepakati, lakukan pembayaran DP atau lunas, lalu admin mencatat detail dan status pembayaran</p>
                    </li>
                    <li class="step reveal reveal-delay-4">
                        <span class="step-num">04</span>
                        <h3>Produksi &amp; invoice</h3>
                        <p>Pesanan diproduksi berdasarkan WOP, invoice PDF dikirim via WhatsApp atau email, lalu pesanan siap diambil atau dikirim</p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- ─── 9. DAFTAR MEMBER ONLINE ─── --}}
        <section id="member" class="section">
            <div class="container-x grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="reveal-left lg:col-span-7">
                    <h2 class="section-title max-w-xl">
                        Daftar member online, dapatkan potongan harga
                    </h2>
                    <p class="section-subtitle mt-4 max-w-xl">
                        Tidak perlu membuat akun login, isi nama, nomor WhatsApp, email, dan alamat, lalu status member tercatat dan berlaku saat admin menghitung pesanan
                    </p>

                    <ul class="fact-list mt-8">
                        <li class="fact-row">
                            Pendaftaran tanpa login, cukup isi formulir singkat
                        </li>
                        <li class="fact-row">
                            Potongan member dihitung bertingkat dari nilai pesanan
                        </li>
                        <li class="fact-row">
                            Konfirmasi status member dan potongan dilakukan admin
                        </li>
                    </ul>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('member.create') }}" class="btn btn-primary">
                            Daftar member online
                        </a>
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-secondary">
                            Tanya admin via WhatsApp
                        </a>
                    </div>
                </div>

                <div class="reveal-right lg:col-span-5">
                    <div class="member-card">
                        <h3 class="catalog-heading">Potongan member aktif</h3>
                        <div class="member-tiers" aria-label="Potongan harga member">
                            <div class="member-tier">
                                <span class="member-tier-pct" data-count="5" data-suffix="%">5%</span>
                                <span class="member-tier-desc">
                                    nilai pesanan minimal<br>
                                    <strong>Rp 1.000.000</strong>
                                </span>
                            </div>
                            <div class="member-tier">
                                <span class="member-tier-pct" data-count="8" data-suffix="%">8%</span>
                                <span class="member-tier-desc">
                                    nilai pesanan minimal<br>
                                    <strong>Rp 5.000.000</strong>
                                </span>
                            </div>
                        </div>
                        <p class="mt-4 text-[12.5px] leading-relaxed text-[var(--color-ink-muted)]">
                            Potongan dihitung dari nilai pesanan dan dikonfirmasi admin sebelum pembayaran
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ─── CTA KONSULTASI ─── --}}
        <section class="consult-band" aria-labelledby="consult-title">
            <div class="container-x">
                <div class="consult-glass reveal">
                    <div class="consult-copy">
                        <h2 id="consult-title" class="section-title">Masih ragu? Konsultasi dulu, gratis</h2>
                        <p class="section-subtitle mt-4 max-w-xl">
                            Ceritakan kebutuhan kaos, seragam, merchandise, atau percetakan, tim kami bantu pilih bahan, teknik, dan estimasi paling pas sebelum memesan
                        </p>
                    </div>
                    <div class="consult-actions">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary">
                            Konsultasi via WhatsApp
                        </a>
                        <a href="#estimasi" class="btn btn-secondary">
                            Hitung estimasi
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- ─── 11. LOKASI 6 CABANG & GOOGLE MAPS ─── --}}
        @php
            $branches = [
                [
                    'name' => 'Duta Media Glagahsari (Timur Jalan)',
                    'area' => 'Kota Yogyakarta',
                    'address' => 'Jl. Glagahsari No.1, Warungboto, Kec. Umbulharjo, Kota Yogyakarta, DIY 55164',
                    'maps' => 'https://maps.app.goo.gl/Td3UdkzZiuux2raG6',
                    'query' => 'Sablon Kaos Satuan Murah JOGJA Duta Media Glagahsari Jl. Glagahsari No.1 Warungboto Yogyakarta',
                ],
                [
                    'name' => 'Duta Media Cabang Jejeran',
                    'area' => 'Bantul',
                    'address' => 'Jl. Jejeran - Pleret, Kanggotan, Pleret, Kec. Pleret, Kab. Bantul, DIY 55791',
                    'maps' => 'https://maps.app.goo.gl/32rw6i42pB3v2DCG7',
                    'query' => 'Duta Media Cabang Jejeran Jl. Jejeran Pleret Kanggotan Bantul Yogyakarta',
                ],
                [
                    'name' => 'Duta Media Demangan Baru (Kantor Online)',
                    'area' => 'Sleman',
                    'address' => 'Gg. Perkutut No.1/2 C, Demangan Baru, Caturtunggal, Kec. Depok, Kab. Sleman, DIY 55281',
                    'maps' => 'https://maps.app.goo.gl/7oGVTUWuXmmPHNbW8',
                    'query' => 'Duta Media Demangan Baru Gg. Perkutut No.1/2 C Caturtunggal Depok Sleman',
                ],
                [
                    'name' => 'Duta Media Official (Glagahsari)',
                    'area' => 'Kota Yogyakarta',
                    'address' => 'Jl. Glagahsari No.1, RW.2, Warungboto, Kec. Umbulharjo, Kota Yogyakarta, DIY 55281',
                    'maps' => 'https://maps.app.goo.gl/cmPdL6MVUmJYbijJA',
                    'query' => 'Duta Media Official Jl. Glagahsari No.1 Warungboto Umbulharjo Yogyakarta',
                ],
                [
                    'name' => 'Duta Media 9 (Kalasan)',
                    'area' => 'Sleman',
                    'address' => 'Jl. Grenjeng No.12, Karangmojo, Purwomartani, Kec. Kalasan, Kab. Sleman, DIY 55281',
                    'maps' => 'https://maps.app.goo.gl/fjmvpJkHJGgjB2Ej9',
                    'query' => 'Duta Media 9 Jl. Grenjeng No.12 Karangmojo Purwomartani Kalasan Sleman',
                ],
                [
                    'name' => 'Duta Media Cabang 6 (Condongcatur)',
                    'area' => 'Sleman',
                    'address' => 'Jl. Apokat No.54, Ngringin, Condongcatur, Kec. Depok, Kab. Sleman, DIY 55281',
                    'maps' => 'https://maps.app.goo.gl/ekQ4Yc8Dgo1QSJMV8',
                    'query' => 'Duta Media Cabang 6 Condongcatur Jl. Apokat No.54 Ngringin Condongcatur Sleman',
                ],
            ];
        @endphp
        <section id="cabang" class="section">
            <div class="container-x">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between reveal">
                    <div>
                        <h2 class="section-title max-w-xl">
                            Lokasi 6 cabang Duta Media
                        </h2>
                        <p class="section-subtitle mt-3 max-w-xl">
                            Klik cabang di bawah untuk melihat lokasi di Google Maps atau langsung buka petunjuk arah
                        </p>
                    </div>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-stretch">
                    <div class="branch-list lg:col-span-5 reveal-left">
                        @foreach ($branches as $i => $branch)
                            <div class="branch-item {{ $i === 0 ? 'is-active' : '' }}"
                                 data-branch-index="{{ $i }}"
                                 data-branch-name="{{ $branch['name'] }}"
                                 data-branch-address="{{ $branch['address'] }}"
                                 data-branch-maps="{{ $branch['maps'] }}"
                                 data-branch-query="{{ urlencode($branch['query']) }}"
                                 role="button"
                                 tabindex="0"
                                 aria-pressed="{{ $i === 0 ? 'true' : 'false' }}">
                                <div class="branch-item-head">
                                    <span class="branch-item-name">{{ $branch['name'] }}</span>
                                    <span class="branch-item-area">{{ $branch['area'] }}</span>
                                </div>
                                <p class="branch-item-addr">{{ $branch['address'] }}</p>
                                <a href="{{ $branch['maps'] }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="branch-item-link"
                                   onclick="event.stopPropagation()">
                                    Buka di Google Maps →
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div class="branch-map-card lg:col-span-7 reveal-right">
                        <div class="branch-map-frame">
                            <iframe id="branch-map-iframe"
                                    title="Peta lokasi {{ $branches[0]['name'] }}"
                                    src="https://maps.google.com/maps?q={{ urlencode($branches[0]['query']) }}&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen></iframe>
                        </div>
                        <div class="branch-map-bar">
                            <div>
                                <p id="branch-map-title" class="branch-map-title">{{ $branches[0]['name'] }}</p>
                                <p id="branch-map-addr" class="branch-map-addr">{{ $branches[0]['address'] }}</p>
                            </div>
                            <a id="branch-map-link"
                               href="{{ $branches[0]['maps'] }}"
                               target="_blank"
                               rel="noopener"
                               class="btn btn-primary btn-sm whitespace-nowrap shrink-0">
                                Buka Google Maps
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- ─── FOOTER (Duta Media Digital style rounded-top dark card) ─── --}}
    <div class="footer-shell">
        <footer class="footer-card reveal">
            <div class="container-x pt-14 pb-8">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 class="text-[22px] sm:text-[26px] font-semibold tracking-[-0.025em] text-white">
                        Informasi &amp; pemesanan
                    </h2>
                    <p class="mt-3 text-[14px] leading-[1.75] text-slate-300">
                        Duta Media Digital Sablon melayani kebutuhan sablon kaos, merchandise, percetakan, dan konveksi di Yogyakarta, untuk pesanan satuan maupun partai besar ke seluruh Indonesia
                    </p>
                </div>

                <div class="mt-12 grid grid-cols-1 gap-10 border-t border-white/10 pt-10 sm:grid-cols-2 lg:grid-cols-12">
                    <div class="lg:col-span-4">
                        <a href="#beranda" class="inline-flex items-center gap-3">
                            <img class="brand-logo brand-logo--lg" src="{{ asset('images/duta-media-logo.png') }}" alt="Logo Duta Media Digital" width="46" height="46" loading="lazy">
                            <span class="flex flex-col leading-tight">
                                <span class="text-[17px] font-semibold tracking-[-0.02em] text-white">Duta Media Digital</span>
                                <span class="mt-0.5 text-[12px] text-slate-400">Sablon, konveksi &amp; merchandise</span>
                            </span>
                        </a>
                        <p class="mt-4 max-w-xs text-[13px] leading-[1.7] text-slate-400">
                            9 cabang store tersebar di Yogyakarta, Sleman, dan Bantul, konsultasi gratis dan respon cepat via WhatsApp
                        </p>
                    </div>

                    <div class="lg:col-span-2">
                        <h3 class="footer-heading">Menu</h3>
                        <ul class="mt-4 space-y-2.5 text-[13.5px]">
                            <li><a href="#tentang" class="footer-link">Tentang</a></li>
                            <li><a href="#layanan" class="footer-link">Layanan</a></li>
                            <li><a href="#katalog" class="footer-link">Katalog</a></li>
                            <li><a href="#estimasi" class="footer-link">Estimasi</a></li>
                            <li><a href="{{ route('galeri.index') }}" class="footer-link">Hasil Produksi</a></li>
                            <li><a href="#cabang" class="footer-link">Lokasi Cabang</a></li>
                            <li><a href="{{ route('member.create') }}" class="footer-link">Daftar Member</a></li>
                            <li><a href="#faq" class="footer-link">FAQ</a></li>
                        </ul>
                    </div>

                    <div class="lg:col-span-3">
                        <h3 class="footer-heading">Kontak</h3>
                        <ul class="mt-4 space-y-2.5 text-[13.5px] text-slate-300">
                            <li><a href="https://wa.me/6283104278639" target="_blank" rel="noopener" class="footer-link">WhatsApp 0831-0427-8639</a></li>
                            <li><a href="tel:083104278639" class="footer-link">Telepon 0831-0427-8639</a></li>
                            <li class="leading-relaxed">Jl. Wates Km. 7, Yogyakarta</li>
                            <li class="text-[12.5px] leading-relaxed text-slate-400">Jl. Glagahsari No. 1, Warungboto, Umbulharjo</li>
                        </ul>
                    </div>

                    <div class="lg:col-span-3">
                        <h3 class="footer-heading">Ikuti kami</h3>
                        <ul class="mt-4 space-y-2.5 text-[13.5px] text-slate-300">
                            <li><a href="https://www.instagram.com/dutamediaofficial/" target="_blank" rel="noopener" class="footer-link">Instagram @dutamediaofficial</a></li>
                            <li><a href="https://shopee.co.id/duta_mediajogja" target="_blank" rel="noopener" class="footer-link">Shopee Duta Media Jogja</a></li>
                            <li><a href="https://www.facebook.com/Percetakan-dan-Merchandise-Jogja-1801568993209637" target="_blank" rel="noopener" class="footer-link">Facebook Duta Media</a></li>
                            <li><a href="https://twitter.com/dutamediajogja" target="_blank" rel="noopener" class="footer-link">X / Twitter @dutamediajogja</a></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-10 flex flex-col items-start justify-between gap-3 border-t border-white/10 pt-6 text-[12.5px] text-slate-400 sm:flex-row sm:items-center">
                    <span>&copy; {{ date('Y') }} Duta Media Digital Sablon, All Rights Reserved</span>
                    <span class="flex flex-wrap items-center gap-x-5 gap-y-2">
                        <span>Dibuat dengan <strong class="font-semibold text-slate-200">PrintCraft</strong></span>
                        <span>Yogyakarta, Sleman, Bantul</span>
                        <a href="{{ route('login') }}" class="footer-link">Login Internal</a>
                    </span>
                </div>
            </div>
        </footer>
    </div>

    {{-- Watermark --}}
    <div class="printcraft-watermark" aria-label="Dibuat dengan PrintCraft">
        <span class="printcraft-mark" aria-hidden="true">PC</span>
        <span>Dibuat dengan <strong>PrintCraft</strong></span>
    </div>

    {{-- Floating Back to Top Button --}}
    <button type="button" id="back-to-top" class="back-to-top" aria-label="Kembali ke atas">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>
    </button>

    <script>
        // ─── Mobile Menu ───
        const mobileBtn = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('menu-icon-open');
        const iconClose = document.getElementById('menu-icon-close');
        const setMobileMenu = (open) => {
            mobileMenu?.classList.toggle('is-open', open);
            mobileBtn?.setAttribute('aria-expanded', String(open));
            iconOpen?.classList.toggle('hidden', open);
            iconClose?.classList.toggle('hidden', !open);
        };
        mobileBtn?.addEventListener('click', () => setMobileMenu(!mobileMenu.classList.contains('is-open')));
        document.querySelectorAll('.mobile-menu a').forEach((link) => {
            link.addEventListener('click', () => setMobileMenu(false));
        });

        // ─── Floating Header & Back-to-Top State ───
        const siteHeader = document.getElementById('site-header');
        const backToTop = document.getElementById('back-to-top');
        const onScrollUI = () => {
            const y = window.scrollY;
            siteHeader?.classList.toggle('is-scrolled', y > 16);
            backToTop?.classList.toggle('is-visible', y > 420);
        };
        onScrollUI();
        window.addEventListener('scroll', onScrollUI, { passive: true });
        backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

        // ─── Bidirectional Scroll Reveal (Fade-in AND Fade-out on scroll) ───
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const revealEls = document.querySelectorAll('.reveal, .reveal-scale, .reveal-left, .reveal-right');
        if (!prefersReduced && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    } else {
                        entry.target.classList.remove('is-visible');
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -40px 0px'
            });
            revealEls.forEach((el) => observer.observe(el));
        } else {
            revealEls.forEach((el) => el.classList.add('is-visible'));
        }

        // ─── Animated Number Count-Up ───
        const counters = document.querySelectorAll('[data-count]');
        if (counters.length) {
            const renderCounter = (el, value) => {
                const prefix = el.dataset.prefix || '';
                const suffix = el.dataset.suffix || '';
                el.textContent = `${prefix}${value}${suffix}`;
            };
            const runCounter = (el) => {
                const target = parseFloat(el.dataset.count);
                if (Number.isNaN(target)) return;
                const duration = 1000;
                const startedAt = performance.now();
                const easeOut = (t) => 1 - Math.pow(1 - t, 3);
                const tick = (now) => {
                    const progress = Math.min((now - startedAt) / duration, 1);
                    const value = Math.round(easeOut(progress) * target);
                    renderCounter(el, value);
                    if (progress < 1) {
                        window.requestAnimationFrame(tick);
                    } else {
                        renderCounter(el, target);
                    }
                };
                window.requestAnimationFrame(tick);
            };

            if (!prefersReduced && 'IntersectionObserver' in window) {
                counters.forEach((el) => renderCounter(el, 0));
                const counterObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            runCounter(entry.target);
                            counterObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.4 });
                counters.forEach((el) => counterObserver.observe(el));
            }
        }

        // ─── Subtle Scroll-Linked Parallax for Images ───
        const parallaxImgs = document.querySelectorAll('img[data-parallax]');
        if (!prefersReduced && parallaxImgs.length) {
            let ticking = false;
            const updateParallax = () => {
                const vh = window.innerHeight;
                parallaxImgs.forEach((img) => {
                    const rect = img.parentElement.getBoundingClientRect();
                    if (rect.bottom < -120 || rect.top > vh + 120) return;
                    const factor = parseFloat(img.dataset.parallax || '0.04');
                    const offset = (rect.top + rect.height / 2 - vh / 2) * factor * -1;
                    img.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0) scale(1.06)`;
                });
                ticking = false;
            };
            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(updateParallax);
                    ticking = true;
                }
            }, { passive: true });
            updateParallax();
        }

        // ─── Smooth Wheel Inertia Scroll ───
        if (!prefersReduced && window.matchMedia('(pointer: fine)').matches) {
            let targetY = window.scrollY;
            let currentY = window.scrollY;
            let isRunning = false;
            let lastFrame = performance.now();
            const maxScroll = () => document.documentElement.scrollHeight - window.innerHeight;
            const clampScroll = (value) => Math.max(0, Math.min(maxScroll(), value));
            const smoothLoop = (now) => {
                const dt = Math.min(Math.max(now - lastFrame, 1), 48);
                lastFrame = now;
                const diff = targetY - currentY;
                if (Math.abs(diff) < 0.4) {
                    currentY = targetY;
                    window.scrollTo(0, currentY);
                    isRunning = false;
                    return;
                }
                currentY += diff * (1 - Math.exp(-dt / 110));
                window.scrollTo(0, currentY);
                window.requestAnimationFrame(smoothLoop);
            };
            window.addEventListener('wheel', (event) => {
                if (event.ctrlKey || event.defaultPrevented) return;
                if (Math.abs(event.deltaX) > Math.abs(event.deltaY)) return;
                if (event.target instanceof Element && event.target.closest('.search-overlay, .mobile-menu, .lookbook-rail')) return;
                event.preventDefault();
                if (!isRunning) {
                    targetY = window.scrollY;
                    currentY = window.scrollY;
                    lastFrame = performance.now();
                }
                const delta = event.deltaMode === 1 ? event.deltaY * 16 : event.deltaY;
                targetY = clampScroll(targetY + delta);
                if (!isRunning) {
                    isRunning = true;
                    window.requestAnimationFrame(smoothLoop);
                }
            }, { passive: false });
            window.addEventListener('scroll', () => {
                if (!isRunning) {
                    targetY = window.scrollY;
                    currentY = window.scrollY;
                }
            }, { passive: true });
        }

        // ─── Scroll Choreography for Section Entrances ───
        const flowSections = document.querySelectorAll('main > section');
        if (!prefersReduced && flowSections.length) {
            let flowTicking = false;
            const updateFlow = () => {
                const vh = window.innerHeight;
                flowSections.forEach((section) => {
                    const rect = section.getBoundingClientRect();
                    const isNear = rect.bottom > -140 && rect.top < vh + 140;
                    section.classList.toggle('is-flowing', isNear);
                    if (rect.top >= vh + 140) {
                        section.style.setProperty('--sec-rise', '34px');
                        section.style.setProperty('--sec-tilt', '2.4deg');
                        section.style.setProperty('--sec-scale', '0.986');
                        return;
                    }
                    if (!isNear) return;
                    const progress = Math.min(1, Math.max(0, (vh - rect.top) / (vh * 0.62)));
                    const eased = 1 - Math.pow(1 - progress, 3);
                    section.style.setProperty('--sec-rise', `${((1 - eased) * 34).toFixed(2)}px`);
                    section.style.setProperty('--sec-tilt', `${((1 - eased) * 2.4).toFixed(2)}deg`);
                    section.style.setProperty('--sec-scale', (0.986 + eased * 0.014).toFixed(4));
                });
                flowTicking = false;
            };
            const requestFlow = () => {
                if (!flowTicking) {
                    flowTicking = true;
                    window.requestAnimationFrame(updateFlow);
                }
            };
            window.addEventListener('scroll', requestFlow, { passive: true });
            window.addEventListener('resize', requestFlow, { passive: true });
            updateFlow();
        }

        // ─── Global Quick Search Modal ───
        const searchOverlay = document.getElementById('search-overlay');
        const searchInput = document.getElementById('global-search-input');
        const searchResults = document.getElementById('search-results');
        const openSearchBtn = document.getElementById('open-search-btn');
        const closeSearchBtn = document.getElementById('close-search-btn');

        const searchIndex = [
            { title: 'Sablon Kaos', desc: 'Plastisol doff, DTF premium, discharge waterbased', tag: 'Layanan', target: '#layanan' },
            { title: 'Percetakan & Digital Printing', desc: 'Banner, promosi, atribut event & souvenir', tag: 'Layanan', target: '#layanan' },
            { title: 'Merchandise Custom', desc: 'Totebag, topi, tumbler, mug, ID card', tag: 'Layanan', target: '#layanan' },
            { title: 'Konveksi', desc: 'Kaos polos, polo shirt, hoodie, kemeja, seragam', tag: 'Layanan', target: '#layanan' },
            { title: 'Cotton Combed 30s', desc: '140–150 gsm · ringan & adem', tag: 'Bahan', target: '#katalog' },
            { title: 'Cotton Combed 24s', desc: '180–190 gsm · lebih tebal', tag: 'Bahan', target: '#katalog' },
            { title: 'Cotton Bamboo 30s', desc: '150–160 gsm · lembut & antibakteri', tag: 'Bahan', target: '#katalog' },
            { title: 'Lacoste CVC (Polo)', desc: '210–220 gsm · untuk polo shirt', tag: 'Bahan', target: '#katalog' },
            { title: 'Sablon Plastisol Doff', desc: 'Area A3 (30×42 cm)', tag: 'Sablon', target: '#katalog' },
            { title: 'Sablon DTF Premium', desc: 'Area A3 full color', tag: 'Sablon', target: '#katalog' },
            { title: 'Discharge Waterbased', desc: 'Area A3 cabut warna', tag: 'Sablon', target: '#katalog' },
            { title: 'Bordir Komputer Presisi', desc: 'Dada kiri & punggung', tag: 'Sablon', target: '#katalog' },
            { title: 'Kalkulator Estimasi Harga', desc: 'Simulasi biaya berdasarkan bahan, sablon & qty', tag: 'Fitur', target: '#estimasi' },
            { title: 'Daftar Member Online', desc: 'Diskon 5% (min Rp 1 jt) & 8% (min Rp 5 jt)', tag: 'Member', target: '#member' },
            { title: 'Alur Pemesanan', desc: '4 langkah dari spesifikasi hingga invoice PDF', tag: 'Panduan', target: '#alur' },
            { title: 'FAQ & Pertanyaan Umum', desc: 'Pesanan satuan, DP/lunas, estimasi pengerjaan', tag: 'FAQ', target: '#faq' },
            { title: 'Lokasi 6 Cabang & Maps', desc: 'Alamat lengkap cabang Yogyakarta, Sleman & Bantul', tag: 'Lokasi', target: '#cabang' },
        ];

        const renderSearchResults = (query = '') => {
            if (!searchResults) return;
            const q = query.trim().toLowerCase();
            const matches = q
                ? searchIndex.filter((item) => (item.title + ' ' + item.desc + ' ' + item.tag).toLowerCase().includes(q))
                : searchIndex.slice(0, 7);

            if (!matches.length) {
                searchResults.innerHTML = `<p class="px-4 py-6 text-center text-[13.5px] text-[var(--color-ink-muted)]">Tidak ditemukan hasil untuk "${q.replace(/[<>]/g, '')}"</p>`;
                return;
            }
            searchResults.innerHTML = matches.map((item) => `
                <button type="button" class="search-result-item" data-jump="${item.target}">
                    <span>
                        <span class="search-result-title">${item.title}</span>
                        <span class="search-result-desc">${item.desc}</span>
                    </span>
                    <span class="search-result-tag">${item.tag}</span>
                </button>
            `).join('');

            searchResults.querySelectorAll('[data-jump]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-jump');
                    setSearchOpen(false);
                    if (target) document.querySelector(target)?.scrollIntoView({ behavior: 'smooth' });
                });
            });
        };

        const setSearchOpen = (open) => {
            searchOverlay?.classList.toggle('is-open', open);
            searchOverlay?.setAttribute('aria-hidden', String(!open));
            if (open) {
                renderSearchResults(searchInput?.value || '');
                setTimeout(() => searchInput?.focus(), 60);
            }
        };

        openSearchBtn?.addEventListener('click', () => setSearchOpen(true));
        closeSearchBtn?.addEventListener('click', () => setSearchOpen(false));
        searchOverlay?.addEventListener('click', (e) => { if (e.target === searchOverlay) setSearchOpen(false); });
        searchInput?.addEventListener('input', (e) => renderSearchResults(e.target.value));
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                setSearchOpen(!searchOverlay?.classList.contains('is-open'));
            } else if (e.key === 'Escape' && searchOverlay?.classList.contains('is-open')) {
                setSearchOpen(false);
            }
        });

        // ─── Inline Catalog Filter ───
        const catalogFilter = document.getElementById('catalog-filter-input');
        const catalogItems = document.querySelectorAll('[data-catalog-item]');
        const catalogEmpty = document.getElementById('catalog-empty');
        catalogFilter?.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            let visibleCount = 0;
            catalogItems.forEach((item) => {
                const match = !q || item.dataset.catalogItem.includes(q);
                item.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });
            catalogEmpty?.classList.toggle('hidden', visibleCount > 0);
        });

        // ─── Fabric Lookbook Selector ───
        const lookbookRail = document.getElementById('lookbook-rail');
        const fabricLooks = Array.from(document.querySelectorAll('[data-fabric-look]'));
        const fabricDots = Array.from(document.querySelectorAll('[data-fabric-dot]'));
        const fabricDetailName = document.getElementById('fabric-detail-name');
        const fabricDetailText = document.getElementById('fabric-detail-text');
        const fabricUseBtn = document.getElementById('fabric-use-btn');
        const fabricPrev = document.getElementById('fabric-prev');
        const fabricNext = document.getElementById('fabric-next');
        let activeFabricIndex = 0;

        const visibleFabricIndexes = () => fabricLooks
            .filter((el) => el.style.display !== 'none')
            .map((el) => Number(el.dataset.fabricLook));

        const selectFabric = (index) => {
            const look = fabricLooks.find((el) => Number(el.dataset.fabricLook) === index);
            if (!look) return;
            activeFabricIndex = index;
            fabricLooks.forEach((el) => {
                const isOn = el === look;
                el.classList.toggle('is-active', isOn);
                el.setAttribute('aria-pressed', isOn ? 'true' : 'false');
            });
            fabricDots.forEach((dot) => {
                const isOn = Number(dot.dataset.fabricDot) === index;
                dot.classList.toggle('is-active', isOn);
                dot.setAttribute('aria-pressed', isOn ? 'true' : 'false');
            });
            if (fabricDetailName) fabricDetailName.textContent = look.dataset.name || '';
            if (fabricDetailText) fabricDetailText.textContent = look.dataset.detail || '';
            if (fabricUseBtn) fabricUseBtn.dataset.estimatorLabel = look.dataset.estimatorLabel || '';

            const visible = visibleFabricIndexes();
            const pos = visible.indexOf(index);
            if (fabricPrev) fabricPrev.disabled = pos <= 0;
            if (fabricNext) fabricNext.disabled = pos < 0 || pos >= visible.length - 1;
        };

        const scrollRailToFabric = (index) => {
            if (!lookbookRail) return;
            const look = fabricLooks.find((el) => Number(el.dataset.fabricLook) === index);
            if (!look || look.style.display === 'none') return;
            const railRect = lookbookRail.getBoundingClientRect();
            const lookRect = look.getBoundingClientRect();
            const target = lookbookRail.scrollLeft + (lookRect.left - railRect.left)
                - (lookbookRail.clientWidth - lookRect.width) / 2;
            lookbookRail.scrollTo({
                left: Math.max(0, target),
                behavior: prefersReduced ? 'auto' : 'smooth',
            });
        };

        const applyFabricToEstimator = (index) => {
            const look = fabricLooks.find((el) => Number(el.dataset.fabricLook) === index);
            if (!look) return;
            const target = Array.from(document.querySelectorAll('[data-fabric]'))
                .find((btn) => btn.dataset.label === look.dataset.estimatorLabel);
            if (target) target.click();
        };

        const scrollToEstimator = () => {
            document.getElementById('estimasi')?.scrollIntoView({
                behavior: prefersReduced ? 'auto' : 'smooth',
                block: 'start',
            });
        };

        const pickFabric = (index) => {
            if (!fabricLooks.some((el) => Number(el.dataset.fabricLook) === index)) return;
            selectFabric(index);
            scrollRailToFabric(index);
        };

        const fabricGoToCalculator = (index) => {
            selectFabric(index);
            applyFabricToEstimator(index);
            scrollToEstimator();
        };

        fabricLooks.forEach((el) => {
            const index = Number(el.dataset.fabricLook);
            el.addEventListener('click', () => fabricGoToCalculator(index));
            el.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    fabricGoToCalculator(index);
                }
            });
        });

        fabricDots.forEach((dot) => {
            dot.addEventListener('click', () => pickFabric(Number(dot.dataset.fabricDot)));
        });

        fabricUseBtn?.addEventListener('click', () => fabricGoToCalculator(activeFabricIndex));

        const stepFabric = (dir) => {
            const visible = visibleFabricIndexes();
            const pos = visible.indexOf(activeFabricIndex);
            if (pos < 0) return;
            const nextPos = Math.min(visible.length - 1, Math.max(0, pos + dir));
            pickFabric(visible[nextPos]);
        };

        fabricPrev?.addEventListener('click', () => stepFabric(-1));
        fabricNext?.addEventListener('click', () => stepFabric(1));

        if (lookbookRail && fabricLooks.length) {
            // Scroll-snap spy: bahan yang paling dekat tengah panggung jadi aktif
            let spyTicking = false;
            const syncActiveFromRail = () => {
                spyTicking = false;
                const railRect = lookbookRail.getBoundingClientRect();
                const center = railRect.left + lookbookRail.clientWidth / 2;
                let nearestIndex = null;
                let minDist = Infinity;
                fabricLooks.forEach((el) => {
                    if (el.style.display === 'none') return;
                    const rect = el.getBoundingClientRect();
                    const dist = Math.abs(rect.left + rect.width / 2 - center);
                    if (dist < minDist) {
                        minDist = dist;
                        nearestIndex = Number(el.dataset.fabricLook);
                    }
                });
                if (nearestIndex !== null && nearestIndex !== activeFabricIndex) {
                    selectFabric(nearestIndex);
                }
            };
            lookbookRail.addEventListener('scroll', () => {
                if (spyTicking) return;
                spyTicking = true;
                window.requestAnimationFrame(syncActiveFromRail);
            }, { passive: true });

            // Roda mouse vertikal di atas lookbook → geser bahan ke kanan/kiri
            lookbookRail.addEventListener('wheel', (event) => {
                if (event.ctrlKey) return;
                if (Math.abs(event.deltaX) > Math.abs(event.deltaY)) return;
                const delta = event.deltaY;
                if (!delta) return;
                const maxLeft = lookbookRail.scrollWidth - lookbookRail.clientWidth;
                if (maxLeft <= 0) return;
                const goingRight = delta > 0;
                const atEnd = goingRight
                    ? lookbookRail.scrollLeft >= maxLeft - 1
                    : lookbookRail.scrollLeft <= 1;
                if (atEnd) return; // biarkan halaman lanjut scroll di ujung daftar
                event.preventDefault();
                const step = event.deltaMode === 1 ? delta * 32 : delta * 1.15;
                lookbookRail.scrollBy({
                    left: step,
                    behavior: prefersReduced ? 'auto' : 'smooth',
                });
            }, { passive: false });
        }

        catalogFilter?.addEventListener('input', () => {
            if (!fabricLooks.length) return;
            fabricDots.forEach((dot) => {
                const look = fabricLooks.find((el) => Number(el.dataset.fabricLook) === Number(dot.dataset.fabricDot));
                const match = !!look && look.style.display !== 'none';
                dot.hidden = !match;
            });
            const activeLook = fabricLooks.find((el) => Number(el.dataset.fabricLook) === activeFabricIndex);
            const visible = visibleFabricIndexes();
            if (!visible.length) return;
            if (!activeLook || activeLook.style.display === 'none') {
                pickFabric(visible[0]);
            } else {
                // setelah item tersembunyi, rail bergeser: ratakan ke bahan aktif
                window.requestAnimationFrame(() => scrollRailToFabric(activeFabricIndex));
            }
        });

        if (fabricLooks.length) selectFabric(0);

        // ─── Service Card & Category "Pesan Sekarang" → WhatsApp ───
        document.querySelectorAll('[data-order-prefill]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const detail = btn.getAttribute('data-order-prefill') || '';
                const text = `Halo Duta Media Digital, saya ingin memesan:\n${detail}`;
                window.open(`https://wa.me/6283104278639?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
            });
        });

        // ─── Navbar dropdown menu ───
        const navMoreDropdown = document.getElementById('nav-more-dropdown');
        const navMoreBtn = document.getElementById('nav-more-btn');
        if (navMoreDropdown && navMoreBtn) {
            const setDropdown = (open) => {
                navMoreDropdown.classList.toggle('is-open', open);
                navMoreBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            };
            navMoreBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                setDropdown(!navMoreDropdown.classList.contains('is-open'));
            });
            navMoreDropdown.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => setDropdown(false));
            });
            document.addEventListener('click', (e) => {
                if (!navMoreDropdown.contains(e.target)) setDropdown(false);
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') setDropdown(false);
            });
        }

        // ─── Click-to-play YouTube cover (Tentang) ───
        document.querySelectorAll('[data-yt-embed]').forEach((box) => {
            const btn = box.querySelector('.video-play-btn');
            const videoId = box.dataset.ytEmbed;
            if (!btn || !videoId) return;
            btn.addEventListener('click', () => {
                const iframe = document.createElement('iframe');
                iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
                iframe.title = 'Video perbandingan sablon plastisol dan DTF';
                iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
                iframe.allowFullscreen = true;
                box.replaceChildren(iframe);
            });
        });

        // ─── Interactive Branch Map Switcher ───
        const branchItems = Array.from(document.querySelectorAll('[data-branch-index]'));
        const branchIframe = document.getElementById('branch-map-iframe');
        const branchTitle = document.getElementById('branch-map-title');
        const branchAddr = document.getElementById('branch-map-addr');
        const branchLink = document.getElementById('branch-map-link');

        if (branchItems.length && branchIframe) {
            const selectBranch = (item) => {
                branchItems.forEach((el) => {
                    const active = el === item;
                    el.classList.toggle('is-active', active);
                    el.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                const name = item.dataset.branchName || '';
                const address = item.dataset.branchAddress || '';
                const maps = item.dataset.branchMaps || '#';
                const query = item.dataset.branchQuery || '';
                branchIframe.src = `https://maps.google.com/maps?q=${query}&t=&z=15&ie=UTF8&iwloc=&output=embed`;
                branchIframe.title = `Peta lokasi ${name}`;
                if (branchTitle) branchTitle.textContent = name;
                if (branchAddr) branchAddr.textContent = address;
                if (branchLink) branchLink.href = maps;
            };

            branchItems.forEach((item) => {
                item.addEventListener('click', () => selectBranch(item));
                item.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        selectBranch(item);
                    }
                });
            });
        }

        // ─── Interactive Live Estimator ───
        let fabricPrice = 48000;
        let fabricLabel = 'Cotton Combed 30s';
        let printPrice = 12000;
        let printLabel = 'Sablon Plastisol Doff';
        let isMember = false;
        const memberTiers = [
            { min: 1000000, pct: 5 },
            { min: 5000000, pct: 8 },
        ];
        const qtyInput = document.getElementById('est-qty');
        const qtyLabel = document.getElementById('est-qty-label');
        const totalEl = document.getElementById('est-total');
        const unitEl = document.getElementById('est-unit');
        const sumFabricEl = document.getElementById('est-summary-fabric');
        const sumPrintEl = document.getElementById('est-summary-print');
        const sumStatusEl = document.getElementById('est-summary-status');
        const sumDiscountEl = document.getElementById('est-summary-discount');

        const formatIdr = (num) => 'Rp ' + Math.round(num).toLocaleString('id-ID');
        const computeEstimate = () => {
            const qty = Number(qtyInput?.value || 24);
            const subtotal = (fabricPrice + printPrice) * qty;
            const tier = isMember
                ? [...memberTiers].reverse().find((rule) => subtotal >= rule.min)
                : null;
            const discountRate = tier ? tier.pct : 0;
            const discountAmount = subtotal * (discountRate / 100);
            const total = subtotal - discountAmount;
            const unit = total / qty;
            return { qty, subtotal, discountRate, discountAmount, unit, total };
        };
        const updateEstimator = () => {
            const { qty, discountRate, discountAmount, unit, total } = computeEstimate();
            if (qtyLabel) qtyLabel.textContent = `${qty} pcs`;
            if (unitEl) unitEl.textContent = `${formatIdr(unit)} / pcs`;
            if (totalEl) totalEl.textContent = formatIdr(total);
            if (sumFabricEl) sumFabricEl.textContent = fabricLabel;
            if (sumPrintEl) sumPrintEl.textContent = printLabel;
            if (sumStatusEl) sumStatusEl.textContent = isMember ? 'Member' : 'Non-member';
            if (sumDiscountEl) {
                sumDiscountEl.textContent = discountRate > 0
                    ? `-${formatIdr(discountAmount)} (${discountRate}%)`
                    : '—';
            }
        };

        document.querySelectorAll('[data-fabric]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-fabric]').forEach((b) => b.setAttribute('aria-pressed', 'false'));
                btn.setAttribute('aria-pressed', 'true');
                fabricPrice = Number(btn.getAttribute('data-fabric'));
                fabricLabel = btn.getAttribute('data-label') || fabricLabel;
                updateEstimator();
            });
        });

        document.querySelectorAll('[data-print]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-print]').forEach((b) => b.setAttribute('aria-pressed', 'false'));
                btn.setAttribute('aria-pressed', 'true');
                printPrice = Number(btn.getAttribute('data-print'));
                printLabel = btn.getAttribute('data-print-label') || printLabel;
                updateEstimator();
            });
        });

        document.querySelectorAll('[data-member]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-member]').forEach((b) => b.setAttribute('aria-pressed', 'false'));
                btn.setAttribute('aria-pressed', 'true');
                isMember = btn.getAttribute('data-member') === 'true';
                updateEstimator();
            });
        });

        qtyInput?.addEventListener('input', updateEstimator);
        updateEstimator();

        // Kirim estimasi langsung ke WhatsApp
        document.getElementById('use-estimate-btn')?.addEventListener('click', () => {
            const { qty, discountRate, total } = computeEstimate();
            const status = isMember ? 'Member' : 'Non-member';
            const discount = discountRate > 0 ? `, potongan member ${discountRate}%` : '';
            const text = `Halo Duta Media Digital, saya ingin memesan dengan estimasi berikut:\nBahan: ${fabricLabel}\nSablon: ${printLabel}\nJumlah: ${qty} pcs\nStatus: ${status}${discount}\nPerkiraan total: ${formatIdr(total)}`;
            window.open(`https://wa.me/6283104278639?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
        });
    </script>
</body>
</html>

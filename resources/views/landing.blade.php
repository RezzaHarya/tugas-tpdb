<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if(app()->getLocale() === 'ar') dir="rtl" @endif>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fbfaf7">
    <meta name="description" content="{{ __('ui.copy_96') }}">
    <title>Duta Media Digital — {{ __('ui.copy_95') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css'])
</head>
<body id="beranda" class="bg-white text-[var(--color-ink)]">
    @php
        $waLink = 'https://wa.me/6283104278639?text=' . rawurlencode(__('ui.wa_order_message'));
        $cartIcon = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>';
        $searchIcon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>';
    @endphp

    {{-- ─── HEADER ─── --}}
    <header class="site-header" id="site-header">
        <div class="container-x">
            <div class="navbar">
                <a href="#beranda" class="nav-brand" aria-label="{{ __('ui.copy_97') }}">
                    <img class="nav-brand-logo" src="{{ asset('images/duta-media-logo.webp') }}" alt="" width="46" height="46" fetchpriority="high">
                    <span class="nav-brand-name">Duta Media Digital</span>
                </a>

                <nav class="navbar-nav" aria-label="{{ __('ui.copy_98') }}">
                    <a href="#tentang" class="nav-link">{{ __('ui.landing_about') }}</a>
                    <a href="#layanan" class="nav-link">{{ __('ui.landing_services') }}</a>
                    <a href="#karya" class="nav-link">{{ __('ui.landing_work') }}</a>
                    <a href="#katalog" class="nav-link">{{ __('ui.landing_catalog') }}</a>
                    <a href="#estimasi" class="nav-link">{{ __('ui.landing_estimate') }}</a>
                </nav>

                <button type="button" id="open-search-btn" class="nav-search-btn" aria-label="{{ __('ui.quick_search') }}">
                    {!! $searchIcon !!}
                </button>

                <div class="navbar-actions">
                    @include('components.language-picker', ['id' => 'landing-locale-picker'])
                    <span class="desktop-actions items-center gap-2">
                        <a href="{{ route('member.create') }}" class="btn btn-secondary btn-sm whitespace-nowrap">
                            {{ __('ui.join') }}
                        </a>
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm whitespace-nowrap">
                            {{ __('ui.order') }}
                        </a>
                    </span>

                    <button id="mobile-menu-toggle" type="button" aria-label="{{ __('ui.mobile_menu_open') }}" aria-expanded="false" aria-controls="mobile-menu" class="menu-toggle">
                        <svg id="menu-icon-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="7" y2="7"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="17" y2="17"/></svg>
                        <svg id="menu-icon-close" class="hidden" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="mobile-menu">
            <div class="px-4 pt-3">@include('components.language-picker', ['id' => 'landing-mobile-locale-picker'])</div>
            <nav aria-label="{{ __('ui.copy_99') }}">
                <a href="#tentang" class="mobile-link">{{ __('ui.landing_about') }}</a>
                <a href="#layanan" class="mobile-link">{{ __('ui.landing_services') }}</a>
                <a href="#karya" class="mobile-link">{{ __('ui.landing_work') }}</a>
                <a href="#katalog" class="mobile-link">{{ __('ui.catalog_title') }}</a>
                <a href="#estimasi" class="mobile-link">{{ __('ui.landing_estimate') }}</a>
                <a href="{{ route('galeri.index') }}" class="mobile-link">{{ __('ui.gallery_title') }}</a>
                <a href="#alur" class="mobile-link">{{ __('ui.order_steps_title') }}</a>
                <a href="#member" class="mobile-link">{{ __('ui.member_register') }}</a>
                <a href="#faq" class="mobile-link">{{ __('ui.faq_title') }}</a>
                <a href="{{ route('member.create') }}" class="btn btn-secondary mt-2 w-full">
                    {{ __('ui.member_register') }}
                </a>
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary mt-1.5 w-full">
                    {{ __('ui.hero_order') }}
                </a>
            </nav>
        </div>
    </header>

    {{-- ─── QUICK SEARCH OVERLAY (Ctrl+K / Klik Cari) ─── --}}
    <div id="search-overlay" class="search-overlay" aria-hidden="true" role="dialog" aria-modal="true" aria-label="{{ __('ui.copy_100') }}">
        <div class="search-modal">
            <div class="search-modal-head">
                {!! $searchIcon !!}
                <input id="global-search-input" type="search" class="search-modal-input" placeholder="{{ __('ui.quick_search_placeholder') }}" autocomplete="off">
                <button type="button" id="close-search-btn" class="text-[12px] font-medium text-[var(--color-ink-muted)] px-2 py-1 rounded-md hover:bg-slate-100 cursor-pointer" aria-label="{{ __('ui.copy_101') }}">
                    Esc
                </button>
            </div>
            <div id="search-results" class="search-modal-body" aria-live="polite" data-empty-message="{{ __('ui.no_search_results') }}"></div>
        </div>
    </div>

    <main>
        {{-- ─── 1. HERO ─── --}}
        <section class="hero" aria-label="{{ __('ui.copy_102') }}">

            <div class="container-x">
                <div class="hero-stage reveal reveal-delay-2">
                    <p class="hero-backword" aria-hidden="true">DUTA MEDIA</p>
                    <figure class="hero-figure">
                        <img class="hero-person hero-product"
                             src="{{ asset('images/hero-kaos-glass.svg') }}"
                             alt="{{ __('ui.copy_103') }}"
                             width="1000" height="1200" fetchpriority="high" decoding="async">
                    </figure>

                    <div class="hero-actions mt-8 reveal reveal-delay-3">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary">
                            {{ __('ui.hero_order') }}
                        </a>
                        <a href="#estimasi" class="btn btn-secondary">
                            {{ __('ui.hero_estimate') }}
                        </a>
                    </div>

                    <dl class="hero-facts">
                        <div class="hero-fact">
                            <dt>{{ __('ui.branch_store') }}</dt>
                            <dd>
                                <svg class="hero-fact-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l2-5h14l2 5"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M5 12v8h14v-8"/><path d="M10 20v-5h4v5"/></svg>
                                <span data-count="9">9</span>
                            </dd>
                        </div>
                        <div class="hero-fact">
                            <dt>{{ __('ui.materials') }}</dt>
                            <dd>
                                <svg class="hero-fact-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 17 9 5 9-5"/></svg>
                                <span data-count="4">4</span>
                            </dd>
                        </div>
                        <div class="hero-fact">
                            <dt>{{ __('ui.screen_types') }}</dt>
                            <dd>
                                <svg class="hero-fact-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                                <span data-count="4">4</span>
                            </dd>
                        </div>
                        <div class="hero-fact">
                            <dt>{{ __('ui.max_discount') }}</dt>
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
        <section class="trust-strip" aria-label="{{ __('ui.copy_104') }}">
            <div class="container-x">
                <div class="trust-heading reveal">
                    <span class="trust-eyebrow">Duta Media Digital</span>
                    <p class="trust-label">{{ __('ui.trust_title') }}</p>
                </div>
                <ul class="trust-list reveal">
                    @foreach ([__('ui.copy_84'), __('ui.copy_85'), __('ui.copy_86'), __('ui.copy_87'), __('ui.copy_88'), __('ui.copy_89'), __('ui.copy_90'), __('ui.copy_91')] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ─── 2. LAYANAN & PRODUK ─── --}}
        <section id="karya" class="section promo-section" aria-labelledby="promo-title">
            <div class="container-x">
                <div class="promo-heading reveal">
                    <span class="trust-eyebrow">{{ __('ui.landing_work') }}</span>
                    <h2 id="promo-title" class="section-title">{{ __('ui.promo_title') }}</h2>
                    <p class="section-subtitle mt-4">{{ __('ui.promo_subtitle') }}</p>
                </div>

                <div class="promo-grid">
                    @php
                        $promos = [
                            ['image' => 'landing-promo-1.webp', 'width' => 668, 'height' => 846, 'alt' => __('ui.copy_46'), 'title' => __('ui.copy_47')],
                            ['image' => 'landing-promo-2.webp', 'width' => 668, 'height' => 674, 'alt' => __('ui.copy_48'), 'title' => __('ui.copy_49')],
                            ['image' => 'landing-promo-3.webp', 'width' => 666, 'height' => 672, 'alt' => __('ui.copy_50'), 'title' => __('ui.copy_51')],
                            ['image' => 'landing-promo-4.webp', 'width' => 664, 'height' => 664, 'alt' => __('ui.copy_52'), 'title' => __('ui.copy_53')],
                            ['image' => 'landing-promo-5.webp', 'width' => 672, 'height' => 834, 'alt' => __('ui.copy_54'), 'title' => __('ui.copy_55')],
                        ];
                    @endphp
                    @foreach ($promos as $promo)
                        <figure class="promo-card reveal">
                            <div class="promo-image-wrap">
                                <img src="{{ asset('images/' . $promo['image']) }}" alt="{{ $promo['alt'] }}" width="{{ $promo['width'] }}" height="{{ $promo['height'] }}" loading="lazy" decoding="async">
                            </div>
                            <figcaption>{{ $promo['title'] }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="layanan" class="section">
            <div class="container-x">
                <div class="reveal">
                    <h2 class="section-title">
                        {{ __('ui.services_title') }}
                    </h2>
                    <p class="section-subtitle mt-4 max-w-xl">
                        {{ __('ui.services_intro') }}
                    </p>
                </div>

                @php
                    $serviceCards = [
                        [
                            'title' => __('ui.service_screen'),
                            'desc' => __('ui.service_screen_desc'),
                            'img' => asset('images/portfolio-sablon.webp'),
                            'alt' => __('ui.copy_56'),
                            'prefill' => __('ui.copy_57'),
                        ],
                        [
                            'title' => __('ui.service_print'),
                            'desc' => __('ui.service_print_desc'),
                            'img' => asset('images/about-workshop.webp'),
                            'alt' => __('ui.copy_58'),
                            'prefill' => __('ui.copy_59'),
                        ],
                        [
                            'title' => __('ui.service_merch'),
                            'desc' => __('ui.service_merch_desc'),
                            'img' => asset('images/portfolio-merch.webp'),
                            'alt' => __('ui.copy_60'),
                            'prefill' => __('ui.copy_61'),
                        ],
                        [
                            'title' => __('ui.service_apparel'),
                            'desc' => __('ui.service_apparel_desc'),
                            'img' => asset('images/portfolio-apparel.webp'),
                            'alt' => __('ui.copy_62'),
                            'prefill' => __('ui.copy_63'),
                        ],
                    ];
                @endphp

                <div class="service-flex-grid mt-10">
                    @foreach ($serviceCards as $i => $card)
                        <article class="service-card reveal-scale reveal-delay-{{ ($i % 4) + 1 }}" data-searchable="{{ strtolower($card['title'] . ' ' . $card['desc']) }}">
                            <div class="service-card-media">
                                <img src="{{ $card['img'] }}" alt="{{ $card['alt'] }}" width="1152" height="864" loading="lazy" decoding="async">
                            </div>
                            <div class="service-card-body">
                                <h3>{{ $card['title'] }}</h3>
                                <p>{{ $card['desc'] }}</p>
                            </div>
                            <button type="button" class="service-card-btn" data-order-prefill="{{ $card['prefill'] }}">
                                {!! $cartIcon !!}
                                <span>{{ __('ui.order_now') }}</span>
                            </button>
                        </article>
                    @endforeach
                </div>

                @php
                    $categories = [
                        [__('ui.category_shirt'), __('ui.copy_68'), __('ui.copy_69')],
                        [__('ui.category_polo'), __('ui.copy_70'), __('ui.copy_71')],
                        [__('ui.category_uniform'), __('ui.copy_72'), __('ui.copy_73')],
                        [__('ui.category_outerwear'), __('ui.copy_74'), __('ui.copy_75')],
                        [__('ui.category_formal'), __('ui.copy_76'), __('ui.copy_77')],
                        [__('ui.category_merch'), __('ui.copy_78'), __('ui.copy_79')],
                        [__('ui.category_print'), __('ui.copy_80'), __('ui.copy_81')],
                        [__('ui.category_bulk'), __('ui.copy_82'), __('ui.copy_83')],
                    ];
                @endphp

                <div class="category-strip reveal mt-10">
                    <span class="category-strip-label">{{ __('ui.quick_consult') }}</span>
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
                                 alt="{{ __('ui.copy_105') }}"
                                 width="480" height="360" loading="lazy" decoding="async">
                            <button type="button" class="video-play-btn" aria-label="{{ __('ui.copy_106') }}">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.14v14l11-7-11-7z"/></svg>
                            </button>
                        </div>
                        <figcaption class="video-meta mt-4">
                            <div class="video-meta-head">
                                <p class="video-meta-title">{{ __('ui.video_title') }}</p>
                                <a href="https://youtube.com/@gayatexkonveksijogja?si=mNqDYIRFEXXOwjwW"
                                   target="_blank"
                                   rel="noopener"
                                   class="video-meta-link">
                                    {{ __('ui.youtube_channel') }}
                                </a>
                            </div>
                            <p class="video-meta-desc">
                                {{ __('ui.video_caption') }}
                            </p>
                        </figcaption>
                    </figure>
                </div>

                <div class="reveal-right lg:col-span-7">
                    <h2 class="section-title">
                        {{ __('ui.about_title') }}
                    </h2>
                    <p class="section-subtitle mt-4 max-w-[38rem]">
                        {{ __('ui.about_description') }}
                    </p>

                    <ul class="fact-list mt-8">
                        <li class="fact-row reveal reveal-delay-1">
                            {{ __('ui.about_item_1') }}
                        </li>
                        <li class="fact-row reveal reveal-delay-2">
                            {{ __('ui.about_item_2') }}
                        </li>
                        <li class="fact-row reveal reveal-delay-3">
                            {{ __('ui.about_item_3') }}
                        </li>
                        <li class="fact-row reveal reveal-delay-4">
                            {{ __('ui.about_item_4') }}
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
                        {{ __('ui.faq_title') }}
                    </h2>
                    <p class="section-subtitle mt-4 max-w-sm">
                        {{ __('ui.faq_subtitle') }}
                    </p>
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-outline mt-6">
                        {{ __('ui.ask_admin') }}
                    </a>
                </div>

                <div class="reveal lg:col-span-7">
                    <div class="faq-list">
                        <details class="faq-item" open>
                            <summary>
                                {{ __('ui.faq_fabric_q') }}
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                {{ __('ui.faq_fabric_a') }}
                            </p>
                        </details>
                        <details class="faq-item">
                            <summary>
                                {{ __('ui.faq_print_q') }}
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                {{ __('ui.faq_print_a') }}
                            </p>
                        </details>
                        <details class="faq-item">
                            <summary>
                                {{ __('ui.faq_single_q') }}
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                {{ __('ui.faq_single_a') }}
                            </p>
                        </details>
                        <details class="faq-item">
                            <summary>
                                {{ __('ui.faq_member_q') }}
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                {{ __('ui.faq_member_a') }}
                            </p>
                        </details>
                        <details class="faq-item">
                            <summary>
                                {{ __('ui.faq_estimate_q') }}
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                {{ __('ui.faq_estimate_a') }}
                            </p>
                        </details>
                        <details class="faq-item">
                            <summary>
                                {{ __('ui.faq_payment_q') }}
                                <span class="faq-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </summary>
                            <p class="faq-answer">
                                {{ __('ui.faq_payment_a') }}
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
                            {{ __('ui.catalog_title') }}
                        </h2>
                        <p class="section-subtitle mt-4 max-w-xl">
                            {{ __('ui.catalog_intro') }}
                        </p>
                    </div>
                    <div class="inline-search">
                        {!! $searchIcon !!}
                        <input id="catalog-filter-input" type="search" placeholder="{{ __('ui.copy_107') }}" aria-label="{{ __('ui.copy_108') }}">
                    </div>
                </div>

                @php
                    $fabrics = [
                        [
                            'name' => 'Cotton Combed 30s',
                            'gsm' => '140–150 gsm',
                            'image' => 'images/fabric-combed-30s.svg',
                            'alt' => __('ui.copy_64'),
                            'detail' => __('ui.fabric_30_desc'),
                            'estimator' => 'Cotton Combed 30s',
                            'filter' => 'cotton combed 30s 140 150 gsm ringan adem kaos',
                        ],
                        [
                            'name' => 'Cotton Combed 24s',
                            'gsm' => '180–190 gsm',
                            'image' => 'images/fabric-combed-24s.svg',
                            'alt' => __('ui.copy_65'),
                            'detail' => __('ui.fabric_24_desc'),
                            'estimator' => 'Cotton Combed 24s',
                            'filter' => 'cotton combed 24s 180 190 gsm tebal kaos partai seragam',
                        ],
                        [
                            'name' => 'Cotton Bamboo 30s',
                            'gsm' => '150–160 gsm',
                            'image' => 'images/fabric-bamboo-30s.svg',
                            'alt' => __('ui.copy_66'),
                            'detail' => __('ui.fabric_bamboo_desc'),
                            'estimator' => 'Cotton Bamboo 30s',
                            'filter' => 'cotton bamboo 30s 150 160 gsm lembut antibakteri souvenir',
                        ],
                        [
                            'name' => 'Lacoste CVC (Polo)',
                            'gsm' => '210–220 gsm',
                            'image' => 'images/fabric-lacoste-cvc.svg',
                            'alt' => __('ui.copy_67'),
                            'detail' => __('ui.fabric_polo_desc'),
                            'estimator' => 'Lacoste CVC (Polo)',
                            'filter' => 'lacoste cvc polo 210 220 gsm berpori kerah seragam',
                        ],
                    ];
                @endphp

                <div class="lookbook reveal reveal-delay-1">
                    <div class="lookbook-stage">
                        <div class="lookbook-rail" id="lookbook-rail" role="group" aria-label="{{ __('ui.copy_109') }}">
                            @foreach ($fabrics as $i => $fabric)
                                <article class="fabric-look fabric-look--tone-{{ $i + 1 }} {{ $i === 0 ? 'is-active' : '' }}"
                                         data-catalog-item="{{ $fabric['filter'].' '.$fabric['detail'] }}"
                                         data-fabric-look="{{ $i }}"
                                         data-name="{{ $fabric['name'] }}"
                                         data-detail="{{ $fabric['detail'] }}"
                                         data-estimator-label="{{ $fabric['estimator'] }}"
                                         role="button"
                                         tabindex="0"
                                         aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                         aria-label="{{ __('ui.copy_112') }} {{ $fabric['name'] }}, {{ $fabric['gsm'] }}, {{ __('ui.calculator') }}">
                                    <img class="fabric-photo"
                                         src="{{ asset($fabric['image']) }}"
                                         alt="{{ $fabric['alt'] }}"
                                         width="900" height="1200" loading="lazy" decoding="async">
                                    <span class="fabric-look-meta">
                                        <span class="fabric-index">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="fabric-name">{{ $fabric['name'] }}</span>
                                        <span class="fabric-gsm">{{ $fabric['gsm'] }}</span>
                                        <span class="fabric-cta">{{ __('ui.copy_94') }}
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                                        </span>
                                    </span>
                                </article>
                            @endforeach
                        </div>

                        <button type="button" id="fabric-prev" class="lookbook-arrow lookbook-arrow--prev" aria-label="{{ __('ui.copy_110') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
                        </button>
                        <button type="button" id="fabric-next" class="lookbook-arrow lookbook-arrow--next" aria-label="{{ __('ui.copy_111') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                        </button>
                    </div>
                    <div class="lookbook-floor" aria-hidden="true"></div>

                    <div class="lookbook-controls">
                        <div class="fabric-dots" id="fabric-dots" role="group" aria-label="{{ __('ui.copy_112') }}">
                            @foreach ($fabrics as $i => $fabric)
                                <button type="button"
                                        class="fabric-dot fabric-dot--tone-{{ $i + 1 }} {{ $i === 0 ? 'is-active' : '' }}"
                                        data-fabric-dot="{{ $i }}"
                                        aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                                        aria-label="{{ __('ui.copy_112') }} {{ $fabric['name'] }}"></button>
                            @endforeach
                        </div>

                        <div class="fabric-detail" aria-live="polite">
                            <p class="fabric-detail-name" id="fabric-detail-name">{{ $fabrics[0]['name'] }}</p>
                            <p class="fabric-detail-text" id="fabric-detail-text">{{ $fabrics[0]['detail'] }}</p>
                        </div>

                        <button type="button" id="fabric-use-btn" class="btn btn-secondary fabric-use-btn" data-estimator-label="{{ $fabrics[0]['estimator'] }}">
                            {{ __('ui.use_in_estimate') }}
                        </button>
                    </div>
                </div>

                <div class="print-block reveal">
                    <div class="print-head">
                        <h3 class="catalog-heading">{{ __('ui.print_choices') }}</h3>
                        <span class="caption">{{ __('ui.print_caption') }}</span>
                    </div>
                    <dl class="print-list">
                        @foreach ([
                            [__('ui.copy_42'), __('ui.print_plastisol_desc')],
                            [__('ui.copy_43'), __('ui.print_dtf_desc')],
                            [__('ui.copy_44'), __('ui.print_discharge_desc')],
                            [__('ui.copy_45'), __('ui.print_embroidery_desc')],
                        ] as [$nama, $detail])
                            <div class="print-item" data-catalog-item="{{ strtolower($nama . ' ' . $detail) }}">
                                <dt class="catalog-name">{{ $nama }}</dt>
                                <dd class="catalog-meta">{{ $detail }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <p id="catalog-empty" class="hidden mt-4 text-[13.5px] text-[var(--color-ink-muted)]">
                    {{ __('ui.catalog_empty') }}
                </p>
            </div>
        </section>

        {{-- ─── 6. KALKULATOR ESTIMASI MANDIRI ─── --}}
        <section id="estimasi" class="section">
            <div class="container-x">
                <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between reveal">
                    <div>
                        <h2 class="section-title max-w-xl">
                            {{ __('ui.estimate_title') }}
                        </h2>
                    </div>
                    <p class="section-subtitle max-w-sm">
                        {{ __('ui.estimate_intro') }}
                    </p>
                </div>

                <div class="estimator reveal mt-10">
                    <div class="estimator-grid">
                        <div class="estimator-controls">
                            <div>
                                <div class="field-label"><span>{{ __('ui.fabric') }}</span></div>
                                <div class="option-group" role="group" aria-label="{{ __('ui.copy_113') }}">
                                    <button type="button" class="option-btn" data-fabric="48000" data-label="Cotton Combed 30s" aria-pressed="true">Combed 30s</button>
                                    <button type="button" class="option-btn" data-fabric="54000" data-label="Cotton Combed 24s" aria-pressed="false">Combed 24s</button>
                                    <button type="button" class="option-btn" data-fabric="62000" data-label="Cotton Bamboo 30s" aria-pressed="false">Bamboo 30s</button>
                                    <button type="button" class="option-btn" data-fabric="68000" data-label="Lacoste CVC (Polo)" aria-pressed="false">Lacoste CVC</button>
                                </div>
                            </div>

                            <div>
                                <div class="field-label"><span>{{ __('ui.print_type') }}</span></div>
                                <div class="option-group" role="group" aria-label="{{ __('ui.copy_114') }}">
                                    <button type="button" class="option-btn" data-print="12000" data-print-label="{{ __('ui.copy_18') }}" aria-pressed="true">{{ __('ui.copy_92') }}</button>
                                    <button type="button" class="option-btn" data-print="15000" data-print-label="{{ __('ui.copy_21') }}" aria-pressed="false">DTF Premium</button>
                                    <button type="button" class="option-btn" data-print="14000" data-print-label="Discharge Waterbased" aria-pressed="false">Discharge</button>
                                    <button type="button" class="option-btn" data-print="16000" data-print-label="{{ __('ui.copy_25') }}" aria-pressed="false">{{ __('ui.copy_93') }}</button>
                                </div>
                            </div>

                            <div>
                                <div class="field-label"><span>{{ __('ui.customer_status') }}</span></div>
                                <div class="option-group" role="group" aria-label="{{ __('ui.copy_115') }}">
                                    <button type="button" class="option-btn" data-member="false" aria-pressed="true">{{ __('ui.non_member') }}</button>
                                    <button type="button" class="option-btn" data-member="true" aria-pressed="false">{{ __('ui.member') }}</button>
                                </div>
                            </div>

                            <div>
                                <div class="field-label">
                                    <label for="est-qty">{{ __('ui.order_quantity') }}</label>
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

                        <aside class="estimator-summary" aria-label="{{ __('ui.copy_116') }}">
                            <p class="summary-label">
                                {{ __('ui.estimated_total') }}
                            </p>
                            <div id="est-total" class="summary-total">Rp 1.440.000</div>

                            <dl class="summary-list">
                                <div class="summary-row">
                                    <dt>{{ __('ui.fabric_label') }}</dt>
                                    <dd id="est-summary-fabric">Cotton Combed 30s</dd>
                                </div>
                                <div class="summary-row">
                                    <dt>{{ __('ui.print_label') }}</dt>
                                    <dd id="est-summary-print">{{ __('ui.copy_18') }}</dd>
                                </div>
                                <div class="summary-row">
                                    <dt>{{ __('ui.status_label') }}</dt>
                                    <dd id="est-summary-status">{{ __('ui.non_member') }}</dd>
                                </div>
                                <div class="summary-row">
                                    <dt>{{ __('ui.member_discount') }}</dt>
                                    <dd id="est-summary-discount" class="mono">—</dd>
                                </div>
                                <div class="summary-row">
                                    <dt>{{ __('ui.unit_estimate') }}</dt>
                                    <dd id="est-unit" class="mono">Rp 60.000 / pcs</dd>
                                </div>
                            </dl>

                            <button type="button" id="use-estimate-btn" class="btn btn-light mt-7 w-full">
                                {{ __('ui.continue_estimate') }}
                            </button>
                            <p class="summary-note">
                                {{ __('ui.estimate_note') }}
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
                            {{ __('ui.gallery_title') }}
                        </h2>
                        <p class="section-subtitle mt-2 max-w-md">
                            {{ __('ui.gallery_intro') }}
                        </p>
                    </div>
                    <a href="{{ route('galeri.index') }}" class="btn btn-secondary self-start md:self-auto whitespace-nowrap">
                        {{ __('ui.all_work') }}
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-12 md:gap-6">
                    <figure class="gallery-item reveal-left m-0 md:col-span-7">
                        <div class="media-frame aspect-[4/3]">
                            <img src="{{ asset('images/portfolio-apparel.webp') }}"
                                 alt="{{ __('ui.copy_117') }}"
                                 width="1152" height="864" loading="lazy" decoding="async">
                        </div>
                        <figcaption class="gallery-caption">
                            <span class="gallery-title">{{ __('ui.gallery_apparel') }}</span>
                            <span class="gallery-meta">{{ __('ui.gallery_print_apparel') }}</span>
                        </figcaption>
                    </figure>

                    <figure class="gallery-item reveal-right m-0 md:col-span-5 md:mt-14">
                        <div class="media-frame aspect-[4/3]">
                            <img src="{{ asset('images/portfolio-merch.webp') }}"
                                 alt="{{ __('ui.copy_60') }}"
                                 width="1152" height="864" loading="lazy" decoding="async">
                        </div>
                        <figcaption class="gallery-caption">
                            <span class="gallery-title">{{ __('ui.gallery_merch') }}</span>
                            <span class="gallery-meta">{{ __('ui.gallery_custom_gift') }}</span>
                        </figcaption>
                    </figure>

                    <figure class="gallery-item reveal-left m-0 md:col-span-5">
                        <div class="media-frame aspect-[4/3]">
                            <img src="{{ asset('images/portfolio-sablon.webp') }}"
                                 alt="{{ __('ui.copy_118') }}"
                                 width="1152" height="864" loading="lazy" decoding="async">
                        </div>
                        <figcaption class="gallery-caption">
                            <span class="gallery-title">{{ __('ui.gallery_plastisol') }}</span>
                            <span class="gallery-meta">{{ __('ui.gallery_precision') }}</span>
                        </figcaption>
                    </figure>

                    <figure class="gallery-item reveal-right m-0 md:col-span-7 md:mt-10">
                        <div class="media-frame aspect-[4/3]">
                            <img src="{{ asset('images/about-workshop.webp') }}"
                                 alt="{{ __('ui.copy_119') }}"
                                 width="1152" height="864" loading="lazy" decoding="async">
                        </div>
                        <figcaption class="gallery-caption">
                            <span class="gallery-title">{{ __('ui.gallery_quality') }}</span>
                            <span class="gallery-meta">{{ __('ui.gallery_workshop') }}</span>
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
                            {{ __('ui.order_steps_title') }}
                        </h2>
                    </div>
                    <p class="section-subtitle max-w-md">
                        {{ __('ui.steps_subtitle') }}
                    </p>
                </div>

                <ol class="steps mt-10">
                    <li class="step reveal reveal-delay-1">
                        <span class="step-num">01</span>
                        <h3>{{ __('ui.step1_title') }}</h3>
                        <p>{{ __('ui.step1_desc') }}</p>
                    </li>
                    <li class="step reveal reveal-delay-2">
                        <span class="step-num">02</span>
                        <h3>{{ __('ui.step2_title') }}</h3>
                        <p>{{ __('ui.step2_desc') }}</p>
                    </li>
                    <li class="step reveal reveal-delay-3">
                        <span class="step-num">03</span>
                        <h3>{{ __('ui.step3_title') }}</h3>
                        <p>{{ __('ui.step3_desc') }}</p>
                    </li>
                    <li class="step reveal reveal-delay-4">
                        <span class="step-num">04</span>
                        <h3>{{ __('ui.step4_title') }}</h3>
                        <p>{{ __('ui.step4_desc') }}</p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- ─── 9. DAFTAR MEMBER ONLINE ─── --}}
        <section id="member" class="section">
            <div class="container-x grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="reveal-left lg:col-span-7">
                    <h2 class="section-title max-w-xl">
                        {{ __('ui.member_title') }}
                    </h2>
                    <p class="section-subtitle mt-4 max-w-xl">
                        {{ __('ui.member_intro') }}
                    </p>

                    <ul class="fact-list mt-8">
                        <li class="fact-row">
                            {{ __('ui.member_benefit_1') }}
                        </li>
                        <li class="fact-row">
                            {{ __('ui.member_benefit_2') }}
                        </li>
                        <li class="fact-row">
                            {{ __('ui.member_benefit_3') }}
                        </li>
                    </ul>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('member.create') }}" class="btn btn-primary">
                            {{ __('ui.member_register') }}
                        </a>
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-secondary">
                            {{ __('ui.ask_whatsapp') }}
                        </a>
                    </div>
                </div>

                <div class="reveal-right lg:col-span-5">
                    <div class="member-card">
                        <h3 class="catalog-heading">{{ __('ui.member_tier_title') }}</h3>
                        <div class="member-tiers" aria-label="{{ __('ui.copy_120') }}">
                            <div class="member-tier">
                                <span class="member-tier-pct" data-count="5" data-suffix="%">5%</span>
                                <span class="member-tier-desc">
                                    {{ __('ui.minimum_order') }}<br>
                                    <strong>Rp 1.000.000</strong>
                                </span>
                            </div>
                            <div class="member-tier">
                                <span class="member-tier-pct" data-count="8" data-suffix="%">8%</span>
                                <span class="member-tier-desc">
                                    {{ __('ui.minimum_order') }}<br>
                                    <strong>Rp 5.000.000</strong>
                                </span>
                            </div>
                        </div>
                        <p class="mt-4 text-[12.5px] leading-relaxed text-[var(--color-ink-muted)]">
                            {{ __('ui.member_discount_note') }}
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
                        <h2 id="consult-title" class="section-title">{{ __('ui.consult_title') }}</h2>
                        <p class="section-subtitle mt-4 max-w-xl">
                            {{ __('ui.consult_intro') }}
                        </p>
                    </div>
                    <div class="consult-actions">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary">
                            {{ __('ui.consult_whatsapp') }}
                        </a>
                        <a href="#estimasi" class="btn btn-secondary">
                            {{ __('ui.estimate_button') }}
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- ─── 11. LOKASI 6 CABANG & GOOGLE MAPS ─── --}}
        @php $branches = config('public_branches'); @endphp
        <section id="cabang" class="section">
            <div class="container-x">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between reveal">
                    <div>
                        <h2 class="section-title max-w-xl">
                            {{ __('ui.branches_title') }}
                        </h2>
                        <p class="section-subtitle mt-3 max-w-xl">
                            {{ __('ui.branches_intro') }}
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
                                    {{ __('ui.open_google_maps') }}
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
                                {{ __('ui.open_maps') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('components.site-footer')

    {{-- Floating Back to Top Button --}}
    <button type="button" id="back-to-top" class="back-to-top" aria-label="{{ __('ui.copy_121') }}">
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

        // ─── Scroll Reveal (one-way, unobserve setelah tampil) ───
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const revealEls = document.querySelectorAll('.reveal, .reveal-scale, .reveal-left, .reveal-right');
        if (!prefersReduced && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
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

        // ─── Global Quick Search Modal ───
        const searchOverlay = document.getElementById('search-overlay');
        const searchInput = document.getElementById('global-search-input');
        const searchResults = document.getElementById('search-results');
        const openSearchBtn = document.getElementById('open-search-btn');
        const closeSearchBtn = document.getElementById('close-search-btn');

        const searchIndex = [
            { title: @js(__('ui.copy_0')), desc: @js(__('ui.copy_1')), tag: @js(__('ui.copy_2')), target: '#layanan' },
            { title: @js(__('ui.copy_3')), desc: @js(__('ui.copy_4')), tag: @js(__('ui.copy_2')), target: '#layanan' },
            { title: @js(__('ui.copy_5')), desc: @js(__('ui.copy_6')), tag: @js(__('ui.copy_2')), target: '#layanan' },
            { title: @js(__('ui.copy_7')), desc: @js(__('ui.copy_8')), tag: @js(__('ui.copy_2')), target: '#layanan' },
            { title: @js(__('ui.copy_9')), desc: @js(__('ui.copy_10')), tag: @js(__('ui.copy_11')), target: '#katalog' },
            { title: @js(__('ui.copy_12')), desc: @js(__('ui.copy_13')), tag: @js(__('ui.copy_11')), target: '#katalog' },
            { title: @js(__('ui.copy_14')), desc: @js(__('ui.copy_15')), tag: @js(__('ui.copy_11')), target: '#katalog' },
            { title: @js(__('ui.copy_16')), desc: @js(__('ui.copy_17')), tag: @js(__('ui.copy_11')), target: '#katalog' },
            { title: @js(__('ui.copy_18')), desc: @js(__('ui.copy_19')), tag: @js(__('ui.copy_20')), target: '#katalog' },
            { title: @js(__('ui.copy_21')), desc: @js(__('ui.copy_22')), tag: @js(__('ui.copy_20')), target: '#katalog' },
            { title: @js(__('ui.copy_23')), desc: @js(__('ui.copy_24')), tag: @js(__('ui.copy_20')), target: '#katalog' },
            { title: @js(__('ui.copy_25')), desc: @js(__('ui.copy_26')), tag: @js(__('ui.copy_20')), target: '#katalog' },
            { title: @js(__('ui.copy_27')), desc: @js(__('ui.copy_28')), tag: @js(__('ui.copy_29')), target: '#estimasi' },
            { title: @js(__('ui.copy_30')), desc: @js(__('ui.copy_31')), tag: @js(__('ui.copy_32')), target: '#member' },
            { title: @js(__('ui.copy_33')), desc: @js(__('ui.copy_34')), tag: @js(__('ui.copy_35')), target: '#alur' },
            { title: @js(__('ui.copy_36')), desc: @js(__('ui.copy_37')), tag: @js(__('ui.copy_38')), target: '#faq' },
            { title: @js(__('ui.copy_39')), desc: @js(__('ui.copy_40')), tag: @js(__('ui.copy_41')), target: '#cabang' },
        ];

        const renderSearchResults = (query = '') => {
            if (!searchResults) return;
            const q = query.trim().toLowerCase();
            const matches = q
                ? searchIndex.filter((item) => (item.title + ' ' + item.desc + ' ' + item.tag).toLowerCase().includes(q))
                : searchIndex.slice(0, 7);

            if (!matches.length) {
                searchResults.innerHTML = `<p class="px-4 py-6 text-center text-[13.5px] text-[var(--color-ink-muted)]">${searchResults.dataset.emptyMessage} "${q.replace(/[<>]/g, '')}"</p>`;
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
            if (fabricPrev) fabricPrev.disabled = visible.length < 2 || pos < 0;
            if (fabricNext) fabricNext.disabled = visible.length < 2 || pos < 0;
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
            if (pos < 0 || visible.length < 2) return;
            const nextPos = (pos + dir + visible.length) % visible.length;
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

        const lookbook = document.querySelector('.lookbook');
        let fabricAutoTimer = null;
        const stopFabricAuto = () => {
            if (fabricAutoTimer) window.clearInterval(fabricAutoTimer);
            fabricAutoTimer = null;
        };
        const startFabricAuto = () => {
            stopFabricAuto();
            if (prefersReduced || fabricLooks.length < 2) return;
            fabricAutoTimer = window.setInterval(() => {
                if (document.hidden || !visibleFabricIndexes().length) return;
                stepFabric(1);
            }, 1000);
        };
        if (lookbook) {
            lookbook.addEventListener('pointerenter', (event) => {
                if (event.pointerType === 'mouse') stopFabricAuto();
            });
            lookbook.addEventListener('pointerleave', startFabricAuto);
            lookbook.addEventListener('focusin', stopFabricAuto);
            lookbook.addEventListener('focusout', () => {
                window.setTimeout(() => {
                    if (!lookbook.contains(document.activeElement)) startFabricAuto();
                }, 0);
            });
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) stopFabricAuto();
                else startFabricAuto();
            });
            startFabricAuto();
        }

        // ─── Service Card & Category "Pesan Sekarang" → WhatsApp ───
        document.querySelectorAll('[data-order-prefill]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const detail = btn.getAttribute('data-order-prefill') || '';
                const text = `${@js(__('ui.wa_order_message'))} \n${detail}`;
                window.open(`https://wa.me/6283104278639?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
            });
        });

        // ─── Click-to-play YouTube cover (Tentang) ───
        document.querySelectorAll('[data-yt-embed]').forEach((box) => {
            const btn = box.querySelector('.video-play-btn');
            const videoId = box.dataset.ytEmbed;
            if (!btn || !videoId) return;
            btn.addEventListener('click', () => {
                const iframe = document.createElement('iframe');
                iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;
                iframe.title = @js(__('ui.video_title'));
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
        let printLabel = document.querySelector('[data-print][aria-pressed="true"]').dataset.printLabel;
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
            if (sumStatusEl) sumStatusEl.textContent = document.querySelector('[data-member][aria-pressed="true"]').textContent;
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
            const status = document.querySelector('[data-member][aria-pressed="true"]').textContent;
            const discount = discountRate > 0 ? `, ${@js(__('ui.member_discount'))}  ${discountRate}%` : '';
            const text = `${@js(__('ui.wa_order_message'))} \n${@js(__('ui.fabric_label'))}  ${fabricLabel}\n${@js(__('ui.print_label'))}  ${printLabel}\n${@js(__('ui.order_quantity'))}  ${qty} pcs\n${@js(__('ui.status_label'))}  ${status}${discount}\n${@js(__('ui.estimated_total'))}  ${formatIdr(total)}`;
            window.open(`https://wa.me/6283104278639?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
        });
    </script>
</body>
</html>

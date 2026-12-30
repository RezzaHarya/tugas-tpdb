@php
    $isMemberPage = request()->routeIs('member.*');
    $homePrefix = $isMemberPage ? route('home') : '';
    $waLink = 'https://wa.me/6283104278639?text=' . rawurlencode(__('ui.wa_order_message'));
    $searchIcon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>';
@endphp

<header class="site-header" id="site-header">
    <div class="container-x">
        <div class="navbar">
            <a href="{{ $homePrefix }}#beranda" class="nav-brand" aria-label="{{ __('ui.copy_97') }}">
                <img class="nav-brand-logo" src="{{ asset('images/duta-media-logo.webp') }}" alt="" width="46" height="46" fetchpriority="high">
                <span class="nav-brand-name">Duta Media Digital</span>
            </a>

            <nav class="navbar-nav" aria-label="{{ __('ui.copy_98') }}">
                <a href="{{ $homePrefix }}#tentang" class="nav-link">{{ __('ui.landing_about') }}</a>
                <a href="{{ $homePrefix }}#layanan" class="nav-link">{{ __('ui.landing_services') }}</a>
                <a href="{{ $homePrefix }}#karya" class="nav-link">{{ __('ui.landing_work') }}</a>
                <a href="{{ $homePrefix }}#katalog" class="nav-link">{{ __('ui.landing_catalog') }}</a>
                <a href="{{ $homePrefix }}#estimasi" class="nav-link">{{ __('ui.landing_estimate') }}</a>
            </nav>

            @if ($isMemberPage)
                <button type="button" id="open-search-btn" class="nav-search-btn" aria-label="{{ __('ui.quick_search') }}" data-home-search>
                    {!! $searchIcon !!}
                </button>
            @else
                <button type="button" id="open-search-btn" class="nav-search-btn" aria-label="{{ __('ui.quick_search') }}">
                    {!! $searchIcon !!}
                </button>
            @endif

            <div class="navbar-actions">
                @include('components.language-picker', ['id' => $isMemberPage ? 'member-locale-picker' : 'landing-locale-picker'])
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
        <div class="px-4 pt-3">@include('components.language-picker', ['id' => $isMemberPage ? 'member-mobile-locale-picker' : 'landing-mobile-locale-picker'])</div>
        <nav aria-label="{{ __('ui.copy_99') }}">
            <a href="{{ $homePrefix }}#tentang" class="mobile-link">{{ __('ui.landing_about') }}</a>
            <a href="{{ $homePrefix }}#layanan" class="mobile-link">{{ __('ui.landing_services') }}</a>
            <a href="{{ $homePrefix }}#karya" class="mobile-link">{{ __('ui.landing_work') }}</a>
            <a href="{{ $homePrefix }}#katalog" class="mobile-link">{{ __('ui.catalog_title') }}</a>
            <a href="{{ $homePrefix }}#estimasi" class="mobile-link">{{ __('ui.landing_estimate') }}</a>
            <a href="{{ route('galeri.index') }}" class="mobile-link">{{ __('ui.gallery_title') }}</a>
            <a href="{{ $homePrefix }}#alur" class="mobile-link">{{ __('ui.order_steps_title') }}</a>
            <a href="{{ $homePrefix }}#member" class="mobile-link">{{ __('ui.member_register') }}</a>
            <a href="{{ $homePrefix }}#faq" class="mobile-link">{{ __('ui.faq_title') }}</a>
            <a href="{{ route('member.create') }}" class="btn btn-secondary mt-2 w-full">{{ __('ui.member_register') }}</a>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary mt-1.5 w-full">{{ __('ui.hero_order') }}</a>
        </nav>
    </div>
</header>

@if ($isMemberPage)
    <script>
        (() => {
            const button = document.getElementById('mobile-menu-toggle');
            const menu = document.getElementById('mobile-menu');
            const openIcon = document.getElementById('menu-icon-open');
            const closeIcon = document.getElementById('menu-icon-close');
            const setOpen = (open) => {
                menu?.classList.toggle('is-open', open);
                button?.setAttribute('aria-expanded', String(open));
                button?.setAttribute('aria-label', open ? @js(__('ui.mobile_menu_close')) : @js(__('ui.mobile_menu_open')));
                openIcon?.classList.toggle('hidden', open);
                closeIcon?.classList.toggle('hidden', !open);
            };
            button?.addEventListener('click', () => setOpen(!menu?.classList.contains('is-open')));
            menu?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
            document.getElementById('open-search-btn')?.addEventListener('click', () => {
                window.location.href = @js(route('home') . '#search');
            });
        })();
    </script>
@endif

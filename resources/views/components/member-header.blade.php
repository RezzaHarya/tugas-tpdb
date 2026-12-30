<header class="member-header">
    <div class="container-x member-header-inner">
        <a href="{{ route('home') }}#beranda" class="member-brand" aria-label="Duta Media Digital — {{ __('ui.back_home') }}">
            <img class="brand-logo" src="{{ asset('images/duta-media-logo.webp') }}" alt="Logo Duta Media Digital" width="40" height="40">
            <span class="member-brand-copy">
                <span class="brand-wordmark">Duta Media Digital</span>
                <span class="brand-tag">{{ __('ui.public_tagline') }}</span>
            </span>
        </a>
        <nav class="member-nav" aria-label="{{ __('ui.mobile_navigation') }}">
            <a href="{{ route('home') }}#tentang">{{ __('ui.landing_about') }}</a>
            <a href="{{ route('home') }}#layanan">{{ __('ui.landing_services') }}</a>
            <a href="{{ route('home') }}#karya">{{ __('ui.landing_work') }}</a>
            <a href="{{ route('home') }}#katalog">{{ __('ui.catalog_title') }}</a>
            <a href="{{ route('home') }}#estimasi">{{ __('ui.landing_estimate') }}</a>
        </nav>
        <div class="member-header-actions">
            @include('components.language-picker', ['id' => 'member-locale-picker'])
            <button type="button" class="member-menu-toggle" aria-label="{{ __('ui.mobile_menu_open') }}" aria-expanded="false" aria-controls="member-mobile-nav">
                <svg class="member-menu-icon-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg class="member-menu-icon-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
            <a href="{{ route('home') }}#beranda" class="member-back">
                <span class="member-back-full">{{ __('ui.back_home') }}</span>
                <span class="member-back-short">{{ __('ui.home_short') }}</span>
            </a>
        </div>
    </div>
    <nav id="member-mobile-nav" class="member-mobile-nav" aria-label="{{ __('ui.mobile_navigation') }}" hidden>
        <a href="{{ route('home') }}#tentang">{{ __('ui.landing_about') }}</a>
        <a href="{{ route('home') }}#layanan">{{ __('ui.landing_services') }}</a>
        <a href="{{ route('home') }}#karya">{{ __('ui.landing_work') }}</a>
        <a href="{{ route('home') }}#katalog">{{ __('ui.catalog_title') }}</a>
        <a href="{{ route('home') }}#estimasi">{{ __('ui.landing_estimate') }}</a>
    </nav>
</header>
<script>
    (() => {
        const button = document.querySelector('.member-menu-toggle');
        const menu = document.getElementById('member-mobile-nav');
        if (!button || !menu) return;
        const setOpen = (open) => {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
            button.setAttribute('aria-label', open ? @js(__('ui.mobile_menu_close')) : @js(__('ui.mobile_menu_open')));
            menu.hidden = !open;
            menu.classList.toggle('is-open', open);
        };
        button.addEventListener('click', () => setOpen(button.getAttribute('aria-expanded') !== 'true'));
        menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setOpen(false);
        });
        document.addEventListener('click', (event) => {
            if (!menu.contains(event.target) && !button.contains(event.target)) setOpen(false);
        });
    })();
</script>

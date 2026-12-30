<header class="member-header">
    <div class="container-x member-header-inner">
        <a href="{{ route('home') }}#beranda" class="member-brand" aria-label="Duta Media Digital — Beranda">
            <img class="brand-logo" src="{{ asset('images/duta-media-logo.webp') }}" alt="Logo Duta Media Digital" width="40" height="40">
            <span class="member-brand-copy">
                <span class="brand-wordmark">Duta Media Digital</span>
                <span class="brand-tag">Sablon kaos &amp; konveksi Jogja</span>
            </span>
        </a>
        <nav class="member-nav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}#tentang">Tentang</a>
            <a href="{{ route('home') }}#layanan">Layanan</a>
            <a href="{{ route('home') }}#karya">Karya</a>
            <a href="{{ route('home') }}#katalog">Katalog</a>
            <a href="{{ route('home') }}#estimasi">Estimasi</a>
        </nav>
        <div class="member-header-actions">
            <button type="button" class="member-menu-toggle" aria-label="Buka navigasi" aria-expanded="false" aria-controls="member-mobile-nav">
                <svg class="member-menu-icon-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg class="member-menu-icon-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
            <a href="{{ route('home') }}#beranda" class="member-back">
                <span class="member-back-full">Kembali ke Beranda</span>
                <span class="member-back-short">Beranda</span>
            </a>
        </div>
    </div>
    <nav id="member-mobile-nav" class="member-mobile-nav" aria-label="Navigasi utama" hidden>
        <a href="{{ route('home') }}#tentang">Tentang</a>
        <a href="{{ route('home') }}#layanan">Layanan</a>
        <a href="{{ route('home') }}#karya">Karya &amp; aktivitas</a>
        <a href="{{ route('home') }}#katalog">Katalog bahan &amp; sablon</a>
        <a href="{{ route('home') }}#estimasi">Estimasi harga</a>
    </nav>
</header>
<script>
    (() => {
        const button = document.querySelector('.member-menu-toggle');
        const menu = document.getElementById('member-mobile-nav');
        if (!button || !menu) return;
        const setOpen = (open) => {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
            button.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');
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

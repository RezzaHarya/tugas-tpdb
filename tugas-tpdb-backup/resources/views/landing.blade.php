<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>PrintCraft — Duta Media Konveksi</title>
    @include('components.poppins-font')
    @vite('resources/css/landing.css')
</head>
<body id="top">
    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="PrintCraft, beranda">
                @include('components.printcraft-mark', ['class' => 'brand-mark'])
                <span><strong>PrintCraft</strong><small>Duta Media Konveksi</small></span>
            </a>
            <nav class="header-nav" aria-label="Navigasi utama">
                <a href="#beranda" class="current">Beranda</a>
                <a href="#layanan">Layanan</a>
                <a href="#alur">Alur kerja</a>
            </nav>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button button-primary header-action" type="submit">Dashboard</button>
                </form>
            @else
                <a class="button button-primary header-action" href="{{ route('login') }}">Masuk portal</a>
            @endauth
        </div>
    </header>

    <main>
        <section id="beranda" class="hero shell">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-dot"></span> Duta Media Sablon &amp; Konveksi</div>
                <h1>Dari desain ke produksi <span>bersama PrintCraft.</span></h1>
                <p>Ruang kerja digital untuk mengelola pesanan kaos, memantau produksi sablon, dan menyiapkan dokumen workshop dalam satu portal.</p>
                <div class="hero-actions">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="button button-primary" type="submit">Buka dashboard</button>
                        </form>
                    @else
                        <a class="button button-primary" href="{{ route('login') }}">Masuk ke portal</a>
                    @endauth
                    <a class="button button-secondary" href="#layanan">Jelajahi layanan</a>
                </div>
                <div class="hero-caption"><span class="caption-line"></span> Portal operasional workshop</div>
            </div>
            <div class="hero-art">
                <img src="{{ asset('images/printcraft-shirt.svg') }}" alt="Ilustrasi kaos dengan desain grafis merah PrintCraft">
                <div class="art-label"><span class="art-dot"></span> Sablon &amp; konveksi</div>
            </div>
        </section>

        <section id="layanan" class="services">
            <div class="shell">
                <div class="section-heading">
                    <div class="section-kicker">01 / Layanan portal</div>
                    <h2>Semua pekerjaan dalam satu ruang.</h2>
                    <p>Menu yang membantu tim mengelola pekerjaan workshop dari awal hingga selesai.</p>
                </div>
                <div class="service-grid">
                    <article class="service-card">
                        <div class="service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2M9 10h6m-6 4h6m-6 4h4"/></svg></div>
                        <h3>Manajemen pesanan</h3>
                        <p>Kelola data pelanggan dan pesanan kaos dalam satu daftar.</p>
                    </article>
                    <article class="service-card">
                        <div class="service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m8 3-5 4 3 5 3-2v11h6V10l3 2 3-5-5-4a4 4 0 0 1-8 0Z"/></svg></div>
                        <h3>Produksi sablon</h3>
                        <p>Pantau tahapan produksi, pengadaan kaos, dan SPK sablon.</p>
                    </article>
                    <article class="service-card">
                        <div class="service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6zM14 3v5h5M9 12h7m-7 4h7"/></svg></div>
                        <h3>Dokumen &amp; laporan</h3>
                        <p>Siapkan invoice dan akses rekap keuangan workshop.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="alur" class="workflow shell">
            <div class="section-heading">
                <div class="section-kicker">02 / Alur kerja</div>
                <h2>Ikuti perjalanan pesanan.</h2>
            </div>
            <div class="steps">
                <div><span>01</span><h3>Catat pesanan</h3><p>Masukkan pelanggan dan spesifikasi kaos.</p></div>
                <div><span>02</span><h3>Pantau produksi</h3><p>Perbarui status pengadaan dan sablon.</p></div>
                <div><span>03</span><h3>Kelola dokumen</h3><p>Akses invoice serta laporan yang tersedia.</p></div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="shell footer-inner">
            <a class="brand" href="{{ route('home') }}">
                @include('components.printcraft-mark', ['class' => 'brand-mark'])
                <span><strong>PrintCraft</strong><small>Duta Media Konveksi</small></span>
            </a>
            <p>&copy; {{ date('Y') }} PrintCraft. Duta Media Konveksi.</p>
        </div>
    </footer>
    <a class="back-to-top" href="#top" aria-label="Kembali ke atas" title="Kembali ke atas" hidden>
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>
    </a>
    <script>
        const siteHeader = document.querySelector('.site-header');
        const backToTop = document.querySelector('.back-to-top');
        function updateBackToTop() {
            siteHeader.classList.toggle('is-scrolled', window.scrollY > 0);
            backToTop.hidden = window.scrollY < 250;
        }
        window.addEventListener('scroll', updateBackToTop, { passive: true });
        updateBackToTop();
    </script>
</body>
</html>

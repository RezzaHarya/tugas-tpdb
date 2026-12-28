<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Galeri hasil produksi sablon kaos, konveksi seragam, merchandise, dan workshop Duta Media Digital Yogyakarta">
    <title>Hasil Produksi — Duta Media Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-[var(--color-ink)]">
    @php
        $waBase = 'https://wa.me/6283104278639?text=';
        $waLink = $waBase . rawurlencode('Halo Duta Media Digital, saya ingin memesan.');
        $items = [
            [
                'title' => 'Kaos komunitas & seragam',
                'category' => 'Sablon',
                'filter' => 'sablon',
                'img' => asset('images/portfolio-apparel.jpg'),
                'alt' => 'Kaos custom hasil produksi sablon Duta Media Digital',
                'desc' => 'Sablon plastisol dan DTF pada bahan Cotton Combed 24s dan 30s untuk komunitas, angkatan, dan acara.',
            ],
            [
                'title' => 'Proses sablon manual & DTF',
                'category' => 'Sablon',
                'filter' => 'sablon',
                'img' => asset('images/portfolio-sablon.jpg'),
                'alt' => 'Proses pengerjaan sablon kaos manual di workshop Duta Media Digital',
                'desc' => 'Pengerjaan screen printing presisi untuk warna solid dan detail tajam hingga area A3.',
            ],
            [
                'title' => 'Totebag & merchandise acara',
                'category' => 'Merchandise',
                'filter' => 'merchandise',
                'img' => asset('images/portfolio-merch.jpg'),
                'alt' => 'Produk merchandise totebag dan label pakaian custom',
                'desc' => 'Totebag kanvas dan blacu dengan sablon rapi untuk seminar, wisuda, dan cenderamata merek lokal.',
            ],
            [
                'title' => 'Konsultasi bahan & produksi',
                'category' => 'Workshop',
                'filter' => 'workshop',
                'img' => asset('images/about-workshop.jpg'),
                'alt' => 'Tim Duta Media Digital membantu pelanggan memilih bahan dan desain kaos',
                'desc' => 'Pemilihan langsung gramasi kain, warna benang, dan sampel sablon di workshop Yogyakarta.',
            ],
            [
                'title' => 'Kaos harian Cotton Combed 30s',
                'category' => 'Konveksi',
                'filter' => 'konveksi',
                'img' => asset('images/fabric-combed-30s.svg'),
                'alt' => 'Kaos crewneck putih bahan Cotton Combed 30s',
                'desc' => 'Potongan standar dan nyaman (140–150 gsm), ringan serta adem untuk pemakaian sehari-hari.',
            ],
            [
                'title' => 'Kaos tebal Cotton Combed 24s',
                'category' => 'Konveksi',
                'filter' => 'konveksi',
                'img' => asset('images/fabric-combed-24s.svg'),
                'alt' => 'Kaos crewneck bahan Cotton Combed 24s',
                'desc' => 'Bahan lebih tebal dan kokoh (180–190 gsm), pas untuk seragam angkatan maupun pesanan partai.',
            ],
            [
                'title' => 'Kaos lembut Cotton Bamboo 30s',
                'category' => 'Konveksi',
                'filter' => 'konveksi',
                'img' => asset('images/fabric-bamboo-30s.svg'),
                'alt' => 'Kaos crewneck bahan Cotton Bamboo 30s',
                'desc' => 'Serat bambu halus dan antibakteri (150–160 gsm), cocok untuk cenderamata dan merek premium.',
            ],
            [
                'title' => 'Polo shirt Lacoste CVC',
                'category' => 'Konveksi',
                'filter' => 'konveksi',
                'img' => asset('images/fabric-lacoste-cvc.svg'),
                'alt' => 'Kaos polo berkerah bahan Lacoste CVC',
                'desc' => 'Kain berpori (210–220 gsm) dengan kerah rajut tegas dan bordir komputer untuk seragam kantor.',
            ],
        ];
    @endphp

    <header class="site-header" id="site-header">
        <div class="container-x">
            <div class="navbar">
                <a href="{{ route('home') }}" class="nav-brand" aria-label="Kembali ke beranda Duta Media Digital">
                    <img class="brand-logo" src="{{ asset('images/duta-media-logo.png') }}" alt="Logo Duta Media Digital" width="40" height="40">
                    <span class="nav-brand-name">Duta Media</span>
                </a>

                <nav class="navbar-nav" aria-label="Navigasi galeri">
                    <a href="{{ route('home') }}#tentang" class="nav-link">Tentang</a>
                    <a href="{{ route('home') }}#layanan" class="nav-link">Layanan</a>
                    <a href="{{ route('home') }}#katalog" class="nav-link">Katalog</a>
                    <a href="{{ route('home') }}#estimasi" class="nav-link">Estimasi</a>
                    <a href="{{ route('galeri.index') }}" class="nav-link font-semibold text-[var(--color-brand)]">Hasil Produksi</a>
                </nav>

                <div class="navbar-actions">
                    <a href="{{ route('member.create') }}" class="btn btn-secondary btn-sm hidden sm:inline-flex whitespace-nowrap">
                        Daftar member
                    </a>
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm whitespace-nowrap">
                        Pesan
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="pt-32 pb-20">
        <section class="container-x">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <div>
                    <a href="{{ route('home') }}#galeri" class="inline-flex items-center gap-1.5 text-[13.5px] font-medium text-[var(--color-brand)] hover:underline">
                        ← Kembali ke beranda
                    </a>
                    <h1 class="section-title mt-3 max-w-2xl">
                        Hasil produksi Duta Media Digital
                    </h1>
                    <p class="section-subtitle mt-3 max-w-xl">
                        Kumpulan contoh pengerjaan sablon kaos, konveksi seragam, merchandise, dan pilihan bahan produksi kami di Yogyakarta.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori hasil produksi">
                    @foreach (['semua' => 'Semua', 'sablon' => 'Sablon', 'konveksi' => 'Konveksi', 'merchandise' => 'Merchandise', 'workshop' => 'Workshop'] as $key => $label)
                        <button type="button"
                                class="category-chip {{ $key === 'semua' ? 'bg-[var(--color-brand-soft)] text-[var(--color-brand-dark)] border-[var(--color-brand)]/35' : '' }}"
                                data-gallery-filter="{{ $key }}"
                                aria-pressed="{{ $key === 'semua' ? 'true' : 'false' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    <article class="flex flex-col rounded-2xl border border-[var(--color-line)] bg-[var(--color-surface)] overflow-hidden" data-gallery-card="{{ $item['filter'] }}">
                        <div class="aspect-[4/3] overflow-hidden bg-[#f4f1fa]">
                            <img src="{{ $item['img'] }}"
                                 alt="{{ $item['alt'] }}"
                                 class="w-full h-full object-cover"
                                 loading="lazy" decoding="async">
                        </div>
                        <div class="flex flex-1 flex-col gap-2 p-5">
                            <div class="flex items-baseline justify-between gap-3">
                                <h2 class="text-[16px] font-bold tracking-[-0.015em] text-[var(--color-ink)]">{{ $item['title'] }}</h2>
                                <span class="text-[12px] font-medium text-[var(--color-brand)] shrink-0">{{ $item['category'] }}</span>
                            </div>
                            <p class="text-[13.5px] leading-relaxed text-[var(--color-ink-soft)]">
                                {{ $item['desc'] }}
                            </p>
                            <a href="{{ $waBase . rawurlencode('Halo Duta Media Digital, saya tertarik memesan produk seperti: ' . $item['title']) }}"
                               target="_blank"
                               rel="noopener"
                               class="mt-auto pt-3 text-[13px] font-semibold text-[var(--color-brand)] hover:underline">
                                Pesan produk serupa →
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-gallery-filter]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.galleryFilter;
                document.querySelectorAll('[data-gallery-filter]').forEach((other) => {
                    const active = other === btn;
                    other.setAttribute('aria-pressed', active ? 'true' : 'false');
                    other.classList.toggle('bg-[var(--color-brand-soft)]', active);
                    other.classList.toggle('text-[var(--color-brand-dark)]', active);
                });
                document.querySelectorAll('[data-gallery-card]').forEach((card) => {
                    card.classList.toggle('hidden', filter !== 'semua' && card.dataset.galleryCard !== filter);
                });
            });
        });
    </script>
</body>
</html>

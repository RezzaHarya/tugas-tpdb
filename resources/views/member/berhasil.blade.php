<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Pendaftaran member Duta Media Digital berhasil.">
    <title>Pendaftaran Member Berhasil — Duta Media Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css'])
</head>
<body class="member-page">
    @php
        $waMessage = 'Halo Duta Media Digital, saya sudah mendaftar member atas nama ' . $member->nama . ' (WhatsApp ' . $member->no_whatsapp . '). Saya ingin memesan.';
        $waLink = 'https://wa.me/6283104278639?text=' . rawurlencode($waMessage);
    @endphp

    <header class="member-header">
        <div class="container-x member-header-inner">
            <a href="{{ route('home') }}#beranda" class="flex shrink-0 items-center gap-3" aria-label="Duta Media Digital — Beranda">
                <img class="brand-logo" src="{{ asset('images/duta-media-logo.png') }}" alt="Logo Duta Media Digital" width="40" height="40">
                <span class="flex flex-col leading-none">
                    <span class="brand-wordmark">Duta Media Digital</span>
                    <span class="brand-tag hidden sm:block">Sablon kaos &amp; konveksi Jogja</span>
                </span>
            </a>
            <nav class="member-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}#tentang">Tentang</a>
                <a href="{{ route('home') }}#layanan">Layanan</a>
                <a href="{{ route('home') }}#karya">Karya</a>
                <a href="{{ route('home') }}#katalog">Katalog</a>
                <a href="{{ route('home') }}#estimasi">Estimasi</a>
            </nav>
            <a href="{{ route('home') }}#beranda" class="member-back">Kembali ke Beranda</a>
        </div>
    </header>

    <main class="member-main">
        <div class="container-x member-grid">
            <div>
                <h1 class="member-title">Selamat, {{ $member->nama }} terdaftar sebagai member</h1>
                <p class="mt-4 max-w-md text-[15px] leading-[1.72] text-[var(--color-ink-soft)]">
                    Data Anda sudah tercatat, sebutkan nomor WhatsApp ini saat memesan agar admin menerapkan potongan member pada estimasi harga
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary">
                        Mulai pesan via WhatsApp
                    </a>
                    <a href="{{ route('home') }}#katalog" class="btn btn-secondary">Lihat katalog bahan &amp; sablon</a>
                </div>
            </div>

            <div class="member-card">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-display text-[22px] font-bold tracking-[-0.025em] text-[var(--color-ink)]">Ringkasan member</h2>
                    <span class="member-badge">Member</span>
                </div>

                <dl class="member-summary">
                    <div class="member-summary-row">
                        <dt>Nama lengkap</dt>
                        <dd>{{ $member->nama }}</dd>
                    </div>
                    <div class="member-summary-row">
                        <dt>Nomor WhatsApp</dt>
                        <dd>{{ $member->no_whatsapp }}</dd>
                    </div>
                    @if ($member->email)
                        <div class="member-summary-row">
                            <dt>Email</dt>
                            <dd>{{ $member->email }}</dd>
                        </div>
                    @endif
                    <div class="member-summary-row">
                        <dt>Alamat</dt>
                        <dd>{{ $member->alamat }}</dd>
                    </div>
                    <div class="member-summary-row">
                        <dt>Kategori</dt>
                        <dd>{{ $member->kategori }}</dd>
                    </div>
                </dl>

                @if ($potongan->isNotEmpty())
                    <h3 class="mt-7 font-display text-[18px] font-bold tracking-[-0.02em] text-[var(--color-ink)]">Potongan member aktif</h3>
                    <div class="member-tiers" aria-label="Informasi potongan harga member">
                        @foreach ($potongan as $p)
                            <div class="member-tier">
                                <span class="member-tier-pct">{{ $p->persentase_potongan }}%</span>
                                <span class="member-tier-desc">
                                    nilai pesanan minimal
                                    <strong>Rp {{ number_format($p->batas_min_nilai_pesanan, 0, ',', '.') }}</strong>
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <p class="notice-violet mt-6">
                    Potongan dihitung admin dari nilai pesanan dan dikonfirmasi sebelum pembayaran, invoice PDF dikirim melalui WhatsApp atau email setelah pesanan diproses
                </p>
            </div>
        </div>
    </main>

    @include('components.site-footer')

</body>
</html>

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
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css'])
</head>
<body class="member-page">
    @php
        $waMessage = 'Halo Duta Media Digital, saya sudah mendaftar member atas nama ' . $member->nama . ' (WhatsApp ' . $member->no_whatsapp . '). Saya ingin memesan.';
        $waLink = 'https://wa.me/6283104278639?text=' . rawurlencode($waMessage);
    @endphp

    <header class="member-header">
        <div class="container-x member-header-inner">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="Duta Media Digital — Beranda">
                <img class="brand-logo" src="{{ asset('images/duta-media-logo.png') }}" alt="Logo Duta Media Digital" width="40" height="40">
                <span class="flex flex-col leading-none">
                    <span class="brand-wordmark">Duta Media Digital</span>
                    <span class="brand-tag hidden sm:block">Sablon kaos &amp; konveksi Jogja</span>
                </span>
            </a>
            <a href="{{ route('home') }}" class="member-back">
                <span class="btn-arrow" aria-hidden="true" style="transform: rotate(180deg); margin-right: 0.35rem;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </span>
                <span class="hidden sm:inline">Kembali ke&nbsp;</span>Beranda
            </a>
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

    <footer class="member-footer">
        <div class="container-x flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <span>&copy; {{ date('Y') }} Duta Media Digital Sablon, All Rights Reserved</span>
            <span class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <span>Dibuat dengan <strong class="font-semibold text-[var(--color-ink)]">PrintCraft</strong></span>
                <span>Jl. Wates Km. 7, Yogyakarta</span>
            </span>
        </div>
    </footer>

    <div class="printcraft-watermark" aria-label="Dibuat dengan PrintCraft">
        <span class="printcraft-mark" aria-hidden="true">PC</span>
        <span>Dibuat dengan <strong>PrintCraft</strong></span>
    </div>
</body>
</html>

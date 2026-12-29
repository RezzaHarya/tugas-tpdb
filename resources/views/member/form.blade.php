<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Daftar Member Online Duta Media Digital — dapatkan potongan harga untuk pesanan sablon kaos, konveksi, dan merchandise.">
    <title>Daftar Member Online — Duta Media Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css'])
</head>
<body class="member-page">
    <header class="member-header">
        <div class="container-x member-header-inner">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="Duta Media Digital — Beranda">
                <img class="brand-logo" src="{{ asset('images/duta-media-logo.webp') }}" alt="Logo Duta Media Digital" width="40" height="40">
                <span class="flex flex-col leading-none">
                    <span class="brand-wordmark">Duta Media Digital</span>
                    <span class="brand-tag hidden sm:block">Sablon kaos &amp; konveksi Jogja</span>
                </span>
            </a>
            <a href="{{ route('home') }}#member" class="member-back">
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
                <h1 class="member-title">Potongan harga untuk setiap pesanan</h1>
                <p class="mt-4 max-w-md text-[15px] leading-[1.72] text-[var(--color-ink-soft)]">
                    Daftar sebagai member Duta Media Digital tanpa perlu membuat akun, cukup isi data di samping dan admin mengonfirmasi status member serta potongan aktif saat Anda memesan
                </p>

                @if ($potongan->isNotEmpty())
                    <div class="member-tiers" aria-label="Potongan member aktif">
                        @foreach ($potongan as $p)
                            <div class="member-tier">
                                <span class="member-tier-pct">{{ $p->persentase_potongan }}%</span>
                                <span class="member-tier-desc">
                                    untuk nilai pesanan minimal
                                    <strong>Rp {{ number_format($p->batas_min_nilai_pesanan, 0, ',', '.') }}</strong>
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-4 text-[12.5px] leading-relaxed text-[var(--color-ink-muted)]">
                        Potongan member dihitung dari nilai pesanan dan dikonfirmasi admin sebelum produksi
                    </p>
                @endif
            </div>

            <div class="member-card">
                <form method="POST" action="{{ route('member.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nama" class="form-label">Nama lengkap</label>
                            <input id="nama" name="nama" type="text" required maxlength="100"
                                   value="{{ old('nama') }}" placeholder="Nama Anda"
                                   class="field-input"
                                   @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                            @error('nama')
                                <p id="nama-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="no_whatsapp" class="form-label">Nomor WhatsApp</label>
                            <input id="no_whatsapp" name="no_whatsapp" type="tel" inputmode="tel" required maxlength="20"
                                   value="{{ old('no_whatsapp') }}" placeholder="08xxxxxxxxxx"
                                   class="field-input"
                                   @error('no_whatsapp') aria-invalid="true" aria-describedby="no_whatsapp-error" @enderror>
                            @error('no_whatsapp')
                                <p id="no_whatsapp-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="email" class="form-label">Email <span class="font-normal text-[var(--color-ink-muted)]">(opsional)</span></label>
                        <input id="email" name="email" type="email" maxlength="100"
                               value="{{ old('email') }}" placeholder="nama@email.com"
                               class="field-input"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p id="email-error" class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="alamat" class="form-label">Alamat domisili &amp; pengiriman</label>
                        <textarea id="alamat" name="alamat" rows="3" required maxlength="500"
                                  placeholder="Nama jalan, nomor, kelurahan, kecamatan, kota"
                                  class="field-input"
                                  @error('alamat') aria-invalid="true" aria-describedby="alamat-error" @enderror>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p id="alamat-error" class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-3">
                        <button type="submit" class="btn btn-primary cursor-pointer">
                            Daftar member
                        </button>
                        <p class="text-[12.5px] leading-relaxed text-[var(--color-ink-muted)]">
                            Tidak perlu login. Data dipakai untuk pencatatan member dan pesanan. Baca <a class="legal-inline-link" href="{{ route('legal.privacy') }}">kebijakan privasi</a>.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="member-footer">
        <div class="container-x flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <span>&copy; {{ date('Y') }} Duta Media Digital Sablon, All Rights Reserved</span>
            <span class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <span>Dibuat dengan <strong class="font-semibold text-[var(--color-ink)]">PrintCraft</strong></span>
                <span>Jl. Wates Km. 7, Yogyakarta</span>
                <a class="legal-inline-link" href="{{ route('legal.privacy') }}">Kebijakan privasi</a>
                <a class="legal-inline-link" href="{{ route('legal.terms') }}">Ketentuan layanan</a>
            </span>
        </div>
    </footer>

</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}" @if(app()->getLocale() === "ar") dir="rtl" @endif>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="{{ __('ui.member_intro') }}">
    <title>{{ __('ui.member_title') }} — Duta Media Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css'])
</head>
<body class="member-page">
    @include('components.site-header')

    <main class="member-main">
        <div class="container-x member-grid">
            <div>
                <h1 class="member-title">{{ __('ui.member_title') }}</h1>
                <p class="mt-4 max-w-md text-[15px] leading-[1.72] text-[var(--color-ink-soft)]">
                    {{ __('ui.member_intro') }}
                </p>

                @if ($potongan->isNotEmpty())
                    <div class="member-tiers" aria-label="{{ __('ui.member_tier_title') }}">
                        @foreach ($potongan as $p)
                            <div class="member-tier">
                                <span class="member-tier-pct">{{ $p->persentase_potongan }}%</span>
                                <span class="member-tier-desc">
                                    {{ __('ui.minimum_order_value') }}
                                    <strong>Rp {{ number_format($p->batas_min_nilai_pesanan, 0, ',', '.') }}</strong>
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-4 text-[12.5px] leading-relaxed text-[var(--color-ink-muted)]">
                        {{ __('ui.member_discount_note') }}
                    </p>
                @endif
            </div>

            <div class="member-card">
                <form method="POST" action="{{ route('member.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nama" class="form-label">{{ __('ui.full_name') }}</label>
                            <input id="nama" name="nama" type="text" required maxlength="100"
                                   value="{{ old('nama') }}" placeholder="{{ __('ui.member_form_name_placeholder') }}"
                                   class="field-input"
                                   @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                            @error('nama')
                                <p id="nama-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="no_whatsapp" class="form-label">{{ __('ui.member_form_phone') }}</label>
                            <input id="no_whatsapp" name="no_whatsapp" type="tel" inputmode="tel" required maxlength="20"
                                   value="{{ old('no_whatsapp') }}" placeholder="{{ __('ui.member_form_phone_placeholder') }}"
                                   class="field-input"
                                   @error('no_whatsapp') aria-invalid="true" aria-describedby="no_whatsapp-error" @enderror>
                            @error('no_whatsapp')
                                <p id="no_whatsapp-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="email" class="form-label">{{ __('ui.member_form_email') }} <span class="font-normal text-[var(--color-ink-muted)]">({{ __('ui.member_form_optional') }})</span></label>
                        <input id="email" name="email" type="email" maxlength="100"
                               value="{{ old('email') }}" placeholder="{{ __('ui.member_form_email_placeholder') }}"
                               class="field-input"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <p id="email-error" class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="alamat" class="form-label">{{ __('ui.member_form_address') }}</label>
                        <textarea id="alamat" name="alamat" rows="3" required maxlength="500"
                                  placeholder="{{ __('ui.member_form_address_placeholder') }}"
                                  class="field-input"
                                  @error('alamat') aria-invalid="true" aria-describedby="alamat-error" @enderror>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p id="alamat-error" class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-3">
                        <button type="submit" class="btn btn-primary cursor-pointer">
                            {{ __('ui.member_form_submit') }}
                        </button>
                        <p class="text-[12.5px] leading-relaxed text-[var(--color-ink-muted)]">
                            {{ __('ui.member_form_note') }} <a class="legal-inline-link" href="{{ route('legal.privacy') }}">{{ __('ui.privacy') }}</a>.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </main>

    @include('components.site-footer')

</body>
</html>

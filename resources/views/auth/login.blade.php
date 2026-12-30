<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if(app()->getLocale() === 'ar') dir="rtl" @endif>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.login_page_title') }}</title>
    @include('components.poppins-font')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        try {
            const savedTheme = localStorage.getItem('pc_theme_v2');
            document.documentElement.dataset.theme = ['light', 'dark', 'system'].includes(savedTheme) ? savedTheme : 'system';
        } catch (_) { document.documentElement.dataset.theme = 'light'; }
    </script>
</head>
<body class="min-h-screen font-sans antialiased flex items-center justify-center p-4 sm:p-8"
      style="background:var(--color-canvas); color:var(--color-text-primary)">

    @if(session('success') || session('error'))
        <div id="login-toast"
             class="fixed top-4 right-4 z-50 flex items-center gap-3 rounded-xl px-4 py-3 text-[13px] font-medium text-white shadow-lg animate-slide-up"
             style="background:var(--color-surface-inverse); border:1px solid rgba(167, 139, 250, 0.35)">
            <span class="w-2 h-2 rounded-full shrink-0" style="background:{{ session('success') ? '#34d399' : '#fb7185' }}"></span>
            <span>{{ session('success') ?? session('error') }}</span>
            <button type="button" onclick="this.closest('#login-toast').remove()" class="ml-1 text-white/60 hover:text-white text-base leading-none cursor-pointer">&times;</button>
        </div>
        <script>setTimeout(() => document.getElementById('login-toast')?.remove(), 4500)</script>
    @endif

    <div class="login-shell w-full max-w-5xl overflow-hidden rounded-3xl border shadow-2xl animate-slide-up grid md:grid-cols-2"
         style="background:var(--color-surface-base); border-color:var(--color-border-strong)">
      <section class="login-profile relative flex min-h-[280px] flex-col justify-between overflow-hidden p-7 sm:p-10 text-white" style="background:linear-gradient(145deg,#21143e 0%,#5422a5 55%,#7c3aed 100%)">
        <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full border border-white/15"></div>
        <div class="absolute -right-8 -top-12 h-52 w-52 rounded-full border border-white/10"></div>
        <div class="relative z-10 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/25">
                <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            </div>
            <div><div class="font-display text-xl font-bold">PrintCraft</div><div class="text-xs text-white/70">Duta Media · {{ __('ui.gallery_print_apparel') }}</div></div>
        </div>
        <div class="relative z-10 my-8 md:my-0">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[.18em] text-violet-200">Duta Media Digital</p>
            <h2 class="font-display text-3xl font-bold leading-tight sm:text-4xl">{{ __('ui.welcome') }}</h2>
            <p class="mt-4 max-w-sm text-sm leading-6 text-white/75">{{ __('ui.brand_intro') }}</p>
        </div>
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-3 text-xs text-white/75">
            <span>PrintCraft · Duta Media</span>
            <div class="login-preferences">
                <button id="login-theme-toggle" type="button" onclick="cycleLoginTheme()" class="login-theme-toggle" aria-label="Ganti tema" title="Ganti tema"><span id="login-theme-icon" aria-hidden="true">◐</span><span id="login-theme-label">System</span></button>
                @include('components.language-picker', ['id' => 'login-locale-picker'])
            </div>
        </div>
      </section>
      <section class="p-6 sm:p-10 md:p-12">
    <div class="w-full max-w-sm mx-auto">
        <div class="text-center mb-6">
            <h1 class="font-display font-bold text-[20px] leading-tight" style="color:var(--color-text-primary)">{{ __('ui.login_title') }}</h1>
            <p class="mt-1 text-[13px]" style="color:var(--color-text-secondary)">
                {{ __('ui.login_subtitle') }}
            </p>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="identity" class="block text-[12px] font-semibold mb-1.5" style="color:var(--color-text-primary)">
                    {{ __('ui.identity') }}
                </label>
                <input id="identity" name="identity" type="text"
                       value="{{ old('identity') }}"
                       required autofocus autocomplete="username"
                       class="w-full h-10 px-3.5 rounded-lg border text-[13px] focus:outline-none transition-colors"
                       style="background:var(--color-surface-subtle); border-color:{{ $errors->has('identity') ? 'var(--color-status-danger)' : 'var(--color-border-strong)' }}; color:var(--color-text-primary)"
                       placeholder="owner@dutamedia.com">
                @error('identity')
                    <p class="mt-1 text-[12px]" style="color:var(--color-status-danger)">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="text-[12px] font-semibold" style="color:var(--color-text-primary)">{{ __('ui.password') }}</label>
                    <a href="{{ route('password.request') }}"
                       class="text-[12px] font-medium hover:underline" style="color:var(--color-text-brand)">
                        {{ __('ui.forgot') }}
                    </a>
                </div>
                <div class="relative">
                    <input id="password" name="password" type="password"
                           required autocomplete="current-password"
                           class="w-full h-10 pl-3.5 pr-10 rounded-lg border text-[13px] focus:outline-none transition-colors"
                           style="background:var(--color-surface-subtle); border-color:{{ $errors->has('password') ? 'var(--color-status-danger)' : 'var(--color-border-strong)' }}; color:var(--color-text-primary)"
                           placeholder="{{ __('ui.password_minimum') }}">
                    <button type="button" onclick="togglePasswordVisibility()"
                            aria-label="{{ __('ui.show_password') }}"
                            class="absolute inset-y-0 right-0 px-3 flex items-center justify-center cursor-pointer"
                            style="color:var(--color-text-muted)">
                        <svg id="eye-open" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eye-closed" class="hidden" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                            <line x1="2" x2="22" y1="2" y2="22"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-[12px]" style="color:var(--color-status-danger)">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="remember" name="remember"
                       class="w-4 h-4 rounded border-accent-300 text-accent-600 focus:ring-accent-600">
                <label for="remember" class="text-[12px] cursor-pointer select-none" style="color:var(--color-text-secondary)">
                    {{ __('ui.remember') }}
                </label>
            </div>

            <button type="submit"
                    class="w-full h-10 rounded-full text-white text-[13px] font-semibold cursor-pointer transition-colors"
                    style="background:var(--color-surface-brand)"
                    onmouseover="this.style.background='var(--color-surface-brand-hover)'"
                    onmouseout="this.style.background='var(--color-surface-brand)'">
                {{ __('ui.sign_in') }}
            </button>
        </form>

        <div class="my-5 flex items-center gap-3">
            <div class="h-px flex-1" style="background:var(--color-border-strong)"></div>
            <span class="text-[11px] font-medium" style="color:var(--color-text-muted)">{{ __('ui.or') }}</span>
            <div class="h-px flex-1" style="background:var(--color-border-strong)"></div>
        </div>

        <a href="{{ route('auth.google.redirect') }}"
           class="w-full h-10 inline-flex items-center justify-center gap-2.5 rounded-full border text-[13px] font-semibold transition-colors hover:bg-gray-50"
           style="background:var(--color-surface-base); border-color:var(--color-border-strong); color:var(--color-text-primary)">
            <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
            </svg>
            {{ __('ui.google_sign_in') }}
        </a>
        <p class="mt-2.5 text-center text-[11px]" style="color:var(--color-text-muted)">
            {{ __('ui.google_note') }}
        </p>

    </div>
      </section>
    </div>

    <script>
        function cycleLoginTheme() {
            const themes = ['light', 'dark', 'system'];
            const current = document.documentElement.dataset.theme || 'system';
            const next = themes[(themes.indexOf(current) + 1) % themes.length];
            document.documentElement.dataset.theme = next;
            try { localStorage.setItem('pc_theme_v2', next); } catch (_) {}
            updateLoginThemeLabel();
        }
        function updateLoginThemeLabel() {
            const theme = document.documentElement.dataset.theme || 'system';
            const label = document.getElementById('login-theme-label');
            const icon = document.getElementById('login-theme-icon');
            if (label) label.textContent = theme === 'dark' ? 'Dark' : theme === 'light' ? 'Light' : 'System';
            if (icon) icon.textContent = theme === 'dark' ? '☾' : theme === 'light' ? '☀' : '◐';
        }
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const openIcon = document.getElementById('eye-open');
            const closedIcon = document.getElementById('eye-closed');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            openIcon.classList.toggle('hidden', isHidden);
            closedIcon.classList.toggle('hidden', !isHidden);
        }
        updateLoginThemeLabel();
    </script>
</body>
</html>

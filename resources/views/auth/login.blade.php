<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PrintCraft</title>
    @include('components.poppins-font')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased flex items-center justify-center p-6"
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

    <div class="w-full max-w-sm rounded-2xl border p-7 animate-slide-up"
         style="background:var(--color-surface-base); border-color:var(--color-border-strong)">

        {{-- Brand (Centered) --}}
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center mb-3"
                 style="background:var(--color-surface-brand)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white"
                     stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect width="12" height="8" x="6" y="14"/>
                </svg>
            </div>
            <div class="font-display font-bold text-[18px] leading-tight" style="color:var(--color-text-primary)">PrintCraft</div>
            <div class="text-[12px] mt-0.5" style="color:var(--color-text-secondary)">Duta Media Sablon &amp; Konveksi</div>
        </div>

        <div class="text-center mb-6">
            <h1 class="font-display font-bold text-[20px] leading-tight" style="color:var(--color-text-primary)">Masuk ke portal</h1>
            <p class="mt-1 text-[13px]" style="color:var(--color-text-secondary)">
                Kelola pesanan, produksi sablon, dan keuangan workshop.
            </p>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="identity" class="block text-[12px] font-semibold mb-1.5" style="color:var(--color-text-primary)">
                    Email atau username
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
                    <label for="password" class="text-[12px] font-semibold" style="color:var(--color-text-primary)">Kata sandi</label>
                    <a href="{{ route('password.request') }}"
                       class="text-[12px] font-medium hover:underline" style="color:var(--color-text-brand)">
                        Lupa kata sandi?
                    </a>
                </div>
                <div class="relative">
                    <input id="password" name="password" type="password"
                           required autocomplete="current-password"
                           class="w-full h-10 pl-3.5 pr-10 rounded-lg border text-[13px] focus:outline-none transition-colors"
                           style="background:var(--color-surface-subtle); border-color:{{ $errors->has('password') ? 'var(--color-status-danger)' : 'var(--color-border-strong)' }}; color:var(--color-text-primary)"
                           placeholder="Minimal 8 karakter">
                    <button type="button" onclick="togglePasswordVisibility()"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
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
                    Ingat perangkat ini
                </label>
            </div>

            <button type="submit"
                    class="w-full h-10 rounded-full text-white text-[13px] font-semibold cursor-pointer transition-colors"
                    style="background:var(--color-surface-brand)"
                    onmouseover="this.style.background='var(--color-surface-brand-hover)'"
                    onmouseout="this.style.background='var(--color-surface-brand)'">
                Masuk
            </button>
        </form>

        <div class="my-5 flex items-center gap-3">
            <div class="h-px flex-1" style="background:var(--color-border-strong)"></div>
            <span class="text-[11px] font-medium" style="color:var(--color-text-muted)">atau</span>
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
            Masuk dengan Google
        </a>
        <p class="mt-2.5 text-center text-[11px]" style="color:var(--color-text-muted)">
            Hanya untuk akun Google yang sudah dihubungkan di menu Profil.
        </p>

    </div>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const openIcon = document.getElementById('eye-open');
            const closedIcon = document.getElementById('eye-closed');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            openIcon.classList.toggle('hidden', isHidden);
            closedIcon.classList.toggle('hidden', !isHidden);
        }
    </script>
</body>
</html>

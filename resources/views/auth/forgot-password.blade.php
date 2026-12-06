<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — PrintCraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen font-sans antialiased flex items-center justify-center p-6" style="background:var(--color-canvas); color:var(--color-text-primary)">

    <div class="w-full max-w-sm">

        <div class="flex items-center gap-3 mb-10">
            <div class="w-9 h-9 rounded-xl bg-[#2563EB] flex items-center justify-center shrink-0">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/>
                </svg>
            </div>
            <div>
                <div class="font-display font-bold text-[15px] text-[#0F172A] leading-tight">PrintCraft</div>
                <div class="text-[11px] text-[#64748B] leading-none mt-0.5">Duta Media Sablon &amp; Konveksi</div>
            </div>
        </div>

        <h1 class="font-display font-bold text-[24px] text-[#0F172A] leading-tight">Lupa kata sandi</h1>
        <p class="mt-2 mb-8 text-[14px] text-[#475569]">
            Isi username atau email. Tautan reset berlaku 60 menit dan hanya bisa dipakai satu kali.
        </p>

        @if(session('status'))
            <div class="mb-6 flex items-center gap-3 rounded-xl bg-white px-4 py-3 text-[13px] font-medium text-[#0F172A] border border-[#CBD5E1] shadow-sm">
                <span class="w-2 h-2 rounded-full shrink-0" style="background:var(--color-status-success)"></span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-[13px] font-semibold text-[#0F172A] mb-1.5">Username atau email</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                       class="w-full h-11 px-4 rounded-xl bg-white border {{ $errors->has('username') ? 'border-rose-400' : 'border-[#CBD5E1]' }}
                              text-[14px] text-[#0F172A] placeholder-[#64748B]
                              focus:outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/15 transition-colors">
                @error('username')<p class="mt-1.5 text-[12px] text-rose-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit"
                    class="w-full h-11 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8]
                           text-white text-[14px] font-semibold transition-colors cursor-pointer">
                Kirim tautan reset
            </button>
        </form>

        <p class="mt-8 text-center text-[12px] text-[#64748B]">
            <a href="{{ route('login') }}" class="hover:text-[#0F172A] transition-colors">← Kembali masuk</a>
        </p>
    </div>

</body>
</html>

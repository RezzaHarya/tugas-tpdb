@extends('layouts.app')

@section('title', 'Profil & Keamanan Akun')
@section('content')

<div class="mb-6 animate-fade-in">
    <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Akun saya</p>
    <h1 class="font-bold text-[30px] text-gray-900 leading-none tracking-tight">Profil &amp; keamanan</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Informasi Akun --}}
    <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-6 animate-slide-up">
        <h2 class="text-[15px] font-semibold text-gray-900 mb-4">Informasi akun</h2>
        <dl class="space-y-3 text-[13px]">
            <div class="flex justify-between gap-4 border-b border-gray-100 pb-3">
                <dt class="text-gray-500">Nama lengkap</dt>
                <dd class="font-semibold text-gray-900 text-right">{{ $akun->nama }}</dd>
            </div>
            <div class="flex justify-between gap-4 border-b border-gray-100 pb-3">
                <dt class="text-gray-500">Username</dt>
                <dd class="font-mono font-semibold text-accent-600 text-right">{{ $akun->username }}</dd>
            </div>
            <div class="flex justify-between gap-4 border-b border-gray-100 pb-3">
                <dt class="text-gray-500">Email akun</dt>
                <dd class="text-gray-900 text-right">{{ $akun->email }}</dd>
            </div>
            <div class="flex justify-between gap-4 border-b border-gray-100 pb-3">
                <dt class="text-gray-500">Peran</dt>
                <dd class="text-right">
                    <span class="inline-flex items-center h-6 px-2.5 rounded-full {{ $akun->isOwner() ? 'bg-accent-50 text-accent-600' : 'bg-gray-100 text-gray-700' }} text-[11px] font-semibold">
                        {{ $akun->peran }}
                    </span>
                </dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-gray-500">Cabang</dt>
                <dd class="text-gray-900 text-right">{{ $akun->cabang ? $akun->cabang->nama_cabang : 'Semua cabang' }}</dd>
            </div>
        </dl>
    </div>

    {{-- Login Cepat Google --}}
    <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm p-6 animate-slide-up stagger-1 flex flex-col justify-between">
        <div>
            <div class="flex items-start justify-between gap-3 mb-2">
                <h2 class="text-[15px] font-semibold text-gray-900">Login cepat dengan Google</h2>
                @if($akun->google_id)
                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Terhubung
                    </span>
                @else
                    <span class="inline-flex items-center h-6 px-2.5 rounded-full bg-gray-100 text-gray-600 text-[11px] font-semibold shrink-0">
                        Belum tertaut
                    </span>
                @endif
            </div>
            <p class="text-[13px] text-gray-500 mb-5">
                Hanya akun Google yang sudah dihubungkan di sini yang bisa dipakai untuk masuk di halaman login. Tidak ada pendaftaran akun otomatis melalui Google.
            </p>

            @if($akun->google_id)
                <div class="rounded-xl bg-gray-50 border border-gray-200 px-4 py-3 mb-5">
                    <div class="text-[11px] font-semibold text-gray-400 uppercase tracking-wide mb-0.5">Email Google tertaut</div>
                    <div class="text-[13px] font-medium text-gray-900">{{ $akun->google_email }}</div>
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($akun->google_id)
                <form method="POST" action="{{ route('profile.google.unlink') }}"
                      onsubmit="return confirm('Putuskan tautan akun Google? Anda masih bisa masuk menggunakan username/email dan kata sandi.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="h-10 px-5 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-[13px] font-semibold transition-colors cursor-pointer">
                        Putuskan tautan Google
                    </button>
                </form>
                <a href="{{ route('profile.google.link') }}"
                   class="h-10 px-5 inline-flex items-center justify-center rounded-full border border-gray-200 hover:bg-gray-50 text-gray-700 text-[13px] font-semibold transition-colors">
                    Ganti akun Google
                </a>
            @else
                <a href="{{ route('profile.google.link') }}"
                   class="h-10 px-5 inline-flex items-center justify-center gap-2.5 rounded-full border border-gray-300 bg-white hover:bg-gray-50 text-gray-800 text-[13px] font-semibold transition-colors">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                    </svg>
                    Hubungkan akun Google
                </a>
            @endif
        </div>
    </div>
</div>
@endsection

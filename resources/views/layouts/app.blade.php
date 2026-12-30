<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if(app()->getLocale() === 'ar') dir="rtl" @endif class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('ui.dashboard')) — PrintCraft</title>
    @include('components.poppins-font')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        try {
            if (localStorage.getItem('pc_sidebar_collapsed') === '1') {
                document.documentElement.classList.add('sb-collapsed');
            }
            const savedTheme = localStorage.getItem('pc_theme_v2');
            document.documentElement.dataset.theme = ['light', 'dark', 'system'].includes(savedTheme) ? savedTheme : 'system';
        } catch (_) { /* Storage may be unavailable in private browsing. */ }
    </script>
    <style>
        #app-sidebar { touch-action: pan-y; }
        #app-sidebar .sb-brand-wrap { min-height: 70px; border-bottom: 1px solid var(--color-border); }
        #app-sidebar .sb-brand-logo { flex: 1; color: var(--color-sidebar-brand-text); }
        #app-sidebar .sb-mark { width: 36px; height: 36px; flex: 0 0 36px; }
        #app-sidebar .sb-brand-name, #app-sidebar .sb-brand-subtitle { display: block; white-space: nowrap; }
        #app-sidebar .sb-brand-name { font-size: 17px; font-weight: 700; line-height: 1.25; }
        #app-sidebar .sb-brand-subtitle { font-size: 11px; color: var(--color-sidebar-muted); margin-top: 2px; }
        #sidebar-collapse-toggle { flex: 0 0 32px; }
        #sidebar-collapse-toggle:hover { background: var(--color-sidebar-hover); }
        #app-sidebar .sb-nav-link:hover { background: var(--color-sidebar-hover) !important; }
        /* Sidebar collapsed (icon-only rail) on desktop — applied on <html> before paint to prevent flicker */
        @media (min-width: 1024px) {
            #app-sidebar {
                transition: width 200ms ease, min-width 200ms ease;
            }
            html.sb-collapsed #app-sidebar {
                width: 72px !important;
                min-width: 72px !important;
            }
            html.sb-collapsed #app-sidebar .sb-text,
            html.sb-collapsed #app-sidebar .sb-section-label,
            html.sb-collapsed #app-sidebar .sb-status-card,
            html.sb-collapsed #app-sidebar .sb-user-meta {
                display: none !important;
            }
            html.sb-collapsed #app-sidebar .sb-user-row {
                flex-direction: column;
                gap: 8px;
                padding-inline: 0;
            }
            html.sb-collapsed #app-sidebar .sb-brand-wrap {
                flex-direction: column;
                justify-content: center;
                gap: 6px;
                min-height: 92px;
                padding-left: 0;
                padding-right: 0;
            }
            html.sb-collapsed #app-sidebar .sb-brand-logo {
                flex: 0 0 auto;
                justify-content: center;
            }
            html.sb-collapsed #sidebar-collapse-toggle {
                flex: 0 0 28px;
                width: 28px;
                height: 28px;
            }
            html.sb-collapsed #app-sidebar .sb-nav-link {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            html.sb-collapsed #app-sidebar .sb-user-row {
                flex-direction: column;
                gap: 8px;
                padding-left: 0;
                padding-right: 0;
            }
            html.sb-collapsed #sidebar-collapse-toggle .sb-icon-collapse {
                display: none;
            }
            html.sb-collapsed #sidebar-collapse-toggle .sb-icon-expand {
                display: block;
            }
        html.sb-collapsed #app-sidebar .sb-language-wrap { display: none; }
        }
    </style>
</head>
@php $authUser = auth()->user(); @endphp
<body class="h-full overflow-hidden font-sans antialiased" style="background:var(--color-canvas); color:var(--color-text-primary)">

{{-- Toast Notification --}}
@if(session('success') || session('error'))
    <div id="pc-toast"
         class="fixed top-4 right-4 z-50 flex items-center gap-3 text-white text-[13px] font-medium px-4 py-3 rounded-xl shadow-lg animate-slide-up"
         style="background:var(--color-surface-inverse); border:1px solid rgba(167, 139, 250, 0.35)">
        <span class="w-2 h-2 rounded-full shrink-0" style="background:{{ session('success') ? '#34d399' : '#fb7185' }}"></span>
        <span>{{ session('success') ?? session('error') }}</span>
        <button type="button" onclick="this.closest('#pc-toast').remove()" class="ml-1 text-white/60 hover:text-white text-base leading-none cursor-pointer">&times;</button>
    </div>
    <script>setTimeout(() => document.getElementById('pc-toast')?.remove(), 4500)</script>
@endif

<div class="flex h-screen min-h-0 overflow-hidden" style="height:100vh; height:100dvh; min-height:0">

    {{-- Mobile Backdrop --}}
    <div id="sidebar-backdrop" onclick="closeSidebar()"
         class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>

    {{-- Sidebar with a compact desktop mode --}}
    <aside id="app-sidebar"
           class="fixed lg:static inset-y-0 left-0 z-40 flex h-screen flex-col -translate-x-full lg:translate-x-0 transition-transform duration-200 lg:transition-none shrink-0"
           style="height:100vh; height:100dvh; width:280px; min-width:280px; background:var(--color-sidebar-bg)">

        <div class="sb-brand-wrap flex items-center justify-between gap-2 px-3 shrink-0">
            <a class="sb-brand-logo flex items-center gap-2.5 min-w-0" href="{{ route('home') }}" aria-label="{{ __('ui.copy_149') }}">
                @include('components.printcraft-mark', ['class' => 'sb-mark'])
                <span class="sb-text">
                    <strong class="sb-brand-name">PrintCraft</strong>
                    <small class="sb-brand-subtitle">Duta Media Konveksi</small>
                </span>
            </a>
            <button type="button" id="sidebar-collapse-toggle" onclick="toggleSidebarCollapse()" title="{{ __('ui.copy_150') }}" aria-controls="app-sidebar" aria-expanded="true"
                    aria-label="{{ __('ui.copy_151') }}"
                    class="hidden lg:flex w-8 h-8 rounded-lg items-center justify-center shrink-0 cursor-pointer"
                    style="color:var(--color-sidebar-text)">
                {{-- Panel-left-close icon (when expanded) --}}
                <svg class="sb-icon-collapse" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="18" x="3" y="3" rx="2"/>
                    <path d="M9 3v18"/>
                    <path d="m16 15-3-3 3-3"/>
                </svg>
                {{-- Panel-left-open icon (when collapsed) --}}
                <svg class="sb-icon-expand hidden" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="18" x="3" y="3" rx="2"/>
                    <path d="M9 3v18"/>
                    <path d="m14 9 3 3-3 3"/>
                </svg>
            </button>
            <button type="button" onclick="closeSidebar()" aria-label="{{ __('ui.mobile_menu_close') }}" class="lg:hidden p-2 shrink-0" style="color:var(--color-sidebar-text)">✕</button>
        </div>
        <nav aria-label="{{ __('ui.copy_152') }}" class="flex-1 sidebar-scroll overflow-y-auto px-3 py-3 space-y-1">
            @php
                $navItems = [
                ['route'=>'dashboard', 'label'=>__('ui.dashboard'), 'match'=>'dashboard*', 'icon'=>'M4 6h16M4 12h16M4 18h16', 'owner'=>false],
                ['route'=>'laporan.index', 'label'=>__('ui.finance'), 'match'=>'laporan*', 'icon'=>'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z', 'owner'=>false],
                ['route'=>'akun.index', 'label'=>__('ui.accounts'), 'match'=>'akun*', 'icon'=>'M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z', 'owner'=>true],
                ['route'=>'cabang.index', 'label'=>__('ui.branches'), 'match'=>'cabang*', 'icon'=>'M15 10.5a3 3 0 11-6 0 3 3 0 016 0z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z', 'owner'=>true],
                ['route'=>'master.index', 'label'=>__('ui.components'), 'match'=>'master*', 'icon'=>'M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z M15 12a3 3 0 11-6 0 3 3 0 016 0z', 'owner'=>true],
                ['route'=>'kalkulator.index', 'label'=>__('ui.calculator'), 'match'=>'kalkulator*', 'icon'=>'M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.613 4.5 4.698V18a2.25 2.25 0 002.25 2.25h10.5A2.25 2.25 0 0019.5 18V4.698c0-1.085-.807-1.998-1.907-2.126A48.507 48.507 0 0012 2.25z', 'owner'=>false],
                ['route'=>'pesanan.index', 'label'=>__('ui.orders'), 'match'=>'pesanan*', 'icon'=>'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z', 'owner'=>false],
                ['route'=>'customer.index', 'label'=>__('ui.customers'), 'match'=>'customer*', 'icon'=>'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z', 'owner'=>false],
                ['route'=>'pengadaan.index', 'label'=>__('ui.procurement'), 'match'=>'pengadaan*', 'icon'=>'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z', 'owner'=>false],
                ['route'=>'invoice.index', 'label'=>__('ui.invoices'), 'match'=>'invoice*', 'icon'=>'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z', 'owner'=>false],
                ['route'=>'wop.index', 'label'=>__('ui.work_order'), 'match'=>'wop*', 'icon'=>'M9 12l2 2 5-6M20 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9', 'owner'=>false],
                ];
            @endphp
            @foreach($navItems as $item)
                @continue($item['owner'] && !auth()->user()->isOwner())
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}" data-sidebar-label="{{ $item['label'] }}" aria-label="{{ $item['label'] }}" @if($active) aria-current="page" @endif
                   class="sb-nav-link flex items-center gap-3 px-3 rounded-xl text-sm {{ $active ? 'font-semibold' : 'font-medium' }}"
                   style="color:{{ $active ? 'var(--color-sidebar-active-text)' : 'var(--color-sidebar-text)' }}; background:{{ $active ? 'var(--color-sidebar-active)' : 'transparent' }};">
                    <svg class="shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ $active ? 'var(--color-sidebar-active-icon)' : 'currentColor' }}" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="{{ $item['icon'] }}"/>
                    </svg>
                    <span class="sb-text">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
        <div class="shrink-0 border-t px-3 py-3 space-y-2" style="border-color:var(--color-border)">
            <div class="sb-language-wrap flex items-center gap-2 px-2">
                <span class="sb-text text-xs font-semibold" style="color:var(--color-sidebar-muted)">{{ __('ui.language') }}</span>
                @include('components.language-picker', ['id' => 'sidebar-locale-picker'])
            </div>
            <div class="sb-status-card flex items-center gap-2.5 rounded-xl px-3 py-2.5" style="background:var(--color-sidebar-card)">
                <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                <div class="min-w-0">
                    <div class="text-xs font-semibold" style="color:var(--color-sidebar-active-text)">{{ __('ui.workshop_active') }}</div>
                    <div class="text-[11px] truncate" style="color:var(--color-sidebar-muted)">{{ $authUser->isOwner() ? __('ui.all_branches_connected') : ($authUser->cabang->nama_cabang ?? __('ui.active_branch')) }}</div>
                </div>
            </div>
            <div class="sb-user-row flex items-center gap-2.5 px-2 py-1.5">
                <a href="{{ route('profile.index') }}" class="flex items-center gap-2.5 min-w-0 flex-1 rounded-lg hover:bg-accent-50 transition-colors p-0.5 -m-0.5" title="{{ __('ui.profile_security') }}">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 text-xs font-bold" style="background:var(--color-brand); color:white">
                        {{ collect(explode(' ', trim($authUser->nama)))->filter()->take(2)->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') }}
                    </span>
                    <div class="sb-user-meta min-w-0 flex-1">
                        <div class="text-sm font-medium truncate" style="color:var(--color-text-primary)">{{ $authUser->nama }}</div>
                        <div class="text-[11px] truncate" style="color:var(--color-sidebar-muted)">{{ $authUser->peran }} &middot; {{ __('ui.profile') }}</div>
                    </div>
                </a>
                <button type="button" onclick="openLogoutModal()" class="p-1.5 rounded-lg hover:bg-accent-50 shrink-0" style="color:var(--color-sidebar-muted)" aria-label="{{ __('ui.copy_153') }}" title="{{ __('ui.copy_153') }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 4H5v16h5M14 8l4 4-4 4M8 12h10"/>
                    </svg>
                </button>
            </div>
        </div>
    </aside>

    {{-- Main Shell --}}
    <div class="flex-1 flex flex-col min-w-0 min-h-0 h-screen overflow-hidden" style="height:100vh; height:100dvh">

        {{-- Topbar (64px) --}}
        <header class="sticky top-0 z-20 flex items-center justify-between gap-4 px-6 border-b shrink-0"
                style="height:64px; background:var(--color-surface-base); border-color:var(--color-border)">

            {{-- Left: Hamburger + Command Palette Search --}}
            <div class="flex items-center gap-3 flex-1 min-w-0">


                <button type="button" id="sidebar-mobile-toggle" onclick="openSidebar()" aria-label="{{ __('ui.copy_154') }}" aria-controls="app-sidebar" aria-expanded="false" class="lg:hidden w-9 h-9 rounded-lg border flex items-center justify-center"
                        style="border-color:var(--color-border); color:var(--color-text-secondary)">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>

                <button type="button" onclick="openCommandPalette()"
                        class="hidden sm:flex items-center justify-between gap-3 rounded-full border px-3.5 h-9 text-left cursor-pointer hover:border-accent-400"
                        style="width:340px; background:var(--color-surface-subtle); border-color:var(--color-border)">
                    <span class="flex items-center gap-2 min-w-0">
                        <svg class="shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-muted)">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <span class="text-[13px] truncate" style="color:var(--color-text-muted)">{{ __('ui.search_admin') }}</span>
                    </span>
                    <kbd class="px-1.5 py-0.5 text-[11px] font-mono rounded border shrink-0"
                         style="background:var(--color-surface-base); border-color:var(--color-border-strong); color:var(--color-text-secondary)">Ctrl K</kbd>
                </button>
            </div>

            {{-- Right: Clock, notifications, preferences, profile, and quick actions --}}
            <div id="app-topbar-actions" class="flex items-center gap-2.5 shrink-0">
                <div class="hidden md:flex items-center gap-2 h-8 px-3 rounded-full border text-[12px]"
                     style="background:var(--color-surface-subtle); border-color:var(--color-border); color:var(--color-text-secondary)">
                    <span class="w-2 h-2 rounded-full" style="background:var(--color-status-success)"></span>
                    <span id="live-clock" class="font-mono font-semibold tabular-nums" style="color:var(--color-text-primary)">{{ now()->format('H:i:s') }}</span>
                    <span>WIB</span>
                </div>

                {{-- Notifications Popover --}}
                <div class="relative" id="notif-menu-wrap">
                    <button type="button" onclick="toggleNotifMenu()" title="{{ __('ui.copy_155') }}"
                            class="relative w-9 h-9 rounded-full border flex items-center justify-center hover:bg-accent-50/50 cursor-pointer"
                            style="border-color:var(--color-border); color:var(--color-text-secondary)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                        @if($unreadCount > 0)
                            <span id="notif-dot" class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full" style="background:var(--color-status-danger)"></span>
                        @endif
                    </button>

                    <div id="notif-menu"
                         class="hidden absolute right-0 top-full mt-2 w-80 rounded-xl border shadow-lg z-50 overflow-hidden"
                         style="background:var(--color-surface-base); border-color:var(--color-border-strong)">
                        <div class="flex items-center justify-between px-4 py-3 border-b" style="border-color:var(--color-border)">
                            <span class="font-semibold text-[13px]" style="color:var(--color-text-primary)">{{ __('ui.notifications') }}</span>
                            @if($unreadCount > 0)
                                <form method="POST" action="{{ route('notifications.read-all') }}">
                                    @csrf
                                    <button class="text-xs font-semibold" style="color:var(--color-text-brand)">{{ __('ui.mark_all_read') }}</button>
                                </form>
                            @endif
                        </div>
                        <div class="divide-y" style="border-color:var(--color-border)">
                            @forelse($unreadNotifications as $notification)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    <button class="block w-full text-left px-4 py-3 hover:bg-accent-50">
                                        <span class="block text-sm font-semibold">{{ $notification->title }}</span>
                                        <span class="block text-xs text-gray-600 mt-1">{{ $notification->message }}</span>
                                    </button>
                                </form>
                            @empty
                                <p class="px-4 py-6 text-center text-sm text-gray-500">{{ __('ui.no_notifications') }}</p>
                            @endforelse
                        </div>
                        <a href="{{ route('notifications.index') }}" class="block px-4 py-3 text-sm font-semibold border-t" style="color:var(--color-text-brand); border-color:var(--color-border)">{{ __('ui.notification_history') }}</a>
                    </div>
                </div>

                {{-- Settings menu: explicit theme choices --}}
                <div class="relative" id="settings-menu-wrap">
                    <button type="button" onclick="toggleSettingsMenu()" title="{{ __('ui.copy_156') }}" aria-label="{{ __('ui.copy_156') }}" aria-expanded="false"
                            class="w-9 h-9 rounded-full border flex items-center justify-center hover:bg-accent-50/50 cursor-pointer"
                            style="border-color:var(--color-border); color:var(--color-text-secondary)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1a1.7 1.7 0 01-2.4 2.4l-.1-.1a1.7 1.7 0 00-2.9 1.2v.2a1.7 1.7 0 01-3.4 0v-.2a1.7 1.7 0 00-2.9-1.2l-.1.1a1.7 1.7 0 01-2.4-2.4l.1-.1a1.7 1.7 0 00-1.2-2.9H4a1.7 1.7 0 010-3.4h.2a1.7 1.7 0 001.2-2.9l-.1-.1a1.7 1.7 0 012.4-2.4l.1.1a1.7 1.7 0 002.9-1.2V2a1.7 1.7 0 013.4 0v.2a1.7 1.7 0 002.9 1.2l.1-.1a1.7 1.7 0 012.4 2.4l-.1.1a1.7 1.7 0 001.2 2.9h.2a1.7 1.7 0 010 3.4h-.2a1.7 1.7 0 00-1.2 2.9z"/></svg>
                    </button>
                    <div id="settings-menu" class="hidden absolute right-0 top-full mt-2 w-56 rounded-xl border shadow-lg z-50 p-2" style="background:var(--color-surface-base); border-color:var(--color-border-strong)">
                        <p class="px-2.5 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wide" style="color:var(--color-text-muted)">{{ __('ui.app_theme') }}</p>
                        <button type="button" data-theme-choice="light" onclick="setAppTheme('light')" class="theme-choice" aria-pressed="false">{{ __('ui.light') }} <span aria-hidden="true">☀</span></button>
                        <button type="button" data-theme-choice="dark" onclick="setAppTheme('dark')" class="theme-choice" aria-pressed="false">{{ __('ui.dark') }} <span aria-hidden="true">☾</span></button>
                        <button type="button" data-theme-choice="system" onclick="setAppTheme('system')" class="theme-choice" aria-pressed="false">{{ __('ui.system') }} <span aria-hidden="true">◐</span></button>
                    </div>
                </div>

                {{-- Profile + logout menu --}}
                <div class="relative" id="profile-menu-wrap">
                    <button type="button" onclick="toggleProfileMenu()" title="{{ __('ui.copy_157') }}" aria-label="{{ __('ui.copy_157') }}" aria-expanded="false" class="flex items-center gap-2 h-9 pl-1 pr-2 rounded-full border cursor-pointer hover:bg-accent-50/50" style="border-color:var(--color-border)">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-[11px] font-bold text-white" style="background:var(--color-surface-brand)">{{ collect(explode(' ', trim($authUser->nama)))->filter()->take(2)->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') }}</span>
                        <span class="hidden xl:block max-w-32 truncate text-[12px] font-semibold" style="color:var(--color-text-primary)">{{ $authUser->nama }}</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--color-text-muted)"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div id="profile-menu" class="hidden absolute right-0 top-full mt-2 w-64 rounded-xl border shadow-lg z-50 overflow-hidden" style="background:var(--color-surface-base); border-color:var(--color-border-strong)">
                        <div class="px-4 py-3 border-b" style="border-color:var(--color-border)">
                            <div class="text-[13px] font-semibold" style="color:var(--color-text-primary)">{{ $authUser->nama }}</div>
                            <div class="mt-0.5 text-[11px]" style="color:var(--color-text-muted)">{{ $authUser->peran }} · {{ $authUser->isOwner() ? __('ui.all_branches_option') : ($authUser->cabang->nama_cabang ?? __('ui.active_branch')) }}</div>
                        </div>
                        <button type="button" onclick="openProfileModal(); closeTopMenus()" class="w-full text-left px-4 py-2.5 text-[12px] hover:bg-accent-50/60" style="color:var(--color-text-primary)">{{ __('ui.edit_profile') }}</button>
                        @if($authUser->isOwner())
                            <a href="{{ route('akun.index') }}" class="block px-4 py-2.5 text-[12px] hover:bg-accent-50/60" style="color:var(--color-text-primary)">{{ __('ui.accounts') }}</a>
                        @endif
                        <button type="button" onclick="openLogoutModal(); closeTopMenus()" class="w-full text-left px-4 py-2.5 text-[12px] font-semibold hover:bg-rose-50" style="color:var(--color-status-danger)">{{ __('ui.logout') }}</button>
                    </div>
                </div>

                {{-- "+ Baru" Dropdown --}}
                <div class="relative" id="new-menu-wrap">
                    <button type="button" onclick="toggleNewMenu()"
                            id="app-quick-create"
                            class="inline-flex items-center gap-1.5 h-9 px-4 rounded-full text-white text-[13px] font-semibold cursor-pointer"
                            style="background:var(--color-surface-brand)"
                            onmouseover="this.style.background='var(--color-surface-brand-hover)'"
                            onmouseout="this.style.background='var(--color-surface-brand)'">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        {{ __('ui.copy_148') }}
                    </button>
                    <div id="new-menu"
                         class="hidden absolute right-0 top-full mt-2 w-56 rounded-xl border shadow-lg z-50 py-1.5 overflow-hidden"
                         style="background:var(--color-surface-base); border-color:var(--color-border-strong)">
                        <a href="{{ route('pesanan.create') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-accent-50/60" style="color:var(--color-text-primary)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-brand)"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>{{ __('ui.create_order') }}</span>
                        </a>
                        <a href="{{ route('customer.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-accent-50/60" style="color:var(--color-text-primary)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-secondary)"><path d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
                            <span>{{ __('ui.add_customer') }}</span>
                        </a>
                        <a href="{{ route('pengadaan.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-accent-50/60" style="color:var(--color-text-primary)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-secondary)"><path d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg>
                            <span>{{ __('ui.procurement_order') }}</span>
                        </a>
                        <div class="my-1 border-t" style="border-color:var(--color-border)"></div>
                        <a href="{{ route('kalkulator.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-accent-50/60" style="color:var(--color-text-primary)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-secondary)"><path d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm2.498-2.25h.008v.008h-.008v-.008zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.613 4.5 4.698V18a2.25 2.25 0 002.25 2.25h10.5A2.25 2.25 0 0019.5 18V4.698c0-1.085-.807-1.998-1.907-2.126A48.507 48.507 0 0012 2.25z"/></svg>
                            <span>{{ __('ui.estimate_calculator') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content Area --}}
        <main id="app-main" class="flex-1 min-h-0 overflow-y-auto">
            <div id="app-content-shell" class="flex min-h-full min-w-0 flex-col w-full px-6 py-6">
                @if($errors->any())
                    <div class="mb-5 rounded-xl border px-4 py-3 text-[13px] animate-slide-up"
                         style="background:#fef2f2; border-color:#fecaca; color:#991b1b">
                        <div class="font-semibold mb-1">{{ __('ui.check_fields') }}</div>
                        <ul class="list-disc list-inside space-y-0.5 text-[12px]" style="color:#dc2626">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</div>

{{-- Command Palette Modal (Ctrl+K) --}}
<div id="cmd-palette" class="fixed inset-0 z-50 hidden items-start justify-center pt-[12vh] bg-black/45 p-4" onclick="if(event.target===this) closeCommandPalette()">
    <div id="cmd-palette-box" class="w-full max-w-lg rounded-2xl border shadow-xl overflow-hidden"
         style="background:var(--color-surface-base); border-color:var(--color-border-strong)">
        <form action="{{ route('pesanan.index') }}" method="GET" class="flex items-center gap-3 px-4 h-12 border-b" style="border-color:var(--color-border)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-muted)"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input id="cmd-input" name="q" type="text" autocomplete="off"
                   placeholder="{{ __('ui.copy_158') }}"
                   class="flex-1 bg-transparent text-[14px] focus:outline-none"
                   style="color:var(--color-text-primary)">
            <button type="button" onclick="closeCommandPalette()" class="px-2 py-0.5 text-[11px] font-mono rounded border"
                    style="border-color:var(--color-border); color:var(--color-text-muted)">ESC</button>
        </form>
        <div class="max-h-80 overflow-y-auto p-2" id="cmd-list">
            <div class="px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider" style="color:var(--color-text-muted)">{{ __('ui.page') }}</div>
            @php
                $cmdPages = [
                    ['label'=>__('ui.copy_122'), 'sub'=>__('ui.copy_123'), 'url'=>route('dashboard')],
                    ['label'=>__('ui.copy_124'), 'sub'=>__('ui.copy_125'), 'url'=>route('pesanan.index')],
                    ['label'=>__('ui.copy_126'), 'sub'=>__('ui.copy_127'), 'url'=>route('pesanan.create')],
                    ['label'=>__('ui.copy_128'), 'sub'=>__('ui.copy_129'), 'url'=>route('customer.index')],
                    ['label'=>__('ui.copy_130'), 'sub'=>__('ui.copy_131'), 'url'=>route('kalkulator.index')],
                    ['label'=>__('ui.copy_132'), 'sub'=>__('ui.copy_133'), 'url'=>route('pengadaan.index')],
                    ['label'=>__('ui.copy_134'), 'sub'=>__('ui.copy_135'), 'url'=>route('invoice.index')],
                    ['label'=>__('ui.copy_136'), 'sub'=>__('ui.copy_137'), 'url'=>route('wop.index')],
                    ['label'=>__('ui.copy_138'), 'sub'=>__('ui.copy_139'), 'url'=>route('laporan.index')],
                    ['label'=>__('ui.copy_140'), 'sub'=>__('ui.copy_141'), 'url'=>route('profile.index')],
                ];
                if ($authUser->isOwner()) {
                    $cmdPages[] = ['label'=>__('ui.copy_142'), 'sub'=>__('ui.copy_143'), 'url'=>route('master.index')];
                    $cmdPages[] = ['label'=>__('ui.copy_144'), 'sub'=>__('ui.copy_145'), 'url'=>route('cabang.index')];
                    $cmdPages[] = ['label'=>__('ui.copy_146'), 'sub'=>__('ui.copy_147'), 'url'=>route('akun.index')];
                }
            @endphp
            @foreach($cmdPages as $cp)
                <a href="{{ $cp['url'] }}" data-cmd-item="{{ strtolower($cp['label'].' '.$cp['sub']) }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-accent-50/70 transition-colors">
                    <div>
                        <div class="text-[13px] font-medium" style="color:var(--color-text-primary)">{{ $cp['label'] }}</div>
                        <div class="text-[11px]" style="color:var(--color-text-muted)">{{ $cp['sub'] }}</div>
                    </div>
                    <span class="text-[12px]" style="color:var(--color-text-muted)">&rsaquo;</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Edit Profil Modal --}}
<div id="profile-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/55 backdrop-blur-sm p-4" onclick="if(event.target===this) closeProfileModal()">
    <div class="w-full max-w-lg rounded-3xl p-6 shadow-2xl animate-slide-up" style="background:var(--color-surface-base); border:1px solid var(--color-border)">
        <div class="mb-5">
            <h3 class="font-bold text-[16px]" style="color:var(--color-text-primary)">{{ __('ui.edit_profile') }}</h3>
            <p class="mt-1 text-[12px]" style="color:var(--color-text-muted)">{{ __('ui.profile_description') }}</p>
        </div>
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label for="profile-name" class="mb-1.5 block text-[12px] font-semibold" style="color:var(--color-text-secondary)">{{ __('ui.full_name') }}</label>
                <input id="profile-name" name="nama" type="text" required maxlength="100" value="{{ old('nama', $authUser->nama) }}" class="profile-input">
                @error('nama', 'profile')<p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="profile-username" class="mb-1.5 block text-[12px] font-semibold" style="color:var(--color-text-secondary)">{{ __('ui.username') }}</label>
                    <input id="profile-username" name="username" type="text" required minlength="4" maxlength="30" pattern="[a-z0-9]+" value="{{ old('username', $authUser->username) }}" class="profile-input">
                    @error('username', 'profile')<p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="profile-email" class="mb-1.5 block text-[12px] font-semibold" style="color:var(--color-text-secondary)">Email</label>
                    <input id="profile-email" name="email" type="email" required maxlength="100" value="{{ old('email', $authUser->email) }}" class="profile-input">
                    @error('email', 'profile')<p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="flex items-center justify-between gap-3 border-t pt-4" style="border-color:var(--color-border)">
                <span class="text-[11px]" style="color:var(--color-text-muted)">{{ $authUser->peran }} · {{ $authUser->isOwner() ? __('ui.all_branches_option') : ($authUser->cabang->nama_cabang ?? __('ui.active_branch')) }}</span>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeProfileModal()" class="h-9 px-4 rounded-full border text-[12px] font-semibold" style="border-color:var(--color-border-strong); color:var(--color-text-secondary)">{{ __('ui.cancel') }}</button>
                    <button type="submit" class="h-9 px-5 rounded-full text-white text-[12px] font-semibold" style="background:var(--color-surface-brand)">{{ __('ui.save') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal Logout --}}
<div id="logout-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-sm rounded-2xl p-6 shadow-xl animate-slide-up" style="background:var(--color-surface-base)">
        <h3 class="font-display font-bold text-base" style="color:var(--color-text-primary)">{{ __('ui.logout_confirm') }}</h3>
        <p class="mt-2 text-[13px]" style="color:var(--color-text-secondary)">{{ __('ui.login_again') }}</p>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" onclick="closeLogoutModal()" class="h-9 px-4 rounded-xl border text-[13px] font-medium cursor-pointer" style="border-color:var(--color-border); color:var(--color-text-primary)">{{ __('ui.cancel') }}</button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="h-9 px-4 rounded-xl text-[13px] font-semibold text-white cursor-pointer" style="background:var(--color-status-danger)">{{ __('ui.yes_logout') }}</button>
            </form>
        </div>
    </div>
</div>

<script>
// Real-time WIB clock
(function startLiveClock() {
    const el = document.getElementById('live-clock');
    if (!el) return;
    const fmt = new Intl.DateTimeFormat('id-ID', {
        hour: '2-digit', minute: '2-digit', second: '2-digit',
        hour12: false, timeZone: 'Asia/Jakarta'
    });
    const tick = () => { el.textContent = fmt.format(new Date()).replace(/\./g, ':'); };
    tick();
    setInterval(tick, 1000);
})();

function openSidebar() {
    document.getElementById('app-sidebar').classList.remove('-translate-x-full');
    document.getElementById('sidebar-backdrop').classList.remove('hidden');
    document.getElementById('sidebar-mobile-toggle')?.setAttribute('aria-expanded', 'true');
}
function closeSidebar() {
    document.getElementById('app-sidebar').classList.add('-translate-x-full');
    document.getElementById('sidebar-backdrop').classList.add('hidden');
    document.getElementById('sidebar-mobile-toggle')?.setAttribute('aria-expanded', 'false');
}
function updateSidebarToggle() {
    const collapsed = document.documentElement.classList.contains('sb-collapsed');
    document.getElementById('sidebar-collapse-toggle')?.setAttribute('aria-expanded', String(!collapsed));
}
function toggleSidebarCollapse() {
    const collapsed = document.documentElement.classList.toggle('sb-collapsed');
    try { localStorage.setItem('pc_sidebar_collapsed', collapsed ? '1' : '0'); } catch (_) {}
    updateSidebarToggle();
}
updateSidebarToggle();
const sidebarDesktop = window.matchMedia('(min-width: 1024px)');
sidebarDesktop.addEventListener('change', closeSidebar);
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !sidebarDesktop.matches) closeSidebar();
});
let sidebarTouch = null;
document.addEventListener('touchstart', (event) => {
    if (event.touches.length !== 1) return;
    const touch = event.touches[0];
    const sidebar = document.getElementById('app-sidebar');
    const isOpen = !sidebar.classList.contains('-translate-x-full');
    if (sidebarDesktop.matches) {
        if (sidebar.contains(event.target)) {
            sidebarTouch = { x: touch.clientX, y: touch.clientY, desktop: true };
        }
    } else if ((isOpen && sidebar.contains(event.target)) || (!isOpen && touch.clientX < 24)) {
        sidebarTouch = { x: touch.clientX, y: touch.clientY, isOpen };
    }
}, { passive: true });
document.addEventListener('touchend', (event) => {
    if (!sidebarTouch) return;
    const touch = event.changedTouches[0];
    const dx = touch.clientX - sidebarTouch.x;
    const dy = touch.clientY - sidebarTouch.y;
    if (Math.abs(dx) > 60 && Math.abs(dx) > Math.abs(dy) * 1.5) {
        if (sidebarTouch.desktop) {
            const collapsed = document.documentElement.classList.contains('sb-collapsed');
            if ((dx < 0 && !collapsed) || (dx > 0 && collapsed)) toggleSidebarCollapse();
        } else {
            if (sidebarTouch.isOpen && dx < 0) closeSidebar();
            if (!sidebarTouch.isOpen && dx > 0) openSidebar();
        }
    }
    sidebarTouch = null;
}, { passive: true });
document.addEventListener('touchcancel', () => { sidebarTouch = null; }, { passive: true });

// Horizontal trackpad gestures on the sidebar also control its width.
let sidebarWheelDistance = 0;
let sidebarWheelTimer;
let sidebarWheelLocked = false;
document.getElementById('app-sidebar').addEventListener('wheel', (event) => {
    if (!sidebarDesktop.matches || Math.abs(event.deltaX) <= Math.abs(event.deltaY)) return;
    event.preventDefault();
    clearTimeout(sidebarWheelTimer);
    sidebarWheelTimer = setTimeout(() => {
        sidebarWheelDistance = 0;
        sidebarWheelLocked = false;
    }, 200);
    if (sidebarWheelLocked) return;
    sidebarWheelDistance += event.deltaX * (event.deltaMode === 1 ? 16 : 1);
    if (Math.abs(sidebarWheelDistance) < 60) return;
    const collapsed = document.documentElement.classList.contains('sb-collapsed');
    if ((sidebarWheelDistance > 0 && !collapsed) || (sidebarWheelDistance < 0 && collapsed)) {
        toggleSidebarCollapse();
    }
    sidebarWheelLocked = true;
}, { passive: false });

// Show menu names beside the compact sidebar for mouse and keyboard users.
const sidebarHint = document.createElement('div');
sidebarHint.setAttribute('aria-hidden', 'true');
sidebarHint.style.cssText = 'position:fixed;z-index:60;pointer-events:none;background:#29262b;color:white;padding:7px 12px;border-radius:8px;font-size:13px;white-space:nowrap;display:none;box-shadow:0 3px 12px #0003';
document.body.appendChild(sidebarHint);
function hideSidebarHint() { sidebarHint.style.display = 'none'; }
document.querySelectorAll('[data-sidebar-label]').forEach((link) => {
    const show = () => {
        if (!sidebarDesktop.matches || !document.documentElement.classList.contains('sb-collapsed')) return;
        const rect = link.getBoundingClientRect();
        sidebarHint.textContent = link.dataset.sidebarLabel;
        sidebarHint.style.left = `${rect.right + 8}px`;
        sidebarHint.style.top = `${rect.top + rect.height / 2}px`;
        sidebarHint.style.transform = 'translateY(-50%)';
        sidebarHint.style.display = 'block';
    };
    link.addEventListener('mouseenter', show);
    link.addEventListener('focus', show);
    link.addEventListener('mouseleave', hideSidebarHint);
    link.addEventListener('blur', hideSidebarHint);
});
document.querySelector('#app-sidebar nav')?.addEventListener('scroll', hideSidebarHint);
window.addEventListener('resize', hideSidebarHint);

function openLogoutModal() { const m=document.getElementById('logout-modal'); m.classList.remove('hidden'); m.classList.add('flex'); }
function closeLogoutModal(){ const m=document.getElementById('logout-modal'); m.classList.add('hidden'); m.classList.remove('flex'); }
function openProfileModal() { const m=document.getElementById('profile-modal'); m.classList.remove('hidden'); m.classList.add('flex'); setTimeout(() => document.getElementById('profile-name')?.focus(), 20); }
function closeProfileModal() { const m=document.getElementById('profile-modal'); m.classList.add('hidden'); m.classList.remove('flex'); }

function closeTopMenus() {
    ['notif-menu', 'new-menu', 'settings-menu', 'profile-menu'].forEach((id) => document.getElementById(id)?.classList.add('hidden'));
    document.querySelector('#settings-menu-wrap button')?.setAttribute('aria-expanded', 'false');
    document.querySelector('#profile-menu-wrap button')?.setAttribute('aria-expanded', 'false');
}
function setAppTheme(theme) {
    if (!['light', 'dark', 'system'].includes(theme)) return;
    document.documentElement.dataset.theme = theme;
    try { localStorage.setItem('pc_theme_v2', theme); } catch (_) {}
    document.querySelectorAll('[data-theme-choice]').forEach((button) => {
        button.classList.toggle('is-selected', button.dataset.themeChoice === theme);
        button.setAttribute('aria-pressed', button.dataset.themeChoice === theme ? 'true' : 'false');
    });
}
function cycleAppTheme() {
    const themes = ['light', 'dark', 'system'];
    const current = document.documentElement.dataset.theme || 'system';
    setAppTheme(themes[(themes.indexOf(current) + 1) % themes.length]);
}
function toggleSettingsMenu() {
    const menu = document.getElementById('settings-menu');
    const opening = menu.classList.contains('hidden');
    closeTopMenus();
    if (opening) {
        menu.classList.remove('hidden');
        document.querySelector('#settings-menu-wrap button')?.setAttribute('aria-expanded', 'true');
    }
}
function toggleProfileMenu() {
    const menu = document.getElementById('profile-menu');
    const opening = menu.classList.contains('hidden');
    closeTopMenus();
    if (opening) {
        menu.classList.remove('hidden');
        document.querySelector('#profile-menu-wrap button')?.setAttribute('aria-expanded', 'true');
    }
}
const initialTheme = document.documentElement.dataset.theme || 'system';
document.querySelectorAll('[data-theme-choice]').forEach((button) => {
    const selected = button.dataset.themeChoice === initialTheme;
    button.classList.toggle('is-selected', selected);
    button.setAttribute('aria-pressed', selected ? 'true' : 'false');
});
@if($errors->getBag('profile')->any())
openProfileModal();
@endif
document.addEventListener('click', (event) => {
    if (!event.target.closest('#settings-menu-wrap, #profile-menu-wrap, #notif-menu-wrap, #new-menu-wrap')) closeTopMenus();
});

function toggleNewMenu() {
    const m = document.getElementById('new-menu');
    const opening = m.classList.contains('hidden');
    closeTopMenus();
    if (opening) {
        m.classList.remove('hidden');
        window.motionReveal?.(m);
    }
}

function toggleNotifMenu() {
    const m = document.getElementById('notif-menu');
    const opening = m.classList.contains('hidden');
    closeTopMenus();
    if (opening) {
        m.classList.remove('hidden');
        window.motionReveal?.(m);
    }
}

function openCommandPalette() {
    const modal = document.getElementById('cmd-palette');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    window.motionReveal?.(document.getElementById('cmd-palette-box'));
    setTimeout(() => document.getElementById('cmd-input')?.focus(), 20);
}

function closeCommandPalette() {
    const modal = document.getElementById('cmd-palette');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        openCommandPalette();
    } else if (e.key === 'Escape') {
        closeCommandPalette();
        closeLogoutModal();
    }
});

document.getElementById('cmd-input')?.addEventListener('input', (e) => {
    const q = e.target.value.trim().toLowerCase();
    document.querySelectorAll('[data-cmd-item]').forEach((el) => {
        el.style.display = !q || el.dataset.cmdItem.includes(q) ? 'flex' : 'none';
    });
});
</script>
@stack('scripts')
</body>
</html>

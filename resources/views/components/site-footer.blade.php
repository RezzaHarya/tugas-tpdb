<div class="footer-shell">
    <footer class="footer-card reveal">
        <div class="container-x pt-14 pb-8">
            <div class="mx-auto max-w-3xl text-center">
                <h2 class="text-[22px] sm:text-[26px] font-semibold tracking-[-0.025em] text-white">
                    Informasi &amp; pemesanan
                </h2>
                <p class="mt-3 text-[14px] leading-[1.75] text-slate-300">
                    Duta Media Digital Sablon melayani kebutuhan sablon kaos, merchandise, percetakan, dan konveksi di Yogyakarta, untuk pesanan satuan maupun partai besar ke seluruh Indonesia
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-10 border-t border-white/10 pt-10 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <a href="{{ route('home') }}#beranda" class="inline-flex items-center gap-3">
                        <img class="brand-logo brand-logo--lg" src="{{ asset('images/duta-media-logo.webp') }}" alt="Logo Duta Media Digital" width="46" height="46" loading="lazy">
                        <span class="flex flex-col leading-tight">
                            <span class="text-[17px] font-semibold tracking-[-0.02em] text-white">Duta Media Digital</span>
                            <span class="mt-0.5 text-[12px] text-slate-400">Sablon, konveksi &amp; merchandise</span>
                        </span>
                    </a>
                    <p class="mt-4 max-w-xs text-[13px] leading-[1.7] text-slate-400">
                        9 cabang store tersebar di Yogyakarta, Sleman, dan Bantul, konsultasi gratis dan respon cepat via WhatsApp
                    </p>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="footer-heading">Menu</h3>
                    <ul class="mt-4 space-y-2.5 text-[13.5px]">
                        <li><a href="{{ route('home') }}#tentang" class="footer-link">Tentang</a></li>
                        <li><a href="{{ route('home') }}#layanan" class="footer-link">Layanan</a></li>
                        <li><a href="{{ route('home') }}#karya" class="footer-link">Karya &amp; aktivitas</a></li>
                        <li><a href="{{ route('home') }}#katalog" class="footer-link">Katalog</a></li>
                        <li><a href="{{ route('home') }}#estimasi" class="footer-link">Estimasi</a></li>
                        <li><a href="{{ route('galeri.index') }}" class="footer-link">Hasil Produksi</a></li>
                        <li><a href="{{ route('home') }}#cabang" class="footer-link">Lokasi Cabang</a></li>
                        <li><a href="{{ route('member.create') }}" class="footer-link">Daftar Member</a></li>
                        <li><a href="{{ route('home') }}#faq" class="footer-link">FAQ</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-3">
                    <h3 class="footer-heading">Kontak</h3>
                    <ul class="mt-4 space-y-2.5 text-[13.5px] text-slate-300">
                        <li><a href="https://wa.me/6283104278639" target="_blank" rel="noopener" class="footer-link">WhatsApp 0831-0427-8639</a></li>
                        <li><a href="tel:083104278639" class="footer-link">Telepon 0831-0427-8639</a></li>
                        <li class="leading-relaxed">Jl. Wates Km. 7, Yogyakarta</li>
                        <li class="text-[12.5px] leading-relaxed text-slate-400">Jl. Glagahsari No. 1, Warungboto, Umbulharjo</li>
                    </ul>
                </div>

                <div class="lg:col-span-3">
                    <h3 class="footer-heading">Ikuti kami</h3>
                    <ul class="mt-4 space-y-2.5 text-[13.5px] text-slate-300">
                        <li><a href="https://www.instagram.com/dutamediaofficial/" target="_blank" rel="noopener" class="footer-link">Instagram @dutamediaofficial</a></li>
                        <li><a href="https://shopee.co.id/duta_mediajogja" target="_blank" rel="noopener" class="footer-link">Shopee Duta Media Jogja</a></li>
                        <li><a href="https://www.facebook.com/Percetakan-dan-Merchandise-Jogja-1801568993209637" target="_blank" rel="noopener" class="footer-link">Facebook Duta Media</a></li>
                        <li><a href="https://twitter.com/dutamediajogja" target="_blank" rel="noopener" class="footer-link">X / Twitter @dutamediajogja</a></li>
                        <li><a href="{{ route('legal.privacy') }}" class="footer-link">Kebijakan privasi</a></li>
                        <li><a href="{{ route('legal.terms') }}" class="footer-link">Ketentuan layanan</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-start justify-between gap-3 border-t border-white/10 pt-6 text-[12.5px] text-slate-400 sm:flex-row sm:items-center">
                <span>&copy; {{ date('Y') }} Duta Media Digital Sablon, All Rights Reserved</span>
                <span class="flex flex-wrap items-center gap-x-5 gap-y-2">
                    <span>Dibuat dengan <strong class="font-semibold text-slate-200">PrintCraft</strong></span>
                    <span>Yogyakarta, Sleman, Bantul</span>
                    <a href="{{ route('login') }}" class="footer-link">Login Internal</a>
                </span>
            </div>
        </div>
    </footer>
</div>

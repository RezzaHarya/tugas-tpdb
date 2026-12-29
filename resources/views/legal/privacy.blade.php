<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fbfaf7">
    <title>Kebijakan Privasi — Duta Media Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css'])
</head>
<body class="legal-page">
    <header class="legal-header">
        <div class="container-x legal-header-inner">
            <a href="{{ route('home') }}" class="nav-brand" aria-label="Duta Media Digital, kembali ke beranda">
                <img class="nav-brand-logo" src="{{ asset('images/duta-media-logo.webp') }}" alt="" width="44" height="44">
                <span class="nav-brand-name">Duta Media Digital</span>
            </a>
            <a href="{{ route('home') }}" class="legal-back">Kembali ke beranda</a>
        </div>
    </header>
    <main class="container-x legal-content">
        <p class="legal-kicker">Informasi pelanggan</p>
        <h1>Kebijakan privasi</h1>
        <p class="legal-updated">Terakhir diperbarui 29 Desember 2026</p>
        <p>Duta Media Digital menggunakan informasi yang kamu berikan untuk melayani pendaftaran member, permintaan estimasi, komunikasi, dan pemesanan.</p>

        <h2>Informasi yang kami terima</h2>
        <p>Informasi dapat mencakup nama, nomor WhatsApp, email jika diberikan, alamat pengiriman, spesifikasi pesanan, dan file desain yang kamu kirimkan. Informasi akun internal dipakai untuk mengelola akses layanan.</p>

        <h2>Penggunaan informasi</h2>
        <p>Kami memakai informasi untuk menghubungi kamu tentang permintaan atau pesanan, menyiapkan produksi dan pengiriman, mengelola status member, serta menjaga keamanan layanan.</p>

        <h2>Penyimpanan dan pembagian</h2>
        <p>Akses dibatasi kepada petugas yang memerlukan informasi untuk menangani layanan. Informasi hanya dibagikan kepada pihak pendukung operasional jika diperlukan untuk menyelesaikan pesanan atau memenuhi kewajiban yang berlaku. Kami menyimpan informasi selama diperlukan untuk tujuan layanan dan pencatatan usaha.</p>

        <h2>Permintaan terkait data</h2>
        <p>Kamu dapat meminta salinan, pembaruan, atau penghapusan informasi dengan menghubungi kami. Permintaan dapat dibatasi jika informasi masih diperlukan untuk pesanan berjalan atau kewajiban pencatatan. Kami akan memverifikasi permintaan sebelum memprosesnya.</p>

        <h2>Hubungi kami</h2>
        <p>Untuk pertanyaan atau permintaan privasi, hubungi <a href="https://wa.me/6283104278639" target="_blank" rel="noopener">WhatsApp Duta Media Digital</a>.</p>
        <p class="legal-note">Kebijakan ini menjelaskan praktik layanan website dan tidak menggantikan pemberitahuan yang mungkin diwajibkan untuk pemrosesan tertentu.</p>
    </main>
    <footer class="legal-footer"><div class="container-x">© {{ date('Y') }} Duta Media Digital Sablon</div></footer>
</body>
</html>

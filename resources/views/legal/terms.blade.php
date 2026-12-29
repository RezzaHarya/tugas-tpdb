<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fbfaf7">
    <title>Ketentuan Layanan — Duta Media Digital</title>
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
        <p class="legal-kicker">Informasi pemesanan</p>
        <h1>Ketentuan layanan</h1>
        <p class="legal-updated">Terakhir diperbarui 29 Desember 2026</p>
        <p>Ketentuan ini menjelaskan proses umum penggunaan website dan layanan Duta Media Digital. Detail setiap pesanan dikonfirmasi bersama pelanggan sebelum produksi.</p>

        <h2>Estimasi dan konfirmasi</h2>
        <p>Harga pada kalkulator adalah estimasi berdasarkan pilihan yang dimasukkan. Harga akhir dikonfirmasi setelah jumlah, bahan, ukuran, teknik cetak, desain, dan kebutuhan lain diperiksa oleh tim.</p>

        <h2>Desain dan produksi</h2>
        <p>Sebelum produksi, pelanggan perlu memeriksa dan menyetujui spesifikasi serta pratinjau desain yang diberikan. Perubahan setelah persetujuan dapat memengaruhi biaya dan jadwal, sehingga perlu dikonfirmasi kembali dengan tim.</p>

        <h2>Pembayaran dan jadwal</h2>
        <p>Ketentuan pembayaran dan perkiraan waktu pengerjaan disampaikan saat pesanan dikonfirmasi. Produksi dimulai setelah persyaratan pesanan yang disepakati terpenuhi.</p>

        <h2>Komunikasi dan bantuan</h2>
        <p>Gunakan kanal resmi Duta Media Digital untuk memastikan spesifikasi, perubahan, dan status pesanan tercatat. Untuk bantuan, hubungi <a href="https://wa.me/6283104278639" target="_blank" rel="noopener">WhatsApp Duta Media Digital</a>.</p>
    </main>
    <footer class="legal-footer"><div class="container-x">© {{ date('Y') }} Duta Media Digital Sablon</div></footer>
</body>
</html>

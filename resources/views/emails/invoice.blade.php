<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->nomor_invoice }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #172033; line-height: 1.6">
    <p>Yth. {{ $pesanan->customer->nama }},</p>
    <p>Berikut kami kirimkan invoice <strong>{{ $invoice->nomor_invoice }}</strong> untuk pesanan <strong>{{ $pesanan->nomor_pesanan }}</strong>.</p>
    <p>Total tagihan: <strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong><br>
        Sisa pembayaran: <strong>Rp {{ number_format($pesanan->sisa_piutang, 0, ',', '.') }}</strong></p>
    <p>Rincian lengkap tersedia pada file PDF yang terlampir.</p>
    <p>Terima kasih,<br>Duta Media Sablon &amp; Konveksi</p>
</body>
</html>

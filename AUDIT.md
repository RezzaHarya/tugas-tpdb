# Audit PrintCraft

Basis: catatan SRS RPL, TPDB, dan MPTI yang dirujuk versi sebelumnya. Beban asumsi: tim kecil Duta Media (Owner dan 2–3 Admin), maksimal 20 pengguna aktif.

## A. Pemeriksaan fitur terhadap catatan lama

Poin berikut berasal dari audit terdahulu dan perlu diverifikasi terhadap SRS penuh serta diuji di aplikasi sebelum dinyatakan selesai.

1. **Landing page dan pendaftaran member** — route `/`, `/daftar-member`, dan halaman sukses tersedia di kode saat ini. Cocokkan isi profil, katalog, kalkulator estimasi, dan formulir dengan seluruh kriteria PC-003.
2. **Lupa/reset password** — route dan view tersedia. Pengiriman email bergantung pada konfigurasi mail deployment. Jangan mencatat token, tautan reset, atau alamat email ke log.
3. **Master data ukuran dan potongan member** — route ubah tersedia. Verifikasi form, validasi, dan pencarian terhadap PC-002.
4. **Invoice** — controller memiliki pemeriksaan nomor WhatsApp dan email customer. Verifikasi semua jalur pembuatan invoice dan pesan kesalahan terhadap PC-005.
5. **Laporan biaya pengadaan**, relasi beberapa pengadaan per pesanan, serta rincian ukuran UI — belum diverifikasi ulang terhadap sumber SRS/TPDB.

## B. Risiko yang perlu diperiksa

1. **Pengiriman email reset** — bila pengiriman gagal, pengguna tetap menerima pesan netral bahwa tautan telah dikirim. Pastikan mail transport aktif di deployment dan pantau kegagalan tanpa mencatat data sensitif.
2. **Konfigurasi integrasi invoice** — verifikasi key layanan WhatsApp/email yang dipakai aplikasi tersedia di konfigurasi deployment.
3. **Biaya setting afdruk** — periksa apakah nilai yang digunakan kalkulator sesuai kebijakan bisnis dan dapat dikelola jika kebutuhannya berubah.
4. **View yang tidak dirujuk** — tinjau view lama sebelum menghapusnya; belum cukup bukti untuk menyebutnya tidak berguna.

## C. Keputusan desain yang tercatat

- Audit log (NFR-14) belum diverifikasi terhadap kebutuhan terbaru.
- Struktur harga beli kaos mengikuti desain tabel yang dipakai proyek.
- Aturan pembayaran awal mengikuti validasi DP pada alur pembuatan pesanan.

## Verdict

Ini adalah daftar pemeriksaan, bukan hasil uji penerimaan. Temuan berstatus “belum diverifikasi” memerlukan pencocokan dengan dokumen requirement dan pengujian alur aplikasi.

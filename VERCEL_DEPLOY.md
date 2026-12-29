# Deploy PrintCraft ke Vercel

Panduan ini menyambungkan GitHub ke Vercel. Setelah setup awal, push ke `main` akan otomatis membuat deployment production baru.

## Yang perlu disiapkan

- Akun GitHub dengan akses ke `RezzaHarya/tugas-tpdb`
- Akun Vercel
- Database PostgreSQL dari Vercel Marketplace
- Bucket privat Cloudflare R2 untuk file desain

PrintCraft adalah satu aplikasi Laravel dengan halaman Blade dan route server. Gunakan satu project Vercel untuk seluruh repository. Repository sudah membawa `vercel.json`, `Dockerfile`, dan `Caddyfile` untuk Container runtime berbasis FrankenPHP. Vercel menandai Container runtime sebagai beta.

**Paket gratis:** Vercel Hobby hanya untuk penggunaan personal/non-komersial. PrintCraft terkait usaha Duta Media, jadi paket Hobby tidak sesuai bila situs dipakai untuk kegiatan bisnis. Pastikan penggunaan proyek ini masuk aturan paket Vercel yang dipilih.

## 1. Buat project Vercel dari GitHub

1. Buka [vercel.com/new](https://vercel.com/new) dan masuk dengan GitHub.
2. Izinkan Vercel mengakses repository `RezzaHarya/tugas-tpdb`.
3. Tekan **Import** pada repository `tugas-tpdb`.
4. Isi nama project. Biarkan **Root Directory** di root repository (`.`).
5. Ikuti konfigurasi dari `vercel.json`. Jika dashboard meminta Framework Preset, pilih **Container**.
6. Pastikan production branch adalah `main`.
7. Jangan tekan **Deploy** dulu. Siapkan database, bucket, dan environment variables di langkah berikut.

## 2. Tambahkan database PostgreSQL

1. Di dashboard Vercel buka **Storage** atau **Integrations**, lalu pilih integrasi PostgreSQL dari Marketplace, misalnya Neon, Prisma Postgres, atau Supabase.
2. Buat database untuk project PrintCraft dan hubungkan integration itu ke project Vercel yang baru.
3. Pilih paket yang sesuai. Jika memilih paket gratis, periksa batas penyimpanan dan koneksi dari provider.
4. Pastikan provider menambahkan connection string pooled ke environment Production. Nama variabel provider bisa `DATABASE_URL`, `POSTGRES_URL`, atau nama lain. Salin nilai connection string penuh ke variabel `DB_URL` pada bagian 4.

## 3. Buat bucket privat untuk file desain

1. Buka [Cloudflare Dashboard](https://dash.cloudflare.com/) lalu masuk ke **R2 Object Storage**.
2. Buat bucket privat bernama `printcraft-files` atau nama lain.
3. Buka **Manage R2 API Tokens**, lalu buat token dengan akses baca/tulis hanya ke bucket tersebut.
4. Catat **Account ID**, **Access Key ID**, **Secret Access Key**, dan nama bucket.

Bucket tetap privat. Saat pengguna login membuka lampiran, aplikasi membuat URL sementara yang berlaku 10 menit. Jangan mengaktifkan public access untuk bucket.

## 4. Isi environment variables Production

Di Vercel buka **Project → Settings → Environment Variables**. Tambahkan setiap variabel berikut dan centang environment **Production**.

| Nama | Nilai |
| --- | --- |
| `APP_NAME` | `PrintCraft Duta Media` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Jalankan `php artisan key:generate --show` di komputer, lalu tempel hasilnya langsung di Vercel |
| `APP_URL` | `https://<nama-project>.vercel.app`; sesuaikan lagi dengan domain persis yang Vercel tampilkan setelah deployment pertama |
| `LOG_CHANNEL` | `stderr` |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | Connection string pooled database dari langkah 2 |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `PUBLIC_DISK` | `s3` |
| `AWS_ACCESS_KEY_ID` | R2 Access Key ID |
| `AWS_SECRET_ACCESS_KEY` | R2 Secret Access Key |
| `AWS_DEFAULT_REGION` | `auto` |
| `AWS_BUCKET` | Nama bucket R2 |
| `AWS_ENDPOINT` | `https://<ACCOUNT_ID>.r2.cloudflarestorage.com` |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `true` |
| `PRINTCRAFT_SEED_PASSWORD` | Password awal yang kuat, minimal 12 karakter |

Jangan menaruh nilai rahasia di GitHub, file project, atau chat. Simpan `APP_KEY` hanya di Vercel. Jangan isi `AWS_URL` karena bucket R2 harus tetap privat. Setelah mengubah environment variable, lakukan **Redeploy**.

## 5. Deploy pertama kali

1. Kembali ke halaman project Vercel dan tekan **Deploy**.
2. Tunggu sampai deployment berstatus **Ready**. Catat domain production yang ditampilkan.
3. Jika domain berbeda dari `APP_URL`, ganti `APP_URL` di **Settings → Environment Variables**, lalu buka **Deployments → Redeploy** dan tunggu status **Ready**.

## 6. Jalankan migrasi dan buat akun contoh satu kali

Laravel perlu menjalankan migrasi setelah database terhubung. Jalankan perintah berikut dari PowerShell pada folder repository di komputer lokal. Node.js harus tersedia untuk `npx`.

```powershell
npx vercel login
npx vercel link
npx vercel env pull .env.production --environment=production
php artisan migrate --env=production --force
```

Saat `vercel link` bertanya, pilih project PrintCraft. File `.env.production` berisi rahasia Production dan diabaikan Git. Jangan dibagikan.

Jika database masih kosong dan perlu akun serta data demo, jalankan seeder tepat satu kali:

```powershell
php artisan db:seed --env=production --force
```

Seeder membuat akun owner dan akun demo lain menggunakan `PRINTCRAFT_SEED_PASSWORD`. Jangan jalankan ulang pada database yang sudah punya data. Setelah selesai, hapus file rahasia lokal:

```powershell
Remove-Item .env.production
```

## 7. Periksa situs

- Buka domain production dan pastikan landing page tampil.
- Masuk memakai akun contoh yang dibuat seeder.
- Buat pesanan demo, unggah lampiran, lalu buka lampirannya untuk memastikan R2 bekerja.
- Keluar dan login lagi untuk memastikan session database bekerja.
- Di deployment Vercel periksa **Logs** jika ada halaman error.

## Update selanjutnya

Untuk perubahan kode biasa, commit dan push ke `main`. Vercel otomatis membangun dan mengganti deployment production setelah build berhasil.

Jika perubahan menambah atau mengubah tabel, jalankan lagi perintah berikut setelah push:

```powershell
npx vercel env pull .env.production --environment=production
php artisan migrate --env=production --force
Remove-Item .env.production
```

Jangan jalankan seeder lagi.

## Referensi resmi

- [Vercel: Deploy PHP with Docker](https://changelog.vercel.com/kb/guide/deploy-php-on-vercel-with-docker)
- [Vercel: import project dan auto-deploy dari Git](https://vercel.com/docs/getting-started-with-vercel#deploy-from-the-dashboard)
- [Vercel: Container runtime](https://vercel.com/docs/functions/runtimes#container)
- [Vercel Terms: batas penggunaan Hobby](https://vercel.com/legal/terms#4-hobby-plan)
- [Vercel Marketplace: PostgreSQL](https://vercel.com/marketplace/category/database)
- [Vercel: filesystem Container tidak persisten](https://changelog.vercel.com/kb/guide/deploy-php-on-vercel-with-docker)
- [Cloudflare R2: S3 API](https://developers.cloudflare.com/r2/api/s3/api/)

# Deploy PrintCraft ke Hostinger

Workflow `.github/workflows/hostinger-deploy.yml` menjalankan deploy setiap ada push ke `main` dan juga bisa dijalankan manual dari tab **Actions** di GitHub.

Workflow ini membangun dependency Composer dan aset Vite di GitHub Actions, mengirim project ke Hostinger via SSH, menjalankan migrasi database, membuat symlink storage bila belum ada, lalu membangun cache Laravel. File `.env`, log, cache runtime, dan file desain yang sudah diunggah tidak dikirim atau ditimpa.

## Persiapan Hostinger satu kali

1. Buat situs **PHP/HTML**, bukan situs Node.js. Paket perlu PHP 8.3+, MySQL, dan SSH. Composer dijalankan di GitHub Actions.
2. Aktifkan SSH di hPanel, tambahkan public key deploy ke SSH Access, lalu salin hostname, port, username, dan path website dari hPanel.
3. Buat database MySQL dan siapkan `.env` di root project pada hosting. Jangan simpan `.env` di GitHub.
4. Set `.env` minimal dengan:

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-atau-domain-sementara
   APP_KEY=base64:isi-key-laravel
   DB_CONNECTION=mysql
   DB_HOST=host-mysql-dari-hpanel
   DB_PORT=3306
   DB_DATABASE=nama-database
   DB_USERNAME=user-database
   DB_PASSWORD=password-database
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   FILESYSTEM_DISK=public
   PRINTCRAFT_SEED_PASSWORD=password-awal-yang-kuat
   ```

   Isi nilai database dari hPanel. Buat `APP_KEY` satu kali dengan `php artisan key:generate --show` di komputer lokal dan simpan hanya di `.env` hosting.

5. Atur document root website ke folder project root (`public_html`). File `.htaccess` di root akan meneruskan request ke `public/`. Pastikan symlink storage diizinkan di konfigurasi PHP Hostinger agar file desain dapat diakses.

## GitHub Actions secrets dan variable

Di repository GitHub buka **Settings → Secrets and variables → Actions**. Buat repository secrets berikut:

| Nama | Isi |
| --- | --- |
| `HOSTINGER_SSH_HOST` | Host SSH yang terlihat di hPanel |
| `HOSTINGER_SSH_PORT` | Port SSH dari hPanel |
| `HOSTINGER_SSH_USER` | Username SSH dari hPanel |
| `HOSTINGER_SSH_PRIVATE_KEY` | Private key SSH deploy yang pasangannya sudah ditambahkan di hPanel |
| `HOSTINGER_DEPLOY_PATH` | Path absolut folder project, misalnya `/home/u123456789/domains/example.com/public_html` |

Opsional, buat repository variable `HOSTINGER_PHP_BIN` bila PHP CLI default di SSH bukan versi 8.3. Isi path executable PHP 8.3 dari Hostinger.

Setelah hosting, `.env`, SSH secrets, dan `HOSTINGER_DEPLOY_PATH` siap, buat repository variable `HOSTINGER_DEPLOY_READY` dengan nilai `true`. Sampai variable ini aktif, workflow sengaja melewati deploy agar commit setup pertama tidak mencoba koneksi dengan rahasia yang belum ada.

Jangan gunakan password SSH, database, `APP_KEY`, atau `PRINTCRAFT_SEED_PASSWORD` sebagai nilai repository variable biasa. `.env` tetap hanya di server.

## Seed data demo

Setelah deploy pertama dan migrasi berhasil, jalankan seeder **satu kali saja** lewat SSH:

```sh
cd /home/u123456789/domains/example.com/public_html
php artisan db:seed --force
```

Seeder membuat akun dan data contoh. Seeder tidak idempotent, jadi jangan jalankan ulang pada database yang sudah berisi data. Akun contoh menggunakan `PRINTCRAFT_SEED_PASSWORD` dari `.env` dan di production membutuhkan minimal 12 karakter.

## Setelah siap

- Pertahankan folder project di `public_html`; `.htaccess` project root akan meneruskan request ke Laravel `public/`.
- Push perubahan ke `main`; cek tab **Actions** sampai workflow hijau dan cek log deploy bila gagal.
- Jangan aktifkan hPanel **Advanced → Git** untuk repository yang sama. Workflow ini mengirim hasil build lengkap; deploy kedua dari hPanel dapat menimpa file runtime `vendor` dan aset hasil build.

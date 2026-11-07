# Landing Page PT. Halal Pro Indonesia

Website *one-page* berbasis **Bento Grid & Glassmorphism** untuk **PT. Halal Pro Indonesia**, dirancang khusus untuk mengonversi pengunjung menjadi percakapan konsultasi WhatsApp secara cepat, aksesibel, dan terukur.

## Stack Teknologi
- **Backend:** PHP 8.3+ · Laravel 13 (`laravel/framework` ^13.0) · Blade SSR
- **Frontend:** Tailwind CSS v4 · CSS Custom Properties (`resources/css/app.css`) · Alpine.js + `@alpinejs/collapse` · Vanilla ES Modules · Vite 8
- **Ikon Vektor:** Phosphor Icons (`codeat3/blade-phosphor-icons` v2 — inline SVG via Blade Icons)
- **Database:** MySQL / MariaDB (`halalpro`)
- **Kualitas Kode:** Laravel Pint (PSR-12) · PHPUnit 12

## Setup Lokal (Windows / XAMPP + PHP 8.3+)

> Catatan lingkungan lokal: apabila `php` default di `PATH` masih menunjuk ke PHP 8.2 XAMPP, gunakan binary PHP 8.3+ (misalnya `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`).

```powershell
# 1. Pastikan layanan MySQL/MariaDB aktif & buat database halalpro
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS halalpro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Salin konfigurasi environment & buat application key
Copy-Item .env.example .env
php artisan key:generate

# 3. Pasang dependensi PHP & Node.js
composer install
npm.cmd install

# 4. Jalankan migrasi database & build aset produksi
php artisan migrate
npm.cmd run build

# 5. Jalankan server lokal
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

## Variabel `.env` Utama

| Variabel | Fungsi | Contoh |
|---|---|---|
| `HALALPRO_COMPANY_NAME` | Nama resmi perusahaan | `"PT. Halal Pro Indonesia"` |
| `HALALPRO_WHATSAPP_NUMBER` | Nomor WA tujuan (otomatis dinormalisasi ke `62...`) | `6281297697484` |
| `HALALPRO_CONTACT_EMAIL` | Email resmi yang tampil di halaman | `indonesiahalalpro@gmail.com` |
| `HALALPRO_ADMIN_EMAIL` | Email penerima notifikasi lead & login admin | `indonesiahalalpro@gmail.com` |
| `HALALPRO_BPJPH_REG` | Keterangan registrasi P3H / LP3H / BPJPH | `"No Reg BPJPH: 2507000255"` |
| `HALALPRO_ADMIN_PASSWORD` | Kata sandi masuk panel `/admin` | *(atur kata sandi kuat di produksi)* |

## Panduan Mengubah Konten Teks & Gambar

1. **Teks halaman & FAQ:** Seluruh salinan teks landing page, layanan, alur kerja, FAQ, dan kebijakan privasi terpusat di `lang/id/landing.php`. Edit file tersebut tanpa perlu mengubah logika Controller atau struktur Blade.
2. **Data kontak & legalitas:** Ubah langsung melalui `.env` atau `config/halalpro.php`.
3. **Gambar kegiatan & profil konsultan:** Ganti file WebP di `public/images/` (`activity-1.webp` s.d. `activity-3.webp`, `consultant-placeholder.webp`). Pastikan hanya memakai foto dengan izin publikasi resmi.

## Rute Aplikasi

| Rute | Keterangan |
|---|---|
| `GET /` | Landing page utama (11 section) |
| `POST /lead` | Validasi form, simpan DB, antrekan email admin, lalu redirect ke `wa.me` |
| `GET /wa/{source}` | Mencatat klik tombol WhatsApp ke `wa_clicks` lalu redirect ke `wa.me` |
| `GET /kebijakan-privasi` | Halaman Kebijakan Privasi (acuan UU PDP No. 27/2022) |
| `GET /terima-kasih` | Halaman konfirmasi & tombol WhatsApp cadangan |
| `GET /sitemap.xml` & `/robots.txt` | Kebutuhan indeksasi SEO |
| `GET /admin` | Panel ringkasan lead, klik WhatsApp per sumber, & ekspor CSV (`/admin/leads/export`) |

## Pengujian & Pemeriksaan Kualitas

```powershell
# Format & cek standar kode PSR-12
php ./vendor/bin/pint --test

# Jalankan seluruh Unit & Feature tests
php artisan test

# Build aset frontend produksi
npm.cmd run build
```

## Langkah Deploy Produksi (VPS)

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize
php artisan icons:cache
```

Pastikan `APP_ENV=production`, `APP_DEBUG=false`, HTTPS aktif, serta worker antrean (`php artisan queue:work`) berjalan untuk pengiriman email notifikasi lead. Panduan operasional lengkap (backup/restore, rollback, daftar akses, dan verifikasi lisensi) tersedia di `docs/SERAH-TERIMA.md`.

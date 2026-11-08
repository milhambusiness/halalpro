# Dokumen Serah Terima & Runbook Operasional — PT. Halal Pro Indonesia

**Versi Rilis:** `v1.0.0` · **Tanggal:** 7 November 2026  
**Acuan Spesifikasi:** `prd.md` v1.2

---

## 1. Panduan Mengubah Konten & Konfigurasi (Tanpa Menyentuh Logika Kode)

### A. Mengubah Teks Halaman, Layanan, Galeri, Tentang Kami, & FAQ
Seluruh teks yang tampil di halaman beranda (`/`), halaman rincian layanan (`/layanan`), halaman galeri dokumentasi (`/galeri`), halaman profil & legalitas (`/tentang-kami`), tombol, formulir, kebijakan privasi (`/kebijakan-privasi`), halaman terima kasih (`/terima-kasih`), dan 404 terpusat di:
- `lang/id/landing.php`

> **Aturan konten wajib:** Hindari penggunaan emoji, hindari klaim angka klien/testimoni tanpa bukti tertulis, jangan gunakan kata jaminan hasil (*"pasti lolos"*, *"pasti terbit"*, *"dijamin"*), dan tulis durasi proses sebagai *"menyesuaikan ketentuan regulasi"*.

Alternatifnya, daftar pertanyaan umum (FAQ) juga dapat dikelola melalui tabel database `faqs` (`question`, `answer`, `sort_order`, `is_active`). Apabila tabel `faqs` kosong, sistem otomatis menampilkan daftar FAQ dari `lang/id/landing.php`.

### B. Mengubah Nomor WhatsApp, Email, Legalitas, & Sandi Admin
Ubah nilai variabel pada berkas `.env` di server, lalu jalankan `php artisan config:cache`:

```ini
HALALPRO_COMPANY_NAME="PT. Halal Pro Indonesia"
HALALPRO_WHATSAPP_NUMBER=6281297697484
HALALPRO_CONTACT_EMAIL="indonesiahalalpro@gmail.com"
HALALPRO_ADMIN_EMAIL="indonesiahalalpro@gmail.com"
HALALPRO_BPJPH_REG="No Reg BPJPH: 2507000255"
HALALPRO_ADMIN_PASSWORD="GantiDenganSandiKuatProduksi!"
```

### C. Mengganti & Menambah Foto Dokumentasi Kegiatan serta Foto Konsultan
1. Simpan berkas gambar WebP di folder `public/images/`:
   - `public/images/activity-1.webp` s.d. `activity-3.webp` (atau berkas tambahan mis. `activity-4.webp`, rasio ideal `16:10`, `800×500` px)
   - `public/images/consultant-placeholder.webp` (rasio `1:1`, `320×320` px)
2. Untuk menambah kartu dokumentasi baru pada halaman `/galeri`, tambahkan entri baru pada `gallery_page['items']` di `lang/id/landing.php` yang memuat:
   - `image`: path gambar (mis. `'images/activity-4.webp'`)
   - `title`: judul kegiatan
   - `caption`: deskripsi singkat kegiatan
   - `place`: tempat pelaksanaan kegiatan
   - `date`: tanggal pelaksanaan kegiatan

Sistem secara otomatis menambahkan parameter versi berbasis waktu ubah berkas (`?v=filemtime`) sehingga browser pengunjung langsung memuat gambar terbaru. Pastikan seluruh foto dokumentasi memiliki izin publikasi dari penyelenggara dan peserta, serta tidak menampilkan logo instansi pemerintah.

---

## 2. Langkah Deployment Produksi

### Prasyarat Server
- PHP **8.3** atau lebih baru (`bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `xml`)
- MySQL 8.0+ atau MariaDB 10.4+
- Composer 2 & Node.js LTS (apabila server produksi tidak memiliki Node.js, jalankan `npm ci && npm run build` di CI/lokal lalu unggah folder `public/build/`)
- Sertifikat SSL/HTTPS aktif; *Document Root* web server wajib diarahkan ke folder `public/`

### Prosedur Deploy / Update Rilis (VPS)
```bash
git fetch --tags
git checkout v1.0.0

composer install --no-dev --optimize-autoloader
npm ci && npm run build

php artisan migrate --force
php artisan optimize
php artisan icons:cache
php artisan queue:restart
```

### Konfigurasi Antrean Email Notifikasi Lead (`QUEUE_CONNECTION`)
- **VPS (Rekomendasi):** Gunakan `QUEUE_CONNECTION=database` dengan proses Supervisor (`php artisan queue:work --tries=3 --timeout=60`).
- **Shared Hosting (Tanpa Daemon):** Tambahkan Cron Job setiap menit:
  ```bash
  * * * * * cd /path/proyek && php artisan queue:work --stop-when-empty --tries=3 >> /dev/null 2>&1
  ```
  Atau ubah `QUEUE_CONNECTION=sync` pada `.env` bila volume trafik awal masih rendah.

---

## 3. Runbook Backup, Restore, & Rollback

### Backup Harian Database & Storage
Jangan pernah menjalankan `migrate:fresh` atau `db:wipe` di server produksi. Jadwalkan backup harian (simpan di lokasi terpisah di luar *web root*):

```bash
# Backup database MySQL/MariaDB
mysqldump -u [DB_USER] -p [DB_NAME] --single-transaction --quick | gzip > /backup/halalpro-db-$(date +%F).sql.gz

# Backup folder storage
tar -czf /backup/halalpro-storage-$(date +%F).tar.gz storage/
```

### Uji Restore Database
```bash
gunzip < /backup/halalpro-db-YYYY-MM-DD.sql.gz | mysql -u [DB_USER] -p [DB_NAME]
```

### Rollback Aplikasi ke Tag Sebelumnya
```bash
git checkout v0.5-qa
composer install --no-dev --optimize-autoloader
php artisan optimize
php artisan icons:cache
php artisan queue:restart
```
*(Hindari `php artisan migrate:rollback` pada migrasi tabel `leads` atau `wa_clicks` di produksi agar data historis lead tidak hilang).*

---

## 4. Daftar Periksa Pra-Tayang & Serah Terima

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` menggunakan `https://` domain resmi.
- [ ] Kredensial `MAIL_*` SMTP resmi aktif dan telah diuji mengirim notifikasi lead ke `HALALPRO_ADMIN_EMAIL`.
- [ ] `HALALPRO_ADMIN_PASSWORD` telah diganti dengan kata sandi unik yang kuat.
- [ ] Uji klik tombol WhatsApp (Header, Hero, Floating, Kartu Jalur, Layanan) pada perangkat Android, iOS, dan Desktop.
- [ ] Uji pengisian formulir lead valid, validasi galat, dan ekspor CSV melalui `/admin`.
- [ ] Konfirmasi hukum klien atas redaksi final `/kebijakan-privasi` (UU PDP No. 27/2022) dan penggunaan elemen visual merek.
- [ ] Satu siklus backup & uji *restore* database berhasil dijalankan di server.

---

## 5. Daftar Akses yang Diserahterimakan (Diisi Saat Go-Live)

| Layanan / Aset | Lokasi / URL | Pemegang Akses | Status |
|---|---|---|---|
| Domain & DNS | *(diisi saat rilis)* | Klien | Menunggu |
| Server / Hosting & Database | *(diisi saat rilis)* | Klien / Tim Teknis | Menunggu |
| Repositori Git Private | Branch `main`, tag `v1.0.0` | Sesuai kontrak | Siap |
| Email Resmi & SMTP | `indonesiahalalpro@gmail.com` / Domain | Klien | Terkonfigurasi |
| Panel Admin Lead | `/admin` | Admin HalalPro | Siap |

---

## 6. Verifikasi Lisensi Pihak Ketiga

| Komponen | Versi Terpasang | Lisensi | Status |
|---|---|---|---|
| `laravel/framework` | `v13.40.0` | MIT | Terverifikasi (`composer licenses`) |
| `blade-ui-kit/blade-icons` | `1.10.1` | MIT | Terverifikasi (`composer licenses`) |
| `codeat3/blade-phosphor-icons` | `2.4.0` | MIT | Terverifikasi (`composer licenses`) |
| Phosphor Icons (SVG Set) | Core v2 | MIT | Terverifikasi |
| Tailwind CSS & `@tailwindcss/vite` | `^4.0.0` | MIT | Terverifikasi |
| Alpine.js & `@alpinejs/collapse` | `^3.x` | MIT | Terverifikasi |
| Font *Plus Jakarta Sans* | Self-hosted WOFF2 | SIL Open Font License 1.1 | Terverifikasi |
| Logo PT. Halal Pro Indonesia | Aset resmi klien | Hak cipta klien | Disediakan klien |

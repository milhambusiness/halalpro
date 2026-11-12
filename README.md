# PT. Halal Pro Indonesia — Corporate Platform & Halal Certification Assistance

[![Laravel Version](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=flat&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-v3-8BC0D0?style=flat&logo=alpinedotjs&logoColor=white)](https://alpinejs.dev/)
[![Code Style: Pint](https://img.shields.io/badge/Code_Style-Laravel_Pint-000000?style=flat)](https://laravel.com/docs/pint)
[![Tests: PHPUnit](https://img.shields.io/badge/Tests-PHPUnit_12_(20%2F20_Passed)-success?style=flat)](https://phpunit.de/)

Platform website korporat multi-halaman berbasis **Bento Grid & Glassmorphism** untuk **PT. Halal Pro Indonesia**. Dirancang untuk menyajikan informasi 3 skema sertifikasi halal, transparansi tahapan pendampingan, rekam jejak dokumentasi lapangan riil, dan konversi konsultasi WhatsApp yang terukur, aman, serta memenuhi standar kepatuhan regulasi BPJPH (PP No. 42 Tahun 2024).

---

## Arsitektur & Stack Teknologi

- **Backend Framework:** PHP 8.3+ · Laravel 13 (`laravel/framework` ^13.0) · Blade Server-Side Rendering (SSR)
- **Frontend Architecture:** Tailwind CSS v4 · CSS Custom Properties (`resources/css/app.css`) · Alpine.js + `@alpinejs/collapse` · Vanilla ES Modules · Vite 8
- **Ikonografi Vektor:** Phosphor Icons (`codeat3/blade-phosphor-icons` v2 — inline SVG via Blade Icons, tanpa raster atau emoji)
- **Basis Data:** MySQL 8.0+ / MariaDB 10.4+
- **Standar & QA:** Laravel Pint (PSR-12), PHPUnit 12 (Feature & Unit Tests dengan 100% lulus)

---

## Fitur Utama Platform

1. **Struktur Multi-Halaman Korporat:**
   - **Beranda (`/`):** Hero Bento Card duotone, 3 Jalur Skema Halal interaktif dengan modal detail, sorotan regulasi wajib halal (PP 42/2024), carousel kegiatan, profil korporat, FAQ akordeon, serta formulir pengajuan.
   - **Rincian Layanan (`/layanan`):** Komparasi komprehensif skema *Reguler* (Jalur 1), *Self Declare Mandiri* (Jalur 2), dan *Self Declare Fasilitasi* (Jalur 3), rincian 8 produk barang, 7 jasa, 4 legalitas pendukung (NIB, P-IRT, MD BPOM, Merek HKI), serta alur ruang lingkup 5 tahap pendampingan.
   - **Galeri Dokumentasi (`/galeri`):** Rekam jejak audit dan pendampingan UMKM riil dengan filter kategori dinamis, paginasi 18 item per halaman, dan *popover modal lightbox*.
   - **Tentang Kami (`/tentang-kami`):** Visi-misi, integritas layanan, struktur profil konsultan, jam layanan operasional, serta legalitas perusahaan terverifikasi (**No Reg BPJPH: 2507000255**, SK Kemenkumham, NIB, KBLI).
   - **Kebijakan Privasi (`/kebijakan-privasi`):** Dokumen kepatuhan privasi berbasis UU No. 27 Tahun 2022 (UU Pelindungan Data Pribadi).

2. **Sistem Konversi & Modal Konsultasi Terpadu:**
   - Seluruh tombol konsultasi dan WhatsApp di setiap halaman terhubung langsung ke **Lead Consultation Modal** yang responsif dan elegan.
   - *Dual-Layer Trigger Guarantee*: Eksekusi event klik melalui kombinasi Alpine.js `$dispatch` dan Vanilla JS event delegation pada `document`.
   - Scrollbar dialog diposisikan pada container luar (`.modal-overlay-scroll`) untuk menjamin sudut membulat kartu modal (`rounded-3xl`) tetap rapi tanpa pemotongan visual.

3. **Panel Administrasi Eksekutif (`/admin`):**
   - Panel dashboard terlindungi otentikasi session (`AdminAuthenticated` middleware) dengan proteksi *rate-limiting* login.
   - Ringkasan metrik lead penawaran, sumber konversi, dan analitik klik WhatsApp (`wa_clicks`).
   - Ekspor data lead ke format CSV UTF-8 (`/admin/leads/export`).
   - Modul CRUD Galeri Kegiatan: upload dokumentasi riil dengan validasi format/dimensi, penyimpanan aman di storage, dan paginasi tabel terpadu.

4. **Keamanan, Kepatuhan & SEO:**
   - **Anti-Spam:** Honeypot field trap (`website_url`) dan rate-limiting IP (`throttle:5,1`) pada penyerahan formulir.
   - **Pelacakan UTM:** Otomatis menangkap parameter `utm_source`, `utm_medium`, dan `utm_campaign`.
   - **Header Keamanan HTTP:** `SecurityHeaders` middleware menerapkan `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, dan `Permissions-Policy`.
   - **Aset Media Sosial:** Universal JPEG Open Graph Card (`og-cover.jpg`, 1200x630 px) untuk pratinjau tautan otomatis di WhatsApp, Facebook, LinkedIn, dan Telegram.
   - **SEO:** Metadata dinamis, Canonical tag, JSON-LD `ProfessionalService`, XML Sitemap otomatis (`/sitemap.xml`), dan `robots.txt`.

---

## Struktur Direktori Proyek

```text
halalpro/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # HomeController, LeadController, WhatsAppRedirectController, AdminController
│   │   ├── Middleware/         # AdminAuthenticated, SecurityHeaders
│   │   └── Requests/           # StoreLeadRequest (Validasi formulir lead)
│   ├── Mail/                   # NewLeadSubmitted (Mailable notifikasi lead)
│   ├── Models/                 # Lead, WaClick, Activity, Faq, User
│   ├── Services/               # WhatsAppLink (Normalisasi nomor & builder pesan WA)
│   └── Support/                # ShortDate (Formatter tanggal bahasa Indonesia)
├── config/                     # halalpro.php (Konfigurasi terpusat legalitas, WA, & kontak)
├── database/
│   ├── migrations/             # Migrasi tabel leads, wa_clicks, activities, faqs, users
│   └── seeders/                # DatabaseSeeder
├── lang/id/                    # landing.php & validation.php (Semua salinan teks terpusat)
├── public/
│   ├── images/                 # Aset grafis WebP, foto kegiatan riil, & og-cover.jpg
│   └── favicon.png             # Favicon resmi
├── resources/
│   ├── css/                    # app.css (Design tokens, glassmorphism, animations, scrollbars)
│   ├── js/                     # app.js & modules/ (navigation, preloader, reveal, spotlight)
│   └── views/
│       ├── components/         # Blade components (brand-logo, icon-morph, layouts/app, layouts/admin)
│       ├── emails/             # new-lead.blade.php
│       ├── errors/             # 404.blade.php
│       ├── pages/              # home, services, gallery, about, privacy, thank-you, admin
│       ├── partials/           # header, footer, lead-modal, preloader
│       └── sections/           # hero-bento, advantages, legality-team, faq, lead-form
├── routes/
│   ├── console.php
│   └── web.php                 # Rute publik & rute admin
└── tests/
    ├── Feature/                # AdminPanelTest, LandingAndSeoTest, LeadAndWhatsAppFlowTest
    └── Unit/                   # WhatsAppLinkTest
```

---

## Panduan Instalasi Lokal

### Prasyarat
- PHP >= 8.3 (dengan ekstensi: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `xml`)
- Composer >= 2.0
- Node.js >= 18.0 & NPM
- MySQL >= 8.0 atau MariaDB >= 10.4

### Langkah Instalasi

1. **Clone repositori & masuk ke direktori proyek:**
   ```bash
   git clone <repository-url> halalpro
   cd halalpro
   ```

2. **Pasang dependensi backend & frontend:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Siapkan Basis Data:**
   Pastikan basis data MySQL telah dibuat (contoh: `halalpro`), lalu sesuaikan kredensial di file `.env`:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=halalpro
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan Migrasi & Link Storage:**
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

6. **Kompilasi Aset Frontend:**
   ```bash
   # Mode pengembangan (HMR):
   npm run dev

   # Atau mode build produksi:
   npm run build
   ```

7. **Jalankan Aplikasi:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di browser pada: `http://127.0.0.1:8000`.

---

## Kredensial & Variabel Lingkungan Utama

| Variabel | Keterangan | Nilai Default / Rekomendasi |
|---|---|---|
| `HALALPRO_COMPANY_NAME` | Nama legal perusahaan | `"PT. Halal Pro Indonesia"` |
| `HALALPRO_WHATSAPP_NUMBER` | Nomor WhatsApp konversi (dinormalisasi otomatis ke `62...`) | `6281297697484` |
| `HALALPRO_CONTACT_EMAIL` | Email kontak publik | `"indonesiahalalpro@gmail.com"` |
| `HALALPRO_ADMIN_EMAIL` | Email penerima notifikasi lead & akun login admin | `"indonesiahalalpro@gmail.com"` |
| `HALALPRO_ADMIN_PASSWORD` | Kata sandi masuk panel `/admin` | *Wajib diganti kata sandi kuat di server produksi* |
| `HALALPRO_BPJPH_REG` | Identitas registrasi BPJPH | `"No Reg BPJPH: 2507000255"` |

---

## Pengujian & Kualitas Kode

Suite pengujian otomatis mencakup 20 skenario integrasi dan unit (*end-to-end routing*, *lead submission*, *honeypot protection*, *session authorization*, *modal triggers*, dan *SEO headers*):

```bash
# 1. Jalankan pengujian otomatis PHPUnit
php artisan test

# 2. Periksa standar penulisan kode (PSR-12) dengan Laravel Pint
./vendor/bin/pint --test

# 3. Format kode otomatis
./vendor/bin/pint

# 4. Cache ikon Phosphor untuk efisiensi produksi
php artisan icons:cache
```

---

## Deployment ke Server Produksi

Saat menerapkan aplikasi ke server produksi (VPS / Cloud):

```bash
# 1. Unduh dependensi produksi tanpa dependensi pengembang
composer install --no-dev --optimize-autoloader

# 2. Build aset frontend produksi
npm ci && npm run build

# 3. Migrasi database produksi
php artisan migrate --force

# 4. Optimalkan caching framework
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan icons:cache

# 5. Jalankan queue worker di background (Supervisord / systemd)
php artisan queue:work --tries=3
```

> **Catatan Kepatuhan:** Seluruh konten gambar dokumentasi yang digunakan telah diverifikasi memiliki hak publikasi resmi dan bebas dari logo instansi pemerintah tanpa izin tertulis, sesuai regulasi UU PDP No. 27/2022 dan Peraturan BPJPH.

---

## Hak Cipta & Lisensi

&copy; 2026 **PT. Halal Pro Indonesia**. Hak Cipta Dilindungi Undang-Undang.  
Dikembangkan untuk keperluan operasional pendampingan sertifikasi halal profesional.

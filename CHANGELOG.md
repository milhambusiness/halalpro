# Changelog

Seluruh perubahan penting pada proyek website **PT. Halal Pro Indonesia** didokumentasikan pada berkas ini.

## [1.0.0] - 2026-11-07 (M5 Release Ready)

### Ditambahkan & Disempurnakan
- **M5 (`v1.0.0`):**
  - Migrasi dan model opsional `faqs` (`App\Models\Faq`) dengan pengurutan otomatis dan *fallback* mulus ke `lang/id/landing.php`.
  - Ekstraksi aset logo resolusi tinggi (`1024×1024` & `1024×353`) ke format **Lossless WebP** bebas artefak beserta perataan tipografi header **INDONESIA** sejajar ujung-ke-ujung di bawah **HalalPro** untuk mobile dan desktop, ditambah *cache-busting* otomatis berbasis `filemtime`.
  - Dokumen serah terima dan *runbook* operasional produksi lengkap di `docs/SERAH-TERIMA.md` (panduan edit konten, deploy VPS/shared hosting, backup/restore database & storage, prosedur rollback, checklist pra-tayang, dan tabel lisensi pihak ketiga terverifikasi).

## [0.5.0] - 2026-11-07 (M0–M4 MVP)

### Ditambahkan
- **M0 (`v0.0-setup`):** Inisialisasi repositori Git, Laravel 13 (`v13.40.0`), Tailwind CSS v4, Alpine.js, `codeat3/blade-phosphor-icons` v2.4, konfigurasi `config/halalpro.php`, berkas bahasa `lang/id/landing.php`, serta pedoman `AGENTS.md` dan `prd.md`.
- **M1 (`v0.1-design`):** Sistem desain Bento Grid + Glassmorphism ungu–putih (`--purple-900` s.d. `--purple-50`, `--wa-green`), layout utama, header sticky ber-pill kaca, footer dengan disclaimer wajib, dan tombol WhatsApp mengambang.
- **M2 (`v0.2-sections`):** Implementasi 11 section landing page sesuai PRD dan desain mockup (Hero, Jalur Self Declare & Reguler, Sorotan Kewajiban & Pendampingan, 7 Layanan Sertifikasi Halal, Alur Kerja 5 Langkah, 5 Keunggulan, Galeri Kegiatan Sosialisasi SJPH, Legalitas & Profil Konsultan, 4 Layanan Legalitas Pendukung tanpa logo instansi, FAQ, serta Form Penawaran).
- **M2b (`v0.3-interactions`):** Mega-menu *disclosure* "Layanan" aksesibel (hover berjeda, klik, keyboard `Enter`/`Space`/`Escape` dengan pemulihan fokus), drawer mobile ber-accordion, efek spotlight kursor, morph ikon Phosphor `duotone` ke `fill`, garis progres alur kerja berbasis scroll, scroll-reveal bertahap, floating label form berstatus ikon, serta dukungan penuh `prefers-reduced-motion: reduce`.
- **M3 (`v0.4-lead`):** Penyimpanan lead ke MariaDB sebelum redirect server ke `wa.me`, normalisasi nomor WhatsApp (`WhatsAppLink`), proteksi honeypot & rate-limiting (`throttle`), pencatatan UTM, antrean email `NewLeadSubmitted`, pelacakan klik `/wa/{source}` pada tabel `wa_clicks`, serta panel admin (`/admin`) dengan ekspor CSV UTF-8.
- **M4 (`v0.5-qa`):** Meta SEO, Open Graph, skema JSON-LD `ProfessionalService`, `/sitemap.xml`, `/robots.txt`, header keamanan HTTP dasar, halaman `/kebijakan-privasi` dengan daftar isi sticky, halaman `/terima-kasih`, halaman galat `404` bermerek, serta rangkaian pengujian Unit & Feature otomatis.

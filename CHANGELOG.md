# Changelog

Seluruh perubahan penting pada proyek website **PT. Halal Pro Indonesia** didokumentasikan pada berkas ini.

## [1.1.0] - 2026-11-08 (Multi-Page Corporate Navigation & CTA Optimization)

### Ditambahkan & Disempurnakan
- **Galeri Dokumentasi Riil & Optimalisasi Aset Kegiatan:**
  - Menambahkan 8 foto dokumentasi kegiatan lapangan beresolusi optimal format WebP (`public/images/foto-1.webp` s.d. `foto-8.webp`).
  - Menyusun seluruh dokumentasi secara kronologis terstruktur (terbaru ke terlama) mulai dari Pendampingan Restoran Dapur Cangehgar (24 Sept 2026), Sosialisasi UMKM Desa Ginanjar (12 Ags 2026), audit lapangan SPPG Sawarna & Suwakan (18 Jul 2026), audit fasilitas Palabuhanratu (17 Jul 2026), hingga audit cold storage & kemasan di Cikakak (Juni 2026).
  - Mengintegrasikan 5 kegiatan terbaru secara otomatis pada carousel interaktif beranda serta menampilkan seluruh 8 rekam jejak pada grid terpadu halaman `/galeri` dengan pratinjau lightbox.
- **Navigasi Multi-Halaman Korporat:**
  - Halaman **Rincian Layanan (`/layanan`)**: Komparasi mendalam jalur *Self Declare* vs *Reguler*, rincian ruang lingkup & output 7 tahapan pendampingan sertifikasi halal, serta rincian persyaratan 4 layanan legalitas usaha pendukung.
  - Halaman **Galeri Dokumentasi (`/galeri`)**: Tampilan grid dokumentasi kegiatan terpadu (tanpa pemisahan kategori) yang memuat foto kegiatan, judul, deskripsi singkat, serta tempat & tanggal pelaksanaan, dilengkapi pratinjau *lightbox* aksesibel.
  - Halaman **Tentang Kami (`/tentang-kami`)**: Profil perusahaan, komitmen integritas pendampingan, rincian legalitas resmi (`No Reg BPJPH: 2507000255`, SK Kemenkumham, NIB, KBLI), profil konsultan, dan jam layanan kantor operasional.
- **Efisiensi CTA WhatsApp & Restrukturisasi Beranda:**
  - Menghapus tombol WhatsApp mengambang (*floating button*) karena sudah terwakili secara konsisten oleh tombol WhatsApp pada *Sticky Header*.
  - Menggabungkan kartu *Kewajiban* dan *Pendampingan* menjadi 1 kartu terpadu (`7 kolom`) berdampingan dengan *Horizontal Carousel* **Aktivitas Terbaru** (`5 kolom`) yang dilengkapi *popover* detail dokumentasi.
  - Mengintegrasikan **7 Tahapan Layanan Sertifikasi Halal** dan **4 Layanan Legalitas Pendukung** ke dalam 1 section terpadu yang kompak di layar seluler (`2 kolom`) maupun desktop, serta menghapus duplikasi section *Alur Kerja* dan *Galeri Bawah* dari beranda.
  - Mengemas section profil & legalitas di beranda menjadi **Banner Korporat Duotone Gedung (`building-bg.webp`)** yang menampilkan **PT. Halal Pro Indonesia**, badge **`No Reg BPJPH: 2507000255`**, ringkasan profil, serta tombol **Selengkapnya** menuju `/tentang-kami`.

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

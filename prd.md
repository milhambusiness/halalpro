# PRD — Landing Page PT. Halal Pro Indonesia

**Versi:** 1.2 (final untuk pengembangan MVP) · **Tanggal:** 6 November 2026
**Perubahan v1.1:** interaksi tinggi (hover, dropdown, micro-interaction) dan sistem ikon vektor — lihat bagian 7.1–7.3, FR-12 s.d. FR-20, dan kriteria penerimaan 8–12.
**Perubahan v1.2:** penegasan stack (PHP, CSS, JavaScript, Laravel 13), Git, alur kerja dengan agentic AI di VS Code, pengujian, deployment, serah terima (bagian 12–17), pelacakan klik WA (FR-21), milestone M0.
**Stack:** PHP, CSS, dan JavaScript dengan framework Laravel 13 (PHP 8.3–8.5); Blade, Vite, Tailwind CSS, Alpine.js, MySQL/MariaDB, ikon Phosphor (SVG inline via Blade Icons). Rincian di bagian 12.
**Status pengujian:** belum ada kode yang dieksekusi; semua target di bawah adalah target, bukan hasil ukur.

---

## 1. Ringkasan

| Item | Isi |
|---|---|
| Tujuan bisnis | Mengubah pengunjung menjadi percakapan WhatsApp dengan konsultan |
| Tujuan produk | Menjelaskan layanan, membangun kepercayaan, dan membuat klik ke WhatsApp semudah mungkin |
| Bukan tujuan (MVP) | Portal klien, pembayaran online, pelacakan status sertifikat, blog |
| Tagline | "Profesional dalam Pendampingan. Berintegritas dalam Pelayanan." |
| KPI (hipotesis, belum ada baseline) | Rasio klik WA/kunjungan, lead form/minggu, Lighthouse mobile > 90 |

**Target pengguna:** (1) pelaku UMK makanan-minuman jalur self declare; (2) usaha menengah/produsen kosmetik, obat bahan alam, barang gunaan jalur reguler; (3) pemilik usaha yang belum tahu jalur mana yang cocok.

## 2. Ruang lingkup halaman

| Rute | Halaman | Fase |
|---|---|---|
| `/` | Landing page one-page | MVP |
| `/kebijakan-privasi` | Kebijakan privasi | MVP |
| `/terima-kasih` | Konfirmasi singkat + tombol WA cadangan | MVP |
| `/wa/{source}` | Mencatat klik WhatsApp lalu redirect ke `wa.me` | MVP |
| `/sitemap.xml`, `/robots.txt` | SEO | MVP |
| 404 | Halaman galat bermerek | MVP |
| `/layanan/{slug}`, `/artikel` | Halaman layanan, blog | Fase 2 |

## 3. Alur konversi

```
(A) Tombol WA (header/hero/floating/bento) ──► wa.me dengan pesan generik
(B) Form → POST /lead → validasi → simpan DB → redirect ke wa.me dengan pesan terisi
```

Redirect dilakukan server (`redirect()->away`), bukan `window.open`, agar tidak diblokir popup blocker. Format: `https://wa.me/<kode negara tanpa + dan tanpa 0>?text=<rawurlencode>`. Nomor dibaca dari `config('halalpro.whatsapp_number')` ← `.env`.

Template pesan:
```
Halo PT. Halal Pro Indonesia, saya {nama} ({usaha}).
Saya ingin konsultasi sertifikasi halal untuk produk {jenis_produk}.
Jalur yang saya minati: {jalur}.
{pesan}
```

## 4. Kebutuhan fungsional

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-01 | Landing page berisi 11 section sesuai bagian 6 | Wajib |
| FR-02 | Tombol WA sticky di header + floating di mobile | Wajib |
| FR-03 | Form lead: nama*, nama usaha, WA*, jenis produk*, jalur*, pesan, persetujuan data* | Wajib |
| FR-04 | Data lead tersimpan di DB **sebelum** redirect | Wajib |
| FR-05 | Validasi server (Form Request) + pesan galat bahasa Indonesia | Wajib |
| FR-06 | Anti-spam: honeypot + `throttle` pada POST /lead | Wajib |
| FR-07 | Notifikasi email ke admin untuk lead baru (via queue) | Wajib |
| FR-08 | Parameter UTM disimpan pada lead | Sebaiknya |
| FR-09 | Meta SEO, Open Graph, JSON-LD `ProfessionalService`, sitemap | Wajib |
| FR-10 | Disclaimer tampil di footer dan bagian form | Wajib |
| FR-11 | Panel admin lihat/ekspor lead (Filament, cek kompatibilitas versi) | Opsional |
| FR-12 | Dropdown/mega menu "Layanan": buka saat hover (jeda ±120 ms) dan saat klik/Enter/Spasi; tutup dengan Esc, klik di luar, atau fokus keluar | Wajib |
| FR-13 | Kartu bento punya hover state: terangkat, bayangan menguat, border bercahaya, ikon beranimasi, panah muncul; setiap efek hover punya padanan `:focus-visible` | Wajib |
| FR-14 | Efek "spotlight" cahaya mengikuti kursor pada hero dan kartu bento (hanya perangkat dengan pointer halus) | Sebaiknya |
| FR-15 | Tombol: lift, kilau (shine), ikon panah bergeser; tombol WA floating dengan tooltip dan pulse halus | Wajib |
| FR-16 | Scroll-reveal bertahap (stagger) untuk kartu, sekali per elemen | Wajib |
| FR-17 | Header mengecil + glass menguat saat scroll; nav link aktif menyala sesuai section (scroll-spy) | Sebaiknya |
| FR-18 | FAQ accordion halus; input form berlabel mengambang dengan status fokus/valid/galat berikon | Wajib |
| FR-19 | Seluruh ikon dari satu paket vektor (bagian 7.2); dilarang emoji, ikon raster, dan campuran paket | Wajib |
| FR-20 | Menu mobile berupa drawer dengan accordion "Layanan"; area sentuh ≥ 44 px; tanpa hover yang menempel | Wajib |
| FR-21 | Semua tombol WA mengarah ke `/wa/{source}` (mis. `hero`, `header`, `floating`) yang mencatat klik (source, waktu, IP ter-hash) lalu redirect ke `wa.me`; berfungsi tanpa JavaScript; menjadi dasar KPI rasio klik | Wajib |
| FR-22 | Halaman `/terima-kasih` dan 404 bermerek, mengikuti sistem desain | Wajib |

## 5. Kebutuhan non-fungsional

- **Performa:** gambar WebP + lazy-load; efek blur (glass) dibatasi pada elemen terbatas; font minimal; target LCP < 2,5 dtk di mobile.
- **Interaktivitas:** animasikan hanya `transform` dan `opacity`; jangan menganimasikan `blur`/`backdrop-filter`, ukuran, atau posisi layout; durasi 150–400 ms; efek hover dibungkus `@media (hover:hover) and (pointer:fine)`; JS interaksi dimuat `defer`; target CLS < 0,1 dan tambahan JS ≤ ±30 KB gzip di luar Alpine (target, belum diukur).
- **Aksesibilitas:** kontras teks pada permukaan glass memenuhi WCAG AA (teks utama pakai ungu gelap di atas latar terang); navigasi keyboard; label form eksplisit; area sentuh ≥ 44 px; hormati `prefers-reduced-motion`; sediakan fallback tanpa `backdrop-filter`.
- **Responsif:** 360 px s.d. 1440 px; mobile-first.
- **Keamanan:** CSRF bawaan Laravel, validasi server, IP disimpan sebagai hash, secret hanya di `.env`, HTTPS wajib, header keamanan dasar.
- **Privasi:** checkbox persetujuan + kebijakan privasi (rujuk UU PDP No. 27/2022; redaksi final dikonfirmasi ahli hukum klien); retensi lead ditetapkan klien.

## 6. Konten dan struktur section (landing `/`)

| # | Section | Isi (sumber: company profile terbaru) | CTA |
|---|---|---|---|
| 1 | Header | Logo, menu anchor, dropdown "Layanan" (mega menu berikon), tombol WA | WA |
| 2 | Hero | Tagline + "Fasilitasi Sertifikasi Halal Reguler & Self Declare" | WA, Cek jalur |
| 3 | Bento Kewajiban & Jalur | Kartu: kewajiban halal, Self Declare vs Reguler | Tanya jalur |
| 4 | Bento Layanan | Konsultasi & Gap Analysis, Dokumen SJPH, Pendaftaran SIHALAL, Pendampingan Audit, Sidang Fatwa & Terbit, Pelatihan & Internal Audit, Renewal | — |
| 5 | Alur kerja | 5 langkah berurutan | — |
| 6 | Keunggulan | 5 poin manfaat | — |
| 7 | Kegiatan | Galeri foto sosialisasi SJPH | — |
| 8 | Legalitas & tim | Nama PT, AHU, NIB, KBLI; profil konsultan | — |
| 9 | Layanan lainnya | Merek (DJKI), P-IRT, PT Perorangan, NIB (OSS) — **tanpa logo instansi** | WA per layanan |
| 10 | FAQ | 6–8 pertanyaan | — |
| 11 | Form penawaran + footer | Form, kontak, alamat, disclaimer | Kirim → WA |

**Aturan copy:** tanpa kata jaminan ("pasti terbit/lolos"); tanpa testimoni atau angka klien tanpa data; harga tidak ditampilkan ("Minta penawaran"); estimasi waktu ditulis "menyesuaikan ketentuan regulasi" (sesuai profil terbaru, tanpa angka bulan); setiap klaim regulasi diberi sumber dan dicek ulang sebelum tayang. Disclaimer: "Kami penyedia jasa pendampingan swasta, bukan instansi pemerintah dan bukan penerbit sertifikat halal."

## 7. Desain visual

**Gaya:** Bento Grid + Glassmorphism, dominan putih–ungu mengikuti logo.

**Token warna** (perkiraan dari gambar logo; ambil nilai pasti dari file vektor asli):

| Token | Hex | Penggunaan |
|---|---|---|
| `--purple-900` | `#3F0A4A` | Teks utama, heading |
| `--purple-700` | `#7A0F8C` | Warna merek, tombol utama |
| `--purple-500` | `#A23DB8` | Aksen, hover, ikon |
| `--purple-200` | `#E7CCF0` | Border kaca, garis |
| `--purple-50` | `#FBF6FD` | Latar halaman |
| `--white` | `#FFFFFF` | Permukaan kartu |
| `--wa-green` | `#25D366` | Hanya ikon/tombol WhatsApp |

**Aturan gaya:**
- Latar: putih/lilac sangat muda dengan 2–3 blob gradien ungu buram sebagai pemanis.
- Kartu bento: radius 24 px, grid 12 kolom, gap 16–20 px, ukuran kartu bervariasi (1×1, 2×1, 2×2).
- Glass: `background: rgba(255,255,255,.55–.7)`, `backdrop-filter: blur(14–20px)`, border 1 px `rgba(255,255,255,.7)` + bayangan ungu lembut. Teks di atas glass tidak boleh bergantung pada latar di belakangnya.
- Tipografi: satu keluarga sans (mis. Plus Jakarta Sans atau Inter; pasang fallback sistem), heading tebal.
- Gerak: fade/translate halus saat scroll, nonaktif bila `prefers-reduced-motion`.
- Foto kegiatan dipakai sebagai gambar di dalam kartu bento, bukan latar penuh.

Mockup visual per halaman disajikan terpisah (artboard desain). Kanvas v1 belum menampilkan state hover dan dropdown terbuka; itu mengikuti bagian 7.1.

### 7.1 Sistem interaksi (sangat interaktif, tetapi terkendali)

**Prinsip:** interaksi memandu pengunjung ke CTA WhatsApp, bukan sekadar hiasan. Setiap efek punya padanan keyboard/fokus, dan informasi penting tidak boleh hanya muncul saat hover.

**Token gerak:** `--ease: cubic-bezier(.22,1,.36,1)` · `--dur-fast: 150ms` · `--dur-base: 250ms` · `--dur-slow: 400ms` · jeda stagger 60–80 ms.

| Komponen | Hover / fokus | Sentuh (mobile) | Teknik |
|---|---|---|---|
| Nav link | Garis bawah tumbuh dari kiri, warna `--purple-500` | Tanpa hover, tetap ada state aktif | CSS |
| Header | Menyusut + glass menguat saat scroll | Sama | Alpine + scroll listener `passive` |
| Dropdown "Layanan" | Panel kaca fade + slide 8 px; item berikon: latar lilac, ikon duotone→fill, deskripsi singkat, caret berputar | Ketuk untuk buka; di mobile jadi accordion | Alpine `x-data`/`x-show`/`x-transition` |
| Kartu bento | Naik 4–6 px, bayangan ungu menguat, border bergradien, spotlight kursor, ikon bergerak halus, panah ↗ muncul | Highlight ketuk lembut | CSS `:hover`/`:focus-within` + CSS variable `--mx`/`--my` dari JS |
| Kartu jalur | Mengembang menampilkan syarat singkat + CTA "Tanya jalur ini" | Ketuk untuk buka/tutup | Alpine |
| Tombol | Naik 2 px, kilau menyapu, panah bergeser; `:active` menekan (scale .98) | `:active` saja | CSS |
| Alur 5 langkah | Garis progres terisi saat scroll; langkah aktif menyala | Sama | IntersectionObserver |
| Galeri kegiatan | Gambar zoom 1,05, keterangan naik | Ketuk (lightbox: fase 2) | CSS |
| FAQ | Caret berputar, panel membuka mulus | Ketuk | `<details>` native atau Alpine collapse |
| Form | Label mengambang, ring fokus ungu, ikon status centang/peringatan | Sama | CSS + Alpine |
| Tombol WA floating | Tooltip "Chat sekarang", pulse halus berkala | Selalu tampak | CSS |
| Latar blob | Gerak sangat lambat/paralaks ringan | Dimatikan di mobile | CSS transform |

**Aturan keras:**
1. Dropdown memakai pola *disclosure* (tombol dengan `aria-expanded` + daftar tautan biasa), bukan `role="menu"`, kecuali navigasi panah penuh benar-benar diimplementasikan. Esc menutup dan mengembalikan fokus ke tombol pemicu; dropdown tidak menjebak fokus.
2. Jeda keluar kursor ±150 ms agar panel tidak menutup mendadak saat kursor melintas.
3. `prefers-reduced-motion: reduce` mematikan paralaks, pulse, shine, dan stagger (diganti fade pendek atau perubahan warna).
4. Fokus keyboard terlihat jelas (ring 2 px `--purple-500` + offset) dan minimal setara hover.
5. Maksimal satu efek "wow" per viewport (spotlight atau paralaks); sisanya mikro-interaksi.
6. Tidak ada animasi yang berulang tanpa henti kecuali pulse tombol WA.

Tanpa library animasi berat. Jika kelak perlu, cek ukuran bundel dan lisensi komersialnya dulu.

### 7.2 Sistem ikon vektor

**Keputusan:** Phosphor Icons. Alasan: enam bobot (thin, light, regular, bold, fill, duotone) dalam satu keluarga yang konsisten, duotone cocok untuk gaya glass, dan tersedia logo WhatsApp. Integrasi: paket `codeat3/blade-phosphor-icons` (v2, lisensi MIT) di atas Blade Icons, dipakai sebagai komponen Blade (SVG inline, tanpa icon font):

```blade
<x-phosphor-file-text-duotone class="size-10 text-purple-700" aria-hidden="true" />
<x-phosphor-caret-down-bold class="size-5" aria-hidden="true" />
```
Sufiks bobot: `-thin`, `-light`, (tanpa sufiks = regular), `-bold`, `-fill`, `-duotone`. Jalankan `php artisan icons:cache` di pipeline deploy.

> **Verifikasi wajib:** metadata Packagist yang saya lihat mencantumkan `illuminate/support` hingga ^12. Jalankan `composer require codeat3/blade-phosphor-icons:^2.0` di proyek Laravel 13 dan pastikan ter-resolve. Jika gagal, fallback: salin SVG Phosphor yang dipakai ke `resources/svg` dan pakai `blade-ui-kit/blade-icons` langsung, atau buat komponen Blade inline sendiri. Lisensi ikon Phosphor juga dikonfirmasi di repositori resminya sebelum rilis komersial.

**Aturan pakai:**

| Konteks | Bobot & ukuran | Warna |
|---|---|---|
| Ikon fitur / kartu bento | duotone, 32–48 px | `--purple-700` (lapisan sekunder bernuansa `--purple-200`) |
| Ikon UI (caret, menu, tutup, panah) | regular atau bold, 20–24 px | mengikuti teks |
| State hover/aktif | naik ke `fill` atau bobot lebih tebal | `--purple-500` |
| Tombol WhatsApp | `whatsapp-logo`, 20–24 px | hijau WA hanya di tombol WA |

- Ikon dekoratif ber-`aria-hidden="true"`; ikon tanpa teks wajib punya `aria-label` atau teks sr-only.
- Kontras ikon di atas permukaan kaca ≥ 3:1.
- Dilarang: emoji, ikon raster, icon font, campuran dua paket ikon, dan ikon berlogo instansi pemerintah.

**Peta ikon awal** (nama diverifikasi di katalog phosphoricons.com saat implementasi):

| Elemen | Ikon |
|---|---|
| Konsultasi & Gap Analysis | `magnifying-glass` |
| Dokumen SJPH | `file-text` |
| Pendaftaran SIHALAL | `clipboard-text` |
| Pendampingan Audit | `shield-check` |
| Sidang Fatwa & Terbit | `seal-check` |
| Pelatihan & Internal Audit | `graduation-cap` |
| Pembaruan Sertifikat | `arrows-clockwise` |
| Jalur Self Declare / Reguler | `storefront` / `buildings` |
| Legalitas / Konsultan | `identification-card` / `user-circle` |
| Layanan lain: Merek, P-IRT, PT Perorangan, NIB | `trademark-registered`, `fork-knife`, `briefcase`, `identification-badge` |
| Navigasi & aksi | `caret-down`, `list`, `x`, `arrow-up-right`, `arrow-right` |
| Status form | `check-circle`, `warning-circle` |
| Kontak | `whatsapp-logo`, `envelope-simple`, `map-pin` |

### 7.3 Risiko interaksi dan ikon

| Risiko | Mitigasi |
|---|---|
| Skor Lighthouse turun karena animasi | Hanya `transform`/`opacity`; JS `defer`; audit di setiap milestone |
| Banyak blur membuat HP kelas bawah tersendat | Batasi elemen `backdrop-filter` aktif per layar (angka awal ±6, opini), sediakan fallback solid |
| Hover menempel di layar sentuh | Bungkus dengan `@media (hover:hover) and (pointer:fine)` |
| Dropdown sulit diakses keyboard | Pola disclosure + uji manual keyboard |
| Pengguna sensitif gerak | Dukungan `prefers-reduced-motion` |
| Paket ikon tidak cocok dengan Laravel 13 | Verifikasi di awal M1; siapkan fallback SVG (bagian 7.2) |

## 8. Model data

| Tabel | Kolom |
|---|---|
| `leads` | id, name, business_name, whatsapp, product_type, scheme_interest, message, consent_at, utm_source, utm_medium, utm_campaign, ip_hash, user_agent, created_at |
| `faqs` (opsional) | id, question, answer, sort_order, is_active |
| `wa_clicks` | id, source, ip_hash, user_agent, created_at |

## 9. Kriteria penerimaan

1. Semua tombol WA membuka chat ke nomor yang benar (uji Android, iOS, desktop).
2. Form menolak input tidak valid dengan pesan jelas; lead tersimpan sebelum redirect.
3. Pengiriman melebihi batas `throttle` ditolak; honeypot terisi → tidak disimpan.
4. Email notifikasi lead masuk.
5. Lighthouse mobile Performance/SEO/Accessibility > 90 (target).
6. Tampilan rapi di 360, 768, 1280 px; tetap terbaca bila `backdrop-filter` tidak didukung.
7. Tidak ada kata jaminan hasil; disclaimer tampil; tidak ada logo instansi pemerintah.
8. Dropdown "Layanan" dapat dibuka/ditutup dengan mouse, sentuh, dan keyboard (Enter/Spasi, Esc, Tab); `aria-expanded` berubah benar; Esc mengembalikan fokus ke tombol.
9. Setiap efek hover punya padanan `:focus-visible`; di perangkat sentuh tidak ada hover yang menempel.
10. Dengan `prefers-reduced-motion: reduce`, tidak ada paralaks, pulse, shine, maupun stagger.
11. Seluruh ikon berasal dari satu paket vektor; tidak ada emoji atau ikon raster; ikon dekoratif ber-`aria-hidden`.
12. Lighthouse mobile tetap > 90 dengan semua animasi aktif, dan CLS < 0,1 (target, belum diuji).
13. Klik pada tombol WA mana pun tercatat di `wa_clicks` dengan `source` yang benar, lalu membuka WhatsApp.
14. `php artisan test` hijau dan `./vendor/bin/pint --test` bersih; `npm run build` sukses tanpa galat.
15. Repo bersih dari rahasia: `.env` tidak ter-commit, `.env.example` ada, tidak ada dump DB atau foto tanpa izin.
16. Setiap milestone ditandai tag Git dan dapat di-deploy ulang dari tag tersebut.

## 10. Uji manual (checklist)

- `php -v` ≥ 8.3 di dev, staging, produksi.
- Kirim form valid, kosong, WA tidak valid, dan 10× berturut-turut (cek throttle).
- Matikan JavaScript: konten tetap terbaca, form tetap terkirim.
- Cek link WA dengan nama berisi karakter khusus (`&`, `#`, emoji).
- Tab melalui header: fokus terlihat; Enter membuka dropdown; Esc menutup dan fokus kembali ke tombol.
- Aktifkan "Reduce motion" di OS dan pastikan efek dimatikan.
- Uji scroll di HP Android kelas menengah ke bawah saat banyak kartu kaca tampil.
- Cari emoji di seluruh file Blade (tidak boleh ada); jalankan `php artisan icons:cache` di staging.

## 11. Milestone (estimasi opini, 50–78 jam)

| Milestone | Isi | Jam | Branch | Tag |
|---|---|---|---|---|
| M0 | Setup repo dan toolchain: `git init`, `laravel new`, Pint, tes, `.env.example`, uji instalasi paket ikon | 2–4 | `chore/setup` | `v0.0-setup` |
| M1 | Sistem desain dan layout: token CSS, layout Blade, header/footer | 8–12 | `feat/design-system` | `v0.1-design` |
| M2 | Seluruh section statis, responsif | 10–16 | `feat/sections` | `v0.2-sections` |
| M2b | Interaksi, dropdown, ikon (bagian 7) | 12–18 | `feat/interactions` | `v0.3-interactions` |
| M3 | Form, redirect WA, pelacakan klik, anti-spam, email | 10–14 | `feat/lead-flow` | `v0.4-lead` |
| M4 | SEO, QA, aksesibilitas, halaman terima kasih/404/privasi | 4–8 | `chore/seo-qa` | `v0.5-qa` |
| M5 | Deploy dan serah terima | 4–6 | `release/1.0` | `v1.0.0` |

## 12. Stack, tooling, dan struktur proyek

Proyek ini memakai **PHP, CSS, dan JavaScript** dengan framework **Laravel 13** (rilis 17 Maret 2026, membutuhkan PHP 8.3 atau lebih baru).

| Lapisan | Pilihan | Catatan |
|---|---|---|
| Bahasa | PHP 8.3+, CSS, JavaScript (ES modules) | Keputusan proyek |
| Framework & templating | Laravel 13, Blade (render sisi server) | Baik untuk SEO |
| CSS | Tailwind CSS via Vite + file CSS kustom (`resources/css/app.css`) untuk token, glass, bento, dan motion | **Asumsi:** Tailwind diperbolehkan. Jika klien/Anda ingin CSS murni, ganti utilitas dengan class kustom + CSS Grid dan custom properties; waktu M1–M2b bertambah (opini) |
| JavaScript | Vanilla JS (modul kecil) + Alpine.js | Dropdown, spotlight, reveal, FAQ, form |
| Bundler | Vite (`npm run dev`, `npm run build`) | Bawaan Laravel |
| Database | MySQL/MariaDB (SQLite untuk dev lokal/tes, opsional) | |
| Ikon | Phosphor via Blade Icons | Bagian 7.2 |
| Kualitas | Laravel Pint (format), PHPUnit atau Pest (sesuai pilihan saat scaffold) | |

**Prasyarat lokal:** PHP ≥ 8.3 (`php -v`), Composer 2, Node.js LTS (ikuti persyaratan versi Vite/Laravel terbaru), Git, MySQL/MariaDB atau SQLite, VS Code.

**Struktur yang diusulkan** (nama file adalah usulan, bukan keharusan):

```
app/
  Http/Controllers/        HomeController, LeadController, WhatsAppRedirectController
  Http/Requests/           StoreLeadRequest
  Models/                  Lead, WaClick
  Services/                WhatsAppLink
config/halalpro.php        nomor WA, email admin, data perusahaan
database/migrations/       leads, wa_clicks (+ faqs bila dipakai)
lang/id/landing.php        seluruh teks konten (mudah direvisi)
resources/
  css/app.css              token, glass, bento, motion
  js/app.js, js/modules/   dropdown, spotlight, reveal
  views/                   layouts, partials, sections, pages
routes/web.php
tests/                     Feature, Unit
```

**Konvensi:** PSR-12 via Pint; nama kode dalam bahasa Inggris, konten dalam bahasa Indonesia; komponen Blade (`<x-...>`) untuk kartu, tombol, dan ikon; token desain hanya di `:root`; tanpa gaya inline; modul JS kecil tanpa jQuery; konten teks dipusatkan di file bahasa agar revisi klien tidak menyentuh logika.

## 13. Git dan version control

Git **wajib** dipakai sejak M0, terlebih karena agen AI dapat mengubah banyak file sekaligus.

- **Repo:** private (GitHub/GitLab/Bitbucket). Kepemilikan repo (Anda atau klien) ditetapkan di kontrak.
- **Branch:** `main` selalu stabil dan dapat di-deploy; `staging` (opsional); cabang kerja `feat/...`, `fix/...`, `chore/...`, satu cabang per tugas. Digabung lewat PR, atau `git merge --no-ff` bila bekerja sendiri, hanya setelah tes lolos.
- **Commit:** Conventional Commits (`feat:`, `fix:`, `chore:`, `docs:`, `refactor:`, `test:`), kecil dan fokus.
- **Tag:** satu tag per milestone (tabel bagian 11) dan `v1.0.0` untuk rilis.
- **`.gitignore`:** pakai bawaan Laravel; pastikan mengecualikan `.env`, `/vendor`, `/node_modules`, `/public/build`, `/public/hot`, `/public/storage`, `/storage/*.key`. Commit `.env.example` tanpa nilai rahasia.
- **Dilarang masuk repo:** `.env`, kunci/token, dump DB berisi data lead, foto klien tanpa izin publikasi. Aset sumber mentah disimpan di luar repo; aset siap tayang (WebP) di `resources/images`.
- **Pemeriksaan sebelum commit:** `./vendor/bin/pint --test`, `php artisan test`, `npm run build`. Boleh diotomatisasi dengan git hook atau CI sederhana.
- **Pemulihan:** `git restore <file>`, `git stash`, `git reflog`. Hindari `git reset --hard` dan `git push --force` di `main`; perubahan yang belum di-commit hilang permanen setelah `reset --hard`.
- **Definition of Done per tugas:** kriteria FR/AC terkait terpenuhi, tes dan Pint lolos, diff sudah dibaca, uji manual dilakukan, commit dengan pesan jelas.

## 14. Pengembangan dengan agentic AI (VS Code)

Agen diperlakukan sebagai asisten cepat; **Anda tetap reviewer dan penanggung jawab** atas hasil yang diserahkan ke klien. PRD ini adalah sumber kebenaran: jika agen mengusulkan perubahan lingkup, ubah PRD dan changelog dulu.

**Alur per tugas:**
1. Buat cabang baru dari `main` yang bersih (commit dulu sebelum tugas besar).
2. Beri tugas kecil dengan acuan ID PRD (mis. FR-21, AC-13).
3. Agen mengerjakan; jangan biarkan commit/push otomatis tanpa review.
4. Baca `git diff`; terima per potongan dengan `git add -p`.
5. Jalankan Pint, tes, build, dan uji manual.
6. Commit, lalu merge setelah lolos.

**Format tugas ke agen:** konteks (ID FR/AC) · file yang boleh diubah · batasan · kriteria selesai · cara uji. Contoh:
```
Tugas: implementasikan FR-21 (pelacakan klik WA).
Boleh ubah: routes/web.php, app/Http/Controllers/WhatsAppRedirectController.php,
app/Models/WaClick.php, migrasi baru, tests/Feature.
Batasan: tanpa dependensi baru; source hanya dari daftar hero|header|floating|bento|form.
Selesai bila: tes Feature hijau, Pint bersih, redirect ke wa.me berfungsi tanpa JS.
Jelaskan apa yang belum diuji.
```

**Batas izin agen:**

| Boleh langsung | Harus minta izin dulu | Dilarang |
|---|---|---|
| Edit `app/`, `resources/`, `routes/`, `tests/`, migrasi baru; jalankan `php artisan test`, Pint, `npm run build` | Pasang dependensi (`composer require`, `npm i`), menjalankan `migrate`, mengubah `config/` atau `.env`, menghapus file | `migrate:fresh`/`db:wipe` pada DB berisi data, `git push --force`, `git reset --hard`, `rm -rf` di luar proyek, membaca atau menuliskan rahasia ke log/prompt |

**Aturan mutu keluaran agen:** tidak mengarang nama fungsi/API/opsi (cek dokumentasi Laravel 13 dan Packagist); menyebut versi yang diasumsikan; menyatakan jelas bila kode belum dijalankan; tidak menambah dependensi di luar PRD; mengikuti token desain, ikon Phosphor, dan larangan emoji (bagian 7).

**Keamanan data:** jangan tempel lead asli, kredensial, atau data pribadi klien ke prompt.

**File instruksi proyek untuk agen:** nama file mengikuti extension yang dipakai (mis. `AGENTS.md`, `CLAUDE.md`, atau `.github/copilot-instructions.md`; cek dokumentasinya). Isi minimal:
```
# Proyek: landing page PT. Halal Pro Indonesia
Stack: PHP 8.3+, Laravel 13, Blade, Vite, Tailwind CSS, Alpine.js, vanilla JS.
Sumber kebenaran: prd.md. Jangan ubah lingkup tanpa persetujuan.
Perintah: php artisan test · ./vendor/bin/pint · npm run dev · npm run build
Aturan: tanpa emoji di UI; ikon hanya Phosphor; animasi hanya transform/opacity;
hormati prefers-reduced-motion; teks konten di lang/id/landing.php.
Dilarang: migrate:fresh, git push --force, git reset --hard, commit .env.
Selalu: jelaskan apa yang belum diuji; minta izin sebelum menambah dependensi.
```

## 15. Strategi pengujian

| Jenis | Kasus uji |
|---|---|
| Feature | `GET /` → 200 dan memuat disclaimer |
| Feature | `POST /lead` valid → tersimpan, redirect ke `wa.me` dengan teks ter-encode |
| Feature | `POST /lead` tidak valid (nama kosong, WA salah, tanpa persetujuan) → galat per field, tidak tersimpan |
| Feature | Honeypot terisi → tidak tersimpan; melebihi `throttle` → 429 |
| Feature | `GET /wa/{source}` valid → baris `wa_clicks` tercatat + redirect; `source` tidak dikenal → ditolak (404) |
| Unit | Normalisasi nomor WA: `0812…`, `+62812…`, `62812…`, spasi/tanda hubung → format `62…` |
| Unit | `WhatsAppLink` meng-encode `&`, `#`, emoji, dan baris baru |
| Manual | Checklist bagian 10 (keyboard, reduced motion, perangkat nyata, tanpa JS) |
| Non-fungsional | Lighthouse mobile (Performance/SEO/Accessibility), uji kontras, Chrome, Firefox, Safari iOS |

Kode yang ditulis agen dianggap **belum teruji** sampai tes di atas dijalankan oleh Anda.

## 16. Lingkungan, deployment, dan operasional

- **Lingkungan:** local, staging, production. Production: `APP_ENV=production`, `APP_DEBUG=false`, HTTPS wajib, document root mengarah ke `public/`.
- **Variabel `.env` utama:** `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`, `DB_*`, `MAIL_*`, `QUEUE_CONNECTION`, `HALALPRO_WHATSAPP_NUMBER`, `HALALPRO_ADMIN_EMAIL`, dan (opsional) kunci Turnstile.
- **Langkah deploy (VPS):**
```bash
git fetch --tags && git checkout v1.0.0
composer install --no-dev --optimize-autoloader
npm ci && npm run build          # atau build di CI/lokal bila server tanpa Node
php artisan migrate --force
php artisan optimize
php artisan icons:cache
```
  Restart worker queue setelah deploy. (Belum dieksekusi; sesuaikan dengan hosting dan uji di staging.)
- **Queue/email:** `QUEUE_CONNECTION=database` dengan worker (Supervisor/systemd). Pada shared hosting tanpa proses persisten, alternatifnya cron + `queue:work --stop-when-empty` atau kirim email langsung (sync) untuk MVP; verifikasi dukungan hosting.
- **Backup:** DB harian + folder `storage`; lakukan satu kali uji restore sebelum serah terima.
- **Log dan pemantauan:** log harian dengan rotasi; pantau uptime sederhana.
- **Rollback:** deploy ulang tag sebelumnya; `migrate:rollback` hanya bila migrasi reversible dan tidak menghapus data lead.

## 17. Dokumentasi, lisensi, dan serah terima

- **Dokumen serah terima:** `README` (setup lokal, env, perintah, deploy), `.env.example`, `CHANGELOG`, panduan mengedit konten (file bahasa), daftar akses (domain, hosting, repo, email, Turnstile), runbook backup/restore, lalu sesi serah terima dengan checklist dan tag `v1.0.0`.
- **Kontrol lingkup (freelance):** perubahan di luar PRD diperlakukan sebagai *change request* dengan estimasi terpisah; jumlah putaran revisi per milestone (usulan: 2, sesuaikan kontrak); fase 2 (blog, halaman layanan, admin Filament) ditawarkan terpisah.
- **Lisensi pihak ketiga** (verifikasi di repositori masing-masing sebelum serah terima):

| Komponen | Lisensi yang diketahui | Status |
|---|---|---|
| Laravel, Tailwind CSS, Alpine.js | MIT (menurut pengetahuan saya) | Verifikasi |
| `codeat3/blade-phosphor-icons` | MIT (terkonfirmasi di Packagist/GitHub) | OK |
| Ikon Phosphor | MIT (menurut pengetahuan saya) | Verifikasi di repo resmi |
| Font (mis. Plus Jakarta Sans) | Open font license (menurut pengetahuan saya) | Verifikasi |
| Foto kegiatan | Izin penyelenggara dan peserta | Menunggu klien |
| Foto stok | Lisensi komersial | Verifikasi per aset |

## 18. Item terbuka (harus dijawab klien sebelum rilis)

1. **Logo:** glyph di tengah logo menyerupai label halal resmi. Konfirmasi dengan klien/ahli hukum bahwa ini aman dari kesan menerbitkan atau berafiliasi dengan label resmi.
2. **Logo/foto instansi** (BPJPH, OSS, Kemenkum) di company profile: tidak dipakai di web; ganti ikon.
3. **Foto kegiatan:** pastikan izin publikasi dari penyelenggara dan peserta (terlihat wajah dan spanduk pihak ketiga).
4. **Biaya pendampingan program SEHATI:** verifikasi ketentuan BPJPH sebelum menulis penawaran.
5. **Nomor registrasi P3H/LP3H** dan keputusan menampilkan NPWP.
6. **Email domain sendiri** (bukan Gmail), nomor WA utama, domain, hosting + versi PHP.
7. Typo sumber: "Lainya" → "Lainnya"; heading ganda "Pendampingan Audit Halal" (yang kedua → "Sidang Fatwa & Penerbitan Sertifikat"); "Sunda wenang".
8. Status regulasi (wajib halal UMK berlaku sejak 18 Okt 2026, kuota SEHATI) dicek ulang saat konten final.
9. Kompatibilitas paket ikon dengan Laravel 13 (`composer require` di proyek) dan konfirmasi lisensi ikon Phosphor di repositori resminya.
10. Persetujuan klien atas tingkat interaktivitas (prinsip satu efek "wow" per viewport) dan perilaku `reduced-motion`.
11. Pilihan CSS: Tailwind CSS (usulan) atau CSS murni tanpa framework.
12. Platform dan kepemilikan repo (GitHub/GitLab; milik Anda atau klien), serta extension agen AI yang dipakai dan izin terminalnya.
13. Hosting mendukung Node.js (build), proses queue persisten, dan PHP 8.3+? Jika tidak, tentukan alternatif (build di CI/lokal, email sync, atau VPS).

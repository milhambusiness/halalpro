# Proyek: Landing Page PT. Halal Pro Indonesia

Stack: PHP 8.3+, Laravel 13, Blade, Vite, Tailwind CSS v4, Alpine.js, vanilla JS, MySQL/MariaDB, Phosphor Icons (`codeat3/blade-phosphor-icons`).
Sumber kebenaran: `prd.md`. Jangan ubah lingkup tanpa persetujuan.

## Perintah Utama
- Jalankan PHP 8.3+ (pada lingkungan ini tersedia di `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`)
- Tes otomatis: `php artisan test`
- Format & lint kode PHP: `./vendor/bin/pint --test` (atau `./vendor/bin/pint`)
- Dev server frontend: `npm.cmd run dev`
- Build aset produksi: `npm.cmd run build`
- Cache ikon produksi: `php artisan icons:cache`

## Aturan Wajib
- Tanpa emoji di UI, tanpa ikon raster, tanpa campuran paket ikon — ikon hanya Phosphor Icons (`<x-phosphor-... />`).
- Tanpa logo instansi pemerintah (BPJPH, OSS, Kemenkum, DJKI); gunakan ikon Phosphor.
- Tanpa kata jaminan hasil ("pasti lolos", "pasti terbit", "dijamin") dan tanpa klaim angka klien/testimoni tanpa bukti.
- Animasi hanya `transform` dan `opacity`; hormati `prefers-reduced-motion: reduce`; bungkus efek hover dengan `@media (hover: hover) and (pointer: fine)`.
- Seluruh teks konten terpusat di `lang/id/landing.php` dan konfigurasi perusahaan di `config/halalpro.php`.
- Navigasi publik mencakup Beranda (`/`), Layanan (`/layanan`), Galeri (`/galeri`), Tentang Kami (`/tentang-kami`), dan Kebijakan Privasi (`/kebijakan-privasi`).
- Semua tautan konversi WhatsApp mengarah ke rute `/wa/{source}` untuk pencatatan `wa_clicks` sebelum redirect ke `wa.me` (tanpa *floating button*, karena CTA WhatsApp utama sudah tersedia di *sticky header*).

## Dilarang
- `php artisan migrate:fresh` atau `db:wipe` pada database berisi data
- `git push --force` atau `git reset --hard`
- Commit `.env`, kredensial rahasia, dump database berisi lead, atau foto klien tanpa izin publikasi

## Kebiasaan Kerja
- Selalu jelaskan apa yang sudah diuji dan apa yang belum diuji secara manual.
- Minta izin sebelum menambah dependensi baru di luar yang disetujui.
- Efisiensi histori Git: apabila ada perubahan/perbaikan kecil lanjutan yang masih berada dalam satu konteks/area dengan commit lokal terbaru (yang belum di-push), gabungkan ke commit terbaru tersebut (`git commit --amend`) dan rinci setiap poin perubahannya menggunakan *bullet points* pada deksripsi/body commit.

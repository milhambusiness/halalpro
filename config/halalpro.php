<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Identitas & Legalitas Perusahaan
    |--------------------------------------------------------------------------
    */
    'company_name' => env('HALALPRO_COMPANY_NAME', 'PT. Halal Pro Indonesia'),
    'brand_name' => env('HALALPRO_BRAND_NAME', 'Halal Pro Indonesia'),
    'brand_short' => 'HalalPro',
    'brand_country' => 'INDONESIA',
    'tagline' => 'Profesional dalam Pendampingan. Berintegritas dalam Pelayanan.',

    'legal' => [
        'ahu_number' => env('HALALPRO_AHU_NUMBER', 'AHU-012781.AH.01.30.Tahun 2026'),
        'nib' => env('HALALPRO_NIB', '1104260071054'),
        'kbli' => env('HALALPRO_KBLI', '70209 · Jasa Konsultan Sertifikasi Halal'),
        'bpjph_reg' => env('HALALPRO_BPJPH_REG', 'No Reg BPJPH: 2507000255'),
    ],

    'consultant' => [
        'name' => env('HALALPRO_CONSULTANT_NAME', 'WAHID, S.IP., MH'),
        'role' => env('HALALPRO_CONSULTANT_ROLE', 'Konsultan Pendamping Sertifikasi Halal'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Kontak & Alur WhatsApp
    |--------------------------------------------------------------------------
    */
    'whatsapp_number' => env('HALALPRO_WHATSAPP_NUMBER', '6281297697484'),
    'contact_email' => env('HALALPRO_CONTACT_EMAIL', 'indonesiahalalpro@gmail.com'),
    'admin_email' => env('HALALPRO_ADMIN_EMAIL', 'indonesiahalalpro@gmail.com'),
    'address' => env('HALALPRO_ADDRESS', 'JL. Pakuhaji RT 44 RW 19 Desa Sundawenang, Parungkuda, Kab. Sukabumi, Jawa Barat'),

    /*
    |--------------------------------------------------------------------------
    | Panel Admin Sederhana (FR-11)
    |--------------------------------------------------------------------------
    */
    'admin_password' => env('HALALPRO_ADMIN_PASSWORD', 'HalalPro2026!'),

    /*
    |--------------------------------------------------------------------------
    | Daftar Sumber Klik WhatsApp yang Diizinkan (FR-21)
    |--------------------------------------------------------------------------
    */
    'allowed_wa_sources' => [
        'header',
        'hero',
        'floating',
        'bento',
        'layanan',
        'layanan-lain',
        'galeri',
        'gallery_bottom',
        'tentang-kami',
        'form',
        'terima-kasih',
        'privasi',
        'footer',
        'error',
    ],
];

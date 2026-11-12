<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\WaClick;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Data Master: Kegiatan & Rekam Jejak Lapangan Riil
        if (Activity::query()->count() === 0) {
            $galleryItems = (array) __('landing.gallery_page.items');
            $total = count($galleryItems);
            foreach ($galleryItems as $index => $item) {
                Activity::query()->create([
                    'title' => $item['title'],
                    'caption' => $item['caption'],
                    'place' => $item['place'],
                    'activity_date' => $item['date'],
                    'image_path' => $item['image'],
                    'sort_order' => $total - $index,
                    'is_active' => true,
                ]);
            }
        }

        // 2. Data Master: Tanya Jawab Umum (FAQ)
        if (Faq::query()->count() === 0) {
            $faqItems = (array) __('landing.faq.items');
            foreach ($faqItems as $index => $faq) {
                Faq::query()->create([
                    'question' => $faq['question'],
                    'answer' => $faq['answer'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);
            }
        }

        // 3. Data Sampel Pengujian Lokal (Hanya di-seed jika environment lokal & tabel masih kosong)
        if (app()->environment('local') && Lead::query()->count() === 0) {
            Lead::query()->create([
                'name' => 'Budi Santoso',
                'business_name' => 'CV Berkah Pangan Mandiri',
                'whatsapp' => '081234567890',
                'product_type' => 'Makanan dan minuman',
                'scheme_interest' => 'self_declare_mandiri',
                'message' => 'Mohon pendampingan pengajuan sertifikasi halal self declare produk keripik singkong.',
                'consent_at' => now()->subDays(2),
                'utm_source' => 'google',
                'utm_medium' => 'cpc',
                'utm_campaign' => 'halal2026',
                'ip_hash' => hash('sha256', '127.0.0.1'),
            ]);

            Lead::query()->create([
                'name' => 'Siti Rahmawati',
                'business_name' => 'PT Dapur Selera Nusantara',
                'whatsapp' => '082198765432',
                'product_type' => 'Penyembelihan',
                'scheme_interest' => 'reguler',
                'message' => 'Ingin konsultasi audit LPH untuk rumah potong hewan unggas skala menengah.',
                'consent_at' => now()->subDay(),
                'utm_source' => 'whatsapp',
                'utm_medium' => 'referral',
                'utm_campaign' => '',
                'ip_hash' => hash('sha256', '127.0.0.2'),
            ]);
        }

        if (app()->environment('local') && WaClick::query()->count() === 0) {
            $sampleClicks = [
                ['source' => 'header', 'days_ago' => 3],
                ['source' => 'hero', 'days_ago' => 2],
                ['source' => 'services', 'days_ago' => 2],
                ['source' => 'header', 'days_ago' => 1],
                ['source' => 'gallery', 'days_ago' => 1],
                ['source' => 'about', 'days_ago' => 0],
            ];

            foreach ($sampleClicks as $click) {
                WaClick::query()->create([
                    'source' => $click['source'],
                    'ip_hash' => hash('sha256', 'demo-'.$click['source']),
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0.0.0',
                    'created_at' => now()->subDays($click['days_ago']),
                ]);
            }
        }

        // 3. Data Sampel Pengujian Lokal (Hanya di-seed jika environment lokal & tabel masih kosong)
        if (app()->environment('local') && Lead::query()->count() === 0) {
            Lead::query()->create([
                'name' => 'Budi Santoso',
                'business_name' => 'CV Berkah Pangan Mandiri',
                'whatsapp' => '081234567890',
                'product_type' => 'Makanan dan minuman',
                'scheme_interest' => 'self_declare_mandiri',
                'message' => 'Mohon pendampingan pengajuan sertifikasi halal self declare produk keripik singkong.',
                'consent_at' => now()->subDays(2),
                'utm_source' => 'google',
                'utm_medium' => 'cpc',
                'utm_campaign' => 'halal2026',
                'ip_hash' => hash('sha256', '127.0.0.1'),
            ]);

            Lead::query()->create([
                'name' => 'Siti Rahmawati',
                'business_name' => 'PT Dapur Selera Nusantara',
                'whatsapp' => '082198765432',
                'product_type' => 'Penyembelihan',
                'scheme_interest' => 'reguler',
                'message' => 'Ingin konsultasi audit LPH untuk rumah potong hewan unggas skala menengah.',
                'consent_at' => now()->subDay(),
                'utm_source' => 'whatsapp',
                'utm_medium' => 'referral',
                'utm_campaign' => '',
                'ip_hash' => hash('sha256', '127.0.0.2'),
            ]);
        }

        if (app()->environment('local') && WaClick::query()->count() === 0) {
            $sampleClicks = [
                ['source' => 'header', 'days_ago' => 3],
                ['source' => 'hero', 'days_ago' => 2],
                ['source' => 'services', 'days_ago' => 2],
                ['source' => 'header', 'days_ago' => 1],
                ['source' => 'gallery', 'days_ago' => 1],
                ['source' => 'about', 'days_ago' => 0],
            ];

            foreach ($sampleClicks as $click) {
                WaClick::query()->create([
                    'source' => $click['source'],
                    'ip_hash' => hash('sha256', 'demo-'.$click['source']),
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0.0.0',
                    'created_at' => now()->subDays($click['days_ago']),
                ]);
            }
        }
    }
}

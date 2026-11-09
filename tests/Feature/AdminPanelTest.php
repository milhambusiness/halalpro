<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Controllers\AdminController;
use App\Models\Activity;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_require_authentication_and_support_csv_export(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/leads/export')->assertRedirect(route('admin.login'));

        Lead::query()->create([
            'name' => 'Dewi Lestari',
            'business_name' => 'Kue Tradisional Dewi',
            'whatsapp' => '6281398765432',
            'product_type' => 'Makanan/minuman',
            'scheme_interest' => 'Self Declare',
            'message' => 'Siap dokumen NIB',
            'consent_at' => now(),
            'ip_hash' => str_repeat('a', 64),
        ]);

        $loginResponse = $this->post('/admin/login', [
            'email' => config('halalpro.admin_email'),
            'password' => config('halalpro.admin_password'),
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dewi Lestari')
            ->assertSee('Kue Tradisional Dewi')
            ->assertSee('Kelola Galeri Kegiatan')
            ->assertSee('Admin')
            ->assertSee('Ekspor CSV')
            ->assertSee('Total Klik')
            ->assertSee('bg-blue-50 border border-blue-200', false)
            ->assertSee('bg-rose-50', false)
            ->assertSee('bg-emerald-50 border border-emerald-200', false)
            ->assertSee('bg-brand-700', false)
            ->assertDontSee('ADMIN CONTROL')
            ->assertDontSee('Internal Panel')
            ->assertDontSee('Rincian Klik WhatsApp per Sumber')
            ->assertDontSee('mega-menu')
            ->assertDontSee('KONSULTASI GRATIS');

        $csvResponse = $this->get('/admin/leads/export');
        $csvResponse->assertOk();
        $this->assertStringContainsString('Dewi Lestari', $csvResponse->streamedContent());
    }

    public function test_admin_login_page_renders_clean_distraction_free_ui_with_password_toggle(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('Masuk Admin HalalPro');
        $response->assertSee('Email Admin');
        $response->assertSee('Kata Sandi');
        // Eye toggle presence
        $response->assertSee(':type="show ? \'text\' : \'password\'"', false);
        $response->assertSee('Kembali ke Website HalalPro');
        // Ensure public nav and marketing footer are omitted
        $response->assertDontSee('Beranda');
        $response->assertDontSee('KONSULTASI GRATIS');
    }

    public function test_admin_can_manage_activities_crud_upload_and_delete(): void
    {
        // Authenticate as admin
        $this->post('/admin/login', [
            'email' => config('halalpro.admin_email'),
            'password' => config('halalpro.admin_password'),
        ])->assertRedirect(route('admin.dashboard'));

        // View gallery tab
        $galleryViewResponse = $this->get('/admin?tab=gallery');
        $galleryViewResponse->assertOk();
        $galleryViewResponse->assertSee('Kelola Galeri');
        $galleryViewResponse->assertSee('Tabel Dokumentasi Kegiatan');
        $galleryViewResponse->assertSee('Formulir Tambah Dokumentasi Baru');

        // Prepare fake image upload
        $fakeImage = UploadedFile::fake()->image('audit-lapangan.jpg', 800, 600);

        $uploadResponse = $this->post('/admin/activities', [
            'title' => 'Audit Sertifikasi Halal Pabrik Bakso Jaya',
            'place' => 'Cibadak, Kab. Sukabumi',
            'activity_date' => '2026-10-15',
            'caption' => 'Peninjauan lini penggilingan daging dan sanitasi ruangan proses baso halal.',
            'image' => $fakeImage,
        ]);

        $uploadResponse->assertRedirect(route('admin.dashboard', ['tab' => 'gallery']));
        $uploadResponse->assertSessionHas('status', 'Dokumentasi kegiatan berhasil ditambahkan ke galeri.');

        $activity = Activity::query()->where('title', 'Audit Sertifikasi Halal Pabrik Bakso Jaya')->first();
        $this->assertNotNull($activity);
        $this->assertSame('Cibadak, Kab. Sukabumi', $activity->place);
        $this->assertSame('15 Oktober 2026', $activity->activity_date);
        $this->assertStringStartsWith('images/activities/', $activity->image_path);

        // Verify appearance on public /galeri page
        $publicGallery = $this->get('/galeri');
        $publicGallery->assertOk();
        $publicGallery->assertSee('Audit Sertifikasi Halal Pabrik Bakso Jaya');
        $publicGallery->assertSee('Cibadak, Kab. Sukabumi');

        // Delete activity
        $deleteResponse = $this->delete('/admin/activities/'.$activity->id);
        $deleteResponse->assertRedirect(route('admin.dashboard', ['tab' => 'gallery']));
        $deleteResponse->assertSessionHas('status', 'Dokumentasi kegiatan berhasil dihapus.');

        $this->assertNull(Activity::query()->find($activity->id));
    }

    public function test_gallery_activities_table_paginates_at_18_items_per_page(): void
    {
        $this->assertSame(18, AdminController::ACTIVITIES_PER_PAGE);

        $this->post('/admin/login', [
            'email' => config('halalpro.admin_email'),
            'password' => config('halalpro.admin_password'),
        ])->assertRedirect(route('admin.dashboard'));

        // Seed up to 22 activities
        $currentCount = Activity::query()->count();
        $targetCount = 22;
        for ($i = $currentCount + 1; $i <= $targetCount; $i++) {
            Activity::query()->create([
                'title' => "Kegiatan Lapangan #{$i}",
                'place' => 'Sukabumi, Jawa Barat',
                'activity_date' => '2026-11-09',
                'caption' => "Deskripsi pengawasan halal kegiatan nomor {$i}.",
                'image_path' => 'images/foto-1.webp',
                'is_active' => true,
                'sort_order' => 0,
            ]);
        }

        $page1 = $this->get('/admin?tab=gallery');
        $page1->assertOk();
        $page1->assertSee('Kegiatan Lapangan #22');
        $page1->assertSee('gallery-page-btn');
        $page1->assertSee('Halaman berikutnya');
        $page1->assertSee('Halaman sebelumnya');
        $page1->assertSee('act_page=2', false);
        $page1->assertSee('tab=gallery', false);

        $page2 = $this->get('/admin?tab=gallery&act_page=2');
        $page2->assertOk();
        $page2->assertSee('Tabel Dokumentasi Kegiatan');
        $page2->assertSee('gallery-page-btn');
    }
}

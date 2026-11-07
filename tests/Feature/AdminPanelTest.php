<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee('Kue Tradisional Dewi');

        $csvResponse = $this->get('/admin/leads/export');
        $csvResponse->assertOk();
        $this->assertStringContainsString('Dewi Lestari', $csvResponse->streamedContent());
    }
}

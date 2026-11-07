<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\NewLeadSubmitted;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LeadAndWhatsAppFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_lead_is_saved_queued_for_email_and_redirected_to_whatsapp(): void
    {
        Mail::fake();

        $response = $this->post('/lead', [
            'name' => 'Ahmad Fauzi & Rekan',
            'business_name' => 'UMK Berkah #1',
            'whatsapp' => '0812-3456-7890',
            'product_type' => 'Makanan/minuman',
            'scheme_interest' => 'Self Declare',
            'message' => 'Mohon info pendampingan dokumen SJPH.',
            'consent' => '1',
            'utm_source' => 'instagram',
            'utm_medium' => 'social',
            'utm_campaign' => 'oktober_wajib_halal',
            'website_url' => '',
        ]);

        $this->assertDatabaseCount('leads', 1);

        $lead = Lead::query()->firstOrFail();
        $this->assertSame('Ahmad Fauzi & Rekan', $lead->name);
        $this->assertSame('UMK Berkah #1', $lead->business_name);
        $this->assertSame('6281234567890', $lead->whatsapp);
        $this->assertSame('instagram', $lead->utm_source);
        $this->assertNotNull($lead->consent_at);
        $this->assertSame(64, strlen($lead->ip_hash));

        // Form conversion click also logged
        $this->assertDatabaseHas('wa_clicks', [
            'source' => 'form',
        ]);

        Mail::assertQueued(NewLeadSubmitted::class, function (NewLeadSubmitted $mail) use ($lead): bool {
            return $mail->lead->is($lead);
        });

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/6281297697484?text=', $location);
        $this->assertStringContainsString('Ahmad%20Fauzi%20%26%20Rekan', $location);
        $this->assertStringContainsString('UMK%20Berkah%20%231', $location);
    }

    public function test_invalid_lead_submission_returns_indonesian_errors_and_does_not_save(): void
    {
        Mail::fake();

        $response = $this->from('/')->post('/lead', [
            'name' => '',
            'whatsapp' => '12345',
            'product_type' => 'Tidak Valid',
            'scheme_interest' => 'Belum tahu',
        ]);

        $response->assertRedirect('/#penawaran');
        $response->assertSessionHasErrors(['name', 'whatsapp', 'product_type', 'consent']);
        $this->assertDatabaseCount('leads', 0);
        Mail::assertNothingQueued();
    }

    public function test_honeypot_filled_submission_is_not_saved(): void
    {
        Mail::fake();

        $response = $this->post('/lead', [
            'name' => 'Bot Spammer',
            'whatsapp' => '081234567890',
            'product_type' => 'Makanan/minuman',
            'scheme_interest' => 'Self Declare',
            'consent' => '1',
            'website_url' => 'https://spam-link.example',
        ]);

        $response->assertRedirect(route('thank-you'));
        $this->assertDatabaseCount('leads', 0);
        Mail::assertNothingQueued();
    }

    public function test_lead_endpoint_enforces_rate_limiting_throttle(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Pelaku Usaha',
            'whatsapp' => '081234567899',
            'product_type' => 'Makanan/minuman',
            'scheme_interest' => 'Belum tahu',
            'consent' => '1',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/lead', $payload)->assertStatus(302);
        }

        $this->post('/lead', $payload)->assertStatus(429);
    }

    public function test_whatsapp_click_tracking_records_valid_sources_and_rejects_unknown_sources(): void
    {
        foreach (['header', 'hero', 'floating', 'bento', 'layanan', 'layanan-lain'] as $source) {
            $res = $this->get("/wa/{$source}");
            $res->assertRedirect();
            $this->assertStringStartsWith('https://wa.me/6281297697484?text=', (string) $res->headers->get('Location'));
            $this->assertDatabaseHas('wa_clicks', ['source' => $source]);
        }

        $this->assertDatabaseCount('wa_clicks', 6);

        $this->get('/wa/sumber-ilegal')->assertNotFound();
        $this->assertDatabaseCount('wa_clicks', 6);
    }
}

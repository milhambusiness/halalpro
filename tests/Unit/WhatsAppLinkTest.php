<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\WhatsAppLink;
use Tests\TestCase;

class WhatsAppLinkTest extends TestCase
{
    public function test_it_normalizes_various_indonesian_phone_formats(): void
    {
        $this->assertSame('6281297697484', WhatsAppLink::normalizeNumber('081297697484'));
        $this->assertSame('6281297697484', WhatsAppLink::normalizeNumber('+6281297697484'));
        $this->assertSame('6281297697484', WhatsAppLink::normalizeNumber('6281297697484'));
        $this->assertSame('6281297697484', WhatsAppLink::normalizeNumber('+62 812-9769-7484'));
        $this->assertSame('6281297697484', WhatsAppLink::normalizeNumber('006281297697484'));
        $this->assertSame('6281297697484', WhatsAppLink::normalizeNumber('81297697484'));
    }

    public function test_it_encodes_special_characters_and_newlines_in_wa_url(): void
    {
        $message = "Halo Dapur Ibu & Anak #1\nBaris kedua 🎉";
        $url = WhatsAppLink::buildUrl($message, '0812-9769-7484');

        $this->assertStringStartsWith('https://wa.me/6281297697484?text=', $url);
        $this->assertStringContainsString('%26', $url);
        $this->assertStringContainsString('%231', $url);
        $this->assertStringContainsString('%0A', $url);
        $this->assertStringContainsString(rawurlencode('🎉'), $url);
    }

    public function test_it_builds_lead_message_template_with_and_without_optional_fields(): void
    {
        $fullMessage = WhatsAppLink::buildLeadMessage([
            'name' => 'Budi Santoso',
            'business_name' => 'Kopi Sunda',
            'product_type' => 'Makanan/minuman',
            'scheme_interest' => 'Self Declare',
            'message' => 'Punya 4 varian kopi susu.',
        ]);

        $this->assertSame(
            "Halo PT. Halal Pro Indonesia, saya Budi Santoso (Kopi Sunda).\n"
            ."Saya ingin konsultasi sertifikasi halal untuk produk Makanan/minuman.\n"
            ."Jalur yang saya minati: Self Declare.\n"
            .'Punya 4 varian kopi susu.',
            $fullMessage
        );

        $minimalMessage = WhatsAppLink::buildLeadMessage([
            'name' => 'Siti Aminah',
            'business_name' => '',
            'product_type' => 'Kosmetik',
            'scheme_interest' => 'Reguler',
            'message' => '',
        ]);

        $this->assertSame(
            "Halo PT. Halal Pro Indonesia, saya Siti Aminah.\n"
            ."Saya ingin konsultasi sertifikasi halal untuk produk Kosmetik.\n"
            .'Jalur yang saya minati: Reguler.',
            $minimalMessage
        );
    }

    public function test_it_hashes_ip_address_one_way(): void
    {
        $hash = WhatsAppLink::hashIp('203.0.113.42');

        $this->assertSame(64, strlen($hash));
        $this->assertNotSame('203.0.113.42', $hash);
        $this->assertSame($hash, WhatsAppLink::hashIp('203.0.113.42'));
    }
}

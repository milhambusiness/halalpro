<?php

declare(strict_types=1);

namespace App\Services;

class WhatsAppLink
{
    /**
     * Normalize Indonesian/international phone numbers to digits starting with country code (no + and no leading 0).
     */
    public static function normalizeNumber(string $rawNumber): string
    {
        $digits = preg_replace('/\D+/', '', $rawNumber) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    /**
     * Build wa.me URL with RFC 3986 rawurlencoded message text.
     */
    public static function buildUrl(string $message, ?string $targetNumber = null): string
    {
        $configured = $targetNumber ?? (string) config('halalpro.whatsapp_number', '6281297697484');
        $normalized = self::normalizeNumber($configured);

        return 'https://wa.me/'.$normalized.'?text='.rawurlencode($message);
    }

    /**
     * Build pre-filled consultation message from validated lead attributes.
     *
     * @param  array<string, mixed>  $data
     */
    public static function buildLeadMessage(array $data): string
    {
        $name = trim((string) ($data['name'] ?? ''));
        $business = trim((string) ($data['business_name'] ?? ''));
        $product = trim((string) ($data['product_type'] ?? ''));
        $scheme = trim((string) ($data['scheme_interest'] ?? ''));
        $note = trim((string) ($data['message'] ?? ''));

        $identity = $business !== '' ? "{$name} ({$business})" : $name;

        $lines = [
            "Halo PT. Halal Pro Indonesia, saya {$identity}.",
            "Saya ingin konsultasi sertifikasi halal untuk produk {$product}.",
            "Jalur yang saya minati: {$scheme}.",
        ];

        if ($note !== '') {
            $lines[] = $note;
        }

        return implode("\n", $lines);
    }

    /**
     * Hash IP address one-way using application key as HMAC secret.
     */
    public static function hashIp(?string $ip): string
    {
        $key = (string) config('app.key', 'halalpro-fallback-key');

        return hash_hmac('sha256', (string) ($ip ?? '0.0.0.0'), $key);
    }
}

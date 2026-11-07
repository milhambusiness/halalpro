<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\WaClick;
use App\Services\WhatsAppLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WhatsAppRedirectController extends Controller
{
    public function __invoke(Request $request, string $source): RedirectResponse
    {
        /** @var array<int, string> $allowedSources */
        $allowedSources = (array) config('halalpro.allowed_wa_sources', []);

        abort_unless(in_array($source, $allowedSources, true), 404);

        WaClick::query()->create([
            'source' => $source,
            'ip_hash' => WhatsAppLink::hashIp($request->ip()),
            'user_agent' => $request->userAgent() ? substr($request->userAgent(), 0, 512) : null,
            'created_at' => now(),
        ]);

        $scheme = (string) $request->query('scheme', '');
        $service = trim(strip_tags((string) $request->query('service', '')));

        $message = match (true) {
            $scheme === 'self_declare' => (string) __('landing.whatsapp_templates.self_declare'),
            $scheme === 'reguler' => (string) __('landing.whatsapp_templates.reguler'),
            $service !== '' => (string) __('landing.whatsapp_templates.service_prefix', [
                'service' => mb_substr($service, 0, 80),
            ]),
            default => (string) __('landing.whatsapp_templates.generic'),
        };

        return redirect()->away(WhatsAppLink::buildUrl($message));
    }
}

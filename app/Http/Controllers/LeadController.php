<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Mail\NewLeadSubmitted;
use App\Models\Lead;
use App\Models\WaClick;
use App\Services\WhatsAppLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class LeadController extends Controller
{
    public function store(StoreLeadRequest $request): RedirectResponse
    {
        // Honeypot check (FR-06): silently discard bot submissions without writing to DB
        if ($request->filled('website_url')) {
            return redirect()->route('thank-you');
        }

        $validated = $request->validated();
        $ipHash = WhatsAppLink::hashIp($request->ip());
        $userAgent = $request->userAgent() ? substr($request->userAgent(), 0, 512) : null;

        // Persist lead in database BEFORE redirect (FR-04)
        $lead = Lead::query()->create([
            'name' => trim((string) $validated['name']),
            'business_name' => filled($validated['business_name'] ?? null) ? trim((string) $validated['business_name']) : null,
            'whatsapp' => WhatsAppLink::normalizeNumber((string) $validated['whatsapp']),
            'product_type' => (string) $validated['product_type'],
            'scheme_interest' => (string) $validated['scheme_interest'],
            'message' => filled($validated['message'] ?? null) ? trim((string) $validated['message']) : null,
            'consent_at' => now(),
            'utm_source' => $validated['utm_source'] ?? $request->session()->get('utm_source'),
            'utm_medium' => $validated['utm_medium'] ?? $request->session()->get('utm_medium'),
            'utm_campaign' => $validated['utm_campaign'] ?? $request->session()->get('utm_campaign'),
            'ip_hash' => $ipHash,
            'user_agent' => $userAgent,
        ]);

        WaClick::query()->create([
            'source' => 'form',
            'ip_hash' => $ipHash,
            'user_agent' => $userAgent,
            'created_at' => now(),
        ]);

        $adminEmail = (string) config('halalpro.admin_email');
        if ($adminEmail !== '') {
            try {
                Mail::to($adminEmail)->queue(new NewLeadSubmitted($lead));
            } catch (Throwable $e) {
                report($e);
            }
        }

        $messageText = WhatsAppLink::buildLeadMessage($validated);
        $waUrl = WhatsAppLink::buildUrl($messageText);

        $request->session()->put('last_wa_url', $waUrl);

        return redirect()->away($waUrl);
    }
}

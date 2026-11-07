<!-- Desktop Floating WhatsApp Button with Tooltip & Gentle Pulse (FR-02, FR-15) -->
<div class="hidden md:block fixed bottom-6 right-6 z-40">
    <a
        href="{{ route('wa.redirect', ['source' => 'floating']) }}"
        aria-label="{{ __('landing.floating_wa.label') }} — {{ __('landing.floating_wa.tooltip') }}"
        class="floating-wa-anchor group flex items-center gap-3"
    >
        <span class="floating-wa-tooltip rounded-full bg-brand-900 px-3.5 py-1.5 text-xs font-bold text-white shadow-lg">
            {{ __('landing.floating_wa.tooltip') }}
        </span>
        <span class="floating-wa-pulse relative inline-flex size-14 items-center justify-center rounded-full bg-wa text-wa-dark shadow-xl transition-transform duration-200 group-hover:-translate-y-0.5">
            <x-phosphor-whatsapp-logo-fill class="size-7" aria-hidden="true" />
        </span>
    </a>
</div>

<!-- Mobile Sticky Bottom WhatsApp Pill (Mockup Page 6, FR-02, >= 44px touch target) -->
<div class="md:hidden fixed inset-x-0 bottom-0 z-40 px-4 pb-3 pt-2 bg-gradient-to-t from-brand-50 via-brand-50/95 to-transparent pointer-events-none">
    <a
        href="{{ route('wa.redirect', ['source' => 'floating']) }}"
        class="pointer-events-auto btn-wa w-full py-3.5 text-base shadow-xl"
    >
        <x-phosphor-whatsapp-logo-fill class="size-5 shrink-0" aria-hidden="true" />
        <span>{{ __('landing.floating_wa.label') }}</span>
    </a>
</div>

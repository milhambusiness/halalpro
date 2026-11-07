<x-layouts.app
    :title="'Terima Kasih — ' . config('halalpro.company_name')"
    :noindex="true"
>
    <section class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 pt-12 sm:pt-20 pb-12">
        <div class="bento-card glass-blur p-8 sm:p-12 text-center space-y-6">
            <div class="mx-auto inline-flex size-16 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                <x-phosphor-check-circle-duotone class="size-10" aria-hidden="true" />
            </div>

            <div class="space-y-3">
                <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ __('landing.thank_you.eyebrow') }}
                </p>
                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-brand-900">
                    {{ __('landing.thank_you.title') }}
                </h1>
                <p class="text-sm sm:text-base text-brand-900/80 leading-relaxed max-w-xl mx-auto">
                    {{ __('landing.thank_you.description') }}
                </p>
            </div>

            <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3.5">
                <a href="{{ $backupWaUrl }}" class="btn-wa w-full sm:w-auto px-6 py-3.5 text-base">
                    <x-phosphor-whatsapp-logo-fill class="size-5 shrink-0" aria-hidden="true" />
                    <span>{{ __('landing.thank_you.cta_wa') }}</span>
                    <x-phosphor-arrow-up-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                </a>

                <a href="{{ route('home') }}" class="btn-outline-brand w-full sm:w-auto px-6 py-3.5 text-base">
                    <span>{{ __('landing.thank_you.back_home') }}</span>
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>

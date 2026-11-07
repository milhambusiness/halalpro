<footer class="relative z-10 border-t border-brand-200/70 bg-white/60 pb-24 md:pb-10 pt-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-2 max-w-3xl">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm font-semibold text-brand-900">
                    <span>{{ config('halalpro.company_name') }}</span>
                    <span class="text-brand-500" aria-hidden="true">·</span>
                    <span class="inline-flex items-center gap-1 font-normal text-brand-900/80">
                        <x-phosphor-map-pin class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                        <span>{{ config('halalpro.address') }}</span>
                    </span>
                    <span class="text-brand-500" aria-hidden="true">·</span>
                    <a
                        href="mailto:{{ config('halalpro.contact_email') }}"
                        class="inline-flex items-center gap-1 font-medium text-brand-700 hover:text-brand-500 underline decoration-brand-200 underline-offset-4"
                    >
                        <x-phosphor-envelope-simple class="size-4 shrink-0" aria-hidden="true" />
                        <span>{{ config('halalpro.contact_email') }}</span>
                    </a>
                </div>

                <!-- Mandatory Footer Disclaimer (FR-10) -->
                <p class="text-xs sm:text-sm text-brand-900/75 leading-relaxed">
                    {{ __('landing.disclaimer') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-4 text-sm font-semibold">
                <a
                    href="{{ route('privacy') }}"
                    class="min-h-11 inline-flex items-center text-brand-700 hover:text-brand-500 underline decoration-brand-200 underline-offset-4"
                >
                    {{ __('landing.privacy.title') }}
                </a>
                <span class="text-brand-200" aria-hidden="true">|</span>
                <span class="text-xs text-brand-900/60">
                    &copy; {{ date('Y') }} {{ config('halalpro.company_name') }}
                </span>
            </div>
        </div>
    </div>
</footer>

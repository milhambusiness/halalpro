<section
    id="legalitas"
    aria-labelledby="legality-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <article class="bento-card-duotone spotlight-surface reveal-item reveal-hero p-6 sm:p-10 lg:p-12">
        <img
            src="{{ asset('images/building-bg.webp') }}?v={{ @filemtime(public_path('images/building-bg.webp')) ?: 1 }}"
            alt=""
            width="1280"
            height="560"
            loading="lazy"
            decoding="async"
            aria-hidden="true"
            class="absolute inset-0 size-full object-cover object-center select-none pointer-events-none"
        />
        <div class="hero-duotone-scrim" aria-hidden="true"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-end justify-between gap-6 lg:gap-10">
            <div class="max-w-3xl space-y-4">
                <div class="flex flex-wrap items-center gap-3">
                    <h2
                        id="legality-heading"
                        class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-white"
                    >
                        {{ config('halalpro.company_name') }}
                    </h2>

                    @if (filled(config('halalpro.legal.bpjph_reg')))
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 border border-white/25 px-3.5 py-1 text-xs sm:text-sm font-extrabold text-brand-100">
                            <x-phosphor-seal-check-fill class="size-4 text-brand-200 shrink-0" aria-hidden="true" />
                            <span>{{ config('halalpro.legal.bpjph_reg') }}</span>
                        </span>
                    @endif
                </div>

                <p class="text-sm sm:text-base text-white/90 leading-relaxed">
                    {{ __('landing.legality.profile_description') }}
                </p>

                <div class="pt-1 flex flex-wrap items-center gap-2 text-xs font-semibold text-brand-100/90">
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-brand-900/55 border border-white/15 px-3 py-1.5">
                        <x-phosphor-scroll-duotone class="size-4 text-brand-200 shrink-0" aria-hidden="true" />
                        <span>SK Kemenkumham: {{ config('halalpro.legal.ahu_number') }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-brand-900/55 border border-white/15 px-3 py-1.5">
                        <x-phosphor-identification-badge-duotone class="size-4 text-brand-200 shrink-0" aria-hidden="true" />
                        <span>NIB: {{ config('halalpro.legal.nib') }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-brand-900/55 border border-white/15 px-3 py-1.5">
                        <x-phosphor-briefcase-duotone class="size-4 text-brand-200 shrink-0" aria-hidden="true" />
                        <span>KBLI: {{ config('halalpro.legal.kbli') }}</span>
                    </span>
                </div>
            </div>

            <div class="shrink-0">
                <a
                    href="{{ route('about') }}"
                    class="btn-outline-light px-6 py-3 text-sm sm:text-base inline-flex items-center gap-2"
                >
                    <span>{{ __('landing.legality.view_about_cta') }}</span>
                    <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                </a>
            </div>
        </div>
    </article>
</section>

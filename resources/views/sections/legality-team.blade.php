<section
    id="legalitas"
    aria-labelledby="legality-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5">
        <!-- Company Legality Bento Card (7 columns, Mockup Page 2 & 5) -->
        <article class="lg:col-span-7 bento-card spotlight-surface reveal-item stagger-1 p-6 sm:p-9 flex flex-col justify-between gap-6">
            <div class="relative z-10 flex items-start justify-between gap-4">
                <div class="space-y-1.5">
                    <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                        {{ __('landing.legality.eyebrow') }}
                    </p>
                    <h2 id="legality-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
                        {{ config('halalpro.company_name') }}
                    </h2>
                </div>
                <x-icon-morph name="identification-card" size-class="size-11 shrink-0" />
            </div>

            <dl class="relative z-10 space-y-2.5 text-sm sm:text-base text-brand-900/85">
                <div class="flex flex-wrap items-baseline gap-x-2">
                    <dt class="font-semibold text-brand-900">Nomor</dt>
                    <dd>{{ config('halalpro.legal.ahu_number') }}</dd>
                </div>
                <div class="flex flex-wrap items-baseline gap-x-2">
                    <dt class="font-semibold text-brand-900">NIB</dt>
                    <dd>{{ config('halalpro.legal.nib') }}</dd>
                </div>
                <div class="flex flex-wrap items-baseline gap-x-2">
                    <dt class="font-semibold text-brand-900">KBLI</dt>
                    <dd>{{ config('halalpro.legal.kbli') }}</dd>
                </div>
                @if (filled(config('halalpro.legal.bpjph_reg')))
                    <div class="pt-1">
                        <dd class="inline-flex items-center gap-2 rounded-full bg-brand-100 px-3.5 py-1.5 text-xs sm:text-sm font-bold text-brand-700">
                            <x-phosphor-seal-check-duotone class="size-4 shrink-0" aria-hidden="true" />
                            <span>{{ config('halalpro.legal.bpjph_reg') }}</span>
                        </dd>
                    </div>
                @endif
            </dl>
        </article>

        <!-- Consultant Profile Bento Card (5 columns, Mockup Page 2) -->
        <article class="lg:col-span-5 bento-card spotlight-surface reveal-item stagger-2 p-6 sm:p-9 flex flex-col sm:flex-row lg:flex-col xl:flex-row items-start sm:items-center gap-5">
            <div class="relative shrink-0">
                <img
                    src="{{ asset('images/consultant-placeholder.webp') }}?v={{ @filemtime(public_path('images/consultant-placeholder.webp')) ?: 1 }}"
                    alt="{{ config('halalpro.consultant.name') }}"
                    width="112"
                    height="112"
                    loading="lazy"
                    class="size-24 sm:size-28 rounded-3xl object-cover border border-brand-200"
                />
                <span class="absolute -bottom-1.5 -right-1.5 inline-flex size-8 items-center justify-center rounded-full bg-brand-700 text-white shadow-sm">
                    <x-phosphor-user-circle-fill class="size-5" aria-hidden="true" />
                </span>
            </div>

            <div class="relative z-10 space-y-2">
                <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ __('landing.legality.consultant_eyebrow') }}
                </p>
                <h3 class="text-xl sm:text-2xl font-extrabold text-brand-900">
                    {{ config('halalpro.consultant.name') }}
                </h3>
                <p class="text-xs sm:text-sm font-semibold text-brand-700">
                    {{ config('halalpro.consultant.role') }}
                </p>
                <p class="text-xs sm:text-sm text-brand-900/75 leading-relaxed">
                    {{ __('landing.legality.consultant_bio') }}
                </p>
            </div>
        </article>
    </div>
</section>

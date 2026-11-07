@php
    $selfDeclare = (array) __('landing.schemes.self_declare');
    $reguler = (array) __('landing.schemes.reguler');
@endphp

<section aria-labelledby="hero-heading" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-5 sm:pt-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5">
        <!-- Main Hero Bento Card: Purple Duotone Photo (7 columns on desktop, Opsi C) -->
        <div class="lg:col-span-7 bento-card-duotone spotlight-surface p-6 sm:p-10 lg:p-11 flex flex-col justify-between">
            <img
                src="{{ asset('images/hero-bg.webp') }}?v={{ @filemtime(public_path('images/hero-bg.webp')) ?: 1 }}"
                alt=""
                width="1024"
                height="449"
                fetchpriority="high"
                decoding="async"
                aria-hidden="true"
                class="absolute inset-0 size-full object-cover object-[64%_center] select-none pointer-events-none"
            />
            <div class="hero-duotone-scrim" aria-hidden="true"></div>

            <div class="relative z-10 space-y-5">
                <h1
                    id="hero-heading"
                    class="text-3xl sm:text-4xl lg:text-[2.95rem] font-extrabold tracking-tight text-white leading-[1.14]"
                >
                    <span class="block">{{ __('landing.hero.title_main') }}</span>
                    <span class="block text-brand-200 mt-1">{{ __('landing.hero.title_highlight') }}</span>
                </h1>

                <p class="text-base sm:text-lg text-white/90 leading-relaxed max-w-2xl">
                    {{ __('landing.hero.subtitle') }}
                </p>
            </div>

            <div class="relative z-10 mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
                <a
                    href="{{ route('wa.redirect', ['source' => 'hero']) }}"
                    class="btn-wa px-6 py-3.5 text-base"
                >
                    <x-phosphor-whatsapp-logo-fill class="size-5 shrink-0" aria-hidden="true" />
                    <span>{{ __('landing.hero.cta_primary') }}</span>
                    <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                </a>

                <a
                    href="#jalur"
                    @click.prevent="$dispatch('check-schemes')"
                    class="btn-outline-light px-6 py-3.5 text-base"
                >
                    <span>{{ __('landing.hero.cta_secondary') }}</span>
                    <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                </a>
            </div>
        </div>

        <!-- Stacked Scheme Bento Cards: Self Declare & Reguler (5 columns on desktop, Mockup Page 1 & 4) -->
        <div
            id="jalur"
            x-data="schemeExplorer"
            @check-schemes.window="triggerSpotlight()"
            class="lg:col-span-5 grid grid-cols-2 lg:grid-cols-1 gap-3.5 sm:gap-5 scroll-mt-24"
        >
            <!-- JALUR 1: Self Declare -->
            <div
                :class="{ 'is-scheme-highlighted': pulseSelf }"
                class="scheme-card-stage col-span-1"
            >
                <div class="scheme-aura-glow" aria-hidden="true"></div>
                <div class="scheme-light-line" aria-hidden="true"></div>

                <article class="h-full bento-card bento-interactive spotlight-surface p-5 sm:p-7 flex flex-col justify-between">
                    <div class="scheme-surface-sheen" aria-hidden="true"></div>

                    <div class="relative z-10">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-[0.7rem] sm:text-xs font-extrabold tracking-[0.12em] uppercase text-brand-700">
                                    {{ $selfDeclare['badge'] }}
                                </p>
                                <h2 class="mt-1 text-xl sm:text-2xl font-extrabold text-brand-900">
                                    {{ $selfDeclare['title'] }}
                                </h2>
                            </div>
                            <x-icon-morph name="storefront" size-class="size-8 sm:size-10 shrink-0" />
                        </div>

                        <p class="mt-2.5 hidden sm:block text-sm sm:text-base text-brand-900/80 leading-relaxed">
                            {{ $selfDeclare['summary'] }}
                        </p>
                        <p class="mt-2 sm:hidden text-xs text-brand-900/80 leading-relaxed">
                            {{ $selfDeclare['mobile_summary'] }}
                        </p>
                    </div>

                    <!-- Interactive Expandable Criteria (PRD 7.1 Kartu Jalur) -->
                    <div class="relative z-10 mt-4 pt-3 border-t border-brand-200/60">
                        <button
                            type="button"
                            @click="openSelf = !openSelf"
                            :aria-expanded="openSelf ? 'true' : 'false'"
                            aria-controls="scheme-panel-self-declare"
                            class="min-h-11 w-full flex items-center justify-between gap-2 text-left text-xs sm:text-sm font-bold text-brand-700 cursor-pointer"
                        >
                            <span x-text="openSelf ? 'Tutup syarat singkat' : 'Lihat syarat singkat'">Lihat syarat singkat</span>
                            <span class="caret-rotate inline-flex shrink-0" :class="{ 'is-open': openSelf }">
                                <x-phosphor-caret-down-bold class="size-4" aria-hidden="true" />
                            </span>
                        </button>

                        <div
                            id="scheme-panel-self-declare"
                            x-show="openSelf"
                            x-collapse
                            x-cloak
                            class="pt-2 space-y-3"
                        >
                            <ul class="space-y-1.5 text-xs sm:text-sm text-brand-900/85">
                                @foreach ($selfDeclare['criteria'] as $criterion)
                                    <li class="flex items-start gap-2">
                                        <x-phosphor-check-circle-fill class="size-4 text-brand-700 shrink-0 mt-0.5" aria-hidden="true" />
                                        <span>{{ $criterion }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <a
                                href="{{ route('wa.redirect', ['source' => 'bento', 'scheme' => 'self_declare']) }}"
                                class="inline-flex items-center gap-1.5 min-h-11 text-xs sm:text-sm font-extrabold text-brand-700 hover:text-brand-500 underline decoration-brand-300 underline-offset-4"
                            >
                                <span>{{ $selfDeclare['cta'] }}</span>
                                <x-phosphor-arrow-up-right-bold class="size-4 shrink-0" aria-hidden="true" />
                            </a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- JALUR 2: Reguler (Rich Purple Card, Mockup Page 1 & 4) -->
            <div
                :class="{ 'is-scheme-highlighted': pulseReguler }"
                class="scheme-card-stage scheme-card-stage-purple col-span-1"
            >
                <div class="scheme-aura-glow" aria-hidden="true"></div>
                <div class="scheme-light-line" aria-hidden="true"></div>

                <article class="h-full bento-card-purple bento-interactive spotlight-surface p-5 sm:p-7 flex flex-col justify-between">
                    <div class="scheme-surface-sheen" aria-hidden="true"></div>

                    <div class="relative z-10">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-[0.7rem] sm:text-xs font-extrabold tracking-[0.12em] uppercase text-brand-200">
                                    {{ $reguler['badge'] }}
                                </p>
                                <h2 class="mt-1 text-xl sm:text-2xl font-extrabold text-white">
                                    {{ $reguler['title'] }}
                                </h2>
                            </div>
                            <x-icon-morph
                                name="buildings"
                                size-class="size-8 sm:size-10 shrink-0"
                                duotone-class="text-brand-200"
                                fill-class="text-white"
                            />
                        </div>

                        <p class="mt-2.5 hidden sm:block text-sm sm:text-base text-white/90 leading-relaxed">
                            {{ $reguler['summary'] }}
                        </p>
                        <p class="mt-2 sm:hidden text-xs text-white/90 leading-relaxed">
                            {{ $reguler['mobile_summary'] }}
                        </p>
                    </div>

                    <div class="relative z-10 mt-4 pt-3 border-t border-white/20">
                        <button
                            type="button"
                            @click="openReguler = !openReguler"
                            :aria-expanded="openReguler ? 'true' : 'false'"
                            aria-controls="scheme-panel-reguler"
                            class="min-h-11 w-full flex items-center justify-between gap-2 text-left text-xs sm:text-sm font-bold text-white cursor-pointer"
                        >
                            <span x-text="openReguler ? 'Tutup syarat singkat' : 'Lihat syarat singkat'">Lihat syarat singkat</span>
                            <span class="caret-rotate inline-flex shrink-0" :class="{ 'is-open': openReguler }">
                                <x-phosphor-caret-down-bold class="size-4" aria-hidden="true" />
                            </span>
                        </button>

                        <div
                            id="scheme-panel-reguler"
                            x-show="openReguler"
                            x-collapse
                            x-cloak
                            class="pt-2 space-y-3"
                        >
                            <ul class="space-y-1.5 text-xs sm:text-sm text-white/95">
                                @foreach ($reguler['criteria'] as $criterion)
                                    <li class="flex items-start gap-2">
                                        <x-phosphor-check-circle-fill class="size-4 text-brand-200 shrink-0 mt-0.5" aria-hidden="true" />
                                        <span>{{ $criterion }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <a
                                href="{{ route('wa.redirect', ['source' => 'bento', 'scheme' => 'reguler']) }}"
                                class="inline-flex items-center gap-1.5 min-h-11 text-xs sm:text-sm font-extrabold text-white underline decoration-brand-200 underline-offset-4"
                            >
                                <span>{{ $reguler['cta'] }}</span>
                                <x-phosphor-arrow-up-right-bold class="size-4 shrink-0" aria-hidden="true" />
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <!-- Bottom Row Bento Cards: Kewajiban, Pendampingan, Kegiatan Preview (Mockup Page 1 bottom) -->
        <article class="lg:col-span-4 bento-card reveal-item stagger-1 p-6 sm:p-7 flex flex-col justify-between">
            <div class="space-y-2">
                <p class="text-xs font-extrabold tracking-[0.12em] uppercase text-brand-700">
                    {{ __('landing.highlights.obligation.eyebrow') }}
                </p>
                <h2 class="text-lg sm:text-xl font-extrabold text-brand-900 leading-snug">
                    {{ __('landing.highlights.obligation.title') }}
                </h2>
            </div>
            <p class="mt-4 text-xs sm:text-sm font-medium text-brand-900/65">
                {{ __('landing.highlights.obligation.source') }}
            </p>
        </article>

        <article class="lg:col-span-4 bento-card reveal-item stagger-2 p-6 sm:p-7 flex flex-col justify-between">
            <div class="space-y-2">
                <p class="text-xs font-extrabold tracking-[0.12em] uppercase text-brand-700">
                    {{ __('landing.highlights.assistance.eyebrow') }}
                </p>
                <h2 class="text-lg sm:text-xl font-extrabold text-brand-900 leading-snug">
                    {{ __('landing.highlights.assistance.title') }}
                </h2>
            </div>
            <p class="mt-4 text-xs sm:text-sm text-brand-900/70">
                {{ __('landing.highlights.assistance.subtitle') }}
            </p>
        </article>

        <a
            href="#kegiatan"
            class="lg:col-span-4 bento-card bento-interactive activity-card reveal-item stagger-3 relative min-h-44 flex items-end p-5 group"
        >
            <img
                src="{{ asset('images/activity-1.webp') }}?v={{ @filemtime(public_path('images/activity-1.webp')) ?: 1 }}"
                alt="{{ __('landing.highlights.activity_preview.caption') }}"
                width="800"
                height="500"
                loading="lazy"
                class="activity-img absolute inset-0 size-full object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-brand-900/65 via-brand-900/15 to-transparent"></div>
            <div class="relative z-10 w-full flex items-end justify-between gap-3">
                <span class="activity-caption text-sm sm:text-base font-bold text-white">
                    {{ __('landing.highlights.activity_preview.caption') }}
                </span>
                <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-white/90 text-brand-900">
                    <x-phosphor-arrow-up-right-bold class="size-4" aria-hidden="true" />
                </span>
            </div>
        </a>
    </div>

    <!-- Subtle Disclaimer Line Below First Fold Bento (Exact match with Mockup Page 1) -->
    <p class="mt-4 px-1 text-xs sm:text-sm text-brand-900/70">
        {{ __('landing.disclaimer') }}
    </p>
</section>

@php
    $aboutPage = (array) __('landing.about_page');
    $principles = (array) ($aboutPage['principles'] ?? []);
    $paragraphs = (array) ($aboutPage['overview_paragraphs'] ?? []);
@endphp

<x-layouts.app
    :title="$aboutPage['meta_title']"
    :description="$aboutPage['meta_description']"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 space-y-12 sm:space-y-16">
        <!-- Breadcrumb & Hero Section -->
        <section aria-labelledby="about-page-heading" class="bento-card spotlight-surface p-6 sm:p-10 lg:p-12">
            <div class="relative z-10 max-w-3xl space-y-4">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-brand-900/70">
                    <a href="{{ route('home') }}" class="hover:text-brand-700">
                        {{ __('landing.nav.home') }}
                    </a>
                    <x-phosphor-caret-right-bold class="size-3.5 text-brand-500" aria-hidden="true" />
                    <span class="text-brand-700 font-bold">{{ __('landing.nav.about') }}</span>
                </nav>

                <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ $aboutPage['eyebrow'] }}
                </p>

                <h1 id="about-page-heading" class="text-2xl sm:text-4xl lg:text-[2.6rem] font-extrabold tracking-tight text-brand-900 leading-[1.16]">
                    {{ $aboutPage['title'] }}
                </h1>

                <p class="text-sm sm:text-base lg:text-lg text-brand-900/80 leading-relaxed">
                    {{ $aboutPage['subtitle'] }}
                </p>
            </div>
        </section>

        <!-- Company Role Overview & Official Credentials -->
        <section aria-labelledby="overview-heading" class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6">
            <article class="lg:col-span-7 bento-card spotlight-surface p-6 sm:p-9 space-y-4">
                <div class="relative z-10 space-y-4">
                    <h2 id="overview-heading" class="text-xl sm:text-2xl font-extrabold text-brand-900">
                        {{ $aboutPage['overview_title'] }}
                    </h2>

                    @foreach ($paragraphs as $paragraph)
                        <p class="text-sm sm:text-base text-brand-900/80 leading-relaxed">
                            {{ $paragraph }}
                        </p>
                    @endforeach

                    <div class="pt-2 rounded-2xl bg-brand-100/70 p-4 text-xs sm:text-sm text-brand-900/85">
                        <p class="font-bold text-brand-900">Catatan Kelembagaan:</p>
                        <p class="mt-1">{{ __('landing.disclaimer') }}</p>
                    </div>
                </div>
            </article>

            <!-- Official Legality Card -->
            <article class="lg:col-span-5 bento-card-purple spotlight-surface p-6 sm:p-9 flex flex-col justify-between gap-6">
                <div class="relative z-10 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-200">
                                {{ __('landing.legality.eyebrow') }}
                            </p>
                            <h2 class="mt-1 text-xl sm:text-2xl font-extrabold text-white">
                                {{ config('halalpro.company_name') }}
                            </h2>
                        </div>
                        <x-icon-morph
                            name="identification-card"
                            size-class="size-10 shrink-0"
                            duotone-class="text-brand-200"
                            fill-class="text-white"
                        />
                    </div>

                    <dl class="space-y-3 pt-2 border-t border-white/20 text-sm">
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-brand-200">SK Kemenkumham</dt>
                            <dd class="font-semibold text-white mt-0.5">{{ config('halalpro.legal.ahu_number') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-brand-200">Nomor Induk Berusaha (NIB)</dt>
                            <dd class="font-semibold text-white mt-0.5">{{ config('halalpro.legal.nib') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-brand-200">Klasifikasi Baku (KBLI)</dt>
                            <dd class="font-semibold text-white mt-0.5">{{ config('halalpro.legal.kbli') }}</dd>
                        </div>
                    </dl>
                </div>

                @if (filled(config('halalpro.legal.bpjph_reg')))
                    <div class="relative z-10 pt-3 border-t border-white/20">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-xs sm:text-sm font-extrabold text-white">
                            <x-phosphor-seal-check-fill class="size-4 text-brand-200 shrink-0" aria-hidden="true" />
                            <span>{{ config('halalpro.legal.bpjph_reg') }}</span>
                        </span>
                    </div>
                @endif
            </article>
        </section>

        <!-- Service Integrity Principles -->
        <section aria-labelledby="principles-heading" class="space-y-7">
            <div class="max-w-3xl space-y-2">
                <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ $aboutPage['principles_eyebrow'] }}
                </p>
                <h2 id="principles-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
                    {{ $aboutPage['principles_title'] }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
                @foreach ($principles as $principle)
                    <article class="bento-card bento-interactive spotlight-surface p-6 sm:p-7 space-y-4">
                        <div class="relative z-10">
                            <x-icon-morph :name="$principle['icon']" size-class="size-10" />
                        </div>
                        <div class="relative z-10 space-y-2">
                            <h3 class="text-lg font-extrabold text-brand-900">
                                {{ $principle['title'] }}
                            </h3>
                            <p class="text-sm text-brand-900/80 leading-relaxed">
                                {{ $principle['description'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <!-- Consultant Profile & Office Contact Info -->
        <section aria-labelledby="office-contact-heading" class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6">
            <article class="lg:col-span-6 bento-card spotlight-surface p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center gap-5">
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
                    <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900">
                        {{ config('halalpro.consultant.name') }}
                    </h2>
                    <p class="text-xs sm:text-sm font-semibold text-brand-700">
                        {{ config('halalpro.consultant.role') }}
                    </p>
                    <p class="text-xs sm:text-sm text-brand-900/80 leading-relaxed">
                        {{ __('landing.legality.consultant_bio') }}
                    </p>
                </div>
            </article>

            <article class="lg:col-span-6 bento-card spotlight-surface p-6 sm:p-8 flex flex-col justify-between gap-5">
                <div class="relative z-10 space-y-3">
                    <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-700">
                        {{ $aboutPage['office_eyebrow'] }}
                    </p>
                    <h2 id="office-contact-heading" class="text-xl sm:text-2xl font-extrabold text-brand-900">
                        {{ $aboutPage['office_title'] }}
                    </h2>

                    <dl class="space-y-2.5 pt-2 text-sm text-brand-900/85">
                        <div class="flex items-start gap-2.5">
                            <x-phosphor-map-pin-duotone class="size-5 text-brand-700 shrink-0 mt-0.5" aria-hidden="true" />
                            <div>
                                <dt class="font-bold text-brand-900">Alamat</dt>
                                <dd>{{ config('halalpro.address') }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <x-phosphor-envelope-simple-duotone class="size-5 text-brand-700 shrink-0 mt-0.5" aria-hidden="true" />
                            <div>
                                <dt class="font-bold text-brand-900">Surel Resmi</dt>
                                <dd>
                                    <a href="mailto:{{ config('halalpro.contact_email') }}" class="text-brand-700 hover:text-brand-500 underline decoration-brand-200 underline-offset-4">
                                        {{ config('halalpro.contact_email') }}
                                    </a>
                                </dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <x-phosphor-clock-duotone class="size-5 text-brand-700 shrink-0 mt-0.5" aria-hidden="true" />
                            <div>
                                <dt class="font-bold text-brand-900">{{ $aboutPage['office_hours_label'] }}</dt>
                                <dd>{{ $aboutPage['office_hours_value'] }} · {{ $aboutPage['service_area_value'] }}</dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <div class="relative z-10 pt-3 border-t border-brand-200/70 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('home') }}#penawaran"
                        class="btn-outline-brand px-4 py-2.5 text-xs sm:text-sm"
                    >
                        <span>Isi Formulir Konsultasi</span>
                        <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                    </a>
                    <a
                        href="{{ route('services') }}"
                        class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-500 px-2 py-2"
                    >
                        <span>Lihat Rincian Layanan</span>
                        <x-phosphor-arrow-right-bold class="size-4 shrink-0" aria-hidden="true" />
                    </a>
                </div>
            </article>
        </section>
    </div>
</x-layouts.app>

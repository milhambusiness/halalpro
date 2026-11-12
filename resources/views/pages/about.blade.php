@php
    $aboutPage = (array) __('landing.about_page');
    $principles = (array) ($aboutPage['principles'] ?? []);
    $paragraphs = (array) ($aboutPage['overview_paragraphs'] ?? []);
    $portraitPath = 'images/consultant-portrait.webp';
    $portraitUrl = asset($portraitPath) . '?v=' . (@filemtime(public_path($portraitPath)) ?: 1);
    $mapsQuery = urlencode((string) config('halalpro.address'));
@endphp

<x-layouts.app
    :title="$aboutPage['meta_title']"
    :description="$aboutPage['meta_description']"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 space-y-8 sm:space-y-10">
        <!-- Breadcrumb & Clean Hero Section -->
        <section aria-labelledby="about-page-heading" class="bento-card spotlight-surface reveal-item reveal-hero p-6 sm:p-8">
            <div class="relative z-10 max-w-3xl space-y-3">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-brand-900/70">
                    <a href="{{ route('home') }}" class="hover:text-brand-700">
                        {{ __('landing.nav.home') }}
                    </a>
                    <x-phosphor-caret-right-bold class="size-3.5 text-brand-500" aria-hidden="true" />
                    <span class="text-brand-700 font-bold">{{ __('landing.nav.about') }}</span>
                </nav>

                <h1 id="about-page-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900 leading-snug">
                    {{ $aboutPage['title'] }}
                </h1>

                <p class="text-sm sm:text-base text-brand-900/80 leading-relaxed">
                    {{ $aboutPage['subtitle'] }}
                </p>
            </div>
        </section>

        <!-- Executive Split Showcase: Legalities & Company Role + Consultant Full-Bleed Portrait Card -->
        <section aria-labelledby="overview-heading" class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">
            <!-- Left Column: Official Legalities & Company Role Stack (Order 1 & 2 on mobile) -->
            <div class="order-1 lg:order-1 lg:col-span-7 flex flex-col justify-between gap-5 sm:gap-6">
                <!-- 1. Official Legalities Card (Order 1 on mobile, Top on Desktop) -->
                <article class="bento-card-purple spotlight-surface reveal-item reveal-slide-left p-6 sm:p-8 space-y-5">
                    <div class="relative z-10 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-200">
                                {{ __('landing.legality.eyebrow') }}
                            </p>
                            <h2 class="mt-1 text-xl sm:text-2xl font-extrabold text-white">
                                {{ config('halalpro.company_name') }}
                            </h2>
                        </div>

                        @if (filled(config('halalpro.legal.bpjph_reg')))
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 border border-white/25 px-3.5 py-1.5 text-xs sm:text-sm font-extrabold text-white">
                                <x-phosphor-seal-check-fill class="size-4 text-brand-200 shrink-0" aria-hidden="true" />
                                <span>{{ config('halalpro.legal.bpjph_reg') }}</span>
                            </span>
                        @endif
                    </div>

                    <dl class="relative z-10 space-y-2.5 text-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4 rounded-xl bg-white/10 border border-white/15 px-4 py-2.5">
                            <dt class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-200 shrink-0">
                                <x-phosphor-scroll-duotone class="size-4 text-brand-200 shrink-0" aria-hidden="true" />
                                <span>SK Kemenkumham</span>
                            </dt>
                            <dd class="font-bold text-white text-xs sm:text-sm sm:text-right whitespace-nowrap">{{ config('halalpro.legal.ahu_number') }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4 rounded-xl bg-white/10 border border-white/15 px-4 py-2.5">
                            <dt class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-200 shrink-0">
                                <x-phosphor-identification-badge-duotone class="size-4 text-brand-200 shrink-0" aria-hidden="true" />
                                <span>Nomor Induk Berusaha (NIB)</span>
                            </dt>
                            <dd class="font-bold text-white text-xs sm:text-sm sm:text-right whitespace-nowrap">{{ config('halalpro.legal.nib') }}</dd>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4 rounded-xl bg-white/10 border border-white/15 px-4 py-2.5">
                            <dt class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-200 shrink-0">
                                <x-phosphor-briefcase-duotone class="size-4 text-brand-200 shrink-0" aria-hidden="true" />
                                <span>Klasifikasi Baku (KBLI)</span>
                            </dt>
                            <dd class="font-bold text-white text-xs sm:text-sm sm:text-right whitespace-nowrap">{{ config('halalpro.legal.kbli') }}</dd>
                        </div>
                    </dl>
                </article>

                <!-- 2. Company Role Overview (Order 2 on mobile, Bottom of Left Column on Desktop) -->
                <article class="bento-card spotlight-surface reveal-item reveal-slide-left stagger-1 p-6 sm:p-8 space-y-4 flex-1 flex flex-col justify-between">
                    <div class="relative z-10 space-y-3.5">
                        <h2 id="overview-heading" class="text-xl sm:text-2xl font-extrabold text-brand-900">
                            {{ $aboutPage['overview_title'] }}
                        </h2>

                        @foreach ($paragraphs as $paragraph)
                            <p class="text-sm sm:text-base text-brand-900/80 leading-relaxed">
                                {{ $paragraph }}
                            </p>
                        @endforeach
                    </div>

                    <div class="relative z-10 rounded-2xl bg-brand-100/75 border border-brand-200/80 p-4 text-xs sm:text-sm text-brand-900/85 flex items-start gap-3">
                        <x-phosphor-info-duotone class="size-5 text-brand-700 shrink-0 mt-0.5" aria-hidden="true" />
                        <div>
                            <p class="font-bold text-brand-900">Catatan Kelembagaan Resmi</p>
                            <p class="mt-0.5">{{ __('landing.disclaimer') }}</p>
                        </div>
                    </div>
                </article>
            </div>

            <!-- 3. Right Column: Full-Bleed Executive Consultant Portrait Card (Order 3 on mobile, Right on Desktop) -->
            <article class="order-2 lg:order-2 lg:col-span-5 relative min-h-[480px] sm:min-h-[540px] rounded-3xl overflow-hidden shadow-xl border border-brand-700/30 flex flex-col justify-end group bg-brand-900 reveal-item reveal-slide-right stagger-1">
                <img
                    src="{{ $portraitUrl }}"
                    alt="{{ config('halalpro.consultant.name') }}"
                    width="731"
                    height="1024"
                    loading="eager"
                    class="absolute inset-0 size-full object-cover object-top transition-transform duration-500 group-hover:scale-[1.03]"
                />

                <!-- Multi-stop Gradient Overlay to Keep Upper Portrait & 3D Wall Logo Clear -->
                <div
                    aria-hidden="true"
                    class="absolute inset-0 bg-gradient-to-t from-[#1E0324] via-[#3F0A4A]/80 via-40% to-transparent"
                ></div>

                <!-- Consultant Executive Info Overlay -->
                <div class="relative z-10 p-6 sm:p-8 space-y-3">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 backdrop-blur-xs border border-white/25 px-3 py-1 text-[0.7rem] font-extrabold tracking-[0.12em] uppercase text-white">
                        <x-phosphor-seal-check-fill class="size-3.5 text-brand-200 shrink-0" aria-hidden="true" />
                        <span>{{ __('landing.legality.consultant_eyebrow') }}</span>
                    </span>

                    <div>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight leading-snug">
                            {{ config('halalpro.consultant.name') }}
                        </h2>
                        <p class="text-xs sm:text-sm font-bold text-brand-200 mt-0.5">
                            {{ config('halalpro.consultant.role') }}
                        </p>
                    </div>

                    <p class="pt-2.5 border-t border-white/20 text-xs sm:text-sm text-white/90 leading-relaxed">
                        {{ __('landing.legality.consultant_bio') }}
                    </p>
                </div>
            </article>
        </section>

        <!-- Service Integrity Principles (Clean title without eyebrow and without numbering) -->
        <section aria-labelledby="principles-heading" class="space-y-4">
            <h2 id="principles-heading" class="text-xl sm:text-2xl font-extrabold tracking-tight text-brand-900">
                {{ $aboutPage['principles_title'] }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                @foreach ($principles as $principle)
                    @php
                        $staggerClass = 'stagger-' . (($loop->index % 3) + 1);
                    @endphp
                    <article class="bento-card bento-interactive spotlight-surface reveal-item reveal-scale {{ $staggerClass }} p-6 space-y-3">
                        <div class="relative z-10 flex items-center gap-3">
                            <x-icon-morph :name="$principle['icon']" size-class="size-8 shrink-0" />
                            <h3 class="text-base sm:text-lg font-extrabold text-brand-900 leading-snug">
                                {{ $principle['title'] }}
                            </h3>
                        </div>
                        <p class="relative z-10 text-xs sm:text-sm text-brand-900/80 leading-relaxed">
                            {{ $principle['description'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>

        <!-- Unified Office Location & Contact Hub Card (Single cohesive card with pill buttons) -->
        <section aria-labelledby="office-contact-heading" class="bento-card spotlight-surface reveal-item reveal-card p-6 sm:p-8 space-y-6">
            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-brand-200/70 pb-5">
                <div class="space-y-1">
                    <h2 id="office-contact-heading" class="text-xl sm:text-2xl font-extrabold text-brand-900">
                        {{ $aboutPage['office_title'] }}
                    </h2>
                    @if (! empty($aboutPage['office_subtitle']))
                        <p class="text-xs sm:text-sm text-brand-900/80 leading-relaxed">
                            {{ $aboutPage['office_subtitle'] }}
                        </p>
                    @endif
                </div>

                <div class="inline-flex items-center gap-2 rounded-full bg-brand-100/90 border border-brand-200 px-3.5 py-1.5 text-xs font-bold text-brand-800 shrink-0 self-start sm:self-auto">
                    <x-phosphor-clock-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                    <span>{{ $aboutPage['office_hours_label'] }}: {{ $aboutPage['office_hours_value'] }}</span>
                </div>
            </div>

            <!-- 2-Column Balanced Hub: Physical Office vs Digital Communication Channels -->
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
                <!-- Left Column (Fisik): Kantor Operasional (6 cols) -->
                <div class="lg:col-span-6 flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex size-9 items-center justify-center rounded-xl bg-brand-100 text-brand-700 shrink-0">
                                <x-phosphor-map-pin-duotone class="size-5" aria-hidden="true" />
                            </span>
                            <div>
                                <h3 class="text-base font-extrabold text-brand-900">Kantor Operasional</h3>
                                <p class="text-xs text-brand-700 font-semibold">Kabupaten Sukabumi, Jawa Barat</p>
                            </div>
                        </div>

                        <p class="text-xs sm:text-sm text-brand-900/85 leading-relaxed">
                            {{ config('halalpro.address') }}
                        </p>
                    </div>

                    <div class="pt-2">
                        <a
                            href="https://www.google.com/maps/search/?api=1&query={{ $mapsQuery }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-outline-brand min-h-9 px-4 py-1.5 text-xs rounded-full inline-flex items-center gap-1.5 w-fit"
                        >
                            <span>Google Maps</span>
                            <x-phosphor-arrow-up-right-bold class="size-3.5 shrink-0" aria-hidden="true" />
                        </a>
                    </div>
                </div>

                <!-- Right Column (Digital): Saluran Komunikasi Resmi (6 cols) -->
                <div class="lg:col-span-6 lg:border-l lg:border-brand-200/70 lg:pl-8 flex flex-col justify-between gap-4">
                    <div class="space-y-3.5">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex size-9 items-center justify-center rounded-xl bg-brand-100 text-brand-700 shrink-0">
                                <x-phosphor-chat-circle-dots-duotone class="size-5" aria-hidden="true" />
                            </span>
                            <div>
                                <h3 class="text-base font-extrabold text-brand-900">Saluran Komunikasi Resmi</h3>
                                <p class="text-xs text-brand-700 font-semibold">Respon cepat konsultasi dokumen & koordinasi</p>
                            </div>
                        </div>

                        <dl class="space-y-2.5 text-sm">
                            <!-- WhatsApp Channel Row -->
                            <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-brand-50/70 border border-brand-200/70">
                                <div class="flex items-center gap-2.5">
                                    <x-phosphor-whatsapp-logo-duotone class="size-5 text-brand-700 shrink-0" aria-hidden="true" />
                                    <div>
                                        <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-brand-900/60">WhatsApp Layanan</dt>
                                        <dd class="font-extrabold text-brand-900 text-xs sm:text-sm tracking-tight">+{{ substr(config('halalpro.whatsapp_number'), 0, 2) }} {{ substr(config('halalpro.whatsapp_number'), 2, 3) }}-{{ substr(config('halalpro.whatsapp_number'), 5, 4) }}-{{ substr(config('halalpro.whatsapp_number'), 9) }}</dd>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    x-data
                                    data-open-lead-modal
                                    @click="$dispatch('open-lead-modal')"
                                    class="text-xs font-bold text-brand-700 hover:text-brand-900 inline-flex items-center gap-1 shrink-0 px-2.5 py-1 rounded-full hover:bg-brand-100 transition-colors trigger-lead-modal cursor-pointer"
                                    aria-haspopup="dialog"
                                >
                                    <span>Hubungi</span>
                                    <x-phosphor-arrow-right-bold class="size-3 shrink-0" aria-hidden="true" />
                                </button>
                            </div>

                            <!-- Email Channel Row -->
                            <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-brand-50/70 border border-brand-200/70">
                                <div class="flex items-center gap-2.5">
                                    <x-phosphor-envelope-simple-duotone class="size-5 text-brand-700 shrink-0" aria-hidden="true" />
                                    <div>
                                        <dt class="text-[0.68rem] font-bold uppercase tracking-wider text-brand-900/60">Korespondensi Surel</dt>
                                        <dd class="font-extrabold text-brand-900 text-xs sm:text-sm break-all">{{ config('halalpro.contact_email') }}</dd>
                                    </div>
                                </div>
                                <a
                                    href="mailto:{{ config('halalpro.contact_email') }}"
                                    class="text-xs font-bold text-brand-700 hover:text-brand-900 inline-flex items-center gap-1 shrink-0 px-2.5 py-1 rounded-full hover:bg-brand-100 transition-colors"
                                >
                                    <span>Kirim</span>
                                    <x-phosphor-arrow-up-right-bold class="size-3 shrink-0" aria-hidden="true" />
                                </a>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Service Coverage & Bottom Action Bar -->
            <div class="relative z-10 pt-4 border-t border-brand-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-xs sm:text-sm text-brand-900/80">
                    <x-phosphor-globe-hemisphere-east-duotone class="size-5 text-brand-700 shrink-0" aria-hidden="true" />
                    <span><strong class="text-brand-900">{{ $aboutPage['service_area_label'] }}:</strong> {{ $aboutPage['service_area_value'] }}</span>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a
                        href="{{ route('services') }}"
                        class="btn-outline-brand min-h-9 px-4 py-1.5 text-xs sm:text-sm rounded-full inline-flex items-center gap-1.5"
                    >
                        <span>Lihat Rincian Layanan</span>
                        <x-phosphor-arrow-right-bold class="size-3.5 btn-arrow shrink-0" aria-hidden="true" />
                    </a>
                    <button
                        type="button"
                        x-data
                        data-open-lead-modal
                        @click="$dispatch('open-lead-modal')"
                        class="btn-wa trigger-lead-modal min-h-9 px-4 py-1.5 text-xs sm:text-sm rounded-full inline-flex items-center gap-1.5 cursor-pointer"
                        aria-haspopup="dialog"
                    >
                        <x-phosphor-whatsapp-logo-fill class="size-4 shrink-0" aria-hidden="true" />
                        <span>Isi Formulir Penawaran</span>
                    </button>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>

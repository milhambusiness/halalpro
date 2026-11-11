@php
    $reguler = (array) __('landing.schemes.reguler');
    $sdMandiri = (array) __('landing.schemes.self_declare_mandiri');
    $sdFasilitasi = (array) __('landing.schemes.self_declare_fasilitasi');
    $schemesList = [
        'reguler' => $reguler,
        'self_declare_mandiri' => $sdMandiri,
        'self_declare_fasilitasi' => $sdFasilitasi,
    ];
@endphp

<section aria-labelledby="hero-heading" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-5 sm:pt-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5">
        <!-- Main Hero Bento Card: Purple Duotone Photo (7 columns on desktop, Opsi C) -->
        <div class="lg:col-span-7 bento-card-duotone spotlight-surface reveal-item reveal-slide-left p-6 sm:p-10 lg:p-11 flex flex-col justify-between">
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
                    x-data
                    @click.prevent="$dispatch('check-schemes')"
                    class="btn-outline-light px-6 py-3.5 text-base cursor-pointer"
                >
                    <span>{{ __('landing.hero.cta_secondary') }}</span>
                    <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                </a>
            </div>
        </div>

        <!-- Stacked Scheme Bento Cards: Reguler on top, Self Declare Mandiri & Fasilitasi underneath (5 columns on desktop) -->
        <div
            id="jalur"
            x-data="schemeExplorer"
            @check-schemes.window="triggerSpotlight()"
            @keydown.escape.window="closeModal()"
            class="lg:col-span-5 flex flex-col gap-3.5 sm:gap-4 scroll-mt-24 reveal-item reveal-slide-right stagger-1"
        >
            <!-- JALUR 1: Reguler (Full-width Purple Card on top) -->
            <div
                :class="{ 'is-scheme-highlighted': pulseReguler }"
                class="scheme-card-stage scheme-card-stage-purple"
            >
                <div class="scheme-aura-glow" aria-hidden="true"></div>
                <div class="scheme-light-line" aria-hidden="true"></div>

                <article
                    @click="openModal('reguler')"
                    role="button"
                    tabindex="0"
                    @keydown.enter="openModal('reguler')"
                    @keydown.space.prevent="openModal('reguler')"
                    aria-haspopup="dialog"
                    class="h-full bento-card-purple bento-interactive spotlight-surface p-5 sm:p-6 flex flex-col justify-between cursor-pointer group"
                >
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
                                size-class="size-8 sm:size-9 shrink-0"
                                duotone-class="text-brand-200"
                                fill-class="text-white"
                            />
                        </div>

                        <p class="mt-2 text-xs sm:text-sm text-white/90 leading-relaxed">
                            {{ $reguler['summary'] }}
                        </p>
                    </div>

                    <div class="relative z-10 mt-3 pt-2.5 border-t border-white/20 flex items-center justify-between text-xs font-bold text-brand-200 group-hover:text-white transition-colors">
                        <span>Lihat detail skema & syarat</span>
                        <x-phosphor-arrow-up-right-bold class="size-3.5 shrink-0 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" aria-hidden="true" />
                    </div>
                </article>
            </div>

            <!-- JALUR 2 & 3: 2-Column Subgrid underneath Reguler -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-3.5 flex-1">
                <!-- JALUR 2: Self Declare Mandiri -->
                <div
                    :class="{ 'is-scheme-highlighted': pulseSelfMandiri }"
                    class="scheme-card-stage h-full"
                >
                    <div class="scheme-aura-glow" aria-hidden="true"></div>
                    <div class="scheme-light-line" aria-hidden="true"></div>

                    <article
                        @click="openModal('self_declare_mandiri')"
                        role="button"
                        tabindex="0"
                        @keydown.enter="openModal('self_declare_mandiri')"
                        @keydown.space.prevent="openModal('self_declare_mandiri')"
                        aria-haspopup="dialog"
                        class="h-full bento-card bento-interactive spotlight-surface p-4 sm:p-5 flex flex-col justify-between cursor-pointer group"
                    >
                        <div class="scheme-surface-sheen" aria-hidden="true"></div>

                        <div class="relative z-10">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-[0.68rem] sm:text-[0.72rem] font-extrabold tracking-[0.12em] uppercase text-brand-700">
                                        {{ $sdMandiri['badge'] }}
                                    </p>
                                    <h2 class="mt-0.5 text-base sm:text-lg font-extrabold text-brand-900 leading-snug">
                                        {{ $sdMandiri['title'] }}
                                    </h2>
                                </div>
                                <x-icon-morph name="user-check" size-class="size-6 sm:size-7 shrink-0 text-brand-700" />
                            </div>

                            <p class="mt-2 text-xs text-brand-900/80 leading-relaxed">
                                {{ $sdMandiri['summary'] }}
                            </p>
                        </div>

                        <div class="relative z-10 mt-3 pt-2.5 border-t border-brand-200/60 flex items-center justify-between text-xs font-bold text-brand-700 group-hover:text-brand-900 transition-colors">
                            <span>Detail skema</span>
                            <x-phosphor-arrow-up-right-bold class="size-3.5 shrink-0 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" aria-hidden="true" />
                        </div>
                    </article>
                </div>

                <!-- JALUR 3: Self Declare Fasilitasi -->
                <div
                    :class="{ 'is-scheme-highlighted': pulseSelfFasilitasi }"
                    class="scheme-card-stage h-full"
                >
                    <div class="scheme-aura-glow" aria-hidden="true"></div>
                    <div class="scheme-light-line" aria-hidden="true"></div>

                    <article
                        @click="openModal('self_declare_fasilitasi')"
                        role="button"
                        tabindex="0"
                        @keydown.enter="openModal('self_declare_fasilitasi')"
                        @keydown.space.prevent="openModal('self_declare_fasilitasi')"
                        aria-haspopup="dialog"
                        class="h-full bento-card bento-interactive spotlight-surface p-4 sm:p-5 flex flex-col justify-between cursor-pointer group"
                    >
                        <div class="scheme-surface-sheen" aria-hidden="true"></div>

                        <div class="relative z-10">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-[0.68rem] sm:text-[0.72rem] font-extrabold tracking-[0.12em] uppercase text-brand-700">
                                        {{ $sdFasilitasi['badge'] }}
                                    </p>
                                    <h2 class="mt-0.5 text-base sm:text-lg font-extrabold text-brand-900 leading-snug">
                                        {{ $sdFasilitasi['title'] }}
                                    </h2>
                                </div>
                                <x-icon-morph name="hand-coins" size-class="size-6 sm:size-7 shrink-0 text-brand-700" />
                            </div>

                            <p class="mt-2 text-xs text-brand-900/80 leading-relaxed">
                                {{ $sdFasilitasi['summary'] }}
                            </p>
                        </div>

                        <div class="relative z-10 mt-3 pt-2.5 border-t border-brand-200/60 flex items-center justify-between text-xs font-bold text-brand-700 group-hover:text-brand-900 transition-colors">
                            <span>Detail skema</span>
                            <x-phosphor-arrow-up-right-bold class="size-3.5 shrink-0 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" aria-hidden="true" />
                        </div>
                    </article>
                </div>
            </div>

            <!-- Scheme Detail Pop-up Modal (PRD & Revisi 3) -->
            <template x-teleport="body">
                <div
                    x-show="activeModal !== null"
                    x-cloak
                    role="dialog"
                    aria-modal="true"
                    aria-label="Detail skema jalur sertifikasi halal"
                    class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5 lg:p-6 overflow-y-auto"
                >
                    <!-- Scrim / Backdrop -->
                    <div
                        x-show="activeModal !== null"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        @click="closeModal()"
                        class="fixed inset-0 bg-brand-900/65 backdrop-blur-sm cursor-pointer"
                        aria-hidden="true"
                    ></div>

                    <!-- Modal Dialog Card (Looping for each scheme) -->
                    @foreach ($schemesList as $sKey => $scheme)
                        <div
                            x-show="activeModal === '{{ $sKey }}'"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                            @click.stop
                            class="relative z-10 w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-3xl {{ $sKey === 'reguler' ? 'bento-card-purple text-white shadow-2xl' : 'bento-card bg-white text-brand-900 shadow-2xl border border-brand-200/80' }} p-5 sm:p-8 my-auto"
                        >
                            <!-- Close Button -->
                            <button
                                type="button"
                                @click="closeModal()"
                                aria-label="Tutup detail skema"
                                class="absolute top-4 right-4 sm:top-6 sm:right-6 inline-flex size-9 sm:size-10 items-center justify-center rounded-full {{ $sKey === 'reguler' ? 'bg-white/15 hover:bg-white/25 text-white' : 'bg-brand-100 hover:bg-brand-200 text-brand-900' }} transition-colors cursor-pointer"
                            >
                                <x-phosphor-x-bold class="size-4" aria-hidden="true" />
                            </button>

                            <!-- Scheme Header -->
                            <div class="flex items-start justify-between gap-3 pr-10">
                                <div>
                                    <p class="text-xs font-extrabold tracking-[0.14em] uppercase {{ $sKey === 'reguler' ? 'text-brand-200' : 'text-brand-700' }}">
                                        {{ $scheme['badge'] }}
                                    </p>
                                    <h3 class="mt-1 text-xl sm:text-2xl font-extrabold {{ $sKey === 'reguler' ? 'text-white' : 'text-brand-900' }} leading-tight">
                                        {{ $scheme['title'] }}
                                    </h3>
                                </div>
                                <div class="shrink-0">
                                    @if (($scheme['icon'] ?? '') === 'buildings')
                                        <x-icon-morph name="buildings" size-class="size-9 sm:size-10" duotone-class="text-brand-200" fill-class="text-white" />
                                    @elseif (($scheme['icon'] ?? '') === 'user-check')
                                        <x-icon-morph name="user-check" size-class="size-9 sm:size-10" />
                                    @else
                                        <x-icon-morph name="hand-coins" size-class="size-9 sm:size-10" />
                                    @endif
                                </div>
                            </div>

                            <!-- Official Definition Paragraph -->
                            <div class="mt-4 pt-3.5 border-t {{ $sKey === 'reguler' ? 'border-white/20' : 'border-brand-200/70' }}">
                                <p class="text-[0.72rem] sm:text-xs font-extrabold tracking-wider uppercase {{ $sKey === 'reguler' ? 'text-brand-200' : 'text-brand-700' }}">
                                    Definisi & Prosedur Resmi
                                </p>
                                <p class="mt-1.5 text-xs sm:text-sm {{ $sKey === 'reguler' ? 'text-white/90' : 'text-brand-900/85' }} leading-relaxed">
                                    {{ $scheme['definition'] }}
                                </p>
                            </div>

                            <!-- Short Criteria Checklist -->
                            <div class="mt-4 pt-3.5 border-t {{ $sKey === 'reguler' ? 'border-white/20' : 'border-brand-200/70' }} space-y-2">
                                <p class="text-[0.72rem] sm:text-xs font-extrabold tracking-wider uppercase {{ $sKey === 'reguler' ? 'text-brand-200' : 'text-brand-700' }}">
                                    {{ $scheme['criteria_label'] ?? 'Kriteria Utama:' }}
                                </p>
                                <ul class="space-y-2 text-xs sm:text-sm {{ $sKey === 'reguler' ? 'text-white/95' : 'text-brand-900/90' }}">
                                    @foreach ($scheme['criteria'] as $criterion)
                                        <li class="flex items-start gap-2.5">
                                            <x-phosphor-check-circle-fill class="size-4.5 {{ $sKey === 'reguler' ? 'text-brand-200' : 'text-brand-700' }} shrink-0 mt-0.5" aria-hidden="true" />
                                            <span class="leading-snug">{{ $criterion }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- Footer with Pill Button "Selengkapnya" -->
                            <div class="mt-6 pt-4 border-t {{ $sKey === 'reguler' ? 'border-white/20' : 'border-brand-200/70' }} flex items-center justify-between gap-3">
                                <button
                                    type="button"
                                    @click="closeModal()"
                                    class="text-xs sm:text-sm font-semibold {{ $sKey === 'reguler' ? 'text-white/70 hover:text-white' : 'text-brand-900/70 hover:text-brand-900' }} cursor-pointer"
                                >
                                    Tutup
                                </button>

                                <a
                                    href="{{ route('services') }}#skema-{{ str_replace('_', '-', $sKey) }}"
                                    class="{{ $sKey === 'reguler' ? 'btn-outline-light' : 'btn-primary' }} rounded-full px-5 py-2.5 text-xs sm:text-sm font-bold inline-flex items-center gap-2 cursor-pointer shadow-sm hover:scale-105 active:scale-95 transition-transform"
                                >
                                    <span>Selengkapnya</span>
                                    <x-phosphor-arrow-right-bold class="size-3.5 btn-arrow shrink-0" aria-hidden="true" />
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </template>
        </div>

        <!-- Bottom Row Bento Cards: Unified Kewajiban & Pendampingan (8 cols, width of two former cards) + Aktivitas Terbaru Carousel (4 cols) -->
        <article class="lg:col-span-8 bento-card reveal-item reveal-slide-left stagger-1 p-5 sm:p-7 flex flex-col justify-between">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-7 h-full">
                <!-- Column 1: Kewajiban Regulasi -->
                <div class="flex flex-col justify-between gap-3">
                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-extrabold tracking-[0.12em] uppercase text-brand-700">
                            <x-phosphor-scales-duotone class="size-4 shrink-0" aria-hidden="true" />
                            <span>{{ __('landing.highlights.obligation.eyebrow') }}</span>
                        </span>
                        <h2 class="text-base sm:text-xl font-extrabold text-brand-900 leading-snug">
                            {{ __('landing.highlights.obligation.title') }}
                        </h2>
                        <p class="text-xs sm:text-sm text-brand-900/75 leading-relaxed">
                            {{ __('landing.highlights.obligation.description') }}
                        </p>
                    </div>
                    <p class="pt-2.5 border-t border-brand-200/60 text-xs font-semibold text-brand-900/65 flex items-center gap-1.5">
                        <x-phosphor-info-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                        <span>{{ __('landing.highlights.obligation.source') }}</span>
                    </p>
                </div>

                <!-- Column 2: Ruang Lingkup Pendampingan -->
                <div class="pt-4 md:pt-0 border-t md:border-t-0 md:border-l border-brand-200/60 md:pl-7 flex flex-col justify-between gap-3">
                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-extrabold tracking-[0.12em] uppercase text-brand-700">
                            <x-phosphor-shield-check-duotone class="size-4 shrink-0" aria-hidden="true" />
                            <span>{{ __('landing.highlights.assistance.eyebrow') }}</span>
                        </span>
                        <h2 class="text-base sm:text-xl font-extrabold text-brand-900 leading-snug">
                            {{ __('landing.highlights.assistance.title') }}
                        </h2>
                        <p class="text-xs sm:text-sm text-brand-900/75 leading-relaxed">
                            {{ __('landing.highlights.assistance.description') }}
                        </p>
                    </div>
                    <p class="pt-2.5 border-t border-brand-200/60 text-xs font-semibold text-brand-900/65 flex items-center gap-1.5">
                        <x-phosphor-clock-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                        <span>{{ __('landing.highlights.assistance.subtitle') }}</span>
                    </p>
                </div>
            </div>
        </article>

        <!-- Airbnb-Style Horizontal Carousel Bento Card (5 Latest Square Documentation Cards + Popover) -->
        @php
            $latestDocs = $latestDocs ?? array_slice((array) __('landing.gallery_page.items'), 0, 5);
        @endphp
        <article
            id="kegiatan"
            x-data="activityCarousel"
            @keydown.escape.window="closePopover()"
            class="lg:col-span-4 bento-card reveal-item reveal-slide-right stagger-2 p-5 sm:p-6 flex flex-col justify-between gap-3"
        >
            <!-- Top Row: Eyebrow Title on Left + Carousel Nav Arrows on Far Right -->
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-extrabold tracking-[0.12em] uppercase text-brand-700">
                    {{ __('landing.highlights.activity_preview.eyebrow') }}
                </p>

                <div class="flex items-center gap-1.5 shrink-0">
                    <button
                        type="button"
                        @click="scrollTrack(-1)"
                        :disabled="!canScrollPrev"
                        aria-label="{{ __('landing.highlights.activity_preview.prev_label') }}"
                        class="carousel-nav-btn cursor-pointer"
                    >
                        <x-phosphor-caret-left-bold class="size-3.5" aria-hidden="true" />
                    </button>

                    <button
                        type="button"
                        @click="scrollTrack(1)"
                        :disabled="!canScrollNext"
                        aria-label="{{ __('landing.highlights.activity_preview.next_label') }}"
                        class="carousel-nav-btn cursor-pointer"
                    >
                        <x-phosphor-caret-right-bold class="size-3.5" aria-hidden="true" />
                    </button>
                </div>
            </div>

            <!-- Middle Row: Horizontal Scroll Track (5 Square Documentation Cards: Photo + Title Only) -->
            <div
                x-ref="track"
                @scroll.passive="updateArrows()"
                @resize.window.passive="updateArrows()"
                class="carousel-track-no-scrollbar flex items-stretch gap-3 overflow-x-auto snap-x snap-mandatory scroll-smooth"
            >
                @foreach ($latestDocs as $docIndex => $docItem)
                    @php
                        $docImgPath = $docItem['image'] ?? 'images/activity-' . (($docIndex % 3) + 1) . '.webp';
                        $docImgUrl = asset($docImgPath) . '?v=' . (@filemtime(public_path($docImgPath)) ?: 1);
                        $popoverPayload = [
                            'src' => $docImgUrl,
                            'title' => $docItem['title'],
                            'caption' => $docItem['caption'],
                            'place' => $docItem['place'],
                            'date' => $docItem['date'],
                        ];
                    @endphp
                    <button
                        type="button"
                        @click="openPopover(@js($popoverPayload))"
                        class="carousel-square-card snap-start shrink-0 w-34 sm:w-36 aspect-square rounded-2xl relative overflow-hidden border border-brand-200/70 bg-brand-100 text-left cursor-pointer focus-visible:outline-2 focus-visible:outline-brand-500"
                    >
                        <img
                            src="{{ $docImgUrl }}"
                            alt="{{ $docItem['title'] }}"
                            width="320"
                            height="320"
                            loading="lazy"
                            class="carousel-square-img absolute inset-0 size-full object-cover"
                        />
                        <span
                            aria-hidden="true"
                            class="absolute inset-0 bg-gradient-to-t from-brand-900/90 via-brand-900/30 to-transparent"
                        ></span>

                        <!-- Badge Tanggal Pelaksanaan di Pojok Kanan Atas -->
                        <span class="carousel-date-badge">{{ \App\Support\ShortDate::indonesian($docItem['date']) }}</span>

                        <span class="relative z-10 h-full w-full p-2.5 flex items-end">
                            <span class="text-xs font-bold text-white leading-snug line-clamp-2">
                                {{ $docItem['title'] }}
                            </span>
                        </span>
                    </button>
                @endforeach
            </div>

            <!-- Bottom Row: Pill Navigation Button to /galeri -->
            <div class="pt-3 border-t border-brand-200/60 flex items-center justify-end">
                <a
                    href="{{ route('gallery') }}"
                    class="btn-outline-brand min-h-9 px-4 py-1.5 text-xs sm:text-sm"
                >
                    <span>{{ __('landing.highlights.activity_preview.action') }}</span>
                    <x-phosphor-arrow-right-bold class="size-3.5 btn-arrow shrink-0" aria-hidden="true" />
                </a>
            </div>

            <!-- Click-Anywhere-to-Close Documentation Detail Popup Popover -->
            <template x-teleport="body">
                <div
                    x-show="activeItem !== null"
                    x-cloak
                    role="dialog"
                    aria-modal="true"
                    aria-label="Detail dokumentasi kegiatan"
                    @click="closePopover()"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-brand-900/65 cursor-pointer"
                >
                    <div
                        x-show="activeItem !== null"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="glass-dropdown-panel rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl"
                    >
                        <div class="relative aspect-[16/10] bg-brand-900">
                            <img
                                :src="activeItem ? activeItem.src : ''"
                                :alt="activeItem ? activeItem.title : ''"
                                class="size-full object-cover"
                            />
                            <span class="absolute top-3 right-3 inline-flex size-9 items-center justify-center rounded-full bg-white/90 text-brand-900 shadow-xs">
                                <x-phosphor-x-bold class="size-4" aria-hidden="true" />
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 space-y-3.5">
                            <div class="space-y-1.5">
                                <h3 class="min-h-[3.1rem] sm:min-h-[3.45rem] text-lg sm:text-xl font-extrabold text-brand-900 leading-snug" x-text="activeItem ? activeItem.title : ''"></h3>
                                <p class="min-h-[3.7rem] sm:min-h-[4.3rem] text-xs sm:text-sm text-brand-900/80 leading-relaxed" x-text="activeItem ? activeItem.caption : ''"></p>
                            </div>

                            <div class="pt-3 border-t border-brand-200/70 flex flex-wrap items-center justify-between gap-2 text-xs font-semibold text-brand-900/80">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-phosphor-map-pin-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                                    <span x-text="activeItem ? activeItem.place : ''"></span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-phosphor-calendar-blank-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                                    <span x-text="activeItem ? activeItem.date : ''"></span>
                                </span>
                            </div>

                            <div class="pt-2.5 border-t border-brand-200/60 min-h-[3.25rem] flex items-center justify-between gap-3">
                                <span class="text-[0.72rem] font-medium text-brand-900/60">
                                    {{ __('landing.highlights.activity_preview.close_hint') }}
                                </span>
                                <a
                                    href="{{ route('gallery') }}"
                                    @click.stop
                                    class="btn-outline-brand min-h-9 px-4 py-1.5 text-xs sm:text-sm"
                                >
                                    <span>{{ __('landing.highlights.activity_preview.action') }}</span>
                                    <x-phosphor-arrow-right-bold class="size-3.5 btn-arrow shrink-0" aria-hidden="true" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </article>
    </div>

    <!-- Subtle Disclaimer Line Below First Fold Bento (Exact match with Mockup Page 1) -->
    <p class="mt-4 px-1 text-xs sm:text-sm text-brand-900/70">
        {{ __('landing.disclaimer') }}
    </p>
</section>

@php
    $galleryPage = (array) __('landing.gallery_page');
@endphp

<x-layouts.app
    :title="$galleryPage['meta_title']"
    :description="$galleryPage['meta_description']"
>
    <div
        x-data="activityCarousel"
        @keydown.escape.window="closePopover()"
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 space-y-8 sm:space-y-10"
    >
        <!-- Breadcrumb & Hero Section (Compact & Well-proportioned) -->
        <section aria-labelledby="gallery-page-heading" class="bento-card spotlight-surface reveal-item reveal-hero p-6 sm:p-8 space-y-5">
            <div class="relative z-10 max-w-3xl space-y-3">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-brand-900/70">
                    <a href="{{ route('home') }}" class="hover:text-brand-700">
                        {{ __('landing.nav.home') }}
                    </a>
                    <x-phosphor-caret-right-bold class="size-3.5 text-brand-500" aria-hidden="true" />
                    <span class="text-brand-700 font-bold">{{ __('landing.nav.gallery') }}</span>
                </nav>

                <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ $galleryPage['eyebrow'] }}
                </p>

                <h1 id="gallery-page-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900 leading-snug">
                    {{ $galleryPage['title'] }}
                </h1>

                <p class="text-sm sm:text-base text-brand-900/80 leading-relaxed">
                    {{ $galleryPage['subtitle'] }}
                </p>
            </div>

            <!-- Professional Summary Metrics Row -->
            <div class="pt-4 border-t border-brand-200/70 flex flex-wrap items-center gap-2.5 sm:gap-3 text-xs sm:text-sm font-semibold text-brand-900/80">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-100/80 px-3 py-1 text-brand-800">
                    <x-phosphor-images-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                    <span>8 Dokumentasi Terverifikasi</span>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-100/80 px-3 py-1 text-brand-800">
                    <x-phosphor-map-pin-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                    <span>Sukabumi & Lebak</span>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-100/80 px-3 py-1 text-brand-800">
                    <x-phosphor-seal-check-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                    <span>Audit SPPG, Restoran & UMKM</span>
                </span>
            </div>
        </section>

        <!-- Photo Grid: square cards (6 per row desktop, 2 per row mobile), paginated -->
        <section id="dokumentasi" aria-label="Daftar dokumentasi kegiatan" class="scroll-mt-28 space-y-8">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
                @foreach ($photos as $item)
                    @php
                        $imgPath = $item['image'] ?? 'images/activity-1.webp';
                        $imgUrl = asset($imgPath) . '?v=' . (@filemtime(public_path($imgPath)) ?: 1);
                        $staggerClass = 'stagger-' . (($loop->index % 6) + 1);
                    @endphp
                    <button
                        type="button"
                        @click="openPopover({{ $loop->index }})"
                        aria-haspopup="dialog"
                        class="carousel-square-card aspect-square rounded-2xl relative overflow-hidden border border-brand-200/70 bg-brand-100 text-left cursor-pointer focus-visible:outline-2 focus-visible:outline-brand-500 hover:border-brand-400 hover:shadow-md transition-all reveal-item reveal-scale {{ $staggerClass }}"
                    >
                        <img
                            src="{{ $imgUrl }}"
                            alt="{{ $item['title'] }}"
                            width="320"
                            height="320"
                            loading="{{ $loop->index < 6 ? 'eager' : 'lazy' }}"
                            class="carousel-square-img absolute inset-0 size-full object-cover"
                        />
                        <span
                            aria-hidden="true"
                            class="absolute inset-0 bg-gradient-to-t from-brand-900/90 via-brand-900/30 to-transparent"
                        ></span>

                        <span class="carousel-date-badge">{{ \App\Support\ShortDate::indonesian($item['date']) }}</span>

                        <span class="relative z-10 h-full w-full p-2.5 flex items-end">
                            <span class="text-xs font-bold text-white leading-snug line-clamp-2">
                                {{ $item['title'] }}
                            </span>
                        </span>
                    </button>
                @endforeach
            </div>

            @php
                $current = $photos->currentPage();
                $last = $photos->lastPage();
                $pages = collect([1, $last])
                    ->merge(range(max(1, $current - 1), min($last, $current + 1)))
                    ->unique()
                    ->sort()
                    ->values();
            @endphp
            <nav aria-label="Paginasi galeri" class="flex flex-col items-center gap-3 reveal-item reveal-card">
                <ul class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2">
                    <li>
                        @if ($photos->onFirstPage())
                            <span class="gallery-page-btn" aria-disabled="true">
                                <x-phosphor-caret-left-bold class="size-3.5 shrink-0" aria-hidden="true" />
                            </span>
                        @else
                            <a href="{{ $photos->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="gallery-page-btn">
                                <x-phosphor-caret-left-bold class="size-3.5 shrink-0" aria-hidden="true" />
                            </a>
                        @endif
                    </li>

                    @foreach ($pages as $i => $p)
                        @if ($i > 0 && $p - $pages[$i - 1] > 1)
                            <li aria-hidden="true" class="px-1 text-brand-900/50 font-bold">…</li>
                        @endif
                        <li>
                            @if ($p === $current)
                                <span aria-current="page" class="gallery-page-btn is-active">{{ $p }}</span>
                            @else
                                <a href="{{ $photos->url($p) }}" aria-label="Halaman {{ $p }}" class="gallery-page-btn">{{ $p }}</a>
                            @endif
                        </li>
                    @endforeach

                    <li>
                        @if ($photos->hasMorePages())
                            <a href="{{ $photos->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="gallery-page-btn">
                                <x-phosphor-caret-right-bold class="size-3.5 shrink-0" aria-hidden="true" />
                            </a>
                        @else
                            <span class="gallery-page-btn" aria-disabled="true">
                                <x-phosphor-caret-right-bold class="size-3.5 shrink-0" aria-hidden="true" />
                            </span>
                        @endif
                    </li>
                </ul>
            </nav>
        </section>
        <!-- Centralized Bottom Consultation Banner (Action-oriented & Professional) -->
        <section aria-labelledby="gallery-cta-heading" class="bento-card-purple spotlight-surface p-6 sm:p-8 lg:p-9 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="relative z-10 max-w-2xl space-y-2">
                <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-200">
                    {{ $galleryPage['cta_banner_eyebrow'] }}
                </p>
                <h2 id="gallery-cta-heading" class="text-xl sm:text-2xl font-extrabold text-white leading-snug">
                    {{ $galleryPage['cta_banner_title'] }}
                </h2>
                <p class="text-sm sm:text-base text-white/90 leading-relaxed">
                    {{ $galleryPage['cta_banner_subtitle'] }}
                </p>
            </div>

            <div class="relative z-10 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                <a
                    href="{{ route('services') }}"
                    class="btn-outline-light px-5 py-3 text-sm sm:text-base"
                >
                    <span>{{ $galleryPage['cta_services'] }}</span>
                    <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                </a>
                <button
                    type="button"
                    x-data
                    data-open-lead-modal
                    @click="$dispatch('open-lead-modal')"
                    class="btn-wa trigger-lead-modal px-5 py-3 text-sm sm:text-base cursor-pointer"
                    aria-haspopup="dialog"
                >
                    <x-phosphor-whatsapp-logo-fill class="size-5 shrink-0" aria-hidden="true" />
                    <span>{{ $galleryPage['cta_wa'] }}</span>
                </button>
            </div>
        </section>

        <!-- Detail popup (same layout as homepage carousel popover), teleported to body to sit above the sticky header -->
        <template x-teleport="body">
            <div
                x-show="activeIndex !== null"
                x-cloak
                role="dialog"
                aria-modal="true"
                aria-label="Detail dokumentasi kegiatan"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
            >
                <!-- Scrim / Backdrop -->
                <div
                    x-show="activeIndex !== null"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @click="closePopover()"
                    class="fixed inset-0 bg-brand-900/65 backdrop-blur-xs cursor-pointer"
                    aria-hidden="true"
                ></div>

                @foreach ($photos as $item)
                    @php
                        $imgPath = $item['image'] ?? 'images/activity-1.webp';
                        $imgUrl = asset($imgPath) . '?v=' . (@filemtime(public_path($imgPath)) ?: 1);
                    @endphp
                    <div
                        x-show="activeIndex === {{ $loop->index }}"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        @click="closePopover()"
                        class="relative z-10 w-full max-w-md rounded-3xl bg-white border border-brand-200/90 overflow-hidden shadow-2xl cursor-pointer"
                    >
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-brand-900">
                            <img
                                src="{{ $imgUrl }}"
                                alt="{{ $item['title'] }}"
                                width="800"
                                height="500"
                                loading="lazy"
                                decoding="async"
                                class="absolute inset-0 size-full object-cover"
                            />
                            <span aria-hidden="true" class="absolute top-3 right-3 z-10 inline-flex size-9 items-center justify-center rounded-full bg-white/90 text-brand-900 shadow-xs">
                                <x-phosphor-x-bold class="size-4" aria-hidden="true" />
                            </span>
                        </div>

                        <div class="p-4 sm:p-5 space-y-3">
                            <div class="space-y-1.5">
                                <h3 class="min-h-[2.75rem] sm:min-h-[3.1rem] text-base sm:text-lg font-extrabold text-brand-900 leading-snug">
                                    {{ $item['title'] }}
                                </h3>
                                <p class="min-h-[3.6rem] sm:min-h-[4rem] text-xs sm:text-sm text-brand-900/80 leading-relaxed">
                                    {{ $item['caption'] }}
                                </p>
                            </div>

                            <div class="pt-2.5 border-t border-brand-200/70 flex flex-wrap items-center justify-between gap-2 text-xs font-semibold text-brand-900/80">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-phosphor-map-pin-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                                    <span>{{ $item['place'] }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-phosphor-calendar-blank-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                                    <span>{{ $item['date'] }}</span>
                                </span>
                            </div>

                            <div class="pt-2 border-t border-brand-200/60 min-h-[2.75rem] flex items-center justify-center">
                                <span class="text-[0.72rem] font-medium text-brand-900/60">
                                    {{ __('landing.highlights.activity_preview.close_hint') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </template>
    </div>
</x-layouts.app>

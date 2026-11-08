@php
    $galleryPage = (array) __('landing.gallery_page');
    $items = (array) ($galleryPage['items'] ?? []);
@endphp

<x-layouts.app
    :title="$galleryPage['meta_title']"
    :description="$galleryPage['meta_description']"
>
    <div
        x-data="{
            activeItem: null,
            openLightbox(item) {
                this.activeItem = item;
            },
            closeLightbox() {
                this.activeItem = null;
            }
        }"
        @keydown.escape.window="closeLightbox()"
        class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 space-y-12 sm:space-y-16"
    >
        <!-- Breadcrumb & Hero Section -->
        <section aria-labelledby="gallery-page-heading" class="bento-card spotlight-surface p-6 sm:p-10 lg:p-12">
            <div class="relative z-10 max-w-3xl space-y-4">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-brand-900/70">
                    <a href="{{ route('home') }}" class="hover:text-brand-700">
                        {{ __('landing.nav.home') }}
                    </a>
                    <x-phosphor-caret-right-bold class="size-3.5 text-brand-500" aria-hidden="true" />
                    <span class="text-brand-700 font-bold">{{ __('landing.nav.gallery') }}</span>
                </nav>

                <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ $galleryPage['eyebrow'] }}
                </p>

                <h1 id="gallery-page-heading" class="text-2xl sm:text-4xl lg:text-[2.6rem] font-extrabold tracking-tight text-brand-900 leading-[1.16]">
                    {{ $galleryPage['title'] }}
                </h1>

                <p class="text-sm sm:text-base lg:text-lg text-brand-900/80 leading-relaxed">
                    {{ $galleryPage['subtitle'] }}
                </p>
            </div>
        </section>

        <!-- Unified Documentation Grid (Photo, Short Description, Place & Date) -->
        <section aria-label="Daftar dokumentasi kegiatan" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            @foreach ($items as $idx => $item)
                @php
                    $imgNumber = ($idx % 3) + 1;
                    $imgPath = $item['image'] ?? "images/activity-{$imgNumber}.webp";
                    $imgUrl = asset($imgPath) . '?v=' . (@filemtime(public_path($imgPath)) ?: 1);
                    $lightboxData = [
                        'src' => $imgUrl,
                        'title' => $item['title'],
                        'caption' => $item['caption'],
                        'place' => $item['place'],
                        'date' => $item['date'],
                    ];
                @endphp
                <article class="bento-card bento-interactive activity-card flex flex-col overflow-hidden">
                    <button
                        type="button"
                        @click="openLightbox(@js($lightboxData))"
                        class="relative aspect-[16/10] w-full overflow-hidden bg-brand-100 text-left cursor-pointer group"
                    >
                        <img
                            src="{{ $imgUrl }}"
                            alt="{{ $item['title'] }}"
                            width="800"
                            height="500"
                            loading="{{ $idx < 3 ? 'eager' : 'lazy' }}"
                            class="activity-img size-full object-cover"
                        />
                        <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-full bg-brand-900/75 px-3 py-1.5 text-xs font-bold text-white opacity-0 group-hover:opacity-100 transition-opacity">
                            <x-phosphor-magnifying-glass-bold class="size-3.5" aria-hidden="true" />
                            <span>Perbesar foto</span>
                        </span>
                    </button>

                    <div class="relative z-10 p-5 sm:p-6 flex-1 flex flex-col justify-between gap-5">
                        <div class="space-y-2.5">
                            <h2 class="text-lg sm:text-xl font-extrabold text-brand-900 leading-snug">
                                {{ $item['title'] }}
                            </h2>
                            <p class="text-sm text-brand-900/80 leading-relaxed">
                                {{ $item['caption'] }}
                            </p>
                        </div>

                        <dl class="pt-3.5 border-t border-brand-200/70 grid grid-cols-1 gap-2 text-xs sm:text-sm font-semibold text-brand-900/80">
                            <div class="flex items-center gap-2">
                                <dt class="sr-only">Tempat</dt>
                                <x-phosphor-map-pin-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                                <dd>{{ $item['place'] }}</dd>
                            </div>
                            <div class="flex items-center gap-2">
                                <dt class="sr-only">Tanggal</dt>
                                <x-phosphor-calendar-blank-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                                <dd>{{ $item['date'] }}</dd>
                            </div>
                        </dl>
                    </div>
                </article>
            @endforeach
        </section>

        <!-- Centralized Bottom Consultation Banner -->
        <section aria-labelledby="gallery-cta-heading" class="bento-card-purple spotlight-surface p-6 sm:p-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="relative z-10 max-w-2xl space-y-2">
                <h2 id="gallery-cta-heading" class="text-xl sm:text-2xl font-extrabold text-white leading-snug">
                    {{ $galleryPage['cta_banner_title'] }}
                </h2>
                <p class="text-sm sm:text-base text-white/90 leading-relaxed">
                    {{ $galleryPage['cta_banner_subtitle'] }}
                </p>
            </div>

            <div class="relative z-10 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                <a
                    href="{{ route('home') }}#penawaran"
                    class="btn-outline-light px-5 py-3 text-sm sm:text-base"
                >
                    <span>{{ $galleryPage['cta_form'] }}</span>
                    <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                </a>
                <a
                    href="{{ route('wa.redirect', ['source' => 'bento']) }}"
                    class="btn-wa px-5 py-3 text-sm sm:text-base"
                >
                    <x-phosphor-whatsapp-logo-fill class="size-5 shrink-0" aria-hidden="true" />
                    <span>{{ $galleryPage['cta_wa'] }}</span>
                </a>
            </div>
        </section>

        <!-- Accessible Lightbox Modal -->
        <div
            x-show="activeItem !== null"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-label="Pratinjau foto dokumentasi"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-brand-900/75"
            @click.self="closeLightbox()"
        >
            <div class="glass-dropdown-panel rounded-3xl max-w-3xl w-full overflow-hidden shadow-2xl">
                <div class="relative aspect-[16/10] bg-brand-900">
                    <img
                        :src="activeItem ? activeItem.src : ''"
                        :alt="activeItem ? activeItem.title : ''"
                        class="size-full object-contain"
                    />
                    <button
                        type="button"
                        @click="closeLightbox()"
                        aria-label="Tutup pratinjau foto"
                        class="absolute top-3.5 right-3.5 inline-flex size-10 items-center justify-center rounded-full bg-white/90 text-brand-900 hover:bg-white cursor-pointer"
                    >
                        <x-phosphor-x-bold class="size-5" aria-hidden="true" />
                    </button>
                </div>

                <div class="p-5 sm:p-6 space-y-3">
                    <h3 class="text-lg sm:text-xl font-extrabold text-brand-900" x-text="activeItem ? activeItem.title : ''"></h3>
                    <p class="text-sm text-brand-900/80 leading-relaxed" x-text="activeItem ? activeItem.caption : ''"></p>
                    <div class="pt-3 border-t border-brand-200/70 flex flex-wrap items-center gap-4 text-xs sm:text-sm font-semibold text-brand-700">
                        <span class="inline-flex items-center gap-1.5">
                            <x-phosphor-map-pin-duotone class="size-4 shrink-0" aria-hidden="true" />
                            <span x-text="activeItem ? activeItem.place : ''"></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-phosphor-calendar-blank-duotone class="size-4 shrink-0" aria-hidden="true" />
                            <span x-text="activeItem ? activeItem.date : ''"></span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

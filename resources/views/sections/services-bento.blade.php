@php
    $services = (array) __('landing.services.items');
    $otherServices = (array) __('landing.other_services.items');
@endphp

<section
    id="layanan"
    aria-labelledby="services-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <!-- Section Heading: LAYANAN + Subtitle Paragraf -->
    <div class="max-w-3xl space-y-2 mb-6 sm:mb-8">
        <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
            {{ __('landing.services.eyebrow') }}
        </p>
        <h2 id="services-heading" class="text-2xl sm:text-4xl font-extrabold tracking-tight text-brand-900">
            {{ __('landing.services.title') }}
        </h2>
        <p class="text-sm sm:text-base text-brand-900/75 leading-relaxed">
            {{ __('landing.services.subtitle') }}
        </p>
    </div>

    <!-- Plain White Giant Bento Card (Clean, Polos & Elegan) -->
    <div class="bento-card bg-white p-6 sm:p-8 lg:p-10 shadow-xl border border-brand-200/70 reveal-item reveal-card">
        <!-- Bagian 1: Layanan Utama (Horizontal 3 Layanan per Baris di Desktop) -->
        <div>
            <div class="flex items-center gap-2 pb-3 mb-5 border-b border-brand-200/70">
                <span class="inline-flex size-6 items-center justify-center rounded-full bg-brand-100 text-brand-700 text-xs font-black">1</span>
                <h3 class="text-sm sm:text-base font-extrabold tracking-wider uppercase text-brand-900">
                    {{ __('landing.services.halal_heading') }}
                </h3>
            </div>

            <!-- Grid 3 Kolom Horizontal untuk 7 Layanan Utama -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4">
                @foreach ($services as $index => $service)
                    @php
                        $staggerClass = 'stagger-' . ($index + 1);
                    @endphp
                    <a
                        id="layanan-{{ $service['slug'] }}"
                        href="{{ route('services') }}#layanan-{{ $service['slug'] }}"
                        class="reveal-item reveal-scale {{ $staggerClass }} group rounded-2xl border border-brand-200/80 bg-brand-50/40 hover:bg-white hover:border-brand-500/60 hover:shadow-md hover:-translate-y-0.5 p-3.5 sm:p-4 flex items-center gap-3 transition-all duration-200"
                    >
                        <x-icon-morph
                            :name="$service['icon']"
                            size-class="size-6 sm:size-7 shrink-0 text-brand-700 group-hover:scale-105 transition-transform"
                        />
                        <span class="text-sm sm:text-base font-extrabold text-brand-900 leading-snug group-hover:text-brand-700 transition-colors">
                            {{ $service['title'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Bagian 2: Layanan Lainnya / Pendukung (Dipindahkan ke Bawah Setelah Layanan Utama) -->
        <div id="layanan-lain" class="mt-8 pt-7 border-t border-brand-200/70 scroll-mt-24">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 mb-5 border-b border-brand-200/70">
                <div class="flex items-center gap-2">
                    <span class="inline-flex size-6 items-center justify-center rounded-full bg-brand-100 text-brand-700 text-xs font-black">2</span>
                    <h3 class="text-sm sm:text-base font-extrabold tracking-wider uppercase text-brand-900">
                        {{ __('landing.services.other_heading') }}
                    </h3>
                </div>
                <p class="text-xs text-brand-900/65">
                    {{ __('landing.other_services.subtitle') }}
                </p>
            </div>

            <!-- Grid 4 Kolom Horizontal untuk 4 Layanan Pendukung -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
                @foreach ($otherServices as $idx => $item)
                    @php
                        $staggerClass = 'stagger-' . ($idx + 8);
                    @endphp
                    <a
                        id="legalitas-{{ $item['slug'] }}"
                        href="{{ route('services') }}#legalitas-{{ $item['slug'] }}"
                        class="reveal-item reveal-scale {{ $staggerClass }} group rounded-2xl border border-brand-200/80 bg-brand-50/40 hover:bg-white hover:border-brand-500/60 hover:shadow-md hover:-translate-y-0.5 p-3.5 sm:p-4 flex items-center gap-3 transition-all duration-200"
                    >
                        <x-icon-morph
                            :name="$item['icon']"
                            size-class="size-6 sm:size-7 shrink-0 text-brand-700 group-hover:scale-105 transition-transform"
                        />
                        <span class="text-sm sm:text-base font-extrabold text-brand-900 leading-snug group-hover:text-brand-700 transition-colors">
                            {{ $item['title'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Bagian Bawah: Pill Button "Lihat Selengkapnya" di Pojok Kanan -->
        <div class="mt-8 pt-5 border-t border-brand-200/70 flex items-center justify-end">
            <a
                href="{{ route('services') }}"
                class="btn-outline-brand px-6 py-2.5 text-sm sm:text-base inline-flex items-center gap-2"
            >
                <span>{{ __('landing.services.view_all_cta') }}</span>
                <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
            </a>
        </div>
    </div>
</section>

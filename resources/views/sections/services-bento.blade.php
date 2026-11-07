@php
    $services = (array) __('landing.services.items');
@endphp

<section
    id="layanan"
    aria-labelledby="services-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <div class="max-w-3xl space-y-2 mb-7 sm:mb-9">
        <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
            {{ __('landing.services.eyebrow') }}
        </p>
        <h2 id="services-heading" class="text-2xl sm:text-4xl font-extrabold tracking-tight text-brand-900">
            {{ __('landing.services.title') }}
        </h2>
        <p class="text-sm sm:text-base text-brand-900/75">
            {{ __('landing.services.subtitle') }}
        </p>
    </div>

    <!-- 12-Column Bento Grid matching Mockup Page 2: 6-col featured + two 3-col on row 1; four 3-col on row 2 -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 sm:gap-5">
        @foreach ($services as $index => $service)
            @php
                $isFeatured = ! empty($service['featured']);
                $colSpan = $isFeatured ? 'sm:col-span-2 lg:col-span-6' : 'sm:col-span-1 lg:col-span-3';
                $cardSkin = $isFeatured ? 'bento-card-purple' : 'bento-card';
                $staggerClass = 'stagger-' . (($index % 6) + 1);
            @endphp
            <a
                id="layanan-{{ $service['slug'] }}"
                href="{{ route('wa.redirect', ['source' => 'layanan', 'service' => $service['title']]) }}"
                class="{{ $colSpan }} {{ $cardSkin }} bento-interactive spotlight-surface reveal-item {{ $staggerClass }} p-6 sm:p-7 flex flex-col justify-between gap-5 scroll-mt-28"
            >
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <x-icon-morph
                        :name="$service['icon']"
                        size-class="size-10 sm:size-11"
                        :duotone-class="$isFeatured ? 'text-brand-200' : 'text-brand-700'"
                        :fill-class="$isFeatured ? 'text-white' : 'text-brand-500'"
                    />
                    <span class="bento-corner-arrow inline-flex size-8 items-center justify-center rounded-full {{ $isFeatured ? 'bg-white/15 text-white' : 'bg-brand-100 text-brand-700' }}">
                        <x-phosphor-arrow-up-right-bold class="size-4" aria-hidden="true" />
                    </span>
                </div>

                <div class="relative z-10 space-y-2">
                    <h3 class="text-lg sm:text-xl font-extrabold {{ $isFeatured ? 'text-white' : 'text-brand-900' }} leading-snug">
                        {{ $service['title'] }}
                    </h3>
                    <p class="text-sm {{ $isFeatured ? 'text-white/90 max-w-xl' : 'text-brand-900/75' }} leading-relaxed">
                        {{ $service['description'] }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</section>

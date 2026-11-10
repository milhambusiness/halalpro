@php
    $scopeItems = (array) __('landing.scope.items');
@endphp

<section
    id="ruang-lingkup"
    aria-labelledby="scope-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <!-- Section Heading: RUANG LINGKUP LAYANAN -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6 sm:mb-8">
        <div class="max-w-3xl space-y-2">
            <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                {{ __('landing.scope.eyebrow') }}
            </p>
            <h2 id="scope-heading" class="text-2xl sm:text-4xl font-extrabold tracking-tight text-brand-900">
                {{ __('landing.scope.title') }}
            </h2>
            <p class="text-sm sm:text-base text-brand-900/75 leading-relaxed">
                {{ __('landing.scope.home_subtitle') }}
            </p>
        </div>

        <div class="shrink-0">
            <a
                href="{{ route('services') }}#ruang-lingkup"
                class="btn-outline-brand px-5 py-2.5 text-sm inline-flex items-center gap-2"
            >
                <span>{{ __('landing.scope.view_all_cta') }}</span>
                <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
            </a>
        </div>
    </div>

    <!-- Compact Bento Grid for 7 Ruang Lingkup Layanan (Alur/Proses Pendampingan) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 sm:gap-5">
        @foreach ($scopeItems as $index => $item)
            @php
                $stepNumber = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                $isFirst = $index === 0;
                $colSpan = $isFirst
                    ? 'sm:col-span-2 lg:col-span-6 bento-card-purple text-white'
                    : ($index < 3 ? 'lg:col-span-3 bento-card' : 'lg:col-span-3 bento-card');
                $staggerClass = 'stagger-' . (($index % 7) + 1);
            @endphp
            <a
                href="{{ route('services') }}#lingkup-{{ $item['slug'] }}"
                class="{{ $colSpan }} bento-interactive spotlight-surface reveal-item reveal-card {{ $staggerClass }} p-5 sm:p-6 flex flex-col justify-between gap-3 group"
            >
                <div class="relative z-10 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-full {{ $isFirst ? 'bg-white/15 text-brand-100' : 'bg-brand-100 text-brand-700' }} px-2.5 py-0.5 text-xs font-extrabold tracking-wider">
                            TAHAP {{ $stepNumber }}
                        </span>
                        <x-icon-morph
                            :name="$item['icon']"
                            size-class="size-7 sm:size-8 shrink-0"
                            :duotone-class="$isFirst ? 'text-brand-200' : 'text-brand-700'"
                            :fill-class="$isFirst ? 'text-white' : 'text-brand-500'"
                        />
                    </div>

                    <h3 class="text-base sm:text-lg font-extrabold {{ $isFirst ? 'text-white' : 'text-brand-900 group-hover:text-brand-700' }} leading-snug transition-colors">
                        {{ $item['title'] }}
                    </h3>

                    <p class="text-xs sm:text-sm {{ $isFirst ? 'text-white/90' : 'text-brand-900/75' }} leading-relaxed">
                        {{ $item['summary'] }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</section>

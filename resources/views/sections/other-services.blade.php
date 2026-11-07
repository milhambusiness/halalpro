@php
    $otherServices = (array) __('landing.other_services.items');
@endphp

<section
    id="layanan-lain"
    aria-labelledby="other-services-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <div class="max-w-3xl space-y-2 mb-7 sm:mb-9">
        <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
            {{ __('landing.other_services.eyebrow') }}
        </p>
        <h2 id="other-services-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
            {{ __('landing.other_services.title') }}
        </h2>
        <p class="text-sm sm:text-base text-brand-900/75">
            {{ __('landing.other_services.subtitle') }}
        </p>
    </div>

    <!-- 4 Supporting Legality Services — strictly using Phosphor vector icons, zero agency logos -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        @foreach ($otherServices as $idx => $item)
            @php
                $staggerClass = 'stagger-' . (($idx % 4) + 1);
            @endphp
            <article class="bento-card bento-interactive spotlight-surface reveal-item {{ $staggerClass }} p-6 flex flex-col justify-between gap-5">
                <div class="relative z-10 space-y-4">
                    <div class="flex items-center justify-between">
                        <x-icon-morph :name="$item['icon']" size-class="size-10" />
                        <span class="bento-corner-arrow inline-flex size-8 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                            <x-phosphor-arrow-up-right-bold class="size-4" aria-hidden="true" />
                        </span>
                    </div>

                    <div class="space-y-2">
                        <h3 class="text-lg font-extrabold text-brand-900 leading-snug">
                            {{ $item['title'] }}
                        </h3>
                        <p class="text-sm text-brand-900/75 leading-relaxed">
                            {{ $item['description'] }}
                        </p>
                    </div>
                </div>

                <div class="relative z-10 pt-3 border-t border-brand-200/60">
                    <a
                        href="{{ route('wa.redirect', ['source' => 'layanan-lain', 'service' => $item['title']]) }}"
                        class="min-h-11 inline-flex items-center gap-2 text-sm font-bold text-brand-700 hover:text-brand-500"
                    >
                        <x-phosphor-whatsapp-logo-duotone class="size-5 shrink-0" aria-hidden="true" />
                        <span>{{ __('landing.other_services.cta') }}</span>
                        <x-phosphor-arrow-right-bold class="size-3.5 shrink-0" aria-hidden="true" />
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>

@php
    $advantages = (array) __('landing.advantages.items');
@endphp

<section
    id="keunggulan"
    aria-labelledby="advantages-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <div class="max-w-3xl space-y-2 mb-6 sm:mb-8">
        <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
            {{ __('landing.advantages.eyebrow') }}
        </p>
        <h2 id="advantages-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
            {{ __('landing.advantages.title') }}
        </h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-6 gap-3.5 sm:gap-5">
        @foreach ($advantages as $index => $adv)
            @php
                $spanClass = $index < 2 ? 'sm:col-span-1 md:col-span-3' : 'sm:col-span-1 md:col-span-2';
                $staggerClass = 'stagger-' . (($index % 5) + 1);
            @endphp
            <article class="{{ $spanClass }} bento-card bento-interactive spotlight-surface reveal-item reveal-scale {{ $staggerClass }} p-4 sm:p-6 lg:p-7 space-y-3">
                <div class="relative z-10 flex items-center gap-3">
                    <x-icon-morph :name="$adv['icon']" size-class="size-7 sm:size-8 shrink-0 text-brand-700" />
                    <h3 class="text-base sm:text-lg font-extrabold text-brand-900 leading-snug">
                        {{ $adv['title'] }}
                    </h3>
                </div>
                <p class="relative z-10 text-xs sm:text-sm text-brand-900/75 leading-relaxed">
                    {{ $adv['description'] }}
                </p>
            </article>
        @endforeach
    </div>
</section>

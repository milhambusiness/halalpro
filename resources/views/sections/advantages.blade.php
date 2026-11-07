@php
    $advantages = (array) __('landing.advantages.items');
@endphp

<section
    id="keunggulan"
    aria-labelledby="advantages-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <div class="max-w-3xl space-y-2 mb-7 sm:mb-9">
        <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
            {{ __('landing.advantages.eyebrow') }}
        </p>
        <h2 id="advantages-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
            {{ __('landing.advantages.title') }}
        </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-6 gap-4 sm:gap-5">
        @foreach ($advantages as $index => $adv)
            @php
                $spanClass = $index < 2 ? 'md:col-span-3' : 'md:col-span-2';
                $staggerClass = 'stagger-' . (($index % 5) + 1);
            @endphp
            <article class="{{ $spanClass }} bento-card bento-interactive spotlight-surface reveal-item {{ $staggerClass }} p-6 sm:p-7 space-y-4">
                <div class="relative z-10">
                    <x-icon-morph :name="$adv['icon']" size-class="size-10" />
                </div>
                <div class="relative z-10 space-y-2">
                    <h3 class="text-lg font-extrabold text-brand-900">
                        {{ $adv['title'] }}
                    </h3>
                    <p class="text-sm text-brand-900/75 leading-relaxed">
                        {{ $adv['description'] }}
                    </p>
                </div>
            </article>
        @endforeach
    </div>
</section>

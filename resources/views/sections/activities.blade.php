@php
    $activities = (array) __('landing.activities.items');
@endphp

<section
    id="kegiatan"
    aria-labelledby="activities-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <div class="max-w-3xl space-y-2 mb-7 sm:mb-9">
        <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
            {{ __('landing.activities.eyebrow') }}
        </p>
        <h2 id="activities-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
            {{ __('landing.activities.title') }}
        </h2>
        <p class="text-sm sm:text-base text-brand-900/75">
            {{ __('landing.activities.subtitle') }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
        @foreach ($activities as $idx => $item)
            @php
                $imgNumber = ($idx % 3) + 1;
                $staggerClass = 'stagger-' . $imgNumber;
            @endphp
            <article class="bento-card activity-card reveal-item {{ $staggerClass }} flex flex-col overflow-hidden">
                <div class="relative aspect-[16/10] overflow-hidden bg-brand-100">
                    <img
                        src="{{ asset("images/activity-{$imgNumber}.webp") }}?v={{ @filemtime(public_path("images/activity-{$imgNumber}.webp")) ?: 1 }}"
                        alt="{{ $item['title'] }}"
                        width="800"
                        height="500"
                        loading="lazy"
                        class="activity-img size-full object-cover"
                    />
                    <span class="absolute top-3.5 left-3.5 rounded-full bg-white/90 px-3 py-1 text-xs font-extrabold text-brand-700 shadow-xs">
                        {{ $item['tag'] }}
                    </span>
                </div>

                <div class="activity-caption p-5 sm:p-6 flex-1 flex flex-col justify-between gap-2">
                    <h3 class="text-base sm:text-lg font-extrabold text-brand-900 leading-snug">
                        {{ $item['title'] }}
                    </h3>
                    <p class="text-sm text-brand-900/75 leading-relaxed">
                        {{ $item['caption'] }}
                    </p>
                </div>
            </article>
        @endforeach
    </div>
</section>

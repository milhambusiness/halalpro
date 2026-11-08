@php
    $activities = (array) __('landing.activities.items');
@endphp

<section
    id="kegiatan"
    aria-labelledby="activities-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7 sm:mb-9">
        <div class="max-w-3xl space-y-2">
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

        <a
            href="{{ route('gallery') }}"
            class="btn-outline-brand px-4 py-2.5 text-sm shrink-0 self-start sm:self-auto"
        >
            <span>{{ __('landing.activities.view_all_cta') }}</span>
            <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
        @foreach ($activities as $idx => $item)
            @php
                $imgNumber = ($idx % 3) + 1;
                $staggerClass = 'stagger-' . $imgNumber;
                $imgPath = $item['image'] ?? "images/activity-{$imgNumber}.webp";
            @endphp
            <article class="bento-card activity-card reveal-item {{ $staggerClass }} flex flex-col overflow-hidden">
                <div class="relative aspect-[16/10] overflow-hidden bg-brand-100">
                    <img
                        src="{{ asset($imgPath) }}?v={{ @filemtime(public_path($imgPath)) ?: 1 }}"
                        alt="{{ $item['title'] }}"
                        width="800"
                        height="500"
                        loading="lazy"
                        class="activity-img size-full object-cover"
                    />
                </div>

                <div class="activity-caption p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
                    <div class="space-y-2">
                        <h3 class="text-base sm:text-lg font-extrabold text-brand-900 leading-snug">
                            {{ $item['title'] }}
                        </h3>
                        <p class="text-sm text-brand-900/75 leading-relaxed">
                            {{ $item['caption'] }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-brand-200/60 flex flex-wrap items-center justify-between gap-2 text-xs font-semibold text-brand-900/75">
                        <span class="inline-flex items-center gap-1.5">
                            <x-phosphor-map-pin-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                            <span>{{ $item['place'] }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-phosphor-calendar-blank-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                            <span>{{ $item['date'] }}</span>
                        </span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

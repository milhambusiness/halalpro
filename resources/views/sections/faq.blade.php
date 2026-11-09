@php
    $faqs = isset($faqs) && is_array($faqs) && count($faqs) > 0 ? $faqs : (array) __('landing.faq.items');
@endphp

<section
    id="faq"
    aria-labelledby="faq-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        <div class="lg:col-span-4 space-y-2 reveal-item reveal-slide-left">
            <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                {{ __('landing.faq.eyebrow') }}
            </p>
            <h2 id="faq-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
                {{ __('landing.faq.title') }}
            </h2>
        </div>

        <div x-data="{ activeFaq: 0 }" class="lg:col-span-8 space-y-3 reveal-item reveal-slide-right stagger-1">
            @foreach ($faqs as $index => $faq)
                <div class="bento-card overflow-hidden">
                    <h3>
                        <button
                            type="button"
                            @click="activeFaq = activeFaq === {{ $index }} ? null : {{ $index }}"
                            :aria-expanded="activeFaq === {{ $index }} ? 'true' : 'false'"
                            aria-controls="faq-answer-{{ $index }}"
                            id="faq-question-{{ $index }}"
                            class="w-full min-h-14 px-5 sm:px-6 py-4 flex items-center justify-between gap-4 text-left font-bold text-sm sm:text-base text-brand-900 cursor-pointer"
                        >
                            <span>{{ $faq['question'] }}</span>
                            <span
                                class="caret-rotate inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-700"
                                :class="{ 'is-open': activeFaq === {{ $index }} }"
                            >
                                <x-phosphor-caret-down-bold class="size-4" aria-hidden="true" />
                            </span>
                        </button>
                    </h3>

                    <div
                        id="faq-answer-{{ $index }}"
                        role="region"
                        aria-labelledby="faq-question-{{ $index }}"
                        x-show="activeFaq === {{ $index }}"
                        x-collapse
                        @if ($index !== 0) x-cloak @endif
                    >
                        <div class="px-5 sm:px-6 pb-5 pt-1 text-sm sm:text-base text-brand-900/80 leading-relaxed border-t border-brand-200/50">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

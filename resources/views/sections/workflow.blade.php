@php
    $steps = (array) __('landing.workflow.steps');
@endphp

<section
    id="alur"
    aria-labelledby="workflow-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 scroll-mt-24"
>
    <div class="bento-card p-6 sm:p-9">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-6">
            <div class="space-y-1.5">
                <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ __('landing.workflow.eyebrow') }}
                </p>
                <h2 id="workflow-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
                    {{ __('landing.workflow.title') }}
                </h2>
            </div>
            <p class="text-xs sm:text-sm text-brand-900/70 max-w-md">
                {{ __('landing.workflow.note') }}
            </p>
        </div>

        <!-- Animated Scroll Progress Track (PRD 7.1 Alur 5 Langkah) -->
        <div class="workflow-progress-track mb-6" aria-hidden="true">
            <div class="workflow-progress-fill"></div>
        </div>

        <!-- 5 Sequential Steps Strip matching Mockup Page 2 -->
        <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
            @foreach ($steps as $idx => $step)
                <li
                    data-step-index="{{ $idx }}"
                    class="workflow-step-card {{ $idx === 0 ? 'is-step-active' : '' }} rounded-2xl bg-brand-50/80 border border-brand-200/60 p-4 sm:p-5 flex flex-col justify-between gap-3"
                >
                    <div class="space-y-2.5">
                        <span class="step-badge inline-flex items-center justify-center rounded-full bg-brand-100 px-2.5 py-1 text-xs font-extrabold text-brand-700 transition-colors duration-200">
                            {{ $step['number'] }}
                        </span>
                        <h3 class="text-base font-extrabold text-brand-900 leading-snug">
                            {{ $step['title'] }}
                        </h3>
                    </div>
                    <p class="text-xs sm:text-sm text-brand-900/75 leading-relaxed">
                        {{ $step['description'] }}
                    </p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

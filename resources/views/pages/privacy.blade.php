@php
    $sections = (array) __('landing.privacy.sections');
@endphp

<x-layouts.app
    :title="__('landing.privacy.title') . ' — ' . config('halalpro.company_name')"
    :description="'Kebijakan pelindungan data pribadi pengunjung dan klien ' . config('halalpro.company_name')"
>
    <!-- Exact Layout of Mockup Page 7: Left Sticky TOC Card + Right Privacy Policy Content Card -->
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Left Sidebar Table of Contents (3 columns on desktop) -->
            <aside aria-label="{{ __('landing.privacy.toc_heading') }}" class="lg:col-span-3 lg:sticky lg:top-24 bento-card p-6 space-y-3">
                <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ __('landing.privacy.toc_heading') }}
                </p>
                <ul class="space-y-1">
                    @foreach ($sections as $sec)
                        <li>
                            <a
                                href="#{{ $sec['id'] }}"
                                class="min-h-10 py-1.5 inline-flex items-center text-sm font-semibold text-brand-900 hover:text-brand-700 underline decoration-brand-300 underline-offset-4"
                            >
                                {{ $sec['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>

            <!-- Right Privacy Content Card (9 columns on desktop) -->
            <article class="lg:col-span-9 bento-card p-7 sm:p-11 space-y-8">
                <header class="space-y-2.5 border-b border-brand-200/70 pb-6">
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-brand-900">
                        {{ __('landing.privacy.title') }}
                    </h1>
                    <p class="text-sm text-brand-900/70 leading-relaxed">
                        {{ __('landing.privacy.updated_notice') }}
                    </p>
                </header>

                <div class="space-y-7">
                    @foreach ($sections as $sec)
                        <section id="{{ $sec['id'] }}" class="space-y-2 scroll-mt-28">
                            <h2 class="text-lg sm:text-xl font-extrabold text-brand-900">
                                {{ $sec['title'] }}
                            </h2>
                            <p class="text-sm sm:text-base text-brand-900/80 leading-relaxed">
                                {{ $sec['body'] }}
                            </p>

                            @if ($sec['id'] === 'kontak-privasi')
                                <div class="pt-2 flex flex-wrap items-center gap-x-3 gap-y-2 text-sm font-semibold text-brand-900">
                                    <span>{{ config('halalpro.company_name') }}</span>
                                    <span class="text-brand-500" aria-hidden="true">·</span>
                                    <a
                                        href="mailto:{{ config('halalpro.contact_email') }}"
                                        class="text-brand-700 hover:text-brand-500 underline decoration-brand-300 underline-offset-4"
                                    >
                                        {{ config('halalpro.contact_email') }}
                                    </a>
                                    <span class="text-brand-500" aria-hidden="true">·</span>
                                    <button
                                        type="button"
                                        x-data
                                        data-open-lead-modal
                                        @click="$dispatch('open-lead-modal')"
                                        class="text-brand-700 hover:text-brand-500 underline decoration-brand-300 underline-offset-4 trigger-lead-modal cursor-pointer"
                                        aria-haspopup="dialog"
                                    >
                                        WhatsApp Layanan Resmi
                                    </button>
                                </div>
                            @endif
                        </section>
                    @endforeach
                </div>
            </article>
        </div>
    </section>
</x-layouts.app>

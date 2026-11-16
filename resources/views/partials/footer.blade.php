<footer class="relative z-10 border-t border-brand-200/70 bg-white/80 pt-12 pb-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Main Footer Symmetrical Split -->
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-8 lg:gap-12 pb-8">
            <!-- Left Side: Brand Lockup, Description, Contact, & Social Icons -->
            <div class="space-y-4 max-w-xl">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-3 group focus-visible:outline-2"
                    aria-label="{{ config('halalpro.brand_name') }} — Beranda"
                >
                    <img
                        src="{{ asset('images/logo-mark.webp') }}?v={{ @filemtime(public_path('images/logo-mark.webp')) ?: 1 }}"
                        alt=""
                        width="40"
                        height="40"
                        loading="lazy"
                        class="size-9 shrink-0 object-contain group-hover:scale-105 transition-transform"
                    />
                    <span class="text-lg sm:text-xl font-extrabold text-brand-900 tracking-tight leading-none">
                        {{ config('halalpro.brand_name') }}
                    </span>
                </a>

                <p class="text-xs sm:text-sm text-brand-900/75 leading-relaxed">
                    Mitra fasilitasi dan pendampingan sertifikasi halal Reguler & Self Declare yang profesional, akuntabel, dan berintegritas.
                </p>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs sm:text-sm text-brand-900/80">
                    <span class="inline-flex items-center gap-1.5">
                        <x-phosphor-map-pin-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                        <span>{{ config('halalpro.address') }}</span>
                    </span>
                    <a
                        href="mailto:{{ config('halalpro.contact_email') }}"
                        class="inline-flex items-center gap-1.5 font-semibold text-brand-700 hover:text-brand-500 underline decoration-brand-200 underline-offset-4"
                    >
                        <x-phosphor-envelope-simple-duotone class="size-4 shrink-0" aria-hidden="true" />
                        <span>{{ config('halalpro.contact_email') }}</span>
                    </a>
                </div>

                <!-- Social Media Buttons (Placeholder href="#") -->
                <div class="pt-1 flex items-center gap-2">
                    <a
                        href="#"
                        class="inline-flex size-9 items-center justify-center rounded-full border border-brand-200 bg-white text-brand-700 hover:bg-brand-700 hover:text-white hover:border-brand-700 shadow-2xs transition-all"
                        aria-label="Facebook resmi {{ config('halalpro.brand_name') }}"
                        title="Facebook (Segera hadir)"
                    >
                        <x-phosphor-facebook-logo-fill class="size-4" aria-hidden="true" />
                    </a>
                    <a
                        href="#"
                        class="inline-flex size-9 items-center justify-center rounded-full border border-brand-200 bg-white text-brand-700 hover:bg-brand-700 hover:text-white hover:border-brand-700 shadow-2xs transition-all"
                        aria-label="Instagram resmi {{ config('halalpro.brand_name') }}"
                        title="Instagram (Segera hadir)"
                    >
                        <x-phosphor-instagram-logo-fill class="size-4" aria-hidden="true" />
                    </a>
                    <a
                        href="#"
                        class="inline-flex size-9 items-center justify-center rounded-full border border-brand-200 bg-white text-brand-700 hover:bg-brand-700 hover:text-white hover:border-brand-700 shadow-2xs transition-all"
                        aria-label="X resmi {{ config('halalpro.brand_name') }}"
                        title="X (Segera hadir)"
                    >
                        <x-phosphor-x-logo-fill class="size-4" aria-hidden="true" />
                    </a>
                </div>
            </div>

            <!-- Right Side: Navigation Links (Clean, Symmetrical, No Title) -->
            <div class="flex flex-col lg:items-end justify-start gap-4">
                <!-- Navigation Links -->
                <nav aria-label="Navigasi footer" class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-semibold">
                    <a
                        href="{{ route('home') }}"
                        class="text-brand-900/80 hover:text-brand-700 transition-colors"
                    >
                        {{ __('landing.nav.home') }}
                    </a>
                    <a
                        href="{{ route('services') }}"
                        class="text-brand-900/80 hover:text-brand-700 transition-colors"
                    >
                        {{ __('landing.nav.services') }}
                    </a>
                    <a
                        href="{{ route('gallery') }}"
                        class="text-brand-900/80 hover:text-brand-700 transition-colors"
                    >
                        {{ __('landing.nav.gallery') }}
                    </a>
                    <a
                        href="{{ route('about') }}"
                        class="text-brand-900/80 hover:text-brand-700 transition-colors"
                    >
                        {{ __('landing.nav.about') }}
                    </a>
                    <a
                        href="{{ route('privacy') }}"
                        class="text-brand-700 hover:text-brand-500 underline decoration-brand-200 underline-offset-4"
                    >
                        {{ __('landing.privacy.title') }}
                    </a>
                </nav>
            </div>
        </div>

        <!-- Sub-Footer Bottom Bar: Regulatory Disclaimer on Left & Copyright on Right -->
        <div class="pt-6 border-t border-brand-200/70 flex flex-col md:flex-row md:items-center md:justify-between gap-3 text-xs text-brand-900/65">
            <p class="max-w-2xl leading-relaxed">
                {{ __('landing.disclaimer') }}
            </p>
            <p class="shrink-0 text-brand-900/60">
                &copy; {{ date('Y') }} {{ config('halalpro.company_name') }}
            </p>
        </div>
    </div>
</footer>

@php
    $isHome = request()->routeIs('home');
    $isServices = request()->routeIs('services');
    $isGallery = request()->routeIs('gallery');
    $isAbout = request()->routeIs('about');
    $prefix = $isHome ? '' : route('home');
    $goodsServices = (array) __('landing.services.goods');
    $jasaServices = (array) __('landing.services.jasa');
    $otherServices = (array) __('landing.other_services.items');
@endphp

<header
    x-data="headerNav"
    :class="{ 'is-scrolled': isScrolled }"
    @keydown.escape.window="closeServices(true); closeMobile()"
    class="site-header-shell sticky top-3 sm:top-4 z-40 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 pt-1"
>
    <div class="site-header-pill relative z-50 glass-blur px-4 sm:px-6 py-2.5 flex items-center justify-between gap-3">
        <!-- Brand Lockup -->
        <x-brand-logo />

        <!-- Desktop Navigation -->
        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-5">
            <!-- Disclosure Mega Menu: Layanan Utama & Pendukung (FR-12) -->
            <div
                class="relative"
                @mouseenter="handleMouseEnter()"
                @mouseleave="handleMouseLeave()"
                @focusout="handleFocusOut($event)"
            >
                <button
                    type="button"
                    x-ref="servicesTrigger"
                    @click="toggleServices()"
                    :aria-expanded="servicesOpen ? 'true' : 'false'"
                    aria-controls="mega-menu-layanan"
                    :class="{ 'is-active': servicesOpen || activeSection === 'layanan' || {{ $isServices ? 'true' : 'false' }} }"
                    class="nav-link-item cursor-pointer"
                >
                    <span>{{ __('landing.nav.services') }}</span>
                    <span class="caret-rotate inline-flex" :class="{ 'is-open': servicesOpen }">
                        <x-phosphor-caret-down-bold class="size-4" aria-hidden="true" />
                    </span>
                </button>

                <!-- Mega Menu Panel -->
                <div
                    id="mega-menu-layanan"
                    x-show="servicesOpen"
                    x-cloak
                    @click.outside="closeServices(false)"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-2"
                    class="absolute left-1/2 -translate-x-1/2 top-full pt-3 w-[56rem] max-w-[calc(100vw-2rem)] z-50"
                >
                    <div class="glass-dropdown-panel rounded-3xl p-5 max-h-[calc(100dvh-6rem)] overflow-y-auto">
                        <div class="grid grid-cols-12 gap-5">
                            <!-- Layanan Utama: Sertifikasi Barang & Jasa (8 + 7 items) -->
                            <div class="col-span-8 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between px-2 pb-2.5 mb-2 border-b border-brand-200/70">
                                        <p class="text-xs font-extrabold tracking-wider uppercase text-brand-700">
                                            {{ __('landing.nav.mega_halal_heading') }}
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <!-- Sub-column A: Barang -->
                                        <div>
                                            <p class="px-2 pb-1.5 text-[11px] font-extrabold uppercase tracking-wider text-brand-900/60">
                                                a. {{ __('landing.nav.mega_goods_heading') }}
                                            </p>
                                            <ul class="space-y-0.5">
                                                @foreach ($goodsServices as $srv)
                                                    <li>
                                                        <a
                                                            href="{{ route('services') }}#layanan-{{ $srv['slug'] }}"
                                                            @click="closeServices(false)"
                                                            class="mega-item flex items-center gap-2.5 px-2 py-1.5"
                                                        >
                                                            <x-icon-morph
                                                                :name="$srv['icon']"
                                                                size-class="size-5 shrink-0"
                                                            />
                                                            <span class="text-xs font-bold text-brand-900 leading-snug">
                                                                {{ $srv['title'] }}
                                                            </span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <!-- Sub-column B: Jasa -->
                                        <div>
                                            <p class="px-2 pb-1.5 text-[11px] font-extrabold uppercase tracking-wider text-brand-900/60">
                                                b. {{ __('landing.nav.mega_services_heading') }}
                                            </p>
                                            <ul class="space-y-0.5">
                                                @foreach ($jasaServices as $srv)
                                                    <li>
                                                        <a
                                                            href="{{ route('services') }}#layanan-{{ $srv['slug'] }}"
                                                            @click="closeServices(false)"
                                                            class="mega-item flex items-center gap-2.5 px-2 py-1.5"
                                                        >
                                                            <x-icon-morph
                                                                :name="$srv['icon']"
                                                                size-class="size-5 shrink-0"
                                                            />
                                                            <span class="text-xs font-bold text-brand-900 leading-snug">
                                                                {{ $srv['title'] }}
                                                            </span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 pt-2.5 border-t border-brand-200/70 px-2 flex flex-wrap items-center justify-between gap-3">
                                    <a
                                        href="{{ route('services') }}"
                                        @click="closeServices(false)"
                                        class="inline-flex items-center gap-1.5 text-xs font-extrabold text-brand-700 hover:text-brand-500"
                                    >
                                        <span>{{ __('landing.nav.services_all') }}</span>
                                        <x-phosphor-arrow-right-bold class="size-3.5" aria-hidden="true" />
                                    </a>

                                    <a
                                        href="{{ route('services') }}#ruang-lingkup"
                                        @click="closeServices(false)"
                                        class="inline-flex items-center gap-1 text-xs font-bold text-brand-900/75 hover:text-brand-700"
                                    >
                                        <span>{{ __('landing.nav.scope_link') }}</span>
                                        <x-phosphor-arrow-right-bold class="size-3.5" aria-hidden="true" />
                                    </a>
                                </div>
                            </div>

                            <!-- Layanan Pendukung: Legalitas Usaha -->
                            <div class="col-span-4 border-l border-brand-200/70 pl-4 flex flex-col justify-between">
                                <div>
                                    <p class="px-2 pb-2.5 mb-2 border-b border-brand-200/70 text-xs font-extrabold tracking-wider uppercase text-brand-700">
                                        {{ __('landing.nav.mega_other_heading') }}
                                    </p>
                                    <ul class="space-y-1">
                                        @foreach ($otherServices as $other)
                                            <li>
                                                <a
                                                    href="{{ route('services') }}#legalitas-{{ $other['slug'] }}"
                                                    @click="closeServices(false)"
                                                    class="mega-item flex items-center gap-2.5 p-2 text-xs font-bold text-brand-900"
                                                >
                                                    <x-icon-morph
                                                        :name="$other['icon']"
                                                        size-class="size-5 shrink-0"
                                                    />
                                                    <span>{{ $other['title'] }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="mt-3 rounded-2xl bg-brand-100/80 p-3">
                                    <p class="text-xs font-medium text-brand-900/80">
                                        {{ __('landing.nav.mega_cta_label') }}
                                    </p>
                                    <a
                                        href="{{ $isHome ? '#jalur' : route('services') . '#perbandingan-skema' }}"
                                        @if ($isHome)
                                            @click.prevent="closeServices(false); $dispatch('check-schemes')"
                                        @else
                                            @click="closeServices(false)"
                                        @endif
                                        class="mt-1 inline-flex items-center gap-1 text-xs font-bold text-brand-700 hover:text-brand-500"
                                    >
                                        <span>{{ __('landing.nav.mega_cta_action') }}</span>
                                        <x-phosphor-arrow-right-bold class="size-3.5" aria-hidden="true" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <a
                href="{{ route('gallery') }}"
                class="nav-link-item {{ $isGallery ? 'is-active' : '' }}"
            >
                {{ __('landing.nav.gallery') }}
            </a>

            <a
                href="{{ route('about') }}"
                class="nav-link-item {{ $isAbout ? 'is-active' : '' }}"
            >
                {{ __('landing.nav.about') }}
            </a>

            <a
                href="{{ $prefix }}#keunggulan"
                :class="{ 'is-active': activeSection === 'keunggulan' }"
                class="nav-link-item"
            >
                {{ __('landing.nav.advantages') }}
            </a>

            <a
                href="{{ $prefix }}#faq"
                :class="{ 'is-active': activeSection === 'faq' }"
                class="nav-link-item"
            >
                {{ __('landing.nav.faq') }}
            </a>
        </nav>

        <!-- Header Right Actions -->
        <div class="flex items-center gap-2">
            <a
                href="{{ route('wa.redirect', ['source' => 'header']) }}"
                class="btn-wa px-4 sm:px-5 py-2.5 text-sm"
            >
                <x-phosphor-whatsapp-logo-fill class="size-5 shrink-0" aria-hidden="true" />
                <span class="hidden sm:inline">{{ __('landing.nav.cta_wa') }}</span>
                <span class="sm:hidden">{{ __('landing.nav.cta_wa_mobile') }}</span>
            </a>

            <!-- Mobile Hamburger Button (>= 44px touch target, FR-20) -->
            <button
                type="button"
                @click.stop="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen ? 'true' : 'false'"
                aria-controls="mobile-nav-drawer"
                :aria-label="mobileOpen ? '{{ __('landing.nav.menu_close') }}' : '{{ __('landing.nav.menu_open') }}'"
                class="lg:hidden inline-flex items-center justify-center size-11 rounded-full border border-brand-200 bg-white/90 text-brand-900"
            >
                <x-phosphor-list-bold x-show="!mobileOpen" class="size-5" aria-hidden="true" />
                <x-phosphor-x-bold x-show="mobileOpen" x-cloak class="size-5" aria-hidden="true" />
            </button>
        </div>
    </div>

    <!-- Mobile Backdrop Scrim -->
    <div
        x-show="mobileOpen"
        x-cloak
        @click="closeMobile()"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        aria-hidden="true"
        class="lg:hidden fixed inset-0 z-40 bg-brand-900/25"
    ></div>

    <!-- Mobile Navigation Overlay Drawer with Layanan Accordion (FR-20) -->
    <div
        id="mobile-nav-drawer"
        x-show="mobileOpen"
        x-cloak
        @click.outside="closeMobile()"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="lg:hidden absolute left-4 right-4 sm:left-6 sm:right-6 top-full mt-2 z-50 glass-dropdown-panel rounded-3xl p-4 max-h-[calc(100dvh-5.5rem)] overflow-y-auto"
    >
        <nav aria-label="Navigasi seluler" class="space-y-1">
            <div>
                <button
                    type="button"
                    @click="mobileServicesOpen = !mobileServicesOpen"
                    :aria-expanded="mobileServicesOpen ? 'true' : 'false'"
                    aria-controls="mobile-services-accordion"
                    class="w-full min-h-11 px-3 py-2.5 rounded-2xl flex items-center justify-between text-left font-bold {{ $isServices ? 'bg-brand-100/80 text-brand-700' : 'text-brand-900' }}"
                >
                    <span>{{ __('landing.nav.services') }}</span>
                    <span class="caret-rotate inline-flex" :class="{ 'is-open': mobileServicesOpen }">
                        <x-phosphor-caret-down-bold class="size-4" aria-hidden="true" />
                    </span>
                </button>

                <div id="mobile-services-accordion" x-show="mobileServicesOpen" x-collapse class="pl-2 pr-1 pb-2 space-y-2">
                    <a
                        href="{{ route('services') }}"
                        @click="closeMobile()"
                        class="min-h-11 px-3 py-2 rounded-xl flex items-center gap-3 text-sm font-extrabold text-brand-700 active:bg-brand-100"
                    >
                        <x-phosphor-squares-four-duotone class="size-5 shrink-0" aria-hidden="true" />
                        <span>{{ __('landing.nav.services_all') }}</span>
                    </a>

                    <div class="space-y-0.5">
                        <p class="px-3 pt-1 text-[11px] font-extrabold uppercase tracking-wider text-brand-700">
                            a. {{ __('landing.nav.mega_goods_heading') }}
                        </p>
                        @foreach ($goodsServices as $srv)
                            <a
                                href="{{ route('services') }}#layanan-{{ $srv['slug'] }}"
                                @click="closeMobile()"
                                class="min-h-10 px-3 py-1.5 rounded-xl flex items-center gap-3 text-xs font-semibold text-brand-900/90 active:bg-brand-100"
                            >
                                @svg('phosphor-' . $srv['icon'] . '-duotone', 'size-4 text-brand-700 shrink-0', ['aria-hidden' => 'true'])
                                <span>{{ $srv['title'] }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="space-y-0.5 pt-1 border-t border-brand-200/60">
                        <p class="px-3 pt-1 text-[11px] font-extrabold uppercase tracking-wider text-brand-700">
                            b. {{ __('landing.nav.mega_services_heading') }}
                        </p>
                        @foreach ($jasaServices as $srv)
                            <a
                                href="{{ route('services') }}#layanan-{{ $srv['slug'] }}"
                                @click="closeMobile()"
                                class="min-h-10 px-3 py-1.5 rounded-xl flex items-center gap-3 text-xs font-semibold text-brand-900/90 active:bg-brand-100"
                            >
                                @svg('phosphor-' . $srv['icon'] . '-duotone', 'size-4 text-brand-700 shrink-0', ['aria-hidden' => 'true'])
                                <span>{{ $srv['title'] }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="space-y-0.5 pt-1 border-t border-brand-200/60">
                        <p class="px-3 pt-1 text-[11px] font-extrabold uppercase tracking-wider text-brand-700">
                            {{ __('landing.nav.mega_other_heading') }}
                        </p>
                        @foreach ($otherServices as $other)
                            <a
                                href="{{ route('services') }}#legalitas-{{ $other['slug'] }}"
                                @click="closeMobile()"
                                class="min-h-10 px-3 py-1.5 rounded-xl flex items-center gap-3 text-xs font-semibold text-brand-900/90 active:bg-brand-100"
                            >
                                @svg('phosphor-' . $other['icon'] . '-duotone', 'size-4 text-brand-700 shrink-0', ['aria-hidden' => 'true'])
                                <span>{{ $other['title'] }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="pt-1 border-t border-brand-200/60">
                        <a
                            href="{{ route('services') }}#ruang-lingkup"
                            @click="closeMobile()"
                            class="min-h-10 px-3 py-1.5 rounded-xl flex items-center gap-2 text-xs font-bold text-brand-700 active:bg-brand-100"
                        >
                            <x-phosphor-arrow-right-bold class="size-4 shrink-0" aria-hidden="true" />
                            <span>{{ __('landing.nav.scope_link') }}</span>
                        </a>
                    </div>
                </div>
            </div>

            <a
                href="{{ route('gallery') }}"
                @click="closeMobile()"
                class="min-h-11 px-3 py-2.5 rounded-2xl flex items-center font-bold {{ $isGallery ? 'bg-brand-100/80 text-brand-700' : 'text-brand-900' }} active:bg-brand-100"
            >
                {{ __('landing.nav.gallery') }}
            </a>

            <a
                href="{{ route('about') }}"
                @click="closeMobile()"
                class="min-h-11 px-3 py-2.5 rounded-2xl flex items-center font-bold {{ $isAbout ? 'bg-brand-100/80 text-brand-700' : 'text-brand-900' }} active:bg-brand-100"
            >
                {{ __('landing.nav.about') }}
            </a>

            <a
                href="{{ $prefix }}#keunggulan"
                @click="closeMobile()"
                class="min-h-11 px-3 py-2.5 rounded-2xl flex items-center font-bold text-brand-900 active:bg-brand-100"
            >
                {{ __('landing.nav.advantages') }}
            </a>

            <a
                href="{{ $prefix }}#faq"
                @click="closeMobile()"
                class="min-h-11 px-3 py-2.5 rounded-2xl flex items-center font-bold text-brand-900 active:bg-brand-100"
            >
                {{ __('landing.nav.faq') }}
            </a>

            <div class="pt-2 border-t border-brand-200/70">
                <a
                    href="{{ $prefix }}#penawaran"
                    @click="closeMobile()"
                    class="btn-outline-brand w-full"
                >
                    <span>{{ __('landing.form.submit_mobile_cta') }}</span>
                    <x-phosphor-arrow-right-bold class="size-4 btn-arrow" aria-hidden="true" />
                </a>
            </div>
        </nav>
    </div>
</header>

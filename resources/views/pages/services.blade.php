@php
    $servicesPage = (array) __('landing.services_page');
    $reguler = (array) __('landing.schemes.reguler');
    $sdMandiri = (array) __('landing.schemes.self_declare_mandiri');
    $sdFasilitasi = (array) __('landing.schemes.self_declare_fasilitasi');
    $regulerDetails = (array) ($servicesPage['reguler_details'] ?? []);
    $sdMandiriDetails = (array) ($servicesPage['self_declare_mandiri_details'] ?? []);
    $sdFasilitasiDetails = (array) ($servicesPage['self_declare_fasilitasi_details'] ?? []);
    $goodsServices = (array) __('landing.services.goods');
    $jasaServices = (array) __('landing.services.jasa');
    $otherServices = (array) __('landing.other_services.items');
    $scopeItems = (array) __('landing.scope.items');
@endphp

<x-layouts.app
    :title="$servicesPage['meta_title']"
    :description="$servicesPage['meta_description']"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 space-y-14 sm:space-y-20">
        <!-- Breadcrumb & Hero Section -->
        <section aria-labelledby="services-page-heading" class="bento-card spotlight-surface reveal-item reveal-hero p-6 sm:p-10 lg:p-12">
            <div class="relative z-10 max-w-3xl space-y-4">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-brand-900/70">
                    <a href="{{ route('home') }}" class="hover:text-brand-700">
                        {{ __('landing.nav.home') }}
                    </a>
                    <x-phosphor-caret-right-bold class="size-3.5 text-brand-500" aria-hidden="true" />
                    <span class="text-brand-700 font-bold">{{ __('landing.nav.services') }}</span>
                </nav>

                @if (! empty($servicesPage['eyebrow']))
                    <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                        {{ $servicesPage['eyebrow'] }}
                    </p>
                @endif

                <h1 id="services-page-heading" class="text-2xl sm:text-4xl lg:text-[2.6rem] font-extrabold tracking-tight text-brand-900 leading-[1.16]">
                    {{ $servicesPage['title'] }}
                </h1>

                <p class="text-sm sm:text-base lg:text-lg text-brand-900/80 leading-relaxed">
                    {{ $servicesPage['subtitle'] }}
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-2.5">
                    <a href="#perbandingan-skema" class="btn-outline-brand px-4 py-2 text-xs sm:text-sm">
                        <span>Perbandingan Jalur</span>
                    </a>
                    <a href="#sertifikasi-barang" class="btn-outline-brand px-4 py-2 text-xs sm:text-sm">
                        <span>Barang (8)</span>
                    </a>
                    <a href="#sertifikasi-jasa" class="btn-outline-brand px-4 py-2 text-xs sm:text-sm">
                        <span>Jasa (7)</span>
                    </a>
                    <a href="#legalitas-pendukung" class="btn-outline-brand px-4 py-2 text-xs sm:text-sm">
                        <span>Legalitas Pendukung (4)</span>
                    </a>
                    <a href="#ruang-lingkup" class="btn-outline-brand px-4 py-2 text-xs sm:text-sm">
                        <span>Ruang Lingkup (5)</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Section 1: Deep Comparison of Reguler (Jalur 1) vs Self Declare (Jalur 2) -->
        <section id="perbandingan-skema" aria-labelledby="comparison-heading" class="scroll-mt-28 space-y-7">
            <div class="max-w-3xl space-y-2 reveal-item reveal-card">
                <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ $servicesPage['comparison_eyebrow'] }}
                </p>
                <h2 id="comparison-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
                    {{ $servicesPage['comparison_title'] }}
                </h2>
                <p class="text-sm sm:text-base text-brand-900/75">
                    {{ $servicesPage['comparison_note'] }}
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
                <!-- JALUR 1: Reguler -->
                <article
                    id="skema-reguler"
                    class="bento-card-purple bento-interactive spotlight-surface reveal-item reveal-slide-left p-6 sm:p-7 flex flex-col justify-between gap-6 scroll-mt-28"
                >
                    <div class="relative z-10 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold tracking-[0.12em] uppercase text-brand-200">
                                    {{ $reguler['badge'] }}
                                </p>
                                <h3 class="mt-1 text-2xl font-extrabold text-white">
                                    {{ $reguler['title'] }}
                                </h3>
                            </div>
                            <x-icon-morph
                                name="buildings"
                                size-class="size-9 sm:size-10 shrink-0"
                                duotone-class="text-brand-200"
                                fill-class="text-white"
                            />
                        </div>

                        <p class="text-xs sm:text-sm text-white/90 leading-relaxed">
                            {{ $reguler['summary'] }}
                        </p>

                        <dl class="space-y-3 pt-3 border-t border-white/20 text-xs sm:text-sm">
                            <div>
                                <dt class="font-extrabold text-white">Skala Usaha</dt>
                                <dd class="text-white/85 mt-0.5">{{ $regulerDetails['scale'] }}</dd>
                            </div>
                            <div>
                                <dt class="font-extrabold text-white">Kriteria Bahan & Produk</dt>
                                <dd class="text-white/85 mt-0.5">{{ $regulerDetails['materials'] }}</dd>
                            </div>
                            <div>
                                <dt class="font-extrabold text-white">Pemeriksaan & Audit LPH</dt>
                                <dd class="text-white/85 mt-0.5">{{ $regulerDetails['verification'] }}</dd>
                            </div>
                        </dl>

                        <div class="pt-3 border-t border-white/20 space-y-2">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-brand-200">
                                Dokumen yang Disiapkan:
                            </p>
                            <ul class="space-y-1.5 text-xs sm:text-sm text-white/90">
                                @foreach (($regulerDetails['documents'] ?? []) as $doc)
                                    <li class="flex items-start gap-2">
                                        <x-phosphor-check-circle-fill class="size-4 text-brand-200 shrink-0 mt-0.5" aria-hidden="true" />
                                        <span>{{ $doc }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="relative z-10 pt-4 border-t border-white/20">
                        <button
                            type="button"
                            @click="$dispatch('open-lead-modal')"
                            class="btn-outline-light w-full px-4 py-2.5 text-xs sm:text-sm cursor-pointer justify-center"
                        >
                            <span>Ajukan Reguler</span>
                            <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                        </button>
                    </div>
                </article>

                <!-- JALUR 2: Self Declare Mandiri -->
                <article
                    id="skema-self-declare-mandiri"
                    class="bento-card bento-interactive spotlight-surface reveal-item reveal-card p-6 sm:p-7 flex flex-col justify-between gap-6 scroll-mt-28"
                >
                    <span id="skema-self-declare" class="sr-only"></span>
                    <div class="relative z-10 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold tracking-[0.12em] uppercase text-brand-700">
                                    {{ $sdMandiri['badge'] }}
                                </p>
                                <h3 class="mt-1 text-2xl font-extrabold text-brand-900">
                                    {{ $sdMandiri['title'] }}
                                </h3>
                            </div>
                            <x-icon-morph name="user-check" size-class="size-9 sm:size-10 shrink-0 text-brand-700" />
                        </div>

                        <p class="text-xs sm:text-sm text-brand-900/80 leading-relaxed">
                            {{ $sdMandiri['summary'] }}
                        </p>

                        <dl class="space-y-3 pt-3 border-t border-brand-200/70 text-xs sm:text-sm">
                            <div>
                                <dt class="font-extrabold text-brand-900">Skala Usaha</dt>
                                <dd class="text-brand-900/80 mt-0.5">{{ $sdMandiriDetails['scale'] ?? '' }}</dd>
                            </div>
                            <div>
                                <dt class="font-extrabold text-brand-900">Kriteria Bahan Baku</dt>
                                <dd class="text-brand-900/80 mt-0.5">{{ $sdMandiriDetails['materials'] ?? '' }}</dd>
                            </div>
                            <div>
                                <dt class="font-extrabold text-brand-900">Proses & Verifikasi</dt>
                                <dd class="text-brand-900/80 mt-0.5">{{ $sdMandiriDetails['verification'] ?? '' }}</dd>
                            </div>
                        </dl>

                        <div class="pt-3 border-t border-brand-200/70 space-y-2">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-brand-700">
                                Dokumen yang Disiapkan:
                            </p>
                            <ul class="space-y-1.5 text-xs sm:text-sm text-brand-900/85">
                                @foreach (($sdMandiriDetails['documents'] ?? []) as $doc)
                                    <li class="flex items-start gap-2">
                                        <x-phosphor-check-circle-fill class="size-4 text-brand-700 shrink-0 mt-0.5" aria-hidden="true" />
                                        <span>{{ $doc }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="relative z-10 pt-4 border-t border-brand-200/70">
                        <button
                            type="button"
                            @click="$dispatch('open-lead-modal')"
                            class="btn-outline-brand w-full px-4 py-2.5 text-xs sm:text-sm cursor-pointer justify-center"
                        >
                            <span>Ajukan SD Mandiri</span>
                            <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                        </button>
                    </div>
                </article>

                <!-- JALUR 3: Self Declare Fasilitasi -->
                <article
                    id="skema-self-declare-fasilitasi"
                    class="bento-card bento-interactive spotlight-surface reveal-item reveal-slide-right p-6 sm:p-7 flex flex-col justify-between gap-6 scroll-mt-28"
                >
                    <div class="relative z-10 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold tracking-[0.12em] uppercase text-brand-700">
                                    {{ $sdFasilitasi['badge'] }}
                                </p>
                                <h3 class="mt-1 text-2xl font-extrabold text-brand-900">
                                    {{ $sdFasilitasi['title'] }}
                                </h3>
                            </div>
                            <x-icon-morph name="hand-coins" size-class="size-9 sm:size-10 shrink-0 text-brand-700" />
                        </div>

                        <p class="text-xs sm:text-sm text-brand-900/80 leading-relaxed">
                            {{ $sdFasilitasi['summary'] }}
                        </p>

                        <dl class="space-y-3 pt-3 border-t border-brand-200/70 text-xs sm:text-sm">
                            <div>
                                <dt class="font-extrabold text-brand-900">Skala Usaha</dt>
                                <dd class="text-brand-900/80 mt-0.5">{{ $sdFasilitasiDetails['scale'] ?? '' }}</dd>
                            </div>
                            <div>
                                <dt class="font-extrabold text-brand-900">Kriteria Bahan Baku</dt>
                                <dd class="text-brand-900/80 mt-0.5">{{ $sdFasilitasiDetails['materials'] ?? '' }}</dd>
                            </div>
                            <div>
                                <dt class="font-extrabold text-brand-900">Proses & Verifikasi</dt>
                                <dd class="text-brand-900/80 mt-0.5">{{ $sdFasilitasiDetails['verification'] ?? '' }}</dd>
                            </div>
                        </dl>

                        <div class="pt-3 border-t border-brand-200/70 space-y-2">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-brand-700">
                                Dokumen yang Disiapkan:
                            </p>
                            <ul class="space-y-1.5 text-xs sm:text-sm text-brand-900/85">
                                @foreach (($sdFasilitasiDetails['documents'] ?? []) as $doc)
                                    <li class="flex items-start gap-2">
                                        <x-phosphor-check-circle-fill class="size-4 text-brand-700 shrink-0 mt-0.5" aria-hidden="true" />
                                        <span>{{ $doc }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="relative z-10 pt-4 border-t border-brand-200/70">
                        <button
                            type="button"
                            @click="$dispatch('open-lead-modal')"
                            class="btn-outline-brand w-full px-4 py-2.5 text-xs sm:text-sm cursor-pointer justify-center"
                        >
                            <span>Ajukan SD Fasilitasi</span>
                            <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                        </button>
                    </div>
                </article>
            </div>
        </section>

        <!-- Section 2: Layanan Utama — Sertifikasi Halal Barang & Jasa (Secara Rinci) -->
        <section id="layanan-utama" aria-labelledby="main-services-heading" class="scroll-mt-28 space-y-12">
            <div class="max-w-3xl space-y-2 reveal-item reveal-card">
                <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ __('landing.services.eyebrow') }}
                </p>
                <h2 id="main-services-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
                    {{ __('landing.services.halal_heading') }}
                </h2>
                <p class="text-sm sm:text-base text-brand-900/75">
                    {{ __('landing.services.subtitle') }}
                </p>
            </div>

            <!-- Sub-section 2A: Barang (8 Kategori) -->
            <div id="sertifikasi-barang" class="scroll-mt-28 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-brand-200">
                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-brand-900">
                            {{ __('landing.services.goods_heading') }}
                        </h3>
                        <p class="text-xs sm:text-sm text-brand-900/70">
                            {{ __('landing.services.goods_subtitle') }}
                        </p>
                    </div>
                    <span class="self-start sm:self-auto rounded-full bg-brand-100 px-3 py-1 text-xs font-extrabold text-brand-700">
                        {{ __('landing.services.goods_badge') }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                    @foreach ($goodsServices as $index => $item)
                        @php
                            $staggerClass = 'stagger-' . (($index % 4) + 1);
                        @endphp
                        <article
                            id="layanan-{{ $item['slug'] }}"
                            class="bento-card bento-interactive spotlight-surface reveal-item reveal-card {{ $staggerClass }} p-6 sm:p-7 flex flex-col justify-between gap-4 scroll-mt-28"
                        >
                            <div class="relative z-10 space-y-3.5">
                                <div class="flex items-start justify-between gap-3">
                                    <h4 class="text-lg sm:text-xl font-extrabold text-brand-900">
                                        {{ $item['title'] }}
                                    </h4>
                                    <x-icon-morph :name="$item['icon']" size-class="size-10 shrink-0" />
                                </div>

                                <p class="text-sm text-brand-900/80 leading-relaxed">
                                    {{ $item['description'] }}
                                </p>

                                <div class="pt-3 border-t border-brand-200/70 space-y-2 text-xs sm:text-sm">
                                    <div>
                                        <span class="font-extrabold text-brand-900">Cakupan Produk:</span>
                                        <span class="text-brand-900/80">{{ $item['examples'] }}</span>
                                    </div>
                                    <div>
                                        <span class="font-extrabold text-brand-700">Fokus Pendampingan:</span>
                                        <span class="text-brand-900/80">{{ $item['focus'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Sub-section 2B: Jasa (7 Kategori) -->
            <div id="sertifikasi-jasa" class="scroll-mt-28 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-brand-200">
                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-brand-900">
                            {{ __('landing.services.jasa_heading') }}
                        </h3>
                        <p class="text-xs sm:text-sm text-brand-900/70">
                            {{ __('landing.services.jasa_subtitle') }}
                        </p>
                    </div>
                    <span class="self-start sm:self-auto rounded-full bg-brand-100 px-3 py-1 text-xs font-extrabold text-brand-700">
                        {{ __('landing.services.jasa_badge') }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                    @foreach ($jasaServices as $index => $item)
                        @php
                            $staggerClass = 'stagger-' . (($index % 4) + 1);
                        @endphp
                        <article
                            id="layanan-{{ $item['slug'] }}"
                            class="bento-card bento-interactive spotlight-surface reveal-item reveal-card {{ $staggerClass }} p-6 sm:p-7 flex flex-col justify-between gap-4 scroll-mt-28"
                        >
                            <div class="relative z-10 space-y-3.5">
                                <div class="flex items-start justify-between gap-3">
                                    <h4 class="text-lg sm:text-xl font-extrabold text-brand-900">
                                        {{ $item['title'] }}
                                    </h4>
                                    <x-icon-morph :name="$item['icon']" size-class="size-10 shrink-0" />
                                </div>

                                <p class="text-sm text-brand-900/80 leading-relaxed">
                                    {{ $item['description'] }}
                                </p>

                                <div class="pt-3 border-t border-brand-200/70 space-y-2 text-xs sm:text-sm">
                                    <div>
                                        <span class="font-extrabold text-brand-900">Cakupan Unit Usaha:</span>
                                        <span class="text-brand-900/80">{{ $item['examples'] }}</span>
                                    </div>
                                    <div>
                                        <span class="font-extrabold text-brand-700">Fokus Standar SJPH:</span>
                                        <span class="text-brand-900/80">{{ $item['focus'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section 3: Layanan Legalitas Usaha Pendukung (Secara Rinci) -->
        <section id="legalitas-pendukung" aria-labelledby="supporting-legality-heading" class="scroll-mt-28 space-y-7">
            <div class="max-w-3xl space-y-2 reveal-item reveal-card">
                @if (! empty(__('landing.other_services.eyebrow')))
                    <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                        {{ __('landing.other_services.eyebrow') }}
                    </p>
                @endif
                <h2 id="supporting-legality-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
                    {{ __('landing.other_services.title') }}
                </h2>
                <p class="text-sm sm:text-base text-brand-900/75">
                    {{ __('landing.other_services.subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                @foreach ($otherServices as $idx => $item)
                    @php
                        $staggerClass = 'stagger-' . (($idx % 4) + 1);
                    @endphp
                    <article
                        id="legalitas-{{ $item['slug'] }}"
                        class="bento-card bento-interactive spotlight-surface reveal-item reveal-scale {{ $staggerClass }} p-6 sm:p-7 flex flex-col justify-between gap-5 scroll-mt-28"
                    >
                        <div class="relative z-10 space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-lg sm:text-xl font-extrabold text-brand-900">
                                    {{ $item['title'] }}
                                </h3>
                                <x-icon-morph :name="$item['icon']" size-class="size-10 shrink-0" />
                            </div>

                            <p class="text-sm text-brand-900/80 leading-relaxed">
                                {{ $item['description'] }}
                            </p>

                            @if (! empty($item['requirements']))
                                <div class="pt-3 border-t border-brand-200/70 space-y-2">
                                    <p class="text-xs font-extrabold uppercase tracking-wider text-brand-700">
                                        Persyaratan & Data Dasar:
                                    </p>
                                    <ul class="space-y-1.5 text-xs sm:text-sm text-brand-900/85">
                                        @foreach ($item['requirements'] as $req)
                                            <li class="flex items-start gap-2">
                                                <x-phosphor-check-circle-fill class="size-4 text-brand-700 shrink-0 mt-0.5" aria-hidden="true" />
                                                <span>{{ $req }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <!-- Section 4: Ruang Lingkup Layanan (Alur/Proses Pendampingan) Setelah Daftar Layanan -->
        <section id="ruang-lingkup" aria-labelledby="scope-services-heading" class="scroll-mt-28 space-y-7">
            <div class="max-w-3xl space-y-2 reveal-item reveal-card">
                <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    {{ __('landing.scope.eyebrow') }}
                </p>
                <h2 id="scope-services-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-900">
                    {{ __('landing.scope.title') }}
                </h2>
                <p class="text-sm sm:text-base text-brand-900/75">
                    {{ __('landing.scope.subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                @foreach ($scopeItems as $index => $scope)
                    @php
                        $isFeatured = ! empty($scope['featured']);
                        $colSpan = $isFeatured ? 'md:col-span-2' : 'md:col-span-1';
                        $staggerClass = 'stagger-' . (($index % 4) + 1);
                    @endphp
                    <article
                        id="lingkup-{{ $scope['slug'] }}"
                        class="{{ $colSpan }} bento-card bento-interactive spotlight-surface reveal-item reveal-card {{ $staggerClass }} p-6 sm:p-8 flex flex-col justify-between gap-5 scroll-mt-28"
                    >
                        <span id="layanan-{{ $scope['slug'] }}" class="sr-only"></span>
                        <div class="relative z-10 space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="space-y-1">
                                    <span class="inline-flex items-center rounded-full bg-brand-100 px-3 py-1 text-xs font-extrabold text-brand-700">
                                        Tahap {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <h3 class="text-xl sm:text-2xl font-extrabold text-brand-900 pt-1">
                                        {{ $scope['title'] }}
                                    </h3>
                                </div>
                                <x-icon-morph :name="$scope['icon']" size-class="size-10 sm:size-11 shrink-0" />
                            </div>

                            <p class="text-sm sm:text-base text-brand-900/80 leading-relaxed">
                                {{ $scope['description'] }}
                            </p>

                            @if (! empty($scope['deliverables']))
                                <div class="pt-3 border-t border-brand-200/70 space-y-2">
                                    <p class="text-xs font-extrabold uppercase tracking-wider text-brand-700">
                                        Rincian Ruang Lingkup Pendampingan:
                                    </p>
                                    <ul class="space-y-1.5 text-xs sm:text-sm text-brand-900/85">
                                        @foreach ($scope['deliverables'] as $point)
                                            <li class="flex items-start gap-2">
                                                <x-phosphor-check-circle-fill class="size-4 text-brand-700 shrink-0 mt-0.5" aria-hidden="true" />
                                                <span>{{ $point }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        @if (! empty($scope['output']))
                            <div class="relative z-10 rounded-2xl bg-brand-100/70 p-3.5 flex items-start gap-2.5 text-xs sm:text-sm">
                                <x-phosphor-seal-check-duotone class="size-5 text-brand-700 shrink-0 mt-0.5" aria-hidden="true" />
                                <div>
                                    <span class="font-extrabold text-brand-900">Output Tahapan:</span>
                                    <span class="text-brand-900/80">{{ $scope['output'] }}</span>
                                </div>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>

        <!-- Section 5: Centralized Consultation Banner -->
        <section aria-labelledby="services-cta-heading" class="bento-card-purple spotlight-surface reveal-item reveal-hero p-6 sm:p-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="relative z-10 max-w-2xl space-y-2">
                <h2 id="services-cta-heading" class="text-xl sm:text-2xl font-extrabold text-white leading-snug">
                    {{ $servicesPage['cta_banner_title'] }}
                </h2>
                <p class="text-sm sm:text-base text-white/90 leading-relaxed">
                    {{ $servicesPage['cta_banner_subtitle'] }}
                </p>
            </div>

            <div class="relative z-10 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                <button
                    type="button"
                    @click="$dispatch('open-lead-modal')"
                    class="btn-outline-light px-5 py-3 text-sm sm:text-base cursor-pointer"
                >
                    <span>{{ $servicesPage['cta_form'] }}</span>
                    <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                </button>
                <a
                    href="{{ route('wa.redirect', ['source' => 'layanan']) }}"
                    class="btn-wa px-5 py-3 text-sm sm:text-base"
                >
                    <x-phosphor-whatsapp-logo-fill class="size-5 shrink-0" aria-hidden="true" />
                    <span>{{ $servicesPage['cta_wa'] }}</span>
                </a>
            </div>
        </section>
    </div>
</x-layouts.app>

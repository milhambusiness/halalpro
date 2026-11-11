@php
    $productGroups = (array) __('landing.form.product_groups');
    $schemeOptions = (array) __('landing.form.scheme_options');
    $calloutPoints = (array) __('landing.form.callout_points');
@endphp

<section
    id="penawaran"
    aria-labelledby="lead-form-heading"
    class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 pb-12 scroll-mt-24"
>
    <!-- Section Header -->
    <div class="max-w-3xl space-y-2 mb-7 sm:mb-9 reveal-item reveal-card">
        <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
            {{ __('landing.form.eyebrow') }}
        </p>
        <h2 id="lead-form-heading" class="text-2xl sm:text-4xl font-extrabold tracking-tight text-brand-900 leading-tight">
            {{ __('landing.form.card_title') }}
        </h2>
        <p class="text-sm sm:text-base text-brand-900/75 leading-relaxed">
            {{ __('landing.form.card_subtitle') }}
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">
        <!-- Left Purple Value & Motivation Card (5 columns, Engaging & Clean) -->
        <div class="lg:col-span-5 bento-card-purple spotlight-surface p-7 sm:p-10 flex flex-col justify-between gap-6 shadow-xl reveal-item reveal-slide-left">
            <div class="relative z-10 space-y-3">
                <h3 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                    {{ __('landing.form.callout_title') }}
                </h3>
                <p class="text-xs sm:text-sm text-white/90 leading-relaxed">
                    {{ __('landing.form.callout_subtitle') }}
                </p>
            </div>

            <!-- 3 Clean Highlight Points -->
            <ul class="relative z-10 space-y-3">
                @foreach ($calloutPoints as $point)
                    <li class="flex items-center gap-3">
                        <x-phosphor-check-circle-fill class="size-5 text-brand-200 shrink-0" aria-hidden="true" />
                        <span class="text-xs sm:text-sm font-bold text-white leading-snug">
                            {{ $point }}
                        </span>
                    </li>
                @endforeach
            </ul>

            <!-- Bottom Note -->
            <div class="relative z-10 pt-4 border-t border-white/20">
                <p class="text-xs text-brand-200/90 leading-relaxed">
                    {{ __('landing.form.callout_footer') }}
                </p>
            </div>
        </div>

        <!-- Right Lead Form Bento Card (7 columns, FR-03..FR-08, FR-18) -->
        <div class="lg:col-span-7 bento-card p-6 sm:p-8 shadow-xl border border-brand-200/70 reveal-item reveal-slide-right stagger-1 !overflow-visible">
            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                    <div class="flex items-start gap-2.5">
                        <x-phosphor-warning-circle-fill class="size-5 text-red-600 shrink-0 mt-0.5" aria-hidden="true" />
                        <div>
                            <p class="font-bold">Mohon periksa kembali isian formulir Anda:</p>
                            <ul class="mt-1 list-disc pl-4 space-y-0.5 text-xs sm:text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('lead.store') }}"
                novalidate
                x-data="leadFormState({
                    name: @js(old('name', '')),
                    whatsapp: @js(old('whatsapp', '')),
                })"
                class="space-y-4"
            >
                @csrf

                <!-- Honeypot Anti-Spam Field (FR-06) -->
                <div class="hp-trap-wrap" aria-hidden="true">
                    <label for="website_url">Jangan isi kolom ini</label>
                    <input
                        type="text"
                        id="website_url"
                        name="website_url"
                        value=""
                        tabindex="-1"
                        autocomplete="off"
                    />
                </div>

                <!-- UTM Hidden Fields (FR-08) -->
                <input type="hidden" name="utm_source" value="{{ old('utm_source', $utm['utm_source'] ?? '') }}">
                <input type="hidden" name="utm_medium" value="{{ old('utm_medium', $utm['utm_medium'] ?? '') }}">
                <input type="hidden" name="utm_campaign" value="{{ old('utm_campaign', $utm['utm_campaign'] ?? '') }}">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Name (Required) -->
                    <div class="min-w-0">
                        <div class="floating-group">
                            <input
                                type="text"
                                id="lead-name"
                                name="name"
                                value="{{ old('name') }}"
                                x-model="name"
                                @blur="touched.name = true"
                                placeholder=" "
                                required
                                autocomplete="name"
                                :class="{
                                    'is-valid': nameStatus === 'valid',
                                    'is-invalid': nameStatus === 'invalid' || {{ $errors->has('name') ? 'true' : 'false' }}
                                }"
                                class="floating-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            />
                            <label for="lead-name" class="floating-label">
                                {{ __('landing.form.fields.name') }}
                            </label>
                            <span class="pointer-events-none absolute right-3 top-4">
                                <x-phosphor-check-circle-fill
                                    x-show="nameStatus === 'valid'"
                                    x-cloak
                                    class="size-5 text-green-600"
                                    aria-hidden="true"
                                />
                                <x-phosphor-warning-circle-fill
                                    x-show="nameStatus === 'invalid'"
                                    x-cloak
                                    class="size-5 text-red-600"
                                    aria-hidden="true"
                                />
                            </span>
                        </div>
                        @error('name')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Business Name (Optional) -->
                    <div class="min-w-0">
                        <div class="floating-group">
                            <input
                                type="text"
                                id="lead-business"
                                name="business_name"
                                value="{{ old('business_name') }}"
                                placeholder=" "
                                autocomplete="organization"
                                class="floating-input {{ $errors->has('business_name') ? 'is-invalid' : '' }}"
                            />
                            <label for="lead-business" class="floating-label">
                                {{ __('landing.form.fields.business_name') }}
                            </label>
                        </div>
                        @error('business_name')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- WhatsApp Number (Required) -->
                    <div class="min-w-0">
                        <div class="floating-group">
                            <input
                                type="tel"
                                id="lead-whatsapp"
                                name="whatsapp"
                                value="{{ old('whatsapp') }}"
                                x-model="whatsapp"
                                @blur="touched.whatsapp = true"
                                placeholder=" "
                                required
                                inputmode="tel"
                                autocomplete="tel"
                                :class="{
                                    'is-valid': whatsappStatus === 'valid',
                                    'is-invalid': whatsappStatus === 'invalid' || {{ $errors->has('whatsapp') ? 'true' : 'false' }}
                                }"
                                class="floating-input {{ $errors->has('whatsapp') ? 'is-invalid' : '' }}"
                            />
                            <label for="lead-whatsapp" class="floating-label">
                                {{ __('landing.form.fields.whatsapp') }}
                            </label>
                            <span class="pointer-events-none absolute right-3 top-4">
                                <x-phosphor-check-circle-fill
                                    x-show="nameStatus === 'valid'"
                                    x-cloak
                                    class="size-5 text-green-600"
                                    aria-hidden="true"
                                />
                                <x-phosphor-warning-circle-fill
                                    x-show="nameStatus === 'invalid'"
                                    x-cloak
                                    class="size-5 text-red-600"
                                    aria-hidden="true"
                                />
                            </span>
                        </div>
                        @error('whatsapp')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category / Service Type (Grouped: Barang, Jasa, Legalitas Pendukung) -->
                    <div class="min-w-0">
                        <div
                            class="floating-group relative"
                            :class="{ 'z-50': openCategory, 'z-20': !openCategory }"
                            x-data="{
                                openCategory: false,
                                selectedCategory: @js(old('product_type', 'Makanan dan minuman')),
                                selectCategory(val) {
                                    this.selectedCategory = val;
                                    this.openCategory = false;
                                }
                            }"
                            @click.outside="openCategory = false"
                            @keydown.escape.stop="openCategory = false"
                        >
                            <input
                                type="hidden"
                                id="lead-product-type"
                                name="product_type"
                                :value="selectedCategory"
                                value="{{ old('product_type', 'Makanan dan minuman') }}"
                            />

                            <button
                                type="button"
                                id="lead-product-type-btn"
                                @click="openCategory = !openCategory"
                                :aria-expanded="openCategory.toString()"
                                aria-haspopup="listbox"
                                aria-label="{{ __('landing.form.fields.product_type') }}"
                                class="floating-input custom-select-trigger w-full text-left flex items-center justify-between cursor-pointer {{ $errors->has('product_type') ? 'is-invalid' : '' }}"
                                :class="{ 'is-open': openCategory }"
                            >
                                <span class="truncate block w-full pr-4 text-brand-900 font-medium" x-text="selectedCategory">{{ old('product_type', 'Makanan dan minuman') }}</span>
                            </button>

                            <label for="lead-product-type-btn" class="floating-label">
                                {{ __('landing.form.fields.product_type') }}
                            </label>

                            <span
                                class="pointer-events-none absolute right-3 top-4 text-brand-700 transition-transform duration-200"
                                :class="{ 'rotate-180': openCategory }"
                                aria-hidden="true"
                            >
                                <x-phosphor-caret-down-bold class="size-4" />
                            </span>

                            <div
                                x-show="openCategory"
                                x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1"
                                role="listbox"
                                class="custom-select-menu absolute left-0 right-0 top-full mt-1.5 z-50 w-full max-w-full rounded-2xl bg-white border border-brand-200/90 shadow-2xl p-1.5 max-h-60 overflow-y-auto overscroll-contain focus:outline-none"
                            >
                                @foreach ($productGroups as $groupLabel => $groupItems)
                                    <div class="px-2.5 pt-2 pb-1 text-[11px] font-extrabold tracking-wider uppercase text-brand-700/80 sticky top-0 bg-white/95 backdrop-blur-xs">
                                        {{ $groupLabel }}
                                    </div>
                                    @foreach ($groupItems as $val => $label)
                                        <button
                                            type="button"
                                            role="option"
                                            :aria-selected="selectedCategory === @js($val) ? 'true' : 'false'"
                                            @click="selectCategory(@js($val))"
                                            class="w-full text-left px-3 py-2 text-xs sm:text-sm font-medium rounded-xl transition-colors flex items-center justify-between hover:bg-brand-50 hover:text-brand-900 focus:bg-brand-50 focus:text-brand-900 focus:outline-none cursor-pointer"
                                            :class="selectedCategory === @js($val) ? 'bg-brand-100/70 text-brand-900 font-semibold' : 'text-brand-900/85'"
                                        >
                                            <span class="truncate">{{ $label }}</span>
                                            <span x-show="selectedCategory === @js($val)" class="text-brand-700 shrink-0 ml-2" aria-hidden="true">
                                                <x-phosphor-check-bold class="size-3.5" />
                                            </span>
                                        </button>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>
                        @error('product_type')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Scheme Interest (Required) -->
                <div class="min-w-0">
                    <div
                        class="floating-group relative"
                        :class="{ 'z-40': openScheme, 'z-10': !openScheme }"
                        x-data="{
                            openScheme: false,
                            selectedScheme: @js(old('scheme_interest', 'Belum tahu')),
                            selectScheme(val) {
                                this.selectedScheme = val;
                                this.openScheme = false;
                            }
                        }"
                        @click.outside="openScheme = false"
                        @keydown.escape.stop="openScheme = false"
                    >
                        <input
                            type="hidden"
                            id="lead-scheme"
                            name="scheme_interest"
                            :value="selectedScheme"
                            value="{{ old('scheme_interest', 'Belum tahu') }}"
                        />

                        <button
                            type="button"
                            id="lead-scheme-btn"
                            @click="openScheme = !openScheme"
                            :aria-expanded="openScheme.toString()"
                            aria-haspopup="listbox"
                            aria-label="{{ __('landing.form.fields.scheme_interest') }}"
                            class="floating-input custom-select-trigger w-full text-left flex items-center justify-between cursor-pointer {{ $errors->has('scheme_interest') ? 'is-invalid' : '' }}"
                            :class="{ 'is-open': openScheme }"
                        >
                            <span class="truncate block w-full pr-4 text-brand-900 font-medium" x-text="selectedScheme">{{ old('scheme_interest', 'Belum tahu') }}</span>
                        </button>

                        <label for="lead-scheme-btn" class="floating-label">
                            {{ __('landing.form.fields.scheme_interest') }}
                        </label>

                        <span
                            class="pointer-events-none absolute right-3 top-4 text-brand-700 transition-transform duration-200"
                            :class="{ 'rotate-180': openScheme }"
                            aria-hidden="true"
                        >
                            <x-phosphor-caret-down-bold class="size-4" />
                        </span>

                        <div
                            x-show="openScheme"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-1"
                            role="listbox"
                            class="custom-select-menu absolute left-0 right-0 top-full mt-1.5 z-40 w-full max-w-full rounded-2xl bg-white border border-brand-200/90 shadow-2xl p-1.5 max-h-60 overflow-y-auto overscroll-contain focus:outline-none"
                        >
                            @foreach ($schemeOptions as $val => $label)
                                <button
                                    type="button"
                                    role="option"
                                    :aria-selected="selectedScheme === @js($val) ? 'true' : 'false'"
                                    @click="selectScheme(@js($val))"
                                    class="w-full text-left px-3 py-2 text-xs sm:text-sm font-medium rounded-xl transition-colors flex items-center justify-between hover:bg-brand-50 hover:text-brand-900 focus:bg-brand-50 focus:text-brand-900 focus:outline-none cursor-pointer"
                                    :class="selectedScheme === @js($val) ? 'bg-brand-100/70 text-brand-900 font-semibold' : 'text-brand-900/85'"
                                >
                                    <span class="truncate">{{ $label }}</span>
                                    <span x-show="selectedScheme === @js($val)" class="text-brand-700 shrink-0 ml-2" aria-hidden="true">
                                        <x-phosphor-check-bold class="size-3.5" />
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @error('scheme_interest')
                        <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Optional Short Message -->
                <div>
                    <div class="floating-group">
                        <textarea
                            id="lead-message"
                            name="message"
                            rows="2"
                            placeholder=" "
                            class="floating-input min-h-20 {{ $errors->has('message') ? 'is-invalid' : '' }}"
                        >{{ old('message') }}</textarea>
                        <label for="lead-message" class="floating-label">
                            {{ __('landing.form.fields.message') }}
                        </label>
                    </div>
                    @error('message')
                        <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Privacy Consent Checkbox (FR-03 & Section 5 Privacy) -->
                <div class="pt-1">
                    <label for="lead-consent" class="flex items-start gap-3 cursor-pointer min-h-11 py-1">
                        <input
                            type="checkbox"
                            id="lead-consent"
                            name="consent"
                            value="1"
                            @checked(old('consent'))
                            required
                            class="mt-1 size-5 rounded border-brand-300 text-brand-700 focus:ring-brand-500"
                        />
                        <span class="text-xs sm:text-sm text-brand-900/85 leading-relaxed">
                            {{ __('landing.form.fields.consent') }}
                            <a
                                href="{{ route('privacy') }}"
                                class="font-bold text-brand-700 hover:text-brand-500 underline decoration-brand-300 underline-offset-4"
                            >
                                {{ __('landing.form.fields.privacy_link') }}
                            </a>.*
                        </span>
                    </label>
                    @error('consent')
                        <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit CTA Button -->
                <button type="submit" class="btn-wa w-full py-3.5 text-base cursor-pointer">
                    <x-phosphor-whatsapp-logo-fill class="size-5 shrink-0" aria-hidden="true" />
                    <span>{{ __('landing.form.submit') }}</span>
                    <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                </button>
            </form>
        </div>
    </div>
</section>

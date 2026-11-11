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
        <div class="lg:col-span-7 bento-card p-6 sm:p-8 shadow-xl border border-brand-200/70 reveal-item reveal-slide-right stagger-1 overflow-hidden">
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
                        <div class="floating-group">
                            <select
                                id="lead-product-type"
                                name="product_type"
                                required
                                class="floating-select w-full max-w-full truncate appearance-none {{ $errors->has('product_type') ? 'is-invalid' : '' }}"
                            >
                                @foreach ($productGroups as $groupLabel => $groupItems)
                                    <optgroup label="{{ $groupLabel }}">
                                        @foreach ($groupItems as $val => $label)
                                            <option value="{{ $val }}" @selected(old('product_type', 'Makanan dan minuman') === $val)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <label for="lead-product-type" class="floating-label">
                                {{ __('landing.form.fields.product_type') }}
                            </label>
                            <span class="pointer-events-none absolute right-3 top-4 text-brand-700">
                                <x-phosphor-caret-down-bold class="size-4" aria-hidden="true" />
                            </span>
                        </div>
                        @error('product_type')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Scheme Interest (Required) -->
                <div class="min-w-0">
                    <div class="floating-group">
                        <select
                            id="lead-scheme"
                            name="scheme_interest"
                            required
                            class="floating-select w-full max-w-full truncate appearance-none {{ $errors->has('scheme_interest') ? 'is-invalid' : '' }}"
                        >
                            @foreach ($schemeOptions as $val => $label)
                                <option value="{{ $val }}" @selected(old('scheme_interest', 'Belum tahu') === $val)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <label for="lead-scheme" class="floating-label">
                            {{ __('landing.form.fields.scheme_interest') }}
                        </label>
                        <span class="pointer-events-none absolute right-3 top-4 text-brand-700">
                            <x-phosphor-caret-down-bold class="size-4" aria-hidden="true" />
                        </span>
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

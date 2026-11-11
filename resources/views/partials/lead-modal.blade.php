@php
    $productGroups = (array) __('landing.form.product_groups');
    $schemeOptions = (array) __('landing.form.scheme_options');
    $utm = request()->only(['utm_source', 'utm_medium', 'utm_campaign']);
@endphp

<div
    x-data="leadModal"
    @open-lead-modal.window="open()"
    @close-lead-modal.window="close()"
    @keydown.escape.window="close()"
>
    <!-- Floating Pill Button: Opens Lead Form Popup (No page scroll) -->
    <div class="fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-40">
        <button
            type="button"
            id="floating-lead-btn"
            @click="open()"
            class="group inline-flex items-center gap-2.5 px-4 sm:px-5 py-3 rounded-full bg-brand-700 hover:bg-brand-800 text-white font-bold text-xs sm:text-sm shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 active:scale-95 border border-white/25 cursor-pointer ring-4 ring-brand-700/10 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500"
            aria-haspopup="dialog"
            :aria-expanded="isOpen ? 'true' : 'false'"
            aria-label="Buka formulir pengajuan konsultasi WhatsApp"
        >
            <span class="inline-flex size-6 sm:size-7 items-center justify-center rounded-full bg-emerald-500 text-white shrink-0 group-hover:scale-110 transition-transform">
                <x-phosphor-whatsapp-logo-fill class="size-3.5 sm:size-4" aria-hidden="true" />
            </span>
            <span class="tracking-wide">Konsultasi WhatsApp</span>
        </button>
    </div>

    <!-- Popup Modal Backdrop & Dialog (Focused Single-Card Form Dialog) -->
    <template x-teleport="body">
        <div
            x-show="isOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-lead-form-heading"
            class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5 lg:p-6 overflow-y-auto"
        >
            <!-- Scrim / Backdrop -->
            <div
                x-show="isOpen"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="close()"
                class="fixed inset-0 bg-brand-900/60 backdrop-blur-sm cursor-pointer"
                aria-hidden="true"
            ></div>

            <!-- Modal Content (Focused Single-Card Form Dialog) -->
            <div
                x-show="isOpen"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                @click.stop
                class="relative z-10 w-full max-w-2xl max-h-[92vh] overflow-y-auto overflow-x-hidden rounded-3xl bg-white p-5 sm:p-8 shadow-2xl border border-brand-200/80 my-auto"
            >
                <!-- Close Button -->
                <button
                    type="button"
                    @click="close()"
                    aria-label="Tutup formulir"
                    class="absolute top-4 right-4 sm:top-6 sm:right-6 z-20 inline-flex size-9 sm:size-10 items-center justify-center rounded-full bg-brand-50 hover:bg-brand-100 text-brand-900 shadow-sm transition-all hover:scale-105 active:scale-95 cursor-pointer border border-brand-200"
                >
                    <x-phosphor-x-bold class="size-4" aria-hidden="true" />
                </button>

                <!-- Section Header -->
                <div class="space-y-1.5 mb-5 pr-10">
                    <p class="text-xs sm:text-sm font-extrabold tracking-[0.14em] uppercase text-brand-700">
                        {{ __('landing.form.eyebrow') }}
                    </p>
                    <h2 id="modal-lead-form-heading" class="text-xl sm:text-2xl font-extrabold tracking-tight text-brand-900 leading-tight">
                        {{ __('landing.form.card_title') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-brand-900/75 leading-relaxed">
                        {{ __('landing.form.card_subtitle') }}
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-4 rounded-2xl border border-red-200 bg-red-50 p-3.5 text-xs sm:text-sm text-red-900">
                        <div class="flex items-start gap-2">
                            <x-phosphor-warning-circle-fill class="size-4 text-red-600 shrink-0 mt-0.5" aria-hidden="true" />
                            <div>
                                <p class="font-bold">Mohon periksa kembali isian formulir Anda:</p>
                                <ul class="mt-1 list-disc pl-4 space-y-0.5 text-xs">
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
                    class="space-y-3.5"
                >
                    @csrf

                    <!-- Honeypot Anti-Spam Field -->
                    <div class="hp-trap-wrap" aria-hidden="true">
                        <label for="modal_website_url">Jangan isi kolom ini</label>
                        <input
                            type="text"
                            id="modal_website_url"
                            name="website_url"
                            value=""
                            tabindex="-1"
                            autocomplete="off"
                        />
                    </div>

                    <!-- UTM Hidden Fields -->
                    <input type="hidden" name="utm_source" value="{{ old('utm_source', $utm['utm_source'] ?? '') }}">
                    <input type="hidden" name="utm_medium" value="{{ old('utm_medium', $utm['utm_medium'] ?? '') }}">
                    <input type="hidden" name="utm_campaign" value="{{ old('utm_campaign', $utm['utm_campaign'] ?? '') }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <!-- Name -->
                        <div class="min-w-0">
                            <div class="floating-group">
                                <input
                                    type="text"
                                    id="modal-lead-name"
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
                                <label for="modal-lead-name" class="floating-label">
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

                        <!-- Business Name -->
                        <div class="min-w-0">
                            <div class="floating-group">
                                <input
                                    type="text"
                                    id="modal-lead-business"
                                    name="business_name"
                                    value="{{ old('business_name') }}"
                                    placeholder=" "
                                    autocomplete="organization"
                                    class="floating-input {{ $errors->has('business_name') ? 'is-invalid' : '' }}"
                                />
                                <label for="modal-lead-business" class="floating-label">
                                    {{ __('landing.form.fields.business_name') }}
                                </label>
                            </div>
                            @error('business_name')
                                <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- WhatsApp -->
                        <div class="min-w-0">
                            <div class="floating-group">
                                <input
                                    type="tel"
                                    id="modal-lead-whatsapp"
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
                                <label for="modal-lead-whatsapp" class="floating-label">
                                    {{ __('landing.form.fields.whatsapp') }}
                                </label>
                                <span class="pointer-events-none absolute right-3 top-4">
                                    <x-phosphor-check-circle-fill
                                        x-show="whatsappStatus === 'valid'"
                                        x-cloak
                                        class="size-5 text-green-600"
                                        aria-hidden="true"
                                    />
                                    <x-phosphor-warning-circle-fill
                                        x-show="whatsappStatus === 'invalid'"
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

                        <!-- Product Type -->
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
                                    id="modal-lead-product-type"
                                    name="product_type"
                                    :value="selectedCategory"
                                    value="{{ old('product_type', 'Makanan dan minuman') }}"
                                />

                                <button
                                    type="button"
                                    id="modal-lead-product-type-btn"
                                    @click="openCategory = !openCategory"
                                    :aria-expanded="openCategory.toString()"
                                    aria-haspopup="listbox"
                                    aria-label="{{ __('landing.form.fields.product_type') }}"
                                    class="floating-input custom-select-trigger w-full text-left flex items-center justify-between cursor-pointer {{ $errors->has('product_type') ? 'is-invalid' : '' }}"
                                    :class="{ 'is-open': openCategory }"
                                >
                                    <span class="truncate block w-full pr-4 text-brand-900 font-medium" x-text="selectedCategory">{{ old('product_type', 'Makanan dan minuman') }}</span>
                                </button>

                                <label for="modal-lead-product-type-btn" class="floating-label">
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

                    <!-- Scheme Interest -->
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
                                id="modal-lead-scheme"
                                name="scheme_interest"
                                :value="selectedScheme"
                                value="{{ old('scheme_interest', 'Belum tahu') }}"
                            />

                            <button
                                type="button"
                                id="modal-lead-scheme-btn"
                                @click="openScheme = !openScheme"
                                :aria-expanded="openScheme.toString()"
                                aria-haspopup="listbox"
                                aria-label="{{ __('landing.form.fields.scheme_interest') }}"
                                class="floating-input custom-select-trigger w-full text-left flex items-center justify-between cursor-pointer {{ $errors->has('scheme_interest') ? 'is-invalid' : '' }}"
                                :class="{ 'is-open': openScheme }"
                            >
                                <span class="truncate block w-full pr-4 text-brand-900 font-medium" x-text="selectedScheme">{{ old('scheme_interest', 'Belum tahu') }}</span>
                            </button>

                            <label for="modal-lead-scheme-btn" class="floating-label">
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

                    <!-- Message -->
                    <div>
                        <div class="floating-group">
                            <textarea
                                id="modal-lead-message"
                                name="message"
                                rows="2"
                                placeholder=" "
                                class="floating-input min-h-16 {{ $errors->has('message') ? 'is-invalid' : '' }}"
                            >{{ old('message') }}</textarea>
                            <label for="modal-lead-message" class="floating-label">
                                {{ __('landing.form.fields.message') }}
                            </label>
                        </div>
                        @error('message')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Privacy Consent -->
                    <div class="pt-0.5">
                        <label for="modal-lead-consent" class="flex items-start gap-2.5 cursor-pointer min-h-10 py-1">
                            <input
                                type="checkbox"
                                id="modal-lead-consent"
                                name="consent"
                                value="1"
                                @checked(old('consent'))
                                required
                                class="mt-1 size-4 sm:size-5 rounded border-brand-300 text-brand-700 focus:ring-brand-500"
                            />
                            <span class="text-xs text-brand-900/85 leading-relaxed">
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

                    <!-- Submit Button -->
                    <button type="submit" class="btn-wa w-full py-3.5 text-sm sm:text-base cursor-pointer">
                        <x-phosphor-whatsapp-logo-fill class="size-5 shrink-0" aria-hidden="true" />
                        <span>{{ __('landing.form.submit') }}</span>
                        <x-phosphor-arrow-right-bold class="size-4 btn-arrow shrink-0" aria-hidden="true" />
                    </button>
                </form>
            </div>
        </div>
    </template>
</div>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>Login Admin — {{ config('halalpro.company_name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col justify-between bg-slate-50 text-brand-900 selection:bg-brand-200 selection:text-brand-900 relative overflow-x-hidden">
    <!-- Ambient subtle background glow -->
    <div class="ambient-canvas" aria-hidden="true">
        <div class="ambient-blob ambient-blob-1"></div>
        <div class="ambient-blob ambient-blob-2"></div>
        <div class="ambient-blob ambient-blob-3"></div>
    </div>

    <!-- Top mini bar: Back to public website -->
    <header class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <a
            href="{{ route('home') }}"
            class="inline-flex items-center gap-2 rounded-full border border-brand-200/80 bg-white/80 backdrop-blur-sm px-4 py-2 text-xs font-bold text-brand-800 hover:text-brand-950 hover:border-brand-400 transition-all shadow-2xs"
        >
            <x-phosphor-arrow-left-bold class="size-3.5" aria-hidden="true" />
            <span>Kembali ke Website HalalPro</span>
        </a>
    </header>

    <!-- Centered Card -->
    <main class="relative z-10 my-auto py-8 px-4 sm:px-6">
        <div class="mx-auto max-w-md">
            <div class="bento-card p-7 sm:p-9 space-y-6 shadow-lg border border-brand-200/80 bg-white">
                <!-- Branding Header -->
                <div class="space-y-2 text-center">
                    <div class="inline-flex justify-center mb-1">
                        <img
                            src="{{ asset('images/logo-mark.webp') }}"
                            alt="Logo HalalPro"
                            width="52"
                            height="52"
                            class="h-13 w-auto"
                        />
                    </div>
                    <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-700">
                        PANEL INTERNAL
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">
                        Masuk Admin HalalPro
                    </h1>
                    <p class="text-xs sm:text-sm text-brand-900/70 max-w-xs mx-auto">
                        Kelola data lead konsultasi dan dokumentasi galeri kegiatan.
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="rounded-2xl border border-red-200 bg-red-50 p-3.5 text-xs font-semibold text-red-700 flex items-center gap-2">
                        <x-phosphor-warning-circle-fill class="size-4 shrink-0" aria-hidden="true" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.authenticate') }}" class="space-y-4">
                    @csrf

                    <!-- Email Field: Stacked Label (immune to autofill overlaps) -->
                    <div class="space-y-1.5 text-left">
                        <label for="admin-email" class="block text-xs font-bold uppercase tracking-wider text-brand-900">
                            Email Admin
                        </label>
                        <input
                            type="email"
                            id="admin-email"
                            name="email"
                            value="{{ old('email', config('halalpro.admin_email')) }}"
                            required
                            autocomplete="username"
                            placeholder="nama@halalpro.id"
                            class="w-full rounded-2xl border border-brand-200 bg-brand-50/40 px-4 py-3 text-sm font-medium text-brand-900 placeholder:text-brand-900/30 focus:border-brand-600 focus:bg-white focus:outline-none transition-all"
                        />
                    </div>

                    <!-- Password Field: Stacked Label + Show/Hide Toggle Button -->
                    <div class="space-y-1.5 text-left" x-data="{ show: false }">
                        <label for="admin-password" class="block text-xs font-bold uppercase tracking-wider text-brand-900">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                :type="show ? 'text' : 'password'"
                                id="admin-password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                required
                                autocomplete="current-password"
                                class="w-full rounded-2xl border border-brand-200 bg-brand-50/40 pl-4 pr-12 py-3 text-sm font-medium text-brand-900 placeholder:text-brand-900/30 focus:border-brand-600 focus:bg-white focus:outline-none transition-all"
                            />
                            <button
                                type="button"
                                @click="show = !show"
                                class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 text-brand-600 hover:text-brand-900 focus:outline-none cursor-pointer transition-colors"
                                :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            >
                                <x-phosphor-eye-slash-duotone x-show="show" class="size-5" aria-hidden="true" />
                                <x-phosphor-eye-duotone x-show="!show" class="size-5" aria-hidden="true" />
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full min-h-12 rounded-full bg-brand-700 hover:bg-brand-800 px-6 py-3 text-sm font-bold text-white cursor-pointer transition-colors shadow-xs active:scale-[0.99]"
                    >
                        Masuk Panel Admin
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- Minimal bottom footer -->
    <footer class="relative z-10 w-full py-5 text-center text-xs text-brand-900/50">
        &copy; {{ date('Y') }} {{ config('halalpro.company_name') }} &bull; Akses Terbatas Khusus Tim Admin
    </footer>
</body>
</html>

@props([
    'title' => 'Admin Panel — ' . config('halalpro.company_name'),
    'activeTab' => 'leads',
])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $title }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-brand-900 selection:bg-brand-200 selection:text-brand-900">
    <!-- Admin Topbar -->
    <header class="sticky top-0 z-40 border-b border-brand-200/80 bg-white/95 backdrop-blur-md shadow-xs">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <!-- Brand Lockup (Logo + Teks HalalPro Indonesia) + Blue Admin Badge -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-full py-1 focus-visible:outline-2" aria-label="Dashboard Admin">
                        <img
                            src="{{ asset('images/logo-mark.webp') }}?v={{ @filemtime(public_path('images/logo-mark.webp')) ?: 1 }}"
                            alt="Logo HalalPro"
                            width="36"
                            height="36"
                            class="size-8 sm:size-9 shrink-0 object-contain"
                        />
                        <span class="inline-flex flex-col">
                            <span class="text-base sm:text-lg font-extrabold tracking-tight leading-none text-brand-700">
                                {{ config('halalpro.brand_short', 'HalalPro') }}
                            </span>
                            <span
                                class="mt-0.5 w-full flex items-center justify-between text-[0.45rem] sm:text-[0.5rem] font-medium leading-none text-brand-900/75 uppercase"
                                aria-hidden="true"
                            >
                                @foreach (mb_str_split((string) config('halalpro.brand_country', 'INDONESIA')) as $char)
                                    <span>{{ $char }}</span>
                                @endforeach
                            </span>
                        </span>
                    </a>

                    <span class="inline-flex items-center rounded-full bg-blue-50 border border-blue-200 px-2.5 py-0.5 text-xs font-bold text-blue-700 shadow-2xs">
                        Admin
                    </span>
                </div>

                <!-- Navigation Tabs (Center) - Tetap Ungu Selaras Website -->
                <nav class="hidden md:flex items-center gap-1.5 rounded-full border border-brand-200/80 bg-brand-50/60 p-1">
                    <a
                        href="{{ route('admin.dashboard', ['tab' => 'leads']) }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-bold transition-all {{ $activeTab === 'leads' ? 'bg-brand-700 text-white shadow-xs' : 'text-brand-900/70 hover:text-brand-900 hover:bg-white/60' }}"
                    >
                        <x-phosphor-users-duotone class="size-4" aria-hidden="true" />
                        <span>Data Leads & WhatsApp</span>
                    </a>
                    <a
                        href="{{ route('admin.dashboard', ['tab' => 'gallery']) }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-bold transition-all {{ $activeTab === 'gallery' ? 'bg-brand-700 text-white shadow-xs' : 'text-brand-900/70 hover:text-brand-900 hover:bg-white/60' }}"
                    >
                        <x-phosphor-images-duotone class="size-4" aria-hidden="true" />
                        <span>Kelola Galeri Kegiatan</span>
                    </a>
                </nav>

                <!-- Actions Right (View Site Ungu + Red Logout Button) -->
                <div class="flex items-center gap-2.5">
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-white hover:border-brand-400 hover:text-brand-950 px-3.5 py-1.5 text-xs font-bold text-brand-800 transition-colors shadow-2xs"
                    >
                        <span>Lihat Website</span>
                        <x-phosphor-arrow-square-out-bold class="size-3.5 text-brand-600" aria-hidden="true" />
                    </a>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-600 hover:text-white px-3.5 py-1.5 text-xs font-bold text-rose-700 transition-all cursor-pointer shadow-2xs"
                        >
                            <x-phosphor-sign-out-bold class="size-3.5" aria-hidden="true" />
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile Navigation Tabs (Row Below) -->
            <div class="flex md:hidden border-t border-brand-200/50 py-2 gap-2 overflow-x-auto">
                <a
                    href="{{ route('admin.dashboard', ['tab' => 'leads']) }}"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold {{ $activeTab === 'leads' ? 'bg-brand-700 text-white shadow-xs' : 'bg-brand-100 text-brand-900' }}"
                >
                    <x-phosphor-users-duotone class="size-3.5" aria-hidden="true" />
                    <span>Data Leads</span>
                </a>
                <a
                    href="{{ route('admin.dashboard', ['tab' => 'gallery']) }}"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold {{ $activeTab === 'gallery' ? 'bg-brand-700 text-white shadow-xs' : 'bg-brand-100 text-brand-900' }}"
                >
                    <x-phosphor-images-duotone class="size-3.5" aria-hidden="true" />
                    <span>Kelola Galeri Kegiatan</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 py-6 sm:py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-5">
            <!-- Flash Status Messages -->
            @if (session('status'))
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    role="alert"
                    class="rounded-2xl border border-emerald-200 bg-emerald-50/90 p-4 text-xs sm:text-sm font-semibold text-emerald-800 flex items-center justify-between gap-3 shadow-xs"
                >
                    <div class="flex items-center gap-2.5">
                        <x-phosphor-check-circle-fill class="size-5 shrink-0 text-emerald-600" aria-hidden="true" />
                        <span>{{ session('status') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-700 hover:text-emerald-900 p-1" aria-label="Tutup pesan">
                        <x-phosphor-x-bold class="size-4" aria-hidden="true" />
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div
                    role="alert"
                    class="rounded-2xl border border-red-200 bg-red-50/90 p-4 text-xs sm:text-sm font-semibold text-red-800 flex items-center gap-2.5 shadow-xs"
                >
                    <x-phosphor-warning-circle-fill class="size-5 shrink-0 text-red-600" aria-hidden="true" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{ $slot }}
        </div>
    </main>

    <!-- Admin Minimal Footer -->
    <footer class="mt-auto border-t border-brand-200/70 bg-white py-4 text-center text-xs text-brand-900/60">
        <div class="mx-auto max-w-7xl px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} {{ config('halalpro.company_name') }} &mdash; Panel Manajemen Internal</span>
            <span class="text-[11px] text-brand-900/40">Keamanan Sesi Terenkripsi &bull; Version 1.1</span>
        </div>
    </footer>
</body>
</html>

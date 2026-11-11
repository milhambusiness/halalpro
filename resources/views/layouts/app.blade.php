@props([
    'title' => __('landing.meta.title'),
    'description' => __('landing.meta.description'),
    'canonical' => url()->current(),
    'hideFloatingWa' => false,
    'noindex' => false,
])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if ($noindex)
        <meta name="robots" content="noindex, nofollow">
    @endif

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Open Graph / WhatsApp / Facebook Preview -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ config('halalpro.company_name') }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ asset('images/og-cover.jpg') }}">
    <meta property="og:image:secure_url" content="{{ asset('images/og-cover.jpg') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ config('halalpro.company_name') }} - Pendamping Sertifikasi Halal">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ asset('images/og-cover.jpg') }}">

    @php
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => config('halalpro.company_name'),
            'description' => __('landing.meta.description'),
            'url' => route('home'),
            'image' => asset('images/logo-full.webp'),
            'email' => config('halalpro.contact_email'),
            'telephone' => '+' . \App\Services\WhatsAppLink::normalizeNumber((string) config('halalpro.whatsapp_number')),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'JL. Pakuhaji RT 44 RW 19 Desa Sundawenang, Parungkuda',
                'addressLocality' => 'Sukabumi',
                'addressRegion' => 'Jawa Barat',
                'addressCountry' => 'ID',
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Indonesia',
            ],
            'slogan' => config('halalpro.tagline'),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col selection:bg-brand-200 selection:text-brand-900">
    @include('partials.preloader')

    <a
        href="#konten-utama"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-full focus:bg-brand-700 focus:px-5 focus:py-3 focus:text-sm focus:font-bold focus:text-white"
    >
        Langsung ke konten utama
    </a>

    <!-- Decorative Ambient Gradient Blobs -->
    <div class="ambient-canvas" aria-hidden="true">
        <div class="ambient-blob ambient-blob-1"></div>
        <div class="ambient-blob ambient-blob-2"></div>
        <div class="ambient-blob ambient-blob-3"></div>
    </div>

    @include('partials.header')

    <main id="konten-utama" class="relative z-10 flex-1 pb-14">
        {{ $slot }}
    </main>

    @include('partials.footer')

    @if (! ($hideFloatingWa ?? false))
        @include('partials.lead-modal')
    @endif
</body>
</html>

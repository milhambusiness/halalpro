@php
    $isHome = request()->routeIs('home');
@endphp

<!-- Minimalist White Site Preloader (First Visit / Homepage Entry) -->
<div
    id="site-preloader"
    data-is-home="{{ $isHome ? '1' : '0' }}"
    role="status"
    aria-live="polite"
    aria-label="Memuat HalalPro Indonesia"
    class="fixed inset-0 z-[99999] flex items-center justify-center bg-white select-none"
>
    <!-- Simple Animated Purple Icon Logo -->
    <div class="flex flex-col items-center justify-center p-4">
        <img
            src="{{ asset('images/logo-mark.webp') }}?v={{ @filemtime(public_path('images/logo-mark.webp')) ?: 1 }}"
            alt="{{ config('halalpro.company_name') }}"
            width="112"
            height="112"
            loading="eager"
            class="size-24 sm:size-28 object-contain preloader-emblem"
        />
        <span class="sr-only">Memuat HalalPro Indonesia...</span>
    </div>
</div>

<script>
    (function () {
        try {
            var preloader = document.getElementById('site-preloader');
            if (!preloader) return;
            var isHome = preloader.getAttribute('data-is-home') === '1';
            var hasSeen = sessionStorage.getItem('hp_preloader_seen') === '1';
            if (!isHome && hasSeen) {
                preloader.style.display = 'none';
                preloader.remove();
            }
        } catch (e) {}
    })();
</script>

<noscript>
    <style>#site-preloader { display: none !important; }</style>
</noscript>

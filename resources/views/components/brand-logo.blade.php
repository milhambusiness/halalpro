@props([
    'compact' => false,
])

<a
    href="{{ route('home') }}"
    class="inline-flex items-center gap-2.5 rounded-full py-1 pr-2 focus-visible:outline-2"
    aria-label="{{ config('halalpro.company_name') }} — Beranda"
>
    <img
        src="{{ asset('images/logo-mark.webp') }}"
        alt=""
        width="40"
        height="40"
        class="size-9 sm:size-10 shrink-0 object-contain"
    />
    <span class="inline-flex items-baseline gap-1.5 leading-none">
        <span class="text-xl sm:text-[1.35rem] font-extrabold tracking-tight text-brand-700">
            {{ config('halalpro.brand_short') }}
        </span>
        @unless ($compact)
            <span class="hidden sm:inline text-[0.68rem] font-semibold tracking-[0.22em] text-brand-900/70 uppercase">
                {{ config('halalpro.brand_country') }}
            </span>
        @endunless
    </span>
</a>

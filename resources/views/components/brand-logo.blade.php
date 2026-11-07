@props([
    'compact' => false,
])

<a
    href="{{ route('home') }}"
    class="inline-flex items-center gap-2.5 rounded-full py-1 pr-2 focus-visible:outline-2"
    aria-label="{{ config('halalpro.company_name') }} — Beranda"
>
    <img
        src="{{ asset('images/logo-mark.webp') }}?v={{ @filemtime(public_path('images/logo-mark.webp')) ?: 1 }}"
        alt=""
        width="40"
        height="40"
        class="size-9 sm:size-10 shrink-0 object-contain"
    />
    <span class="inline-flex flex-col">
        <span class="text-[1.2rem] sm:text-[1.35rem] font-extrabold tracking-tight leading-none text-brand-700">
            {{ config('halalpro.brand_short') }}
        </span>
        @unless ($compact)
            <span
                class="mt-1 w-full flex items-center justify-between text-[0.52rem] sm:text-[0.58rem] font-medium leading-none text-brand-900/75 uppercase"
                aria-hidden="true"
            >
                @foreach (mb_str_split((string) config('halalpro.brand_country')) as $char)
                    <span>{{ $char }}</span>
                @endforeach
            </span>
        @endunless
    </span>
</a>

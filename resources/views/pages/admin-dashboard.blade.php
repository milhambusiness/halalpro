<x-layouts.app
    :title="'Dashboard Lead & Klik WA — ' . config('halalpro.company_name')"
    :hide-floating-wa="true"
    :noindex="true"
>
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-12 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    RINGKASAN KONVERSI
                </p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900">
                    Panel Lead & Pelacakan WhatsApp
                </h1>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('admin.leads.export') }}"
                    class="btn-outline-brand text-sm px-4 py-2.5"
                >
                    <x-phosphor-file-text-duotone class="size-5 text-brand-700" aria-hidden="true" />
                    <span>Ekspor CSV Lead</span>
                </a>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="min-h-11 rounded-full border border-brand-200 bg-white px-4 py-2 text-sm font-bold text-brand-900 hover:border-brand-500 cursor-pointer"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- KPI Bento Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bento-card p-6 space-y-1">
                <p class="text-xs font-extrabold uppercase tracking-wider text-brand-700">Total Lead Form</p>
                <p class="text-3xl font-extrabold text-brand-900">{{ number_format($totalLeads) }}</p>
            </div>
            <div class="bento-card p-6 space-y-1">
                <p class="text-xs font-extrabold uppercase tracking-wider text-brand-700">Lead 7 Hari Terakhir</p>
                <p class="text-3xl font-extrabold text-brand-900">{{ number_format($leadsThisWeek) }}</p>
            </div>
            <div class="bento-card p-6 space-y-1">
                <p class="text-xs font-extrabold uppercase tracking-wider text-brand-700">Total Klik WhatsApp</p>
                <p class="text-3xl font-extrabold text-brand-900">{{ number_format($totalWaClicks) }}</p>
            </div>
        </div>

        <!-- WA Clicks Breakdown by Source -->
        <div class="bento-card p-6 space-y-4">
            <h2 class="text-base font-extrabold text-brand-900">Rincian Klik WhatsApp per Sumber (FR-21)</h2>
            @if ($clicksBySource->isEmpty())
                <p class="text-sm text-brand-900/65">Belum ada data klik WhatsApp yang tercatat.</p>
            @else
                <div class="flex flex-wrap gap-2.5">
                    @foreach ($clicksBySource as $row)
                        <span class="inline-flex items-center gap-2 rounded-full bg-brand-100 px-3.5 py-1.5 text-xs font-bold text-brand-900">
                            <span class="uppercase tracking-wider text-brand-700">{{ $row->source }}</span>
                            <span class="rounded-full bg-white px-2 py-0.5 text-brand-900">{{ $row->total }}</span>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Filter & Leads Table -->
        <div class="bento-card p-6 space-y-5">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-col sm:flex-row gap-3">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama, usaha, atau nomor WA..."
                    class="min-h-11 flex-1 rounded-full border border-brand-200 bg-white px-4 text-sm text-brand-900 focus:border-brand-500 focus:outline-none"
                />
                <select
                    name="scheme"
                    class="min-h-11 rounded-full border border-brand-200 bg-white px-4 text-sm text-brand-900 focus:border-brand-500 focus:outline-none"
                >
                    <option value="">Semua Jalur</option>
                    @foreach ((array) __('landing.form.scheme_options') as $val => $label)
                        <option value="{{ $val }}" @selected($selectedScheme === $val)>{{ $label }}</option>
                    @endforeach
                </select>
                <button
                    type="submit"
                    class="min-h-11 rounded-full bg-brand-700 px-5 text-sm font-bold text-white cursor-pointer"
                >
                    Terapkan Filter
                </button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-brand-200 text-xs font-extrabold uppercase tracking-wider text-brand-700">
                        <tr>
                            <th class="py-3 pr-4">Waktu</th>
                            <th class="py-3 pr-4">Nama & Usaha</th>
                            <th class="py-3 pr-4">WhatsApp</th>
                            <th class="py-3 pr-4">Produk & Jalur</th>
                            <th class="py-3 pr-4">Catatan / UTM</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-200/50">
                        @forelse ($leads as $lead)
                            <tr class="align-top">
                                <td class="py-3.5 pr-4 whitespace-nowrap text-xs text-brand-900/70">
                                    {{ $lead->created_at?->format('d/m/Y H:i') }}
                                </td>
                                <td class="py-3.5 pr-4">
                                    <div class="font-bold text-brand-900">{{ $lead->name }}</div>
                                    @if ($lead->business_name)
                                        <div class="text-xs text-brand-900/70">{{ $lead->business_name }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 pr-4 whitespace-nowrap">
                                    <a
                                        href="https://wa.me/{{ $lead->whatsapp }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="inline-flex items-center gap-1 font-semibold text-brand-700 hover:text-brand-500 underline"
                                    >
                                        <x-phosphor-whatsapp-logo-duotone class="size-4" aria-hidden="true" />
                                        <span>{{ $lead->whatsapp }}</span>
                                    </a>
                                </td>
                                <td class="py-3.5 pr-4">
                                    <div class="font-semibold text-brand-900">{{ $lead->product_type }}</div>
                                    <span class="inline-block mt-0.5 rounded-full bg-brand-100 px-2.5 py-0.5 text-xs font-bold text-brand-700">
                                        {{ $lead->scheme_interest }}
                                    </span>
                                </td>
                                <td class="py-3.5 pr-4 max-w-xs">
                                    @if ($lead->message)
                                        <p class="text-xs text-brand-900/85">{{ $lead->message }}</p>
                                    @endif
                                    @if ($lead->utm_source || $lead->utm_campaign)
                                        <p class="mt-1 text-[11px] text-brand-900/55">
                                            UTM: {{ $lead->utm_source ?: '-' }} / {{ $lead->utm_medium ?: '-' }} / {{ $lead->utm_campaign ?: '-' }}
                                        </p>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-sm text-brand-900/65">
                                    Belum ada data lead yang sesuai kriteria pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $leads->links() }}
            </div>
        </div>
    </section>
</x-layouts.app>

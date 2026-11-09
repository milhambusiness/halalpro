<x-layouts.admin
    :title="'Dashboard Admin — ' . config('halalpro.company_name')"
    :active-tab="$activeTab"
>
    <!-- TAB 1: DATA LEADS & WHATSAPP TRACKING -->
    @if ($activeTab === 'leads')
        <div class="space-y-6">
            <!-- Header Row -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-700">
                        RINGKASAN KONVERSI
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">
                        Panel Lead & Pelacakan WhatsApp
                    </h1>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('admin.leads.export') }}"
                        class="btn-outline-brand text-sm px-4 py-2.5 shadow-2xs"
                    >
                        <x-phosphor-file-text-duotone class="size-5 text-brand-700" aria-hidden="true" />
                        <span>Ekspor CSV Lead</span>
                    </a>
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
                    <input type="hidden" name="tab" value="leads" />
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
                        class="min-h-11 rounded-full bg-brand-700 hover:bg-brand-800 px-5 text-sm font-bold text-white cursor-pointer transition-colors"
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
                                    <td colspan="5" class="py-8 text-center text-sm text-brand-900/60">
                                        Belum ada data lead yang cocok dengan pencarian.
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
        </div>
    @endif

    <!-- TAB 2: KELOLA GALERI KEGIATAN -->
    @if ($activeTab === 'gallery')
        <div class="space-y-6" x-data="{ showUploadForm: false }">
            <!-- Header Row -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-700">
                            MANAJEMEN KONTEN
                        </p>
                        <span class="rounded-full bg-brand-100 px-2.5 py-0.5 text-[11px] font-bold text-brand-800">
                            {{ $totalActivities }} Kegiatan
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">
                        Kelola Galeri & Dokumentasi Kegiatan
                    </h1>
                    <p class="text-xs sm:text-sm text-brand-900/70 mt-1">
                        Foto yang diunggah akan otomatis ditampilkan di halaman <a href="{{ route('gallery') }}" target="_blank" class="text-brand-700 font-bold underline">Galeri Publik</a> dan carousel beranda.
                    </p>
                </div>

                <div>
                    <button
                        type="button"
                        @click="showUploadForm = !showUploadForm"
                        class="btn-wa text-sm px-5 py-2.5 cursor-pointer shadow-xs"
                    >
                        <x-phosphor-plus-circle-bold class="size-4 shrink-0" aria-hidden="true" />
                        <span x-text="showUploadForm ? 'Tutup Formulir' : '+ Unggah Dokumentasi Baru'"></span>
                    </button>
                </div>
            </div>

            <!-- Upload Activity Form (Collapsible Card) -->
            <div
                x-show="showUploadForm"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-cloak
                class="bento-card p-6 sm:p-8 space-y-6 border-2 border-brand-300/80 bg-white"
            >
                <div class="flex items-center justify-between border-b border-brand-200/80 pb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="size-9 rounded-full bg-brand-100 flex items-center justify-center text-brand-700">
                            <x-phosphor-cloud-arrow-up-duotone class="size-5" aria-hidden="true" />
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-brand-900">Formulir Tambah Dokumentasi Baru</h2>
                            <p class="text-xs text-brand-900/60">Foto akan otomatis dikonversi ke format WebP ringan teroptimasi.</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="showUploadForm = false"
                        class="text-brand-500 hover:text-brand-800 p-1 rounded-full cursor-pointer"
                        aria-label="Tutup form"
                    >
                        <x-phosphor-x-bold class="size-4" aria-hidden="true" />
                    </button>
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.activities.store') }}"
                    enctype="multipart/form-data"
                    class="space-y-5"
                    x-data="{
                        previewUrl: null,
                        handleFileChange(e) {
                            const file = e.target.files[0];
                            if (file) {
                                this.previewUrl = URL.createObjectURL(file);
                            } else {
                                this.previewUrl = null;
                            }
                        }
                    }"
                >
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Left: Image Upload & Preview -->
                        <div class="space-y-3">
                            <label class="block text-xs font-bold uppercase tracking-wider text-brand-900">
                                Foto Kegiatan <span class="text-red-500">*</span>
                            </label>

                            <div class="rounded-2xl border-2 border-dashed border-brand-200 bg-brand-50/40 p-4 text-center hover:border-brand-400 transition-colors">
                                <template x-if="!previewUrl">
                                    <div class="py-6 flex flex-col items-center justify-center space-y-2">
                                        <x-phosphor-image-square-duotone class="size-12 text-brand-400" aria-hidden="true" />
                                        <p class="text-xs font-bold text-brand-900">Pilih atau seret foto kegiatan</p>
                                        <p class="text-[11px] text-brand-900/60">JPG, PNG, atau WebP (maks 5 MB)</p>
                                    </div>
                                </template>

                                <template x-if="previewUrl">
                                    <div class="space-y-2">
                                        <img
                                            :src="previewUrl"
                                            alt="Pratinjau Foto"
                                            class="w-full h-48 object-cover rounded-xl border border-brand-200"
                                        />
                                        <p class="text-[11px] font-semibold text-brand-700">Foto siap diunggah</p>
                                    </div>
                                </template>

                                <input
                                    type="file"
                                    name="image"
                                    id="activity-image-input"
                                    accept="image/jpeg,image/png,image/webp,image/jpg"
                                    required
                                    @change="handleFileChange($event)"
                                    class="w-full text-xs text-brand-900/80 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand-700 file:text-white hover:file:bg-brand-800 cursor-pointer pt-2"
                                />
                            </div>
                        </div>

                        <!-- Right: Fields Title, Place, Date -->
                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label for="act-title" class="block text-xs font-bold uppercase tracking-wider text-brand-900">
                                    Judul Dokumentasi <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="act-title"
                                    name="title"
                                    required
                                    placeholder="Contoh: Pendampingan Audit Halal Restoran Dapur Cangehgar"
                                    class="w-full rounded-xl border border-brand-200 bg-brand-50/30 px-3.5 py-2.5 text-sm text-brand-900 focus:border-brand-600 focus:bg-white focus:outline-none"
                                />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="space-y-1.5">
                                    <label for="act-place" class="block text-xs font-bold uppercase tracking-wider text-brand-900">
                                        Lokasi Kegiatan <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="act-place"
                                        name="place"
                                        required
                                        placeholder="Contoh: Palabuhanratu, Kab. Sukabumi"
                                        class="w-full rounded-xl border border-brand-200 bg-brand-50/30 px-3.5 py-2.5 text-sm text-brand-900 focus:border-brand-600 focus:bg-white focus:outline-none"
                                    />
                                </div>

                                <div class="space-y-1.5">
                                    <label for="act-date" class="block text-xs font-bold uppercase tracking-wider text-brand-900">
                                        Tanggal Pelaksanaan <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="act-date"
                                        name="activity_date"
                                        required
                                        value="{{ date('Y-m-d') }}"
                                        class="w-full rounded-xl border border-brand-200 bg-brand-50/30 px-3.5 py-2.5 text-sm text-brand-900 focus:border-brand-600 focus:bg-white focus:outline-none"
                                    />
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label for="act-caption" class="block text-xs font-bold uppercase tracking-wider text-brand-900">
                                    Deskripsi Kegiatan / Catatan Lapangan <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    id="act-caption"
                                    name="caption"
                                    rows="3"
                                    required
                                    placeholder="Rincian pendampingan, subjek audit, verifikasi bahan baku, fasilitas produksi..."
                                    class="w-full rounded-xl border border-brand-200 bg-brand-50/30 px-3.5 py-2.5 text-sm text-brand-900 focus:border-brand-600 focus:bg-white focus:outline-none"
                                ></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-brand-200/80">
                        <button
                            type="button"
                            @click="showUploadForm = false"
                            class="min-h-10 rounded-full border border-brand-200 bg-white px-5 py-2 text-xs font-bold text-brand-900 hover:border-brand-400 cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="min-h-10 rounded-full bg-brand-700 hover:bg-brand-800 px-6 py-2 text-xs font-bold text-white cursor-pointer transition-colors shadow-xs"
                        >
                            Unggah & Simpan ke Galeri
                        </button>
                    </div>
                </form>
            </div>

            <!-- Existing Activities Grid -->
            <div class="bento-card p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-brand-200/80 pb-4">
                    <h2 class="text-base font-extrabold text-brand-900">Daftar Dokumentasi di Database</h2>
                    <p class="text-xs text-brand-900/60">Urutan tampil teratas adalah kegiatan paling mutakhir.</p>
                </div>

                @if ($activities->isEmpty())
                    <div class="py-12 text-center space-y-3">
                        <x-phosphor-images-duotone class="size-12 mx-auto text-brand-300" aria-hidden="true" />
                        <p class="text-sm font-bold text-brand-900">Belum ada dokumentasi tersimpan.</p>
                        <p class="text-xs text-brand-900/60">Klik tombol "+ Unggah Dokumentasi Baru" di atas untuk menambahkan foto pertama.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($activities as $act)
                            <div class="rounded-2xl border border-brand-200/80 bg-white p-4 flex flex-col justify-between gap-3 hover:border-brand-400 hover:shadow-xs transition-all">
                                <div class="space-y-3">
                                    <!-- Photo Thumbnail -->
                                    <div class="relative aspect-video w-full rounded-xl overflow-hidden bg-brand-100 border border-brand-200/70">
                                        <img
                                            src="{{ asset($act->image_path) }}?v={{ @filemtime(public_path($act->image_path)) ?: 1 }}"
                                            alt="{{ $act->title }}"
                                            class="size-full object-cover"
                                            loading="lazy"
                                        />
                                        <span class="carousel-date-badge text-[11px]">{{ \App\Support\ShortDate::indonesian($act->activity_date) }}</span>
                                    </div>

                                    <!-- Content -->
                                    <div class="space-y-1">
                                        <h3 class="text-sm font-bold text-brand-900 line-clamp-2 leading-snug">
                                            {{ $act->title }}
                                        </h3>
                                        <p class="inline-flex items-center gap-1 text-xs text-brand-700 font-semibold">
                                            <x-phosphor-map-pin-duotone class="size-3.5 shrink-0" aria-hidden="true" />
                                            <span>{{ $act->place }}</span>
                                        </p>
                                        <p class="text-xs text-brand-900/70 line-clamp-3 leading-relaxed pt-1">
                                            {{ $act->caption }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Actions Bottom -->
                                <div class="pt-3 border-t border-brand-200/60 flex items-center justify-between text-xs">
                                    <span class="text-[11px] text-brand-900/40 font-mono">
                                        #{{ $act->id }}
                                    </span>

                                    <!-- Delete Button with HTML5 confirm -->
                                    <form
                                        method="POST"
                                        action="{{ route('admin.activities.destroy', $act) }}"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan \'{{ addslashes($act->title) }}\' ini dari galeri?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50 hover:text-red-700 cursor-pointer transition-colors"
                                            title="Hapus dokumentasi ini"
                                        >
                                            <x-phosphor-trash-duotone class="size-4" aria-hidden="true" />
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4">
                        {{ $activities->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif
</x-layouts.admin>

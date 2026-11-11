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
                        class="inline-flex items-center gap-2 rounded-full border border-emerald-300 bg-emerald-50 hover:bg-emerald-600 hover:text-white px-4 py-2.5 text-sm font-bold text-emerald-800 transition-all shadow-2xs cursor-pointer"
                    >
                        <x-phosphor-file-text-duotone class="size-5 shrink-0" aria-hidden="true" />
                        <span>Ekspor CSV</span>
                    </a>
                </div>
            </div>

            <!-- KPI Bento Cards (Judul Tetap Ungu Selaras Website) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Card 1: Total Klik -->
                <div class="bento-card p-6 flex flex-col justify-between gap-3 shadow-xs">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-brand-700">
                            Total Klik
                        </p>
                        <p class="text-3xl sm:text-4xl font-extrabold text-brand-900 mt-1">
                            {{ number_format($totalWaClicks) }}
                        </p>
                    </div>
                    <div class="pt-3 border-t border-brand-200/60 text-xs text-brand-900/65 font-medium flex items-center gap-1.5">
                        <x-phosphor-cursor-click-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                        <span>Akumulasi klik tombol WhatsApp</span>
                    </div>
                </div>

                <!-- Card 2: Lead 7 Hari Terakhir -->
                <div class="bento-card p-6 flex flex-col justify-between gap-3 shadow-xs">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-brand-700">
                            Lead 7 Hari Terakhir
                        </p>
                        <p class="text-3xl sm:text-4xl font-extrabold text-brand-900 mt-1">
                            {{ number_format($leadsThisWeek) }}
                        </p>
                    </div>
                    <div class="pt-3 border-t border-brand-200/60 text-xs text-brand-900/65 font-medium flex items-center gap-1.5">
                        <x-phosphor-clock-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                        <span>Prospek konsultasi baru masuk minggu ini</span>
                    </div>
                </div>

                <!-- Card 3: Dokumentasi Kegiatan -->
                <div class="bento-card p-6 flex flex-col justify-between gap-3 shadow-xs">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-brand-700">
                            Dokumentasi Terdaftar
                        </p>
                        <p class="text-3xl sm:text-4xl font-extrabold text-brand-900 mt-1">
                            {{ number_format($totalActivities) }}
                        </p>
                    </div>
                    <div class="pt-3 border-t border-brand-200/60 text-xs font-medium flex items-center justify-between">
                        <span class="text-brand-900/65">Tampil di galeri publik</span>
                        <a
                            href="{{ route('admin.dashboard', ['tab' => 'gallery']) }}"
                            class="text-brand-700 hover:text-brand-900 font-bold inline-flex items-center gap-1 underline"
                        >
                            <span>Kelola</span>
                            <x-phosphor-arrow-right-bold class="size-3" aria-hidden="true" />
                        </a>
                    </div>
                </div>
            </div>

            <!-- Filter & Leads Table -->
            <div class="bento-card p-6 space-y-5 shadow-xs">
                <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="hidden" name="tab" value="leads" />
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama, usaha, atau nomor WA..."
                        class="min-h-11 flex-1 rounded-full border border-brand-200 bg-white px-4 text-sm text-brand-900 focus:border-brand-500 focus:outline-none"
                    />

                    <!-- Dropdown Filter Jalur dengan Panah Arrow Rapi -->
                    <div class="relative min-w-[180px]">
                        <select
                            name="scheme"
                            class="min-h-11 w-full appearance-none rounded-full border border-brand-200 bg-white pl-4 pr-10 text-sm font-semibold text-brand-900 focus:border-brand-500 focus:outline-none cursor-pointer"
                        >
                            <option value="">Semua Jalur</option>
                            @foreach ((array) __('landing.form.scheme_options') as $val => $label)
                                <option value="{{ $val }}" @selected($selectedScheme === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-brand-500">
                            <x-phosphor-caret-down-bold class="size-3.5" aria-hidden="true" />
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="min-h-11 rounded-full bg-brand-700 hover:bg-brand-800 px-5 text-sm font-bold text-white cursor-pointer transition-colors shadow-xs"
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
                                <th class="py-3 pr-4">Layanan & Jalur</th>
                                <th class="py-3 pr-4">Catatan / UTM</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-200/50">
                            @forelse ($leads as $lead)
                                <tr class="align-top hover:bg-brand-50/40 transition-colors">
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
                                            class="inline-flex items-center gap-1 font-semibold text-emerald-700 hover:text-emerald-800 underline"
                                        >
                                            <x-phosphor-whatsapp-logo-fill class="size-4 text-emerald-600" aria-hidden="true" />
                                            <span>{{ $lead->whatsapp }}</span>
                                        </a>
                                    </td>
                                    <td class="py-3.5 pr-4">
                                        <div class="font-bold text-brand-900">{{ $lead->product_type }}</div>
                                        @php
                                            $prod = strtolower((string) $lead->product_type);
                                            $isJasa = str_contains($prod, 'jasa') || in_array($prod, ['penyembelihan', 'pengolahan', 'penyimpanan', 'pengemasan', 'pendistribusian', 'penjualan', 'penyajian']);
                                            $isLegalitas = str_contains($prod, 'merek') || str_contains($prod, 'p-irt') || str_contains($prod, 'pt perorangan') || str_contains($prod, 'nib') || str_contains($prod, 'legalitas');
                                            $schemeNorm = trim((string) $lead->scheme_interest);
                                        @endphp
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            @if ($isJasa)
                                                <span class="inline-flex items-center rounded-md bg-sky-50 border border-sky-200 px-2 py-0.5 text-[11px] font-bold text-sky-800">
                                                    Jasa
                                                </span>
                                            @elseif ($isLegalitas)
                                                <span class="inline-flex items-center rounded-md bg-indigo-50 border border-indigo-200 px-2 py-0.5 text-[11px] font-bold text-indigo-800">
                                                    Legalitas
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-md bg-purple-50 border border-purple-200 px-2 py-0.5 text-[11px] font-bold text-purple-800">
                                                    Barang
                                                </span>
                                            @endif

                                            @if (strcasecmp($schemeNorm, 'Self Declare Mandiri') === 0)
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                                    <span>SD Mandiri</span>
                                                </span>
                                            @elseif (strcasecmp($schemeNorm, 'Self Declare Fasilitasi') === 0)
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-teal-50 border border-teal-200 px-2.5 py-0.5 text-xs font-bold text-teal-700">
                                                    <span class="size-1.5 rounded-full bg-teal-500"></span>
                                                    <span>SD Fasilitasi</span>
                                                </span>
                                            @elseif (stripos($schemeNorm, 'Self Declare') !== false)
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                                    <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                                    <span>Self Declare</span>
                                                </span>
                                            @elseif (strcasecmp($schemeNorm, 'Reguler') === 0)
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 text-xs font-bold text-amber-800">
                                                    <span class="size-1.5 rounded-full bg-amber-500"></span>
                                                    <span>Reguler</span>
                                                </span>
                                            @elseif (stripos($schemeNorm, 'Belum') !== false)
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 border border-slate-200 px-2.5 py-0.5 text-xs font-bold text-slate-700">
                                                    <span class="size-1.5 rounded-full bg-slate-400"></span>
                                                    <span>Belum Tahu</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-2.5 py-0.5 text-xs font-bold text-blue-700">
                                                    <span class="size-1.5 rounded-full bg-blue-500"></span>
                                                    <span>{{ $lead->scheme_interest }}</span>
                                                </span>
                                            @endif
                                        </div>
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
        <div
            class="space-y-6"
            x-data="{
                showUploadForm: false,
                activeItem: null,
                openPreview(item) {
                    this.activeItem = item;
                },
                closePreview() {
                    this.activeItem = null;
                }
            }"
            @keydown.escape.window="closePreview()"
        >
            <!-- Header Row -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-700">
                            MANAJEMEN KONTEN
                        </p>
                        <span class="rounded-full bg-blue-50 border border-blue-200 px-2.5 py-0.5 text-[11px] font-bold text-blue-700">
                            {{ $totalActivities }} Kegiatan Terdaftar
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight">
                        Kelola Galeri & Dokumentasi Kegiatan
                    </h1>
                    <p class="text-xs sm:text-sm text-brand-900/70 mt-1">
                        Dokumentasi yang tersimpan otomatis tayang di halaman <a href="{{ route('gallery') }}" target="_blank" class="text-blue-700 font-bold underline">Galeri Publik</a> dan carousel beranda.
                    </p>
                </div>

                <div>
                    <button
                        type="button"
                        @click="showUploadForm = !showUploadForm"
                        class="inline-flex items-center gap-2 rounded-full bg-blue-600 hover:bg-blue-700 px-5 py-2.5 text-xs sm:text-sm font-bold text-white shadow-xs cursor-pointer transition-colors"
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
                class="bento-card p-6 sm:p-8 space-y-6 border-2 border-blue-200/90 bg-white shadow-md"
            >
                <div class="flex items-center justify-between border-b border-brand-200/80 pb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="size-9 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center border border-blue-200">
                            <x-phosphor-cloud-arrow-up-duotone class="size-5" aria-hidden="true" />
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-brand-900">Formulir Tambah Dokumentasi Baru</h2>
                            <p class="text-xs text-brand-900/60">Foto otomatis dikonversi ke format WebP teroptimasi performa tinggi.</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="showUploadForm = false"
                        class="text-slate-400 hover:text-slate-700 p-1.5 rounded-full cursor-pointer hover:bg-slate-100"
                        aria-label="Tutup formulir"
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

                            <div class="rounded-2xl border-2 border-dashed border-blue-200 bg-blue-50/20 p-4 text-center hover:border-blue-400 transition-colors">
                                <template x-if="!previewUrl">
                                    <div class="py-6 flex flex-col items-center justify-center space-y-2">
                                        <x-phosphor-image-square-duotone class="size-12 text-blue-400" aria-hidden="true" />
                                        <p class="text-xs font-bold text-brand-900">Pilih atau seret foto dokumentasi</p>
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
                                        <p class="text-[11px] font-semibold text-emerald-700">Foto siap diunggah</p>
                                    </div>
                                </template>

                                <input
                                    type="file"
                                    name="image"
                                    id="activity-image-input"
                                    accept="image/jpeg,image/png,image/webp,image/jpg"
                                    required
                                    @change="handleFileChange($event)"
                                    class="w-full text-xs text-brand-900/80 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer pt-2"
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
                                        class="w-full rounded-xl border border-brand-200 bg-brand-50/30 px-3.5 py-2.5 text-sm text-brand-900 focus:border-brand-600 focus:bg-white focus:outline-none cursor-pointer"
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
                            class="min-h-10 rounded-full border border-slate-300 bg-white hover:bg-slate-100 px-5 py-2 text-xs font-bold text-slate-700 cursor-pointer transition-colors"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="min-h-10 rounded-full bg-blue-600 hover:bg-blue-700 px-6 py-2 text-xs font-bold text-white cursor-pointer transition-colors shadow-xs"
                        >
                            Unggah & Simpan ke Galeri
                        </button>
                    </div>
                </form>
            </div>

            <!-- Existing Activities: Professional Table Layout -->
            <div class="bento-card p-6 space-y-4 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-brand-200/80 pb-4">
                    <div>
                        <h2 class="text-base font-extrabold text-brand-900">Tabel Dokumentasi Kegiatan</h2>
                        <p class="text-xs text-brand-900/60 mt-0.5">Klik pada baris atau foto untuk melihat pratinjau popup persis seperti di halaman galeri publik.</p>
                    </div>
                </div>

                @if ($activities->isEmpty())
                    <div class="py-12 text-center space-y-3">
                        <x-phosphor-images-duotone class="size-12 mx-auto text-brand-300" aria-hidden="true" />
                        <p class="text-sm font-bold text-brand-900">Belum ada dokumentasi tersimpan.</p>
                        <p class="text-xs text-brand-900/60">Klik tombol "+ Unggah Dokumentasi Baru" di atas untuk menambahkan foto pertama.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-brand-200 text-xs font-extrabold uppercase tracking-wider text-brand-700">
                                <tr>
                                    <th class="py-3 pr-4 w-20">Foto</th>
                                    <th class="py-3 pr-4">Detail Kegiatan & Lokasi</th>
                                    <th class="py-3 pr-4 whitespace-nowrap">Tanggal</th>
                                    <th class="py-3 pr-4 whitespace-nowrap">Status</th>
                                    <th class="py-3 pr-4 text-right whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-200/50">
                                @foreach ($activities as $act)
                                    @php
                                        $actImgUrl = asset($act->image_path) . '?v=' . (@filemtime(public_path($act->image_path)) ?: 1);
                                        $popoverPayload = [
                                            'src' => $actImgUrl,
                                            'title' => $act->title,
                                            'caption' => $act->caption,
                                            'place' => $act->place,
                                            'date' => $act->activity_date,
                                        ];
                                    @endphp
                                    <tr class="align-top hover:bg-brand-50/50 transition-colors group">
                                        <!-- Foto Thumbnail (Clickable to preview) -->
                                        <td class="py-3.5 pr-4">
                                            <button
                                                type="button"
                                                @click="openPreview(@js($popoverPayload))"
                                                class="size-14 sm:size-16 rounded-xl overflow-hidden border border-brand-200/80 bg-brand-100 relative cursor-pointer block group/thumb shadow-2xs focus-visible:outline-2 focus-visible:outline-blue-500"
                                                title="Klik untuk melihat pratinjau popup"
                                            >
                                                <img
                                                    src="{{ $actImgUrl }}"
                                                    alt="{{ $act->title }}"
                                                    class="size-full object-cover group-hover/thumb:scale-105 transition-transform"
                                                    loading="lazy"
                                                />
                                                <span class="absolute inset-0 bg-brand-900/30 opacity-0 group-hover/thumb:opacity-100 flex items-center justify-center text-white transition-opacity">
                                                    <x-phosphor-magnifying-glass-plus-bold class="size-4" aria-hidden="true" />
                                                </span>
                                            </button>
                                        </td>

                                        <!-- Detail Kegiatan (Title + Location + Caption) -->
                                        <td class="py-3.5 pr-4">
                                            <button
                                                type="button"
                                                @click="openPreview(@js($popoverPayload))"
                                                class="text-left font-bold text-brand-900 hover:text-blue-700 cursor-pointer block leading-snug transition-colors"
                                            >
                                                {{ $act->title }}
                                            </button>

                                            <div class="mt-1 flex flex-wrap items-center gap-2">
                                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700">
                                                    <x-phosphor-map-pin-duotone class="size-3.5 text-brand-600 shrink-0" aria-hidden="true" />
                                                    <span>{{ $act->place }}</span>
                                                </span>
                                                <span class="text-[11px] text-brand-900/40 font-mono">
                                                    ID: #{{ $act->id }}
                                                </span>
                                            </div>

                                            <p class="text-xs text-brand-900/65 line-clamp-2 mt-1 leading-relaxed max-w-2xl">
                                                {{ $act->caption }}
                                            </p>
                                        </td>

                                        <!-- Tanggal Pelaksanaan -->
                                        <td class="py-3.5 pr-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-800 bg-brand-50 border border-brand-200/70 rounded-full px-2.5 py-1">
                                                <x-phosphor-calendar-blank-duotone class="size-3.5 text-brand-600 shrink-0" aria-hidden="true" />
                                                <span>{{ \App\Support\ShortDate::indonesian($act->activity_date) }}</span>
                                            </span>
                                        </td>

                                        <!-- Status -->
                                        <td class="py-3.5 pr-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 text-xs font-bold">
                                                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                                <span>Aktif</span>
                                            </span>
                                        </td>

                                        <!-- Aksi (Pratinjau & Hapus Dibuat Vertikal Simetris) -->
                                        <td class="py-3.5 pr-4 text-right whitespace-nowrap">
                                            <div class="inline-flex flex-col items-end gap-1.5">
                                                <button
                                                    type="button"
                                                    @click="openPreview(@js($popoverPayload))"
                                                    class="w-22 sm:w-24 inline-flex items-center justify-center gap-1.5 rounded-full border border-blue-200 bg-blue-50 hover:bg-blue-600 hover:text-white px-2.5 py-1 text-xs font-bold text-blue-700 transition-all cursor-pointer shadow-2xs"
                                                    title="Lihat Popup Pratinjau"
                                                >
                                                    <x-phosphor-eye-duotone class="size-3.5" aria-hidden="true" />
                                                    <span>Pratinjau</span>
                                                </button>

                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.activities.destroy', $act) }}"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan \'{{ addslashes($act->title) }}\' ini dari galeri?')"
                                                    class="w-22 sm:w-24"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="w-full inline-flex items-center justify-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-600 hover:text-white px-2.5 py-1 text-xs font-bold text-rose-700 transition-all cursor-pointer shadow-2xs"
                                                        title="Hapus dokumentasi ini"
                                                    >
                                                        <x-phosphor-trash-duotone class="size-3.5" aria-hidden="true" />
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($activities->hasPages())
                        @php
                            $actCurrent = $activities->currentPage();
                            $actLast = $activities->lastPage();
                            $actPages = collect([1, $actLast])
                                ->merge(range(max(1, $actCurrent - 1), min($actLast, $actCurrent + 1)))
                                ->unique()
                                ->sort()
                                ->values();
                        @endphp
                        <nav aria-label="Paginasi tabel galeri" class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-brand-200/70">
                            <p class="text-xs text-brand-900/60 font-medium">
                                Menampilkan <span class="font-bold text-brand-900">{{ $activities->firstItem() ?? 0 }}</span> &ndash; <span class="font-bold text-brand-900">{{ $activities->lastItem() ?? 0 }}</span> dari <span class="font-bold text-brand-900">{{ $activities->total() }}</span> kegiatan
                            </p>

                            <ul class="flex flex-wrap items-center justify-center gap-1.5">
                                <!-- Tombol Sebelumnya -->
                                <li>
                                    @if ($activities->onFirstPage())
                                        <span class="gallery-page-btn" aria-disabled="true" title="Halaman sebelumnya">
                                            <x-phosphor-caret-left-bold class="size-3.5 shrink-0" aria-hidden="true" />
                                        </span>
                                    @else
                                        <a href="{{ $activities->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="gallery-page-btn">
                                            <x-phosphor-caret-left-bold class="size-3.5 shrink-0" aria-hidden="true" />
                                        </a>
                                    @endif
                                </li>

                                <!-- Angka Halaman -->
                                @foreach ($actPages as $idx => $p)
                                    @if ($idx > 0 && $p - $actPages[$idx - 1] > 1)
                                        <li aria-hidden="true" class="px-1 text-brand-900/50 font-bold">…</li>
                                    @endif
                                    <li>
                                        @if ($p === $actCurrent)
                                            <span aria-current="page" class="gallery-page-btn is-active">{{ $p }}</span>
                                        @else
                                            <a href="{{ $activities->url($p) }}" aria-label="Halaman {{ $p }}" class="gallery-page-btn">{{ $p }}</a>
                                        @endif
                                    </li>
                                @endforeach

                                <!-- Tombol Next / Berikutnya -->
                                <li>
                                    @if ($activities->hasMorePages())
                                        <a href="{{ $activities->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="gallery-page-btn">
                                            <x-phosphor-caret-right-bold class="size-3.5 shrink-0" aria-hidden="true" />
                                        </a>
                                    @else
                                        <span class="gallery-page-btn" aria-disabled="true" title="Halaman berikutnya">
                                            <x-phosphor-caret-right-bold class="size-3.5 shrink-0" aria-hidden="true" />
                                        </span>
                                    @endif
                                </li>
                            </ul>
                        </nav>
                    @endif
                @endif
            </div>

            <!-- Detail Popover Modal: Persis Sama dengan Halaman /galeri -->
            <template x-teleport="body">
                <div
                    x-show="activeItem !== null"
                    x-cloak
                    role="dialog"
                    aria-modal="true"
                    aria-label="Detail dokumentasi kegiatan"
                    @click="closePreview()"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-brand-900/65 backdrop-blur-xs cursor-pointer"
                >
                    <div
                        x-show="activeItem !== null"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        @click.stop
                        class="glass-dropdown-panel rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl bg-white border border-brand-200 text-left"
                    >
                        <div class="relative aspect-[16/10] bg-brand-900">
                            <img
                                :src="activeItem ? activeItem.src : ''"
                                :alt="activeItem ? activeItem.title : ''"
                                class="size-full object-cover"
                            />
                            <button
                                type="button"
                                @click="closePreview()"
                                class="absolute top-3 right-3 inline-flex size-9 items-center justify-center rounded-full bg-white/90 hover:bg-white text-brand-900 shadow-xs cursor-pointer transition-colors"
                                aria-label="Tutup popup"
                            >
                                <x-phosphor-x-bold class="size-4" aria-hidden="true" />
                            </button>
                        </div>

                        <div class="p-5 sm:p-6 space-y-3.5">
                            <div class="space-y-1.5">
                                <h3 class="text-lg sm:text-xl font-extrabold text-brand-900 leading-snug" x-text="activeItem ? activeItem.title : ''"></h3>
                                <p class="text-xs sm:text-sm text-brand-900/80 leading-relaxed" x-text="activeItem ? activeItem.caption : ''"></p>
                            </div>

                            <div class="pt-3 border-t border-brand-200/70 flex flex-wrap items-center justify-between gap-2 text-xs font-semibold text-brand-900/80">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-phosphor-map-pin-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                                    <span x-text="activeItem ? activeItem.place : ''"></span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-phosphor-calendar-blank-duotone class="size-4 text-brand-700 shrink-0" aria-hidden="true" />
                                    <span x-text="activeItem ? activeItem.date : ''"></span>
                                </span>
                            </div>

                            <div class="pt-2.5 border-t border-brand-200/60 flex items-center justify-center">
                                <span class="text-[0.72rem] font-medium text-brand-900/60">
                                    Klik di mana saja atau tekan Esc untuk menutup
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    @endif
</x-layouts.admin>

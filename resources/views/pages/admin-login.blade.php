<x-layouts.app
    :title="'Login Admin — ' . config('halalpro.company_name')"
    :hide-floating-wa="true"
    :noindex="true"
>
    <section class="mx-auto max-w-md px-4 sm:px-6 pt-12 sm:pt-16 pb-12">
        <div class="bento-card p-7 sm:p-9 space-y-6">
            <div class="space-y-1.5 text-center">
                <p class="text-xs font-extrabold tracking-[0.14em] uppercase text-brand-700">
                    PANEL INTERNAL
                </p>
                <h1 class="text-2xl font-extrabold text-brand-900">
                    Masuk Admin HalalPro
                </h1>
                <p class="text-sm text-brand-900/70">
                    Lihat data lead konsultasi dan statistik klik WhatsApp.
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

                <div class="floating-group">
                    <input
                        type="email"
                        id="admin-email"
                        name="email"
                        value="{{ old('email', config('halalpro.admin_email')) }}"
                        placeholder=" "
                        required
                        autocomplete="username"
                        class="floating-input"
                    />
                    <label for="admin-email" class="floating-label">Email Admin</label>
                </div>

                <div class="floating-group">
                    <input
                        type="password"
                        id="admin-password"
                        name="password"
                        placeholder=" "
                        required
                        autocomplete="current-password"
                        class="floating-input"
                    />
                    <label for="admin-password" class="floating-label">Kata Sandi</label>
                </div>

                <button
                    type="submit"
                    class="w-full min-h-12 rounded-full bg-brand-700 hover:bg-brand-800 px-6 py-3 text-sm font-bold text-white cursor-pointer transition-colors"
                >
                    Masuk Panel Admin
                </button>
            </form>
        </div>
    </section>
</x-layouts.app>

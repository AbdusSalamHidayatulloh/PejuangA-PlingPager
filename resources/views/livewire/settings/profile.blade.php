<section class="w-full max-w-2xl mx-auto space-y-6">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Pengaturan Profil') }}</flux:heading>

    {{-- Logo Pill Header --}}
    <div class="flex justify-center">
        <div class="rounded-full bg-white px-6 py-2 shadow-sm border border-slate-200/80">
            <x-pling-logo :size="22" text-class="text-base font-extrabold text-[#155592]" />
        </div>
    </div>

    {{-- Kartu Profil Toko & Status Kasir --}}
    <div class="rounded-3xl bg-white p-5 shadow-md border border-slate-200/70">
        @php
            $displayStoreName = $store_name ?: ('Toko ' . auth()->user()->name);
            $storeInitial = strtoupper(mb_substr($displayStoreName, 0, 1));
        @endphp
        <div class="flex items-center justify-between gap-4">
            <div class="flex min-w-0 items-center gap-3.5">
                {{-- Inisial Toko --}}
                <div class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-[#155592]/10 text-xl font-extrabold text-[#155592]">
                    {{ $storeInitial }}
                </div>

                {{-- Nama Toko & Info Kasir --}}
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <h1 class="truncate text-lg sm:text-xl font-extrabold tracking-tight text-slate-900">
                            {{ $displayStoreName }}
                        </h1>
                        <button type="button"
                            wire:click="$dispatch('open-profile-editor')"
                            title="Ubah Profil Cepat"
                            class="flex size-7 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-[#155592] active:scale-90"
                            aria-label="Ubah Profil">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="truncate text-xs font-medium text-slate-500 mt-0.5">
                        Kasir: {{ auth()->user()->name }}
                    </p>
                    <div class="mt-2 flex flex-wrap gap-2 text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2.5 py-0.5">
                            <svg class="size-3.5 text-[#155592]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ $email }}
                        </span>
                        @if($bank_name && $account_number)
                            <span class="inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2.5 py-0.5">
                                <svg class="size-3.5 text-[#155592]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                {{ $bank_name }} - {{ $account_number }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Toggle Buka/Tutup Toko --}}
            <button type="button" wire:click="toggleStore" wire:loading.attr="disabled"
                title="{{ $is_open ? 'Ketuk untuk menutup toko' : 'Ketuk untuk membuka toko' }}"
                class="flex shrink-0 items-center gap-2 rounded-full border px-3.5 py-1.5 text-xs font-bold transition active:scale-95 {{ $is_open ? 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                <span class="size-2 rounded-full {{ $is_open ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                <span>{{ $is_open ? 'Toko Buka' : 'Toko Tutup' }}</span>
            </button>
        </div>
    </div>

    {{-- Form Edit Data Profil Lengkap --}}
    <div class="rounded-3xl bg-white p-6 shadow-md border border-slate-200/70 space-y-6">
        <div>
            <h3 class="text-lg font-extrabold text-slate-900">Informasi Akun &amp; Toko</h3>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui nama pengguna, nama toko, email, dan rekening bank.</p>
        </div>

        <form wire:submit="updateProfileInformation" class="space-y-5">
            {{-- Nama & Email Akun --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Pengguna / Kasir</label>
                    <input type="text" wire:model="name" required autofocus autocomplete="name"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                    @error('name') <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                    <input type="email" wire:model="email" required autocomplete="email"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                    @error('email') <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            @if ($this->hasUnverifiedEmail)
                <div class="rounded-xl bg-amber-50 p-3 text-xs text-amber-800 border border-amber-200">
                    Alamat email Anda belum terverifikasi.
                    <button type="button" class="font-bold underline ml-1 cursor-pointer" wire:click.prevent="resendVerificationNotification">
                        Klik di sini untuk mengirim ulang email verifikasi.
                    </button>
                </div>
            @endif

            <hr class="border-slate-100" />

            {{-- Nama Toko --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Toko / Kedai</label>
                <input type="text" wire:model="store_name" placeholder="Contoh: Kedai Kopi Pejuang"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                @error('store_name') <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Rekening Pembayaran --}}
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-slate-700">Rekening Pembayaran / Transfer</label>
                    <span class="text-[11px] text-slate-400">Untuk info ke pembeli</span>
                </div>

                {{-- Preset Bank Buttons --}}
                <div class="flex flex-wrap gap-1.5">
                    @foreach (['BCA', 'Mandiri', 'BRI', 'BNI', 'BSI', 'QRIS'] as $preset)
                        <button type="button" wire:click="$set('bank_name', '{{ $preset }}')"
                            class="rounded-full px-3 py-1 text-xs font-bold transition {{ $bank_name === $preset ? 'bg-[#155592] text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $preset }}
                        </button>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Nama Bank / E-Wallet</label>
                        <input type="text" wire:model="bank_name" placeholder="BCA / Mandiri / QRIS"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Nomor Rekening</label>
                        <input type="text" wire:model="account_number" placeholder="1234567890"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Atas Nama</label>
                        <input type="text" wire:model="account_owner_name" placeholder="Nama Pemilik Rekening"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                    </div>
                </div>
            </div>

            {{-- Tombol Simpan & Tautan Aksi --}}
            <div class="pt-3 flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="submit"
                    class="w-full sm:w-auto rounded-xl bg-[#155592] px-8 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#114678] active:scale-95">
                    Simpan Perubahan
                </button>

                <div class="flex items-center gap-3">
                    <a href="{{ route('cashier.menu') }}" class="text-xs font-bold text-[#155592] hover:underline">
                        &larr; Kelola Menu
                    </a>
                    <span class="text-slate-300">•</span>
                    <a href="{{ route('store.edit') }}" class="text-xs font-bold text-slate-500 hover:text-[#155592] hover:underline">
                        Setup Meta WhatsApp &rarr;
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Modal Pop-up Edit Profil Cepat --}}
    <livewire:cashier.profile-editor :show-trigger="false" />

    @if ($this->showDeleteUser)
        <div class="rounded-3xl bg-rose-50/50 p-6 border border-rose-200/60 shadow-xs">
            <livewire:settings.delete-user-form />
        </div>
    @endif
</section>

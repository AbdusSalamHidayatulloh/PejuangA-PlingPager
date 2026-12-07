@props([
    'profile' => null,
    'user' => null,
])

@php
    $currentUser = $user ?? auth()->user();
    $storeName = $profile?->store_name ?: ($currentUser?->name ? 'Toko ' . $currentUser->name : 'Nama Toko');
    $username = $currentUser?->name ?? 'Kasir';
    $initial = strtoupper(mb_substr($storeName, 0, 1));
    $isOpen = (bool) ($profile?->is_open ?? false);
@endphp

<div>
    {{-- Header Toko Ringkas & Rapi --}}
    <div class="flex items-center justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            {{-- Inisial Toko --}}
            <div class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-[#155592]/10 text-lg font-extrabold text-[#155592]">
                {{ $initial }}
            </div>

            {{-- Nama Toko & Kasir --}}
            <div class="min-w-0">
                <div class="flex items-center gap-1">
                    <h1 class="truncate text-base sm:text-lg font-extrabold tracking-tight text-slate-900" title="{{ $storeName }}">
                        {{ $storeName }}
                    </h1>
                    <button type="button"
                        wire:click="$dispatch('open-profile-editor')"
                        title="Ubah profil toko & rekening"
                        class="flex size-7 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-[#155592] active:scale-90"
                        aria-label="Ubah Profil">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                    </button>
                </div>
                <p class="truncate text-xs font-medium text-slate-500">
                    Kasir: {{ $username }}
                </p>
            </div>
        </div>

        {{-- Toggle Status Buka/Tutup Toko --}}
        <button type="button"
            wire:click="toggleStore"
            wire:loading.attr="disabled"
            title="{{ $isOpen ? 'Ketuk untuk menutup toko' : 'Ketuk untuk membuka toko' }}"
            class="flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold transition active:scale-95 {{ $isOpen ? 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
            <span class="relative flex size-2">
                @if ($isOpen)
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                @endif
                <span class="relative inline-flex size-2 rounded-full {{ $isOpen ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
            </span>
            <span>{{ $isOpen ? 'Toko Buka' : 'Toko Tutup' }}</span>
        </button>
    </div>

    {{-- Modal Pop-up Edit Profil --}}
    <livewire:cashier.profile-editor :show-trigger="false" />
</div>

<div class="pb-10">
    {{-- Top Bar --}}
    <x-cashier-topbar />

    {{-- Kartu Utama --}}
    <div class="rounded-3xl border border-slate-200/70 bg-white p-4 sm:p-5 shadow-lg shadow-slate-900/5">
        {{-- Header Toko --}}
        <x-cashier-header :profile="$profile" />

        {{-- Navigasi 3 Tab --}}
        <x-cashier-nav :active="$activeTab === 'settings' ? 'menu-settings' : 'menu-add'" :is-menu-manager="true" />

        {{-- Sub-tab Daftar Menu vs Tambah Menu --}}
        <div class="mt-4 flex items-center justify-between gap-2">
            <div class="inline-flex rounded-xl bg-slate-100 p-1">
                <button type="button" wire:click="$set('activeTab', 'settings')"
                    class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ $activeTab === 'settings' ? 'bg-white text-[#155592] shadow-xs' : 'text-slate-500 hover:text-slate-700' }}">
                    Daftar Menu
                </button>
                <button type="button" wire:click="$set('activeTab', 'add')"
                    class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ $activeTab === 'add' ? 'bg-white text-[#155592] shadow-xs' : 'text-slate-500 hover:text-slate-700' }}">
                    + Tambah Menu
                </button>
            </div>

            @if($activeTab === 'settings')
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-600">
                    {{ $meals->count() + $beverages->count() }} menu
                </span>
            @endif
        </div>

        @if($activeTab === 'settings')
            {{-- Pencarian --}}
            <div class="relative mt-3">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" />
                </svg>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari nama menu..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-xs sm:text-sm text-slate-800 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
            </div>

            {{-- Filter Kategori & Urutkan yang Ringkas --}}
            <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-1.5">
                    @foreach(['all' => 'Semua', 'meal' => 'Makanan', 'beverage' => 'Minuman'] as $value => $label)
                        <button type="button" wire:click="$set('categoryFilter', '{{ $value }}')"
                            class="rounded-full px-3 py-1 text-xs font-bold transition {{ $categoryFilter === $value ? 'bg-[#155592] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="relative">
                    <select wire:model.live="sortBy"
                        class="appearance-none rounded-xl border border-slate-200 bg-slate-50 py-1.5 pl-3 pr-7 text-[11px] font-bold text-slate-600 outline-none focus:border-[#155592]">
                        <option value="latest">Terbaru</option>
                        <option value="name">Nama A–Z</option>
                        <option value="price_low">Termurah</option>
                        <option value="price_high">Termahal</option>
                    </select>
                    <svg class="pointer-events-none absolute right-2 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" fill="currentColor"><use href="#i-chevron-down"/></svg>
                </div>
            </div>

            {{-- Daftar Menu per Kategori --}}
            @foreach(['meal' => ['label' => 'Makanan', 'items' => $meals], 'beverage' => ['label' => 'Minuman', 'items' => $beverages]] as $catKey => $section)
                @if($section['items']->count() > 0)
                    <div class="mt-5">
                        <div class="mb-2.5 flex items-center justify-between">
                            <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-500">{{ $section['label'] }}</h2>
                            <span class="text-[11px] font-semibold text-slate-400">{{ $section['items']->count() }} item</span>
                        </div>
                        <div class="space-y-2.5">
                            @foreach($section['items'] as $product)
                                <div wire:key="product-{{ $product->id }}"
                                    class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200/90 bg-white p-3.5 transition hover:border-slate-300 {{ $product->is_available ? '' : 'bg-slate-50/70 opacity-75' }}">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-slate-900">{{ $product->name }}</p>
                                        <p class="mt-0.5 text-xs font-extrabold text-[#155592]">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </p>
                                        @if($product->description)
                                            <p class="mt-0.5 line-clamp-1 text-[11px] text-slate-400">{{ $product->description }}</p>
                                        @endif
                                    </div>

                                    <div class="flex shrink-0 items-center gap-2">
                                        <button type="button" wire:click="toggleAvailability({{ $product->id }})" wire:loading.attr="disabled"
                                            title="Ketuk untuk mengubah status ketersediaan"
                                            class="rounded-full border px-3 py-1 text-[11px] font-bold transition active:scale-95 {{ $product->is_available ? 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                                            {{ $product->is_available ? 'Tersedia' : 'Habis' }}
                                        </button>

                                        <button type="button" wire:click="openEditSheet({{ $product->id }})"
                                            class="flex size-8 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-500 transition hover:border-[#155592]/30 hover:bg-[#155592]/5 hover:text-[#155592] active:scale-95"
                                            aria-label="Ubah {{ $product->name }}"
                                            title="Ubah menu">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            @if($meals->count() === 0 && $beverages->count() === 0)
                <div class="mt-5 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-8 text-center">
                    <p class="text-sm font-bold text-slate-700">
                        {{ $search !== '' || $categoryFilter !== 'all' ? 'Tidak ada menu yang cocok.' : 'Belum ada menu.' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        {{ $search !== '' || $categoryFilter !== 'all' ? 'Coba ubah kata kunci atau kategori.' : 'Tambahkan makanan & minuman pertama Anda.' }}
                    </p>
                    <button type="button" wire:click="$set('activeTab', 'add')"
                        class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#155592] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#114678] active:scale-95">
                        + Tambah Menu
                    </button>
                </div>
            @endif
        @else
            <div class="mt-4">
                <livewire:cashier.menu-form />
            </div>
        @endif
    </div>

    {{-- Bottom Sheet Ubah Menu --}}
    @if($showEditSheet && $editingProductId)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true" aria-label="Ubah Menu">
            <div class="absolute inset-0 bg-slate-900/45 backdrop-blur-[2px]" wire:click="closeEditSheet"></div>
            <div class="relative z-10 max-h-[88dvh] w-full max-w-md overflow-y-auto rounded-t-3xl sm:rounded-3xl bg-white px-5 pb-8 pt-4 shadow-2xl animate-sheet-up pling-scroll">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-slate-200 sm:hidden"></div>
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-extrabold text-slate-900">Ubah Menu</h2>
                    <button type="button" wire:click="closeEditSheet"
                        class="flex size-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 active:scale-90" aria-label="Tutup">
                        ✕
                    </button>
                </div>
                <livewire:cashier.menu-form :product-id="$editingProductId" :key="'edit-'.$editingProductId" />
            </div>
        </div>
    @endif
</div>

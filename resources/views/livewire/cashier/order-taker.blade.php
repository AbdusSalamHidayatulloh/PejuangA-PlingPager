<div class="pb-24">
    {{-- Top Bar --}}
    <x-cashier-topbar />

    {{-- Kartu Utama --}}
    <div class="rounded-3xl border border-slate-200/70 bg-white p-4 sm:p-5 shadow-lg shadow-slate-900/5">
        {{-- Header Toko --}}
        <x-cashier-header :profile="$profile" />

        {{-- Navigasi 3 Tab --}}
        <x-cashier-nav active="order-add" />

        {{-- Info Nomor Pesanan & Pencarian --}}
        <div class="mt-4 space-y-2.5">
            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3.5 py-2 border border-slate-200/70">
                <span class="text-xs font-semibold text-slate-500">Nomor Pesanan Berikutnya</span>
                <span class="rounded-lg bg-[#155592]/10 px-2.5 py-0.5 text-xs font-extrabold text-[#155592]">
                    {{ $this->nextOrderNumber }}
                </span>
            </div>

            <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" />
                </svg>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari menu makanan atau minuman..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-xs sm:text-sm text-slate-800 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
            </div>

            {{-- Filter Kategori Ringkas --}}
            <div class="flex items-center gap-1.5">
                @foreach(['all' => 'Semua', 'meal' => 'Makanan', 'beverage' => 'Minuman'] as $value => $label)
                    <button type="button" wire:click="$set('categoryFilter', '{{ $value }}')"
                        class="rounded-full px-3.5 py-1.5 text-xs font-bold transition {{ $categoryFilter === $value ? 'bg-[#155592] text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Daftar Menu per Kategori --}}
        @foreach(['meal' => ['label' => 'Makanan', 'items' => $meals], 'beverage' => ['label' => 'Minuman', 'items' => $beverages]] as $catKey => $section)
            @if($section['items']->count() > 0)
                <div class="mt-5">
                    <div class="mb-2.5 flex items-center justify-between">
                        <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-500">{{ $section['label'] }}</h2>
                        <span class="text-[11px] font-semibold text-slate-400">{{ $section['items']->count() }} menu</span>
                    </div>

                    <div class="space-y-2.5">
                        @foreach($section['items'] as $product)
                            @php
                                $cartItem = $cart[$product->id] ?? null;
                                $qty = $cartItem['qty'] ?? 0;
                                $itemNote = $cartItem['note'] ?? '';
                            @endphp

                            <div wire:key="add-order-product-{{ $product->id }}"
                                class="rounded-2xl border p-3.5 transition {{ $qty > 0 ? 'border-[#155592]/40 bg-[#155592]/[0.03]' : 'border-slate-200/90 bg-white' }} {{ $product->is_available ? '' : 'opacity-55' }}">
                                <div class="flex items-center justify-between gap-3">
                                    {{-- Info Produk --}}
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <p class="truncate text-sm font-bold text-slate-900">{{ $product->name }}</p>
                                            @if (! $product->is_available)
                                                <span class="shrink-0 rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-600">
                                                    Habis
                                                </span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-xs font-extrabold text-[#155592]">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </p>
                                        @if (!empty($product->description))
                                            <p class="mt-0.5 line-clamp-1 text-[11px] text-slate-400">{{ $product->description }}</p>
                                        @endif
                                    </div>

                                    {{-- Kontrol Tambah / Stepper --}}
                                    @if ($product->is_available)
                                        @if ($qty === 0)
                                            <button type="button" wire:click="incrementQty({{ $product->id }})"
                                                class="shrink-0 rounded-xl bg-[#155592]/10 px-3.5 py-2 text-xs font-bold text-[#155592] transition hover:bg-[#155592] hover:text-white active:scale-95">
                                                + Tambah
                                            </button>
                                        @else
                                            <div class="flex shrink-0 items-center gap-1.5">
                                                <button type="button" wire:click="openItemNoteModal({{ $product->id }})"
                                                    class="flex size-8 items-center justify-center rounded-xl border transition active:scale-95 {{ $itemNote !== '' ? 'border-amber-300 bg-amber-50 text-amber-600' : 'border-slate-200 bg-white text-slate-500 hover:text-[#155592]' }}"
                                                    title="Tambah catatan item">
                                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                                    </svg>
                                                </button>

                                                <div class="flex items-center rounded-xl border border-slate-200 bg-white p-0.5">
                                                    <button type="button" wire:click="decrementQty({{ $product->id }})"
                                                        class="flex size-7 items-center justify-center rounded-lg text-rose-600 transition hover:bg-rose-50 active:scale-90"
                                                        aria-label="Kurangi">
                                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                            <path d="M5 12h14" />
                                                        </svg>
                                                    </button>

                                                    <span class="w-6 text-center text-xs font-extrabold text-slate-900">
                                                        {{ $qty }}
                                                    </span>

                                                    <button type="button" wire:click="incrementQty({{ $product->id }})"
                                                        class="flex size-7 items-center justify-center rounded-lg text-emerald-600 transition hover:bg-emerald-50 active:scale-90"
                                                        aria-label="Tambah">
                                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                            <path d="M12 5v14M5 12h14" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>

                                @if ($itemNote !== '')
                                    <p class="mt-2 rounded-lg bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800 border border-amber-100">
                                        <span class="font-bold">Catatan:</span> {{ $itemNote }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        @if($meals->count() === 0 && $beverages->count() === 0)
            <div class="mt-5 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-8 text-center">
                <p class="text-sm font-bold text-slate-700">Menu tidak ditemukan.</p>
                <p class="mt-1 text-xs text-slate-400">Tambahkan menu terlebih dahulu di halaman Kelola Menu.</p>
                <a href="{{ route('cashier.menu', ['tab' => 'add']) }}" wire:navigate
                    class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#155592] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#114678]">
                    + Tambah Menu
                </a>
            </div>
        @endif
    </div>

    {{-- Bar Checkout Mengambang saat Keranjang Terisi --}}
    @if (count($cart) > 0)
        <div class="fixed inset-x-0 bottom-4 z-30 mx-auto w-full max-w-lg px-3.5 sm:px-5">
            <div class="flex items-center justify-between gap-3 rounded-2xl bg-[#155592] p-3 pl-4 text-white shadow-xl shadow-slate-900/20">
                <div class="min-w-0">
                    <p class="text-[11px] font-medium text-blue-100">
                        {{ collect($cart)->sum('qty') }} item terpilih
                    </p>
                    <p class="truncate text-sm font-extrabold">
                        Rp {{ number_format($this->total, 0, ',', '.') }}
                    </p>
                </div>
                <button type="button" wire:click="openFinalizeSheet"
                    class="shrink-0 rounded-xl bg-white px-4 py-2.5 text-xs font-extrabold text-[#155592] shadow-xs transition hover:bg-blue-50 active:scale-95">
                    Lanjut Pesanan &rarr;
                </button>
            </div>
        </div>
    @endif

    {{-- Bottom Sheet Catatan Per Item --}}
    @if ($editingNoteProductId)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-slate-900/45 backdrop-blur-[2px]" wire:click="$set('editingNoteProductId', null)"></div>
            <div class="relative z-10 w-full max-w-md rounded-t-3xl sm:rounded-3xl bg-white px-5 pb-7 pt-4 shadow-2xl animate-sheet-up">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-slate-200 sm:hidden"></div>
                <h3 class="text-base font-extrabold text-slate-900">
                    Catatan untuk {{ $cart[$editingNoteProductId]['name'] ?? 'Menu' }}
                </h3>
                <div class="mt-3">
                    <input type="text" wire:model="itemNoteInput" placeholder="Contoh: Kurangi gula, sedikit es"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 outline-none focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                </div>
                <div class="mt-4 flex gap-2">
                    <button type="button" wire:click="$set('editingNoteProductId', null)"
                        class="flex-1 rounded-xl bg-slate-100 py-2.5 text-xs font-bold text-slate-600 transition hover:bg-slate-200">
                        Batal
                    </button>
                    <button type="button" wire:click="saveItemNote"
                        class="flex-1 rounded-xl bg-[#155592] py-2.5 text-xs font-bold text-white transition hover:bg-[#114678]">
                        Simpan Catatan
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Bottom Sheet Ringkasan & Konfirmasi Pesanan --}}
    @if ($showCheckoutSheet)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-slate-900/45 backdrop-blur-[2px]" wire:click="$set('showCheckoutSheet', false)"></div>
            <div class="relative z-10 max-h-[88dvh] w-full max-w-md overflow-y-auto rounded-t-3xl sm:rounded-3xl bg-white px-5 pb-7 pt-4 shadow-2xl animate-sheet-up pling-scroll">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-slate-200 sm:hidden"></div>
                <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Ringkasan Pesanan</h3>
                        <p class="text-xs font-semibold text-slate-500">Kode Pesanan: {{ $this->nextOrderNumber }}</p>
                    </div>
                    <button type="button" wire:click="$set('showCheckoutSheet', false)"
                        class="flex size-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200"
                        aria-label="Tutup">
                        ✕
                    </button>
                </div>

                {{-- Rincian Item --}}
                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-3.5 text-xs">
                    <div class="flex justify-between border-b border-slate-200 pb-2 font-bold text-slate-500">
                        <span>Item Pesanan</span>
                        <span>Harga</span>
                    </div>
                    <div class="mt-2.5 space-y-2">
                        @foreach ($cart as $item)
                            <div>
                                <div class="flex justify-between font-bold text-slate-800">
                                    <span>{{ $item['qty'] }}× {{ $item['name'] }}</span>
                                    <span>Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                                </div>
                                @if (!empty($item['note']))
                                    <p class="text-[11px] text-amber-700">Catatan: {{ $item['note'] }}</p>
                                @endif
                            </div>
                        @endforeach
                        <div class="flex justify-between border-t border-slate-200 pt-2 text-slate-500">
                            <span>Biaya Layanan</span>
                            <span>Rp {{ number_format($this->platformFee, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between pt-1 text-sm font-extrabold text-slate-900">
                            <span>Total Pembayaran</span>
                            <span class="text-[#155592]">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <form wire:submit="submitOrder" class="mt-4 space-y-3.5">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">Nama Pemesan</label>
                        <input type="text" wire:model="consumerName" placeholder="Masukkan nama pemesan..." required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-900 outline-none focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                        @error('consumerName')
                            <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex cursor-pointer items-start justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50/80 p-3 transition hover:border-[#155592]/40">
                        <div class="min-w-0">
                            <span class="block text-xs font-bold text-slate-800">Pengambilan Berulang</span>
                            <span class="mt-0.5 block text-[11px] text-slate-500">
                                Aktifkan jika pesanan ini dapat diambil bertahap lebih dari satu kali.
                            </span>
                        </div>
                        <input type="checkbox" wire:model="isRecurringPickup"
                            class="mt-0.5 size-4 shrink-0 rounded border-slate-300 text-[#155592] focus:ring-[#155592]">
                    </label>

                    <button type="submit"
                        class="w-full rounded-xl bg-[#155592] py-3 text-xs font-extrabold text-white shadow-md transition hover:bg-[#114678] active:scale-[0.98]">
                        Buat Pesanan &amp; Kode QR
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal QR Code & Link Tracking --}}
    <livewire:cashier.order-finalize />
</div>

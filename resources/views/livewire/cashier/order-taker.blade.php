<div class="pb-24">
    {{-- Logo pill --}}
    <div class="mb-4 flex justify-center">
        <div class="rounded-full bg-pling-neutral px-6 py-2 shadow-md">
            <x-pling-logo :size="24" text-class="text-base" />
        </div>
    </div>

    {{-- Kartu utama --}}
    <div class="rounded-[26px] bg-pling-neutral p-4 sm:p-5 shadow-xl">
        {{-- Header profil toko & toggle buka/tutup --}}
        <x-cashier-header :profile="$profile" />

        {{-- Segmented Tabs: Order List | Add Order --}}
        <div class="mt-4 grid grid-cols-2 gap-1 rounded-full bg-zinc-200/90 p-1">
            <a href="{{ route('cashier.orders') }}" wire:navigate
                class="rounded-full py-2 text-center text-xs font-extrabold text-zinc-500 transition hover:text-[#155592]">
                Order List
            </a>
            <button type="button"
                class="rounded-full bg-pling-secondary py-2 text-xs font-extrabold text-white shadow-sm transition">
                Add Order
            </button>
        </div>

        {{-- Order Number --}}
        <div class="mt-4">
            <label class="mb-1.5 block text-xs font-bold text-pling-primary">Order number :</label>
            <div class="w-full rounded-full bg-zinc-200/90 py-2 text-center text-xs font-extrabold text-pling-primary">
                {{ $this->nextOrderNumber }}
            </div>
        </div>

        {{-- Pencarian --}}
        <div class="relative mt-3">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" />
            </svg>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search"
                class="w-full rounded-full bg-zinc-200/90 py-2 pl-10 pr-4 text-center text-xs font-semibold text-pling-primary placeholder-zinc-400 outline-none transition focus:bg-white focus:text-left focus:ring-2 focus:ring-pling-secondary/50">
        </div>

        {{-- Daftar Menu per Kategori (Meal & Beverages) --}}
        @foreach(['meal' => ['label' => 'Meal', 'items' => $meals], 'beverage' => ['label' => 'Beverages', 'items' => $beverages]] as $catKey => $section)
            @if($section['items']->count() > 0)
                <div class="mt-5">
                    <h2 class="mb-2.5 text-base font-extrabold text-pling-primary">{{ $section['label'] }}</h2>

                    <div class="space-y-2.5">
                        @foreach($section['items'] as $index => $product)
                            @php
                                $cartItem = $cart[$product->id] ?? null;
                                $qty = $cartItem['qty'] ?? 0;
                                $itemNote = $cartItem['note'] ?? '';
                            @endphp

                            <div wire:key="add-order-product-{{ $product->id }}"
                                class="rounded-2xl border border-pling-secondary/60 bg-white/60 px-3.5 py-2.5 transition {{ $product->is_available ? '' : 'opacity-80' }}">
                                <div class="flex items-center justify-between gap-2">
                                    {{-- Nomor & Info Produk --}}
                                    <div class="flex min-w-0 flex-1 items-start gap-2">
                                        <span class="mt-0.5 text-xs font-extrabold text-pling-primary">{{ $index + 1 }}.</span>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-xs font-extrabold text-pling-primary">{{ $product->name }}</p>
                                            <p class="text-[11px] font-semibold text-pling-secondary">
                                                Price : Rp.{{ number_format($product->price, 0, ',', '.') }}
                                            </p>
                                            <div class="mt-0.5 flex items-center gap-1.5">
                                                <span class="text-[11px] font-semibold text-pling-secondary">Status :</span>
                                                <span class="rounded-full px-2.5 py-0.2 text-[10px] font-bold {{ $product->is_available ? 'bg-pling-green text-pling-primary' : 'bg-pling-accent text-white' }}">
                                                    {{ $product->is_available ? 'Available' : 'Unavailable' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Kontrol Pensil, Minus, Qty, Plus (Hanya jika Available) --}}
                                    @if ($product->is_available)
                                        <div class="flex shrink-0 items-center gap-1.5">
                                            {{-- Ikon Pensil Catatan --}}
                                            <button type="button" wire:click="openItemNoteModal({{ $product->id }})"
                                                class="mr-1 flex size-7 items-center justify-center rounded-full text-pling-secondary transition hover:bg-pling-secondary/10 active:scale-90"
                                                title="Tambah catatan item">
                                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                                </svg>
                                            </button>

                                            {{-- Tombol Minus (Lingkaran Merah) --}}
                                            <button type="button" wire:click="decrementQty({{ $product->id }})"
                                                class="flex size-7 items-center justify-center rounded-full border border-pling-accent text-pling-accent transition hover:bg-pling-accent hover:text-white active:scale-90 {{ $qty === 0 ? 'opacity-40' : '' }}">
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                    <path d="M5 12h14" />
                                                </svg>
                                            </button>

                                            {{-- Lingkaran Qty --}}
                                            <span class="flex size-7 items-center justify-center rounded-full bg-zinc-200 text-[11px] font-extrabold text-pling-primary">
                                                {{ $qty > 0 ? $qty : 'Qty' }}
                                            </span>

                                            {{-- Tombol Plus (Lingkaran Hijau) --}}
                                            <button type="button" wire:click="incrementQty({{ $product->id }})"
                                                class="flex size-7 items-center justify-center rounded-full border border-pling-green text-emerald-600 transition hover:bg-pling-green hover:text-pling-primary active:scale-90">
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                    <path d="M12 5v14M5 12h14" />
                                                </svg>
                                            </button>
                                        </div>
                                    @endif
                                </div>

                                {{-- Tampilkan Catatan Item jika sudah diisi --}}
                                @if ($itemNote !== '')
                                    <p class="mt-1.5 pl-4 text-[11px] font-semibold text-pling-secondary">
                                        Note : {{ $itemNote }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        @if($meals->count() === 0 && $beverages->count() === 0)
            <div class="mt-5 rounded-2xl border-2 border-dashed border-pling-secondary/40 p-6 text-center">
                <p class="text-sm font-bold text-pling-primary">Menu tidak ditemukan.</p>
                <p class="mt-1 text-xs text-zinc-400">Tambahkan menu terlebih dahulu di halaman Menu Manager.</p>
            </div>
        @endif

        {{-- Tombol Finalize Order di bagian bawah kartu --}}
        <div class="mt-6">
            <button type="button" wire:click="openFinalizeSheet"
                @disabled(count($cart) === 0)
                class="w-full rounded-full py-2.5 text-xs font-extrabold text-white shadow-md transition {{ count($cart) > 0 ? 'bg-pling-secondary hover:bg-pling-primary active:scale-[0.98]' : 'cursor-not-allowed bg-pling-secondary/50' }}">
                Finalize Order {{ count($cart) > 0 ? '(' . collect($cart)->sum('qty') . ' item • Rp ' . number_format($this->total, 0, ',', '.') . ')' : '' }}
            </button>
        </div>
    </div>

    {{-- Modal / Bottom Sheet Catatan Per Item (Ikon Pensil) --}}
    @if ($editingNoteProductId)
        <div class="fixed inset-0 z-50 flex items-end justify-center" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-pling-primary/40 backdrop-blur-[2px]" wire:click="$set('editingNoteProductId', null)"></div>
            <div class="relative z-10 w-full max-w-md rounded-t-[24px] bg-pling-neutral px-5 pb-7 pt-3 shadow-2xl animate-sheet-up">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-zinc-300"></div>
                <h3 class="text-base font-extrabold text-pling-primary">
                    Catatan untuk {{ $cart[$editingNoteProductId]['name'] ?? 'Menu' }}
                </h3>
                <div class="mt-3">
                    <input type="text" wire:model="itemNoteInput" placeholder="Contoh: 1x Less Sugar, 1x Less Ice"
                        class="w-full rounded-2xl border border-pling-secondary/50 bg-white px-4 py-2.5 text-sm text-pling-primary outline-none focus:border-pling-primary">
                </div>
                <div class="mt-4 flex gap-2">
                    <button type="button" wire:click="$set('editingNoteProductId', null)"
                        class="flex-1 rounded-full bg-zinc-200 py-2.5 text-xs font-extrabold text-zinc-600">
                        Batal
                    </button>
                    <button type="button" wire:click="saveItemNote"
                        class="flex-1 rounded-full bg-pling-primary py-2.5 text-xs font-extrabold text-white">
                        Simpan Note
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Bottom Sheet Konfirmasi Finalize Order (Input Recipient Name & Ringkasan) --}}
    @if ($showCheckoutSheet)
        <div class="fixed inset-0 z-50 flex items-end justify-center" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-pling-primary/40 backdrop-blur-[2px]" wire:click="$set('showCheckoutSheet', false)"></div>
            <div class="relative z-10 max-h-[88dvh] w-full max-w-md overflow-y-auto rounded-t-[24px] bg-pling-neutral px-5 pb-8 pt-3 shadow-2xl animate-sheet-up pling-scroll">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-zinc-300"></div>
                <div class="mb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-extrabold text-pling-primary">Finalize Order</h3>
                        <p class="text-xs font-semibold text-pling-secondary">Order ID : {{ $this->nextOrderNumber }}</p>
                    </div>
                    <button type="button" wire:click="$set('showCheckoutSheet', false)"
                        class="flex size-8 items-center justify-center rounded-full bg-zinc-200 text-zinc-500">
                        ✕
                    </button>
                </div>

                {{-- Rincian Item --}}
                <div class="rounded-2xl border border-pling-secondary/40 bg-white/80 p-3.5 text-xs">
                    <div class="flex justify-between border-b border-zinc-200 pb-1.5 font-bold text-pling-secondary">
                        <span>Orders</span>
                        <span>Price</span>
                    </div>
                    <div class="mt-2 space-y-2">
                        @foreach ($cart as $idx => $item)
                            <div>
                                <div class="flex justify-between font-extrabold text-pling-primary">
                                    <span>{{ $loop->iteration }}. {{ $item['name'] }} (Qty : {{ $item['qty'] }})</span>
                                    <span>{{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                                </div>
                                @if (!empty($item['note']))
                                    <p class="pl-3 text-[11px] text-pling-secondary">Note : {{ $item['note'] }}</p>
                                @endif
                            </div>
                        @endforeach
                        <div class="flex justify-between border-t border-zinc-200 pt-1.5 font-semibold text-pling-secondary">
                            <span>Platform Fee</span>
                            <span>{{ number_format($this->platformFee, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between pt-1 text-sm font-extrabold text-pling-primary">
                            <span>Total</span>
                            <span>Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <form wire:submit="submitOrder" class="mt-4 space-y-3">
                    <div>
                        <label class="mb-1 block text-xs font-extrabold text-pling-primary">Recipient Name</label>
                        <input type="text" wire:model="consumerName" placeholder="Masukkan nama penerima..." required
                            class="w-full rounded-2xl border border-pling-secondary/50 bg-white px-4 py-2.5 text-sm font-semibold text-pling-primary outline-none focus:border-pling-primary">
                        @error('consumerName')
                            <p class="mt-1 text-xs font-bold text-pling-accent">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full rounded-full bg-pling-primary py-3 text-xs font-extrabold text-white shadow-md transition hover:opacity-95 active:scale-[0.98]">
                        Create Order & Generate QR
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Komponen Modal QR Code & Tracking Link setelah Order dibuat --}}
    <livewire:cashier.order-finalize />

    {{-- FAB navigasi bawah --}}
    <div x-data="{ open: false }" class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-2 sm:right-[calc(50%-13rem)]" @keydown.escape.window="open = false">
        <div x-show="open" x-transition class="flex flex-col items-end gap-2" x-cloak>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex items-center gap-2 rounded-full bg-pling-accent px-4 py-2 text-xs font-extrabold text-white shadow-lg transition hover:opacity-90 active:scale-95">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Logout
                </button>
            </form>
            <a href="{{ route('cashier.orders') }}"
                class="flex items-center gap-2 rounded-full bg-pling-neutral px-4 py-2 text-xs font-extrabold text-pling-primary shadow-lg">
                Orders
            </a>
            <button type="button" @click="open = false"
                class="flex items-center gap-2 rounded-full bg-pling-primary px-4 py-2 text-xs font-extrabold text-white shadow-lg">
                Add Order
            </button>
            <a href="{{ route('cashier.menu') }}"
                class="flex items-center gap-2 rounded-full bg-pling-neutral px-4 py-2 text-xs font-extrabold text-pling-primary shadow-lg">
                Menu
            </a>
        </div>
        <button type="button" @click="open = !open"
            class="flex size-14 items-center justify-center rounded-full bg-pling-neutral shadow-xl ring-2 ring-pling-secondary/50 transition hover:scale-105 active:scale-95"
            aria-label="Navigasi">
            <x-pling-logo :size="34" :with-text="false" />
        </button>
    </div>
</div>
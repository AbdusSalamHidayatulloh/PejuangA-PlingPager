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

        {{-- Segmented Tabs: Order List (Aktif) | Add Order --}}
        <div class="mt-4 grid grid-cols-2 gap-1 rounded-full bg-zinc-200/90 p-1">
            <button type="button"
                class="rounded-full bg-pling-secondary py-2 text-xs font-extrabold text-white shadow-sm transition">
                Order List
            </button>
            <a href="{{ route('cashier.pos') }}" wire:navigate
                class="rounded-full py-2 text-center text-xs font-extrabold text-zinc-500 transition hover:text-[#155592]">
                Add Order
            </a>
        </div>

        {{-- Pencarian --}}
        <div class="relative mt-3">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" />
            </svg>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search"
                class="w-full rounded-full bg-zinc-200/90 py-2 pl-10 pr-4 text-center text-xs font-semibold text-pling-primary placeholder-zinc-400 outline-none transition focus:bg-white focus:text-left focus:ring-2 focus:ring-pling-secondary/50">
        </div>

        {{-- Header Orders + Ikon Riwayat --}}
        <div class="mt-4 mb-2.5 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h2 class="text-base font-extrabold text-pling-primary">
                    {{ $showHistory ? 'Order History' : 'Orders' }}
                </h2>
                <span class="rounded-full bg-zinc-200 px-2 py-0.5 text-[10px] font-bold text-zinc-500">
                    {{ $orders->count() }}
                </span>
            </div>

            <button type="button" wire:click="toggleHistory"
                title="{{ $showHistory ? 'Lihat Antrean Ongoing' : 'Lihat Riwayat Pesanan' }}"
                class="flex size-8 items-center justify-center rounded-full transition active:scale-90 {{ $showHistory ? 'bg-pling-primary text-white' : 'text-pling-secondary hover:bg-pling-secondary/10' }}">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                    <path d="M3 3v5h5" />
                    <path d="M12 7v5l4 2" />
                </svg>
            </button>
        </div>

        {{-- Daftar Kartu Pesanan --}}
        <div class="space-y-3">
            @forelse ($orders as $index => $order)
                @php
                    $isOngoing = in_array($order->status, ['pending', 'processing', 'ongoing']);
                    $statusLabel = $isOngoing ? 'Ongoing' : ucfirst($order->status);
                    $platformFee = 500;
                @endphp

                <div wire:key="order-card-{{ $order->id }}"
                    class="rounded-2xl border border-pling-secondary/70 bg-white/70 p-3.5 transition">
                    {{-- Header Kartu Pesanan --}}
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-start gap-2">
                            <span class="text-xs font-extrabold text-pling-primary">{{ $index + 1 }}.</span>
                            <div>
                                <p class="text-xs font-extrabold text-pling-primary">{{ $order->customer_name }}</p>
                                <p class="text-[11px] font-semibold text-pling-secondary">
                                    Order ID : {{ $order->order_code ?? 'A-' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT) }}
                                </p>
                                <div class="mt-0.5 flex items-center gap-1.5">
                                    <span class="text-[11px] font-semibold text-pling-secondary">Status :</span>
                                    <span class="rounded-full px-2.5 py-0.2 text-[10px] font-bold {{ $isOngoing ? 'bg-pling-green text-pling-primary' : 'bg-pling-secondary text-white' }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Ikon Gear (Buka OrderEditor) --}}
                        <button type="button" wire:click="editOrder({{ $order->id }})"
                            class="flex size-8 shrink-0 items-center justify-center rounded-full text-pling-secondary transition hover:bg-pling-secondary/10 hover:text-pling-primary active:scale-90"
                            aria-label="Kelola pesanan {{ $order->customer_name }}">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                            </svg>
                        </button>

                        {{-- Tombol Consumer Pager per order --}}
                        @if($order->order_code)
                            <a href="{{ route('consumer.pager', $order->order_code) }}" target="_blank"
                                class="flex size-8 shrink-0 items-center justify-center rounded-full text-pling-secondary transition hover:bg-pling-secondary/10 hover:text-pling-primary active:scale-90"
                                title="Buka Consumer Pager">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="14" height="20" x="5" y="2" rx="2" ry="2"/>
                                    <path d="M12 18h.01"/>
                                </svg>
                            </a>
                        @endif
                    </div>

                    {{-- Garis Pemisah & Tabel Rincian Item --}}
                    <div class="mt-2.5 ml-4 border-t border-pling-secondary/40 pt-2 text-[11px]">
                        <div class="flex justify-between font-bold text-pling-secondary">
                            <span>Orders</span>
                            <span>Price</span>
                        </div>

                        <div class="mt-1 space-y-1.5">
                            @foreach ($order->items as $itemIdx => $item)
                                @php
                                    $unitPrice = $item->price_at_time ?? $item->price ?? ($item->product->price ?? 0);
                                @endphp
                                <div>
                                    <div class="flex justify-between font-semibold text-pling-secondary">
                                        <span>{{ $itemIdx + 1 }}. {{ $item->product->name ?? 'Menu' }}</span>
                                        <span>{{ number_format($unitPrice, 0, ',', '.') }}</span>
                                    </div>
                                    <p class="pl-3.5 text-pling-secondary">Qty : {{ $item->quantity }}</p>
                                </div>
                            @endforeach

                            @if (!empty($order->notes))
                                <p class="pl-3.5 text-pling-secondary">Note : {{ $order->notes }}</p>
                            @endif

                            {{-- Platform Fee --}}
                            <div class="flex justify-between font-semibold text-pling-secondary">
                                <span>{{ $order->items->count() + 1 }}. Platform Fee</span>
                                <span>{{ number_format($platformFee, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        {{-- Garis Total --}}
                        <div class="mt-2 border-t border-pling-secondary/40 pt-1.5 pl-3.5">
                            <p class="text-xs font-extrabold text-pling-secondary">
                                Total : {{ number_format($order->total_price, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="mt-4 rounded-2xl border-2 border-dashed border-pling-secondary/40 p-6 text-center">
                    <p class="text-sm font-bold text-pling-primary">
                        {{ $showHistory ? 'Belum ada riwayat pesanan.' : 'Belum ada pesanan aktif.' }}
                    </p>
                    <p class="mt-1 text-xs text-zinc-400">
                        {{ $showHistory ? 'Pesanan yang sudah Ready akan tampil di sini.' : 'Buat pesanan baru melalui tab Add Order.' }}
                    </p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Modal / Bottom Sheet OrderEditor (saat ikon gear diklik) --}}
    <livewire:cashier.order-editor />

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
            <button type="button" @click="open = false"
                class="flex items-center gap-2 rounded-full bg-pling-primary px-4 py-2 text-xs font-extrabold text-white shadow-lg">
                Orders
            </button>
            <a href="{{ route('cashier.pos') }}"
                class="flex items-center gap-2 rounded-full bg-pling-neutral px-4 py-2 text-xs font-extrabold text-pling-primary shadow-lg">
                Add Order
            </a>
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
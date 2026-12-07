<div class="pb-10">
    {{-- Top Bar --}}
    <x-cashier-topbar />

    {{-- Kartu Utama --}}
    <div class="rounded-3xl border border-slate-200/70 bg-white p-4 sm:p-5 shadow-lg shadow-slate-900/5">
        {{-- Header Toko --}}
        <x-cashier-header :profile="$profile" />

        {{-- Navigasi 3 Tab --}}
        <x-cashier-nav active="order-list" />

        {{-- Pencarian & Filter Aktif/Riwayat --}}
        <div class="mt-4 flex flex-col gap-2.5">
            <div class="flex items-center justify-between gap-2">
                <div class="inline-flex rounded-xl bg-slate-100 p-1">
                    <button type="button" wire:click="$set('showHistory', false)"
                        class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ ! $showHistory ? 'bg-white text-[#155592] shadow-xs' : 'text-slate-500 hover:text-slate-700' }}">
                        Pesanan Aktif
                    </button>
                    <button type="button" wire:click="$set('showHistory', true)"
                        class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ $showHistory ? 'bg-white text-[#155592] shadow-xs' : 'text-slate-500 hover:text-slate-700' }}">
                        Riwayat
                    </button>
                </div>

                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-600">
                    {{ $orders->count() }} pesanan
                </span>
            </div>

            <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" />
                </svg>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari nama pemesan atau kode pesanan..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-xs sm:text-sm text-slate-800 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
            </div>
        </div>

        {{-- Daftar Kartu Pesanan --}}
        <div class="mt-4 space-y-3">
            @forelse ($orders as $order)
                @php
                    $isOngoing = in_array($order->status, ['pending', 'processing', 'ongoing']);
                    $statusLabel = match ($order->status) {
                        'pending', 'processing', 'ongoing' => 'Diproses',
                        'ready' => 'Siap Diambil',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => ucfirst($order->status),
                    };
                    $statusClass = match ($order->status) {
                        'pending', 'processing', 'ongoing' => 'border-amber-200 bg-amber-50 text-amber-700',
                        'ready' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                        'completed' => 'border-sky-200 bg-sky-50 text-sky-700',
                        'cancelled' => 'border-rose-200 bg-rose-50 text-rose-700',
                        default => 'border-slate-200 bg-slate-100 text-slate-600',
                    };
                    $platformFee = 500;
                    $orderCode = $order->order_code ?? 'A-' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT);
                @endphp

                <div wire:key="order-card-{{ $order->id }}"
                    class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-2xs transition hover:border-slate-300">
                    {{-- Header Kartu --}}
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="rounded-lg bg-[#155592]/10 px-2 py-0.5 text-[11px] font-extrabold text-[#155592]">
                                    {{ $orderCode }}
                                </span>
                                <span class="rounded-full border px-2.5 py-0.5 text-[10px] font-bold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                                @if ($order->is_recurring_pickup)
                                    <span class="rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-0.5 text-[10px] font-bold text-indigo-700">
                                        Berulang · Tahap {{ $order->pickup_count + ($order->status === 'completed' ? 0 : 1) }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="mt-1.5 truncate text-sm font-extrabold text-slate-900">
                                {{ $order->customer_name }}
                            </h3>
                            <p class="text-[11px] text-slate-400">
                                {{ $order->created_at?->diffForHumans() }}
                            </p>
                        </div>

                        {{-- Aksi Sekunder: Pager & Ubah --}}
                        <div class="flex shrink-0 items-center gap-1">
                            @if($order->order_code)
                                <a href="{{ route('consumer.pager', $order->order_code) }}" target="_blank"
                                    class="flex size-8 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-500 transition hover:border-[#155592]/30 hover:bg-[#155592]/5 hover:text-[#155592] active:scale-95"
                                    title="Buka Pager Pelanggan">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="14" height="20" x="5" y="2" rx="2" ry="2"/>
                                        <path d="M12 18h.01"/>
                                    </svg>
                                </a>
                            @endif

                            <button type="button" wire:click="editOrder({{ $order->id }})"
                                class="flex size-8 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-500 transition hover:border-[#155592]/30 hover:bg-[#155592]/5 hover:text-[#155592] active:scale-95"
                                title="Ubah pesanan"
                                aria-label="Ubah pesanan {{ $order->customer_name }}">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Daftar Item Pesanan --}}
                    <div class="mt-3 space-y-1.5 border-t border-slate-100 pt-3 text-xs">
                        @foreach ($order->items as $item)
                            @php
                                $unitPrice = $item->price_at_time ?? $item->price ?? ($item->product->price ?? 0);
                            @endphp
                            <div class="flex items-center justify-between gap-2 text-slate-700">
                                <span class="truncate">
                                    <span class="font-bold text-[#155592]">{{ $item->quantity }}×</span>
                                    {{ $item->product->name ?? 'Menu dihapus' }}
                                </span>
                                <span class="shrink-0 font-semibold text-slate-600">
                                    Rp {{ number_format($unitPrice * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach

                        @if (!empty($order->notes))
                            <div class="mt-2 rounded-xl bg-amber-50/80 px-3 py-2 text-[11px] text-amber-800 border border-amber-100">
                                <span class="font-bold">Catatan:</span> {{ $order->notes }}
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-1 text-[11px] text-slate-400">
                            <span>Biaya Layanan</span>
                            <span>Rp {{ number_format($platformFee, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center justify-between border-t border-slate-100 pt-2 text-sm font-extrabold text-slate-900">
                            <span>Total</span>
                            <span class="text-[#155592]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Tombol Aksi Cepat --}}
                    @if ($isOngoing)
                        <div class="mt-3 pt-1">
                            <button type="button" wire:click="markAsReady({{ $order->id }})" wire:loading.attr="disabled"
                                class="flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#155592] py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-[#114678] active:scale-[0.99]">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                <span>{{ $order->is_recurring_pickup ? 'Siap Diambil (Tahap ' . ($order->pickup_count + 1) . ')' : 'Tandai Siap Diambil' }}</span>
                            </button>
                        </div>
                    @elseif ($order->status === 'ready')
                        <div class="mt-3 flex flex-wrap items-center gap-2 pt-1">
                            <button type="button" wire:click="pingCustomer({{ $order->id }})" wire:loading.attr="disabled"
                                class="flex items-center justify-center gap-1.5 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2.5 text-xs font-bold text-amber-700 transition hover:bg-amber-100 active:scale-[0.98]"
                                title="Bunyikan dan getarkan pager HP pelanggan lagi">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                                </svg>
                                <span>Panggil Lagi</span>
                            </button>

                            @if ($order->is_recurring_pickup)
                                <button type="button" wire:click="nextPickupRound({{ $order->id }})" wire:loading.attr="disabled"
                                    class="flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-[#155592] px-3 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-[#114678] active:scale-[0.98]">
                                    <span>Ambil &amp; Proses Lagi</span>
                                </button>
                                <button type="button" wire:click="markAsCompleted({{ $order->id }})" wire:loading.attr="disabled"
                                    class="flex items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 active:scale-[0.98]">
                                    Selesai
                                </button>
                            @else
                                <button type="button" wire:click="markAsCompleted({{ $order->id }})" wire:loading.attr="disabled"
                                    class="flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-emerald-600 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-emerald-700 active:scale-[0.99]">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                        <polyline points="22 4 12 14.01 9 11.01"/>
                                    </svg>
                                    <span>Selesaikan Pesanan</span>
                                </button>
                            @endif
                        </div>
                    @elseif ($order->status === 'completed' && $order->is_recurring_pickup)
                        <div class="mt-3 pt-1">
                            <button type="button" wire:click="nextPickupRound({{ $order->id }})" wire:loading.attr="disabled"
                                class="flex w-full items-center justify-center gap-1.5 rounded-xl border border-indigo-200 bg-indigo-50 py-2.5 text-xs font-bold text-indigo-700 transition hover:bg-indigo-100 active:scale-[0.99]">
                                <span>Proses Pengambilan Berikutnya</span>
                            </button>
                        </div>
                    @endif
                </div>
            @empty
                <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-8 text-center">
                    <p class="text-sm font-bold text-slate-700">
                        {{ $showHistory ? 'Belum ada riwayat pesanan.' : 'Belum ada pesanan aktif.' }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        {{ $showHistory ? 'Pesanan yang sudah siap diambil atau selesai akan tampil di sini.' : 'Buat pesanan baru melalui tab Buat Pesanan.' }}
                    </p>
                    @if (! $showHistory)
                        <a href="{{ route('cashier.pos') }}" wire:navigate
                            class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#155592] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#114678]">
                            + Buat Pesanan
                        </a>
                    @endif
                </div>
            @endforelse
        </div>
    </div>

    {{-- Modal Edit Pesanan --}}
    <livewire:cashier.order-editor />
</div>

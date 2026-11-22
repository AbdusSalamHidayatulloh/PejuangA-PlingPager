<div>
    @if ($showModal && $order)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-pling-primary/40 backdrop-blur-[2px] transition-opacity" wire:click="closeModal"></div>

            <div class="relative z-10 w-full max-w-md rounded-t-[28px] sm:rounded-[28px] bg-pling-neutral p-5 sm:p-6 shadow-2xl max-h-[90dvh] overflow-y-auto pling-scroll text-center animate-sheet-up">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-zinc-300 sm:hidden"></div>

                {{-- Status Badge --}}
                <div class="flex justify-center">
                    <span class="rounded-full bg-pling-green px-3.5 py-1 text-xs font-black text-emerald-950 shadow-xs">
                        Pesanan Berhasil Dibuat
                    </span>
                </div>

                <h2 class="mt-2 text-2xl font-black text-[#155592] tracking-tight">{{ $order->order_code }}</h2>
                <p class="text-xs font-semibold text-pling-secondary mt-0.5">
                    Atas nama: <span class="font-bold text-pling-primary">{{ $order->customer_name }}</span>
                </p>

                {{-- QR Code Tracking --}}
                <div class="mt-4 flex flex-col items-center justify-center rounded-2xl border border-pling-secondary/30 bg-white/80 p-4 shadow-xs">
                    <img src="{{ $this->qrCodeUrl }}" alt="QR Tracking Pesanan" class="h-44 w-44 rounded-xl bg-white p-2 shadow-inner border border-zinc-200" />
                    <p class="mt-2.5 text-xs font-semibold text-pling-secondary">
                        Scan QR code ini untuk melihat status pesanan & e-receipt di HP pelanggan.
                    </p>
                </div>

                {{-- Link Tracking --}}
                <div class="mt-3" x-data="{ copied: false }">
                    <label class="mb-1 block text-left text-xs font-bold text-pling-primary">Link Tracking Konsumen</label>
                    <div class="flex items-center gap-1.5 rounded-full bg-zinc-200/90 px-3 py-1.5">
                        <input type="text" readonly value="{{ $this->trackingUrl }}"
                            class="min-w-0 flex-1 bg-transparent text-xs font-semibold text-pling-primary outline-none">
                        <button type="button"
                            @click="navigator.clipboard.writeText('{{ $this->trackingUrl }}'); copied = true; setTimeout(() => copied = false, 2000)"
                            class="rounded-full bg-pling-secondary px-3 py-1 text-[11px] font-extrabold text-white transition hover:bg-pling-primary active:scale-95">
                            <span x-show="!copied">Copy</span>
                            <span x-show="copied" x-cloak>Tersalin!</span>
                        </button>
                    </div>
                </div>

                {{-- Ringkasan Total --}}
                <div class="mt-3 flex items-center justify-between rounded-xl border border-zinc-200 bg-white/70 px-4 py-2.5 text-xs font-bold text-pling-primary">
                    <span>Total Pembayaran</span>
                    <span class="text-sm font-black text-[#155592]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>

                <div class="mt-4">
                    <button type="button" wire:click="closeModal"
                        class="w-full rounded-full bg-[#155592] py-2.5 text-xs font-extrabold text-white shadow-md transition hover:bg-[#0f4477] active:scale-[0.98]">
                        Selesai & Transaksi Baru
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

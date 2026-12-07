<div>
    @if ($showModal && $order)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-slate-900/45 backdrop-blur-[2px] transition-opacity" wire:click="closeModal"></div>

            <div class="relative z-10 w-full max-w-md rounded-t-3xl sm:rounded-3xl bg-white p-5 sm:p-6 shadow-2xl max-h-[90dvh] overflow-y-auto pling-scroll text-center animate-sheet-up">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-slate-200 sm:hidden"></div>

                {{-- Status Badge --}}
                <div class="flex justify-center">
                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1 text-xs font-bold text-emerald-700">
                        Pesanan Berhasil Dibuat
                    </span>
                </div>

                <h2 class="mt-2.5 text-2xl font-black text-[#155592] tracking-tight">{{ $order->order_code }}</h2>
                <p class="text-xs font-medium text-slate-500 mt-0.5">
                    Atas nama: <span class="font-bold text-slate-900">{{ $order->customer_name }}</span>
                </p>

                {{-- Kode QR Pelacakan --}}
                <div class="mt-4 flex flex-col items-center justify-center rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                    <img src="{{ $this->qrCodeUrl }}" alt="Kode QR Pelacakan Pesanan" class="h-44 w-44 rounded-xl bg-white p-2 shadow-xs border border-slate-200" />
                    <p class="mt-2.5 text-xs text-slate-500">
                        Pindai kode QR ini untuk memantau status pesanan dan struk digital di HP pelanggan.
                    </p>
                </div>

                {{-- Tautan Pelacakan --}}
                <div class="mt-3.5" x-data="{ copied: false }">
                    <label class="mb-1.5 block text-left text-xs font-bold text-slate-700">Tautan Pager Pelanggan</label>
                    <div class="flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5">
                        <input type="text" readonly value="{{ $this->trackingUrl }}"
                            class="min-w-0 flex-1 bg-transparent text-xs font-medium text-slate-700 outline-none">
                        <button type="button"
                            @click="navigator.clipboard.writeText('{{ $this->trackingUrl }}'); copied = true; setTimeout(() => copied = false, 2000)"
                            class="rounded-lg bg-[#155592] px-3 py-1.5 text-[11px] font-bold text-white transition hover:bg-[#114678] active:scale-95">
                            <span x-show="!copied">Salin</span>
                            <span x-show="copied" x-cloak>Tersalin!</span>
                        </button>
                    </div>
                </div>

                {{-- Ringkasan Total --}}
                <div class="mt-3.5 flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-700">
                    <span>Total Pembayaran</span>
                    <span class="text-sm font-black text-[#155592]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>

                <div class="mt-4">
                    <button type="button" wire:click="closeModal"
                        class="w-full rounded-xl bg-[#155592] py-3 text-xs font-extrabold text-white shadow-sm transition hover:bg-[#114678] active:scale-[0.98]">
                        Selesai &amp; Buat Transaksi Baru
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

<div>
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-pling-primary/40 backdrop-blur-[2px] transition-opacity" wire:click="$set('showModal', false)"></div>

            <div class="relative z-10 w-full max-w-md rounded-t-[28px] sm:rounded-[28px] bg-pling-neutral p-5 sm:p-6 shadow-2xl max-h-[90dvh] overflow-y-auto pling-scroll animate-sheet-up">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-zinc-300 sm:hidden"></div>

                {{-- Header --}}
                <div class="flex items-center justify-between pb-3 border-b border-zinc-200/80">
                    <div>
                        <h3 class="text-base font-extrabold text-pling-primary">Edit Pesanan #{{ $orderId }}</h3>
                        <p class="text-[11px] font-semibold text-pling-secondary">Perbarui catatan atau ubah status antrean pesanan</p>
                    </div>
                    <button type="button" wire:click="$set('showModal', false)"
                        class="flex size-7 items-center justify-center rounded-full bg-zinc-200 text-zinc-500 transition hover:bg-zinc-300 active:scale-90"
                        aria-label="Tutup">
                        ✕
                    </button>
                </div>

                <form wire:submit="save" class="mt-4 space-y-4">
                    {{-- Nama Konsumen --}}
                    <div>
                        <label class="mb-1 block text-xs font-bold text-pling-primary">Nama Konsumen</label>
                        <input type="text" wire:model="consumerName" required placeholder="Nama pembeli..."
                            class="w-full rounded-full bg-zinc-200/90 px-4 py-2.5 text-xs sm:text-sm font-semibold text-pling-primary placeholder-zinc-400 outline-none transition focus:bg-white focus:ring-2 focus:ring-pling-secondary/50">
                        @error('consumerName')
                            <p class="mt-1 px-1 text-[11px] font-semibold text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Catatan Pesanan --}}
                    <div>
                        <label class="mb-1 block text-xs font-bold text-pling-primary">Catatan Pesanan</label>
                        <textarea wire:model="notes" rows="3" placeholder="Tambahkan catatan khusus untuk dapur/barista..."
                            class="w-full resize-none rounded-2xl bg-zinc-200/90 px-4 py-2.5 text-xs sm:text-sm font-semibold text-pling-primary placeholder-zinc-400 outline-none transition focus:bg-white focus:ring-2 focus:ring-pling-secondary/50 pling-scroll"></textarea>
                        @error('notes')
                            <p class="mt-1 px-1 text-[11px] font-semibold text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status Pesanan --}}
                    <div>
                        <label class="mb-1 block text-xs font-bold text-pling-primary">Status Pesanan</label>
                        <div class="relative">
                            <select wire:model="status"
                                class="w-full appearance-none rounded-full bg-zinc-200/90 px-4 py-2.5 pr-10 text-xs sm:text-sm font-semibold text-pling-primary outline-none transition focus:bg-white focus:ring-2 focus:ring-pling-secondary/50">
                                <option value="processing">Processing (Sedang Disiapkan)</option>
                                <option value="ready">Ready (Pesanan Siap Diambil)</option>
                                <option value="completed">Completed (Selesai)</option>
                                <option value="cancelled">Cancelled (Dibatalkan)</option>
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 size-4 -translate-y-1/2 text-pling-secondary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </div>
                        @error('status')
                            <p class="mt-1 px-1 text-[11px] font-semibold text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)"
                            class="flex-1 rounded-full bg-zinc-200 py-2.5 text-xs font-extrabold text-zinc-600 transition hover:bg-zinc-300 active:scale-95">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 rounded-full bg-[#155592] py-2.5 text-xs font-extrabold text-white shadow-md transition hover:bg-[#0f4477] active:scale-95">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

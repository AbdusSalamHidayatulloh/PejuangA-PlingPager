<div>
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-slate-900/45 backdrop-blur-[2px] transition-opacity" wire:click="$set('showModal', false)"></div>

            <div class="relative z-10 w-full max-w-md rounded-t-3xl sm:rounded-3xl bg-white p-5 sm:p-6 shadow-2xl max-h-[90dvh] overflow-y-auto pling-scroll animate-sheet-up">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-slate-200 sm:hidden"></div>

                {{-- Header --}}
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Ubah Pesanan #{{ $orderId }}</h3>
                        <p class="text-[11px] font-medium text-slate-500">Perbarui nama pemesan, catatan, atau status antrean</p>
                    </div>
                    <button type="button" wire:click="$set('showModal', false)"
                        class="flex size-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 active:scale-90"
                        aria-label="Tutup">
                        ✕
                    </button>
                </div>

                <form wire:submit="save" class="mt-4 space-y-4">
                    {{-- Nama Pemesan --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">Nama Pemesan</label>
                        <input type="text" wire:model="consumerName" required placeholder="Nama pembeli..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                        @error('consumerName')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Catatan Pesanan --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">Catatan Pesanan</label>
                        <textarea wire:model="notes" rows="3" placeholder="Tambahkan catatan khusus untuk dapur/barista..."
                            class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15 pling-scroll"></textarea>
                        @error('notes')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status Pesanan --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">Status Pesanan</label>
                        <div class="relative">
                            <select wire:model="status"
                                class="w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 pr-10 text-sm font-medium text-slate-900 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                                <option value="processing">Diproses (Sedang Disiapkan)</option>
                                <option value="ready">Siap Diambil</option>
                                <option value="completed">Selesai</option>
                                <option value="cancelled">Dibatalkan</option>
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </div>
                        @error('status')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pengambilan Berulang --}}
                    <label class="flex cursor-pointer items-start justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50/80 p-3 transition hover:border-[#155592]/40">
                        <div class="min-w-0">
                            <span class="block text-xs font-bold text-slate-800">Pengambilan Berulang</span>
                            <span class="mt-0.5 block text-[11px] text-slate-500">
                                Izinkan pesanan dipanggil dan diambil berkali-kali secara bertahap.
                            </span>
                        </div>
                        <input type="checkbox" wire:model="isRecurringPickup"
                            class="mt-0.5 size-4 shrink-0 rounded border-slate-300 text-[#155592] focus:ring-[#155592]">
                    </label>

                    {{-- Aksi --}}
                    <div class="flex items-center gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)"
                            class="flex-1 rounded-xl bg-slate-100 py-2.5 text-xs font-bold text-slate-600 transition hover:bg-slate-200 active:scale-95">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 rounded-xl bg-[#155592] py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#114678] active:scale-95">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

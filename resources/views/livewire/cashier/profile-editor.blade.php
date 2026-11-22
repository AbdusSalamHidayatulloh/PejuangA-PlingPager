<div>
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-pling-primary/40 backdrop-blur-[2px] transition-opacity" wire:click="close"></div>

            <div class="relative z-10 w-full max-w-md rounded-t-[28px] sm:rounded-[28px] bg-pling-neutral p-5 sm:p-6 shadow-2xl max-h-[90dvh] overflow-y-auto pling-scroll animate-sheet-up">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-zinc-300 sm:hidden"></div>

                {{-- Header --}}
                <div class="flex items-center justify-between pb-3 border-b border-zinc-200/80">
                    <div class="flex items-center gap-2.5">
                        <div class="flex size-9 items-center justify-center rounded-xl bg-pling-secondary/15 text-[#155592]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-pling-primary">Edit Profil & Rekening</h3>
                            <p class="text-[11px] font-semibold text-pling-secondary">Informasi toko dan rekening penerimaan</p>
                        </div>
                    </div>
                    <button type="button" wire:click="close"
                        class="flex size-7 items-center justify-center rounded-full bg-zinc-200 text-zinc-500 transition hover:bg-zinc-300 active:scale-90"
                        aria-label="Tutup">
                        ✕
                    </button>
                </div>

                <form wire:submit="save" class="mt-4 space-y-4">
                    {{-- Nama Toko --}}
                    <div>
                        <label class="mb-1 block text-xs font-bold text-pling-primary">Nama Toko / Kedai</label>
                        <input type="text" wire:model="store_name" placeholder="contoh: Kedai Kopi Pejuang" required
                            class="w-full rounded-full bg-zinc-200/90 px-4 py-2.5 text-xs sm:text-sm font-semibold text-pling-primary placeholder-zinc-400 outline-none transition focus:bg-white focus:ring-2 focus:ring-pling-secondary/50">
                        @error('store_name')
                            <p class="mt-1 px-1 text-[11px] font-semibold text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Kasir --}}
                    <div>
                        <label class="mb-1 block text-xs font-bold text-pling-primary">Nama Kasir / Pemilik</label>
                        <input type="text" wire:model="name" placeholder="contoh: Budi Santoso" required
                            class="w-full rounded-full bg-zinc-200/90 px-4 py-2.5 text-xs sm:text-sm font-semibold text-pling-primary placeholder-zinc-400 outline-none transition focus:bg-white focus:ring-2 focus:ring-pling-secondary/50">
                        @error('name')
                            <p class="mt-1 px-1 text-[11px] font-semibold text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Separator --}}
                    <div class="border-t border-zinc-200/80 pt-2">
                        <span class="text-xs font-bold text-pling-primary">Rekening Pembayaran / Transfer</span>
                        <p class="text-[10px] text-zinc-500 mt-0.5">Pilihan cepat bank / e-wallet:</p>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach (['BCA', 'Mandiri', 'BRI', 'BNI', 'BSI', 'QRIS'] as $preset)
                                <button type="button" wire:click="selectBank('{{ $preset }}')"
                                    class="rounded-full px-3 py-1 text-[11px] font-extrabold transition active:scale-95 {{ $bank_name === $preset ? 'bg-[#155592] text-white shadow-xs' : 'bg-zinc-200 text-zinc-600 hover:bg-zinc-300' }}">
                                    {{ $preset }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-bold text-pling-primary">Nama Bank / E-Wallet</label>
                            <input type="text" wire:model="bank_name" placeholder="BCA / QRIS / Mandiri"
                                class="w-full rounded-full bg-zinc-200/90 px-4 py-2.5 text-xs sm:text-sm font-semibold text-pling-primary placeholder-zinc-400 outline-none transition focus:bg-white focus:ring-2 focus:ring-pling-secondary/50">
                            @error('bank_name')
                                <p class="mt-1 px-1 text-[11px] font-semibold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-bold text-pling-primary">Nomor Rekening / ID QRIS</label>
                            <input type="text" wire:model="account_number" placeholder="contoh: 1234567890"
                                class="w-full rounded-full bg-zinc-200/90 px-4 py-2.5 text-xs sm:text-sm font-semibold text-pling-primary placeholder-zinc-400 outline-none transition focus:bg-white focus:ring-2 focus:ring-pling-secondary/50">
                            @error('account_number')
                                <p class="mt-1 px-1 text-[11px] font-semibold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-pling-primary">Nama Pemilik Rekening (Atas Nama)</label>
                        <input type="text" wire:model="account_owner_name" placeholder="contoh: Kedai Kopi Pejuang"
                            class="w-full rounded-full bg-zinc-200/90 px-4 py-2.5 text-xs sm:text-sm font-semibold text-pling-primary placeholder-zinc-400 outline-none transition focus:bg-white focus:ring-2 focus:ring-pling-secondary/50">
                        @error('account_owner_name')
                            <p class="mt-1 px-1 text-[11px] font-semibold text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2 pt-2">
                        <button type="button" wire:click="close"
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

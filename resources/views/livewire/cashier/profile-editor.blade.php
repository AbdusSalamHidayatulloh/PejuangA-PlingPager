<div>
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-slate-900/45 backdrop-blur-[2px] transition-opacity" wire:click="close"></div>

            <div class="relative z-10 w-full max-w-md rounded-t-3xl sm:rounded-3xl bg-white p-5 sm:p-6 shadow-2xl max-h-[90dvh] overflow-y-auto pling-scroll animate-sheet-up">
                <div class="mx-auto mb-3 h-1 w-12 rounded-full bg-slate-200 sm:hidden"></div>

                {{-- Header --}}
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="flex size-9 items-center justify-center rounded-xl bg-[#155592]/10 text-[#155592]">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Edit Profil &amp; Rekening</h3>
                            <p class="text-[11px] font-medium text-slate-500">Informasi toko dan rekening penerimaan</p>
                        </div>
                    </div>
                    <button type="button" wire:click="close"
                        class="flex size-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 active:scale-90"
                        aria-label="Tutup">
                        ✕
                    </button>
                </div>

                <form wire:submit="save" class="mt-4 space-y-4">
                    {{-- Nama Toko --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">Nama Toko / Kedai</label>
                        <input type="text" wire:model="store_name" placeholder="Contoh: Kedai Kopi Pejuang" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                        @error('store_name')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Kasir --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">Nama Kasir / Pemilik</label>
                        <input type="text" wire:model="name" placeholder="Contoh: Budi Santoso" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                        @error('name')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Rekening Pembayaran --}}
                    <div class="border-t border-slate-100 pt-3">
                        <span class="text-xs font-bold text-slate-700">Rekening Pembayaran / Transfer</span>
                        <p class="text-[11px] text-slate-400 mt-0.5">Pilihan cepat bank atau e-wallet:</p>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach (['BCA', 'Mandiri', 'BRI', 'BNI', 'BSI', 'QRIS'] as $preset)
                                <button type="button" wire:click="selectBank('{{ $preset }}')"
                                    class="rounded-full px-3 py-1 text-[11px] font-bold transition active:scale-95 {{ $bank_name === $preset ? 'bg-[#155592] text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                    {{ $preset }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-700">Nama Bank / E-Wallet</label>
                            <input type="text" wire:model="bank_name" placeholder="BCA / QRIS / Mandiri"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                            @error('bank_name')
                                <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-700">Nomor Rekening / ID QRIS</label>
                            <input type="text" wire:model="account_number" placeholder="Contoh: 1234567890"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                            @error('account_number')
                                <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-slate-700">Nama Pemilik Rekening (Atas Nama)</label>
                        <input type="text" wire:model="account_owner_name" placeholder="Contoh: Kedai Kopi Pejuang"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                        @error('account_owner_name')
                            <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Aksi --}}
                    <div class="flex items-center gap-2 pt-2">
                        <button type="button" wire:click="close"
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

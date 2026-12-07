<form wire:submit="save" class="space-y-4">
    {{-- Nama Menu --}}
    <div>
        <label for="menu-name-{{ $this->getId() }}" class="mb-1.5 block text-xs font-bold text-slate-700">Nama Menu</label>
        <input id="menu-name-{{ $this->getId() }}" type="text" wire:model="name" placeholder="Contoh: Nasi Goreng Spesial"
            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
        @error('name') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p> @enderror
    </div>

    {{-- Kategori --}}
    <div>
        <label for="menu-category-{{ $this->getId() }}" class="mb-1.5 block text-xs font-bold text-slate-700">Kategori</label>
        <div class="relative">
            <select id="menu-category-{{ $this->getId() }}" wire:model="category"
                class="w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 pr-10 text-sm text-slate-900 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
                <option value="meal">Makanan</option>
                <option value="beverage">Minuman</option>
            </select>
            <svg class="pointer-events-none absolute right-3 top-1/2 size-5 -translate-y-1/2 text-slate-400" fill="currentColor"><use href="#i-chevron-down"/></svg>
        </div>
        @error('category') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p> @enderror
    </div>

    {{-- Harga --}}
    <div>
        <label for="menu-price-{{ $this->getId() }}" class="mb-1.5 block text-xs font-bold text-slate-700">Harga</label>
        <div class="flex items-center gap-2">
            <span class="flex h-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 px-3 text-xs font-extrabold text-slate-600 border border-slate-200">Rp</span>
            <input id="menu-price-{{ $this->getId() }}" type="number" inputmode="numeric" min="0" step="1" wire:model="price" placeholder="25000"
                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15">
        </div>
        @if(is_numeric($price) && $price !== '')
            <p class="mt-1 text-[11px] font-semibold text-[#155592]">Rp {{ number_format((int) $price, 0, ',', '.') }}</p>
        @endif
        @error('price') <p class="mt-1 text-[11px] font-semibold text-rose-600">{{ $message }}</p> @enderror
    </div>

    {{-- Ketersediaan --}}
    <div>
        <span class="mb-1.5 block text-xs font-bold text-slate-700">Ketersediaan</span>
        <div class="grid grid-cols-2 gap-1 rounded-xl bg-slate-100 p-1">
            <button type="button" wire:click="$set('isAvailable', true)"
                class="rounded-lg py-2 text-xs font-bold transition {{ $isAvailable ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-500 hover:text-slate-700' }}">
                Tersedia
            </button>
            <button type="button" wire:click="$set('isAvailable', false)"
                class="rounded-lg py-2 text-xs font-bold transition {{ ! $isAvailable ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-500 hover:text-slate-700' }}">
                Habis
            </button>
        </div>
    </div>

    {{-- Deskripsi --}}
    <div>
        <label for="menu-desc-{{ $this->getId() }}" class="mb-1.5 block text-xs font-bold text-slate-700">Deskripsi Singkat</label>
        <textarea id="menu-desc-{{ $this->getId() }}" wire:model="description" rows="3" maxlength="500"
            placeholder="Contoh: Nasi goreng dengan ayam suwir dan telur mata sapi."
            class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-[#155592] focus:bg-white focus:ring-2 focus:ring-[#155592]/15 pling-scroll"></textarea>
        <div class="mt-0.5 flex items-center justify-between">
            @error('description') <p class="text-[11px] font-semibold text-rose-600">{{ $message }}</p> @else <span></span> @enderror
            <span class="text-[10px] text-slate-400">{{ strlen($description) }}/500</span>
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="space-y-2 pt-2">
        <button type="submit" wire:loading.attr="disabled" wire:target="save"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#155592] py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#114678] active:scale-[0.99] disabled:opacity-60">
            <svg wire:loading wire:target="save" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/>
                <path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            </svg>
            <span wire:loading.remove wire:target="save">{{ $this->isEdit ? 'Simpan Perubahan' : 'Tambah Menu' }}</span>
            <span wire:loading wire:target="save">Menyimpan…</span>
        </button>

        @if($this->isEdit)
            <button type="button" wire:click="delete"
                onclick="return confirm('Hapus menu ini dari daftar?')"
                class="flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 py-2.5 text-sm font-bold text-rose-600 transition hover:bg-rose-100 active:scale-[0.99]">
                <svg class="size-4" fill="currentColor"><use href="#i-delete"/></svg>
                Hapus Menu
            </button>
        @endif
    </div>
</form>

{{-- Top Bar Ringkas: Logo PlingPager & Tombol Keluar --}}
<header class="mb-3.5 flex items-center justify-between gap-2">
    <a href="{{ route('cashier.orders') }}" wire:navigate
        class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1.5 shadow-sm transition hover:bg-slate-50 active:scale-95">
        <x-pling-logo :size="20" text-class="text-sm font-extrabold" />
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
            class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-xs font-bold text-white backdrop-blur-xs transition hover:bg-white/25 active:scale-95"
            aria-label="Keluar dari akun">
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            <span>Keluar</span>
        </button>
    </form>
</header>

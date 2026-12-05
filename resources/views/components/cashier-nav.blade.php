@props([
    'active' => 'order-list', // 'order-list' | 'order-add' | 'menu-settings' | 'menu-add'
    'isMenuManager' => false,
])

@php
    $isMenuActive = in_array($active, ['menu-settings', 'menu-add']);
@endphp

{{-- Navigasi Utama 3 Tab yang Ringkas --}}
<nav class="mt-4 grid grid-cols-3 gap-1 rounded-2xl bg-slate-100 p-1" aria-label="Navigasi Kasir">
    {{-- Tab 1: Daftar Pesanan --}}
    <a href="{{ route('cashier.orders') }}" wire:navigate
        class="flex items-center justify-center gap-1.5 rounded-xl py-2.5 px-2 text-xs font-bold transition active:scale-[0.98] {{ $active === 'order-list' ? 'bg-[#155592] text-white shadow-xs' : 'text-slate-600 hover:bg-white/80 hover:text-[#155592]' }}">
        <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
            <rect x="9" y="3" width="6" height="4" rx="1"/>
            <path d="M9 14l2 2 4-4"/>
        </svg>
        <span class="truncate">Pesanan</span>
    </a>

    {{-- Tab 2: Buat Pesanan --}}
    <a href="{{ route('cashier.pos') }}" wire:navigate
        class="flex items-center justify-center gap-1.5 rounded-xl py-2.5 px-2 text-xs font-bold transition active:scale-[0.98] {{ $active === 'order-add' ? 'bg-[#155592] text-white shadow-xs' : 'text-slate-600 hover:bg-white/80 hover:text-[#155592]' }}">
        <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
        </svg>
        <span class="truncate">Buat Pesanan</span>
    </a>

    {{-- Tab 3: Kelola Menu --}}
    @if ($isMenuManager)
        <button type="button" wire:click="$set('activeTab', 'settings')"
            class="flex items-center justify-center gap-1.5 rounded-xl py-2.5 px-2 text-xs font-bold transition active:scale-[0.98] {{ $isMenuActive ? 'bg-[#155592] text-white shadow-xs' : 'text-slate-600 hover:bg-white/80 hover:text-[#155592]' }}">
            <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3h18v18H3z"/><path d="M3 9h18"/><path d="M9 3v18"/>
            </svg>
            <span class="truncate">Kelola Menu</span>
        </button>
    @else
        <a href="{{ route('cashier.menu', ['tab' => 'settings']) }}" wire:navigate
            class="flex items-center justify-center gap-1.5 rounded-xl py-2.5 px-2 text-xs font-bold transition active:scale-[0.98] {{ $isMenuActive ? 'bg-[#155592] text-white shadow-xs' : 'text-slate-600 hover:bg-white/80 hover:text-[#155592]' }}">
            <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3h18v18H3z"/><path d="M3 9h18"/><path d="M9 3v18"/>
            </svg>
            <span class="truncate">Kelola Menu</span>
        </a>
    @endif
</nav>

@props([
    'active' => 'order-list', // 'order-list' | 'order-add' | 'menu-settings' | 'menu-add'
    'isMenuManager' => false,
])

{{-- Navigation: 2 Rows & 2 Columns (Order things & Menu things) --}}
<div class="mt-4 rounded-2xl bg-zinc-200/90 p-1.5 shadow-inner">
    <div class="grid grid-cols-2 gap-1.5">
        {{-- Row 1, Col 1: Order List --}}
        <a href="{{ route('cashier.orders') }}" wire:navigate
            class="flex items-center justify-center gap-1.5 rounded-full py-2 px-2 text-xs font-extrabold transition text-center active:scale-95 {{ $active === 'order-list' ? 'bg-[#155592] text-white shadow-sm' : 'bg-white/70 text-zinc-600 hover:bg-white hover:text-[#155592]' }}">
            <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                <rect x="9" y="3" width="6" height="4" rx="1"/>
                <path d="M9 14l2 2 4-4"/>
            </svg>
            <span class="truncate">Order List</span>
        </a>

        {{-- Row 1, Col 2: Add Order --}}
        <a href="{{ route('cashier.pos') }}" wire:navigate
            class="flex items-center justify-center gap-1.5 rounded-full py-2 px-2 text-xs font-extrabold transition text-center active:scale-95 {{ $active === 'order-add' ? 'bg-[#155592] text-white shadow-sm' : 'bg-white/70 text-zinc-600 hover:bg-white hover:text-[#155592]' }}">
            <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
            </svg>
            <span class="truncate">Add Order</span>
        </a>

        {{-- Row 2, Col 1: Menu Setting --}}
        @if ($isMenuManager)
            <button type="button" wire:click="$set('activeTab', 'settings')"
                class="flex items-center justify-center gap-1.5 rounded-full py-2 px-2 text-xs font-extrabold transition text-center active:scale-95 {{ $active === 'menu-settings' ? 'bg-[#155592] text-white shadow-sm' : 'bg-white/70 text-zinc-600 hover:bg-white hover:text-[#155592]' }}">
                <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3h18v18H3z"/><path d="M3 9h18"/><path d="M9 3v18"/>
                </svg>
                <span class="truncate">Menu Setting</span>
            </button>
        @else
            <a href="{{ route('cashier.menu', ['tab' => 'settings']) }}" wire:navigate
                class="flex items-center justify-center gap-1.5 rounded-full py-2 px-2 text-xs font-extrabold transition text-center active:scale-95 {{ $active === 'menu-settings' ? 'bg-[#155592] text-white shadow-sm' : 'bg-white/70 text-zinc-600 hover:bg-white hover:text-[#155592]' }}">
                <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3h18v18H3z"/><path d="M3 9h18"/><path d="M9 3v18"/>
                </svg>
                <span class="truncate">Menu Setting</span>
            </a>
        @endif

        {{-- Row 2, Col 2: Add Menu --}}
        @if ($isMenuManager)
            <button type="button" wire:click="$set('activeTab', 'add')"
                class="flex items-center justify-center gap-1.5 rounded-full py-2 px-2 text-xs font-extrabold transition text-center active:scale-95 {{ $active === 'menu-add' ? 'bg-[#155592] text-white shadow-sm' : 'bg-white/70 text-zinc-600 hover:bg-white hover:text-[#155592]' }}">
                <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span class="truncate">Add Menu</span>
            </button>
        @else
            <a href="{{ route('cashier.menu', ['tab' => 'add']) }}" wire:navigate
                class="flex items-center justify-center gap-1.5 rounded-full py-2 px-2 text-xs font-extrabold transition text-center active:scale-95 {{ $active === 'menu-add' ? 'bg-[#155592] text-white shadow-sm' : 'bg-white/70 text-zinc-600 hover:bg-white hover:text-[#155592]' }}">
                <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span class="truncate">Add Menu</span>
            </a>
        @endif
    </div>
</div>

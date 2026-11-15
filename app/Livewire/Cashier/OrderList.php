<?php

namespace App\Livewire\Cashier;

use App\Models\Order;
use App\Models\StoreProfile;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.mobile')]
class OrderList extends Component
{
    public string $search = '';

    public bool $showHistory = false;

    #[On('order-updated')]
    public function refreshList(): void
    {
        // Trigger re-render otomatis setelah OrderEditor menyimpan perubahan
    }

    public function toggleHistory(): void
    {
        $this->showHistory = !$this->showHistory;
    }

    public function editOrder(int $orderId): void
    {
        $this->dispatch('open-order-editor', orderId:$orderId);
    }

    public function toggleStore(): void
    {
        $profile = StoreProfile::firstOrCreate(
            ['user_id' => Auth::id()],
            ['store_name' => Auth::user()->name."'s Store"],
        );

        $profile->update(['is_open' => ! $profile->is_open]);

        Flux::toast(
            text: $profile->is_open ? 'Toko dibuka. Selamat berjualan!' : 'Toko ditutup.',
            variant: $profile->is_open ? 'success' : 'warning',
        );
    }

    public function render(): View
    {
        $profile = StoreProfile::where('user_id', Auth::id())->first();

        $latestOrderCode = Order::where('user_id', Auth::id())
            ->latest()
            ->value('order_code');

        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->when(
                $this->showHistory,
                fn ($q) =>$q->whereIn('status', ['ready', 'completed', 'cancelled']),
                fn ($q) =>$q->whereIn('status', ['pending', 'processing', 'ongoing'])
            )
            ->when($this->search !== '', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('customer_name', 'like', '\%'.$this->search.'%')
                        ->orWhere('order_code', 'like', '%'.$this->search.'%');
                });
            })
            ->latest()
            ->get();

        return view('livewire.cashier.order-list', [
            'profile' => $profile,
            'latestOrderCode' => $latestOrderCode,
            'orders' => $orders,
        ]);
    }
}
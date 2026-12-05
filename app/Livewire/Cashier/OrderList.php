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
    #[On('profile-updated')]
    public function refreshList(): void
    {
        // Trigger re-render otomatis setelah perubahan pesanan atau profil
    }

    public function toggleHistory(): void
    {
        $this->showHistory = ! $this->showHistory;
    }

    public function editOrder(int $orderId): void
    {
        $this->dispatch('open-order-editor', orderId: $orderId);
    }

    public function markAsReady(int $orderId): void
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);
        $order->update([
            'status' => 'ready',
            'call_count' => $order->call_count + 1,
            'last_notified_at' => now(),
        ]);

        $message = $order->is_recurring_pickup
            ? 'Panggilan pengambilan ke-'.($order->pickup_count + 1)." untuk {$order->customer_name} dikirim."
            : "Pesanan {$order->customer_name} siap diambil.";

        Flux::toast(
            text: $message,
            variant: 'success',
        );
    }

    public function pingCustomer(int $orderId): void
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);
        $order->update([
            'call_count' => $order->call_count + 1,
            'last_notified_at' => now(),
        ]);

        Flux::toast(
            text: "Notifikasi & getar dikirim ulang ke {$order->customer_name}.",
            variant: 'success',
        );
    }

    public function nextPickupRound(int $orderId): void
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);
        $completedRound = $order->pickup_count + 1;

        $order->update([
            'status' => 'processing',
            'is_recurring_pickup' => true,
            'pickup_count' => $completedRound,
        ]);

        Flux::toast(
            text: "Pengambilan ke-{$completedRound} selesai. Menyiapkan pengambilan berikutnya untuk {$order->customer_name}.",
            variant: 'success',
        );
    }

    public function markAsCompleted(int $orderId): void
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);
        $wasReady = $order->status === 'ready';

        $order->update([
            'status' => 'completed',
            'pickup_count' => $wasReady ? $order->pickup_count + 1 : $order->pickup_count,
            'call_count' => $order->call_count + ($wasReady ? 0 : 1),
            'last_notified_at' => now(),
        ]);

        Flux::toast(
            text: "Pesanan {$order->customer_name} selesai.",
            variant: 'success',
        );
    }

    public function toggleStore(): void
    {
        $profile = StoreProfile::firstOrCreate(
            ['user_id' => Auth::id()],
            ['store_name' => 'Toko '.Auth::user()->name],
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
                fn ($q) => $q->whereIn('status', ['completed', 'cancelled']),
                fn ($q) => $q->whereIn('status', ['pending', 'processing', 'ongoing', 'ready'])
            )
            ->when($this->search !== '', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('customer_name', 'like', '%'.$this->search.'%')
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

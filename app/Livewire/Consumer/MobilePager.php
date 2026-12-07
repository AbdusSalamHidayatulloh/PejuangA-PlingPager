<?php

namespace App\Livewire\Consumer;

use App\Models\Order;
use App\Models\StoreProfile;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.mobile')]
class MobilePager extends Component
{
    public const PLATFORM_FEE = 500;

    public string $orderCode;

    public ?Order $order = null;

    public string $knownStatus = '';

    public int $knownCallCount = 0;

    public function mount(string $orderCode): void
    {
        $this->orderCode = $orderCode;
        $this->loadOrder();
        $this->knownStatus = $this->order->status;
        $this->knownCallCount = (int) $this->order->call_count;
    }

    public function refreshOrder(): void
    {
        $this->loadOrder();

        $currentStatus = $this->order->status;
        $currentCallCount = (int) $this->order->call_count;
        $isNotifiable = in_array($currentStatus, ['ready', 'completed'], true);

        $changedToNotifiable = $isNotifiable && $this->knownStatus !== $currentStatus;
        $pingedAgain = $isNotifiable && $currentCallCount > $this->knownCallCount;

        if ($changedToNotifiable || $pingedAgain) {
            $round = $this->order->pickup_count + ($currentStatus === 'completed' ? 0 : 1);

            $this->dispatch('pager-alert',
                status: $currentStatus,
                label: $this->buildStatusMeta()['label'],
                orderCode: $this->order->order_code,
                customerName: $this->order->customer_name,
                storeName: $this->findStoreProfile()?->store_name ?? 'Toko PlingPager',
                isRecurring: (bool) $this->order->is_recurring_pickup,
                round: max(1, $round),
                callCount: $currentCallCount,
            );
        }

        $this->knownStatus = $currentStatus;
        $this->knownCallCount = $currentCallCount;
    }

    protected function loadOrder(): void
    {
        $this->order = Order::with(['orderItems.product', 'user'])
            ->where('order_code', $this->orderCode)
            ->firstOrFail();
    }

    #[Computed]
    public function storeProfile(): ?StoreProfile
    {
        return $this->findStoreProfile();
    }

    #[Computed]
    public function subtotal(): int
    {
        return $this->calculateSubtotal();
    }

    #[Computed]
    public function grandTotal(): int
    {
        return $this->calculateSubtotal() + self::PLATFORM_FEE;
    }

    /** @return array{label: string, class: string, step: int} */
    #[Computed]
    public function statusMeta(): array
    {
        return $this->buildStatusMeta();
    }

    #[Computed]
    public function whatsappUrl(): string
    {
        $number = preg_replace('/\D+/', '', (string) $this->order->customer_wa_number);

        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        $message = "Halo! Saya ingin menerima pembaruan status pesanan.\n"
            ."Kode Pesanan: {$this->order->order_code}\n"
            .'Toko: '.($this->findStoreProfile()->store_name ?? 'Toko PlingPager')."\n"
            ."Status: {$this->buildStatusMeta()['label']}\n"
            .'Pantau langsung: '.route('consumer.pager', $this->order->order_code);

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }

    /** @return array{label: string, class: string, step: int} */
    protected function buildStatusMeta(): array
    {
        return match ($this->order->status) {
            'ready' => ['label' => 'Siap Diambil', 'class' => 'border-emerald-200 bg-emerald-50 text-emerald-700', 'step' => 3],
            'completed' => ['label' => 'Selesai', 'class' => 'border-sky-200 bg-sky-50 text-sky-700', 'step' => 3],
            'cancelled' => ['label' => 'Dibatalkan', 'class' => 'border-rose-200 bg-rose-50 text-rose-700', 'step' => 0],
            default => ['label' => 'Sedang Diproses', 'class' => 'border-amber-200 bg-amber-50 text-amber-700', 'step' => 2],
        };
    }

    protected function calculateSubtotal(): int
    {
        return (int) $this->order->orderItems->sum(
            fn ($item) => $item->price_at_time * $item->quantity
        );
    }

    protected function findStoreProfile(): ?StoreProfile
    {
        return StoreProfile::where('user_id', $this->order->user_id)->first();
    }

    public function render(): View
    {
        return view('livewire.consumer.mobile-pager');
    }
}

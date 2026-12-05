<?php

namespace App\Livewire\Cashier;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class OrderEditor extends Component
{
    public bool $showModal = false;

    public ?int $orderId = null;

    public string $consumerName = '';

    public string $notes = '';

    public string $status = 'processing';

    public bool $isRecurringPickup = false;

    #[On('open-order-editor')]
    public function loadOrder(int $orderId): void
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        $this->orderId = $order->id;
        $this->consumerName = $order->customer_name;
        $this->notes = $order->notes ?? '';
        $this->status = $order->status;
        $this->isRecurringPickup = (bool) $order->is_recurring_pickup;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'consumerName' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:processing,ready,completed,cancelled'],
        ], [
            'consumerName.required' => 'Nama pemesan wajib diisi.',
        ]);

        $order = Order::where('user_id', Auth::id())->findOrFail($this->orderId);
        $becomesNotifiable = in_array($this->status, ['ready', 'completed'], true) && $order->status !== $this->status;

        $order->update([
            'customer_name' => $this->consumerName,
            'notes' => $this->notes,
            'status' => $this->status,
            'is_recurring_pickup' => $this->isRecurringPickup,
            'call_count' => $becomesNotifiable ? $order->call_count + 1 : $order->call_count,
            'last_notified_at' => $becomesNotifiable ? now() : $order->last_notified_at,
        ]);

        $this->showModal = false;
        \Flux\Flux::toast(text: 'Pesanan berhasil diperbarui.', variant: 'success');
        $this->dispatch('order-updated');
    }

    public function render(): View
    {
        return view('livewire.cashier.order-editor');
    }
}

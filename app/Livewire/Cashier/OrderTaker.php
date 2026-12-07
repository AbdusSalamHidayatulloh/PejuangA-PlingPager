<?php

namespace App\Livewire\Cashier;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreProfile;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * @property-read float|int $subtotal
 * @property-read int $platformFee
 * @property-read float|int $total
 */
#[Layout('layouts.mobile')]
class OrderTaker extends Component
{
    public string $search = '';

    public string $categoryFilter = 'all';

    public string $consumerName = '';

    public string $notes = '';

    public bool $isRecurringPickup = false;

    public bool $showCheckoutSheet = false;

    /** @var array<int, array{id: int, name: string, price: float|int, qty: int, note?: string}> */
    public array $cart = [];

    // Modal edit catatan per item (ikon pensil)
    public ?int $editingNoteProductId = null;

    public string $itemNoteInput = '';

    public ?int $finalizedOrderId = null;

    #[On('profile-updated')]
    public function refreshProfile(): void
    {
        // Trigger re-render setelah profil diperbarui
    }

    public function addToCart(int $productId): void
    {
        $this->incrementQty($productId);
    }

    public function incrementQty(int $productId): void
    {
        $product = Product::where('user_id', Auth::id())
            ->where('is_available', true)
            ->findOrFail($productId);

        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['qty']++;
        } else {
            $this->cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1,
                'note' => '',
            ];
        }
    }

    public function decrementQty(int $productId): void
    {
        if (! isset($this->cart[$productId])) {
            return;
        }

        if ($this->cart[$productId]['qty'] <= 1) {
            unset($this->cart[$productId]);
        } else {
            $this->cart[$productId]['qty']--;
        }
    }

    public function openItemNoteModal(int $productId): void
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($productId);

        if (! isset($this->cart[$productId])) {
            $this->cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1,
                'note' => '',
            ];
        }

        $this->editingNoteProductId = $productId;
        $this->itemNoteInput = $this->cart[$productId]['note'] ?? '';
    }

    public function saveItemNote(): void
    {
        if ($this->editingNoteProductId && isset($this->cart[$this->editingNoteProductId])) {
            $this->cart[$this->editingNoteProductId]['note'] = trim($this->itemNoteInput);
        }

        $this->editingNoteProductId = null;
        $this->itemNoteInput = '';
    }

    public function openFinalizeSheet(): void
    {
        if (count($this->cart) === 0) {
            return;
        }

        $this->showCheckoutSheet = true;
    }

    public function clearCart(): void
    {
        $this->cart = [];
        $this->consumerName = '';
        $this->notes = '';
        $this->isRecurringPickup = false;
        $this->showCheckoutSheet = false;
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

    /**
     * Nomor berikutnya yang unik secara global (order_code unik di seluruh tabel,
     * karena link tracking hanya memakai kode pesanan).
     */
    private function generateOrderCode(): string
    {
        $number = Order::count() + 1;

        while (Order::where('order_code', 'A-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT))->exists()) {
            $number++;
        }

        return 'A-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }

    public function getNextOrderNumberProperty(): string
    {
        return $this->generateOrderCode();
    }

    public function getSubtotalProperty(): float|int
    {
        return collect($this->cart)->sum(fn ($item) => $item['price'] * $item['qty']);
    }

    public function getPlatformFeeProperty(): int
    {
        return count($this->cart) > 0 ? 500 : 0;
    }

    public function getTotalProperty(): float|int
    {
        return $this->subtotal + $this->platformFee;
    }

    public function submitOrder(): void
    {
        $this->validate([
            'consumerName' => ['required', 'string', 'max:255'],
            'cart' => ['required', 'array', 'min:1'],
        ], [
            'consumerName.required' => 'Nama pemesan wajib diisi.',
            'cart.min' => 'Pilih minimal 1 menu terlebih dahulu.',
        ]);

        $order = DB::transaction(function () {
            $orderCode = $this->generateOrderCode();

            $itemNotes = collect($this->cart)
                ->filter(fn ($item) => ! empty($item['note']))
                ->map(fn ($item) => $item['name'].': '.$item['note'])
                ->implode(' | ');

            $combinedNotes = collect([$itemNotes, $this->notes])
                ->filter()
                ->implode(' — ');

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_code' => $orderCode,
                'customer_name' => $this->consumerName,
                'total_price' => $this->total,
                'status' => 'processing',
                'is_recurring_pickup' => $this->isRecurringPickup,
                'notes' => $combinedNotes,
            ]);

            foreach ($this->cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'price_at_time' => $item['price'],
                ]);
            }

            return $order;
        });

        $this->clearCart();
        $this->finalizedOrderId = $order->id;
        $this->dispatch('order-created', orderId: $order->id);
    }

    public function render(): View
    {
        $profile = StoreProfile::where('user_id', Auth::id())->first();

        $latestOrderCode = Order::where('user_id', Auth::id())
            ->latest()
            ->value('order_code');

        $baseQuery = Product::query()
            ->where('user_id', Auth::id())
            ->when($this->search, fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->when($this->categoryFilter !== 'all', fn ($q) => $q->where('category', $this->categoryFilter))
            ->orderByDesc('is_available')
            ->orderBy('name');

        $meals = (clone $baseQuery)->where('category', 'meal')->get();
        $beverages = (clone $baseQuery)->where('category', 'beverage')->get();

        return view('livewire.cashier.order-taker', [
            'profile' => $profile,
            'latestOrderCode' => $latestOrderCode,
            'meals' => $meals,
            'beverages' => $beverages,
        ]);
    }
}

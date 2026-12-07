<?php

namespace Tests\Feature\Cashier;

use App\Livewire\Cashier\OrderList;
use App\Livewire\Cashier\OrderTaker;
use App\Livewire\Consumer\MobilePager;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RecurringPickupAndPagerAlertTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_create_order_with_recurring_pickup_enabled(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'Paket Prasmanan',
            'category' => 'meal',
            'price' => 25000,
            'is_available' => true,
        ]);

        Livewire::actingAs($user)
            ->test(OrderTaker::class)
            ->call('incrementQty', $product->id)
            ->set('consumerName', 'Andi')
            ->set('isRecurringPickup', true)
            ->call('submitOrder')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'customer_name' => 'Andi',
            'is_recurring_pickup' => 1,
            'pickup_count' => 0,
            'call_count' => 0,
        ]);
    }

    public function test_recurring_pickup_round_flow_updates_counts_and_statuses(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'order_code' => 'A-0101',
            'customer_name' => 'Siti',
            'total_price' => 30500,
            'status' => 'processing',
            'is_recurring_pickup' => true,
        ]);

        // Tahap 1: Siap diambil
        Livewire::actingAs($user)
            ->test(OrderList::class)
            ->call('markAsReady', $order->id)
            ->assertSee('Ambil &amp; Proses Lagi', false);

        $order->refresh();
        $this->assertSame('ready', $order->status);
        $this->assertSame(1, $order->call_count);
        $this->assertNotNull($order->last_notified_at);

        // Panggil ulang tanpa ganti status
        Livewire::actingAs($user)
            ->test(OrderList::class)
            ->call('pingCustomer', $order->id);

        $order->refresh();
        $this->assertSame(2, $order->call_count);

        // Sudah diambil tahap 1 -> proses tahap ke-2
        Livewire::actingAs($user)
            ->test(OrderList::class)
            ->call('nextPickupRound', $order->id);

        $order->refresh();
        $this->assertSame('processing', $order->status);
        $this->assertSame(1, $order->pickup_count);

        // Tahap 2 siap diambil lalu diselesaikan
        Livewire::actingAs($user)
            ->test(OrderList::class)
            ->call('markAsReady', $order->id)
            ->call('markAsCompleted', $order->id);

        $order->refresh();
        $this->assertSame('completed', $order->status);
        $this->assertSame(2, $order->pickup_count);
        $this->assertSame(3, $order->call_count);
    }

    public function test_mobile_pager_dispatches_alert_on_ready_and_repings(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'order_code' => 'A-0202',
            'customer_name' => 'Budi',
            'total_price' => 20500,
            'status' => 'processing',
            'is_recurring_pickup' => true,
            'pickup_count' => 1,
            'call_count' => 1,
        ]);

        $pager = Livewire::test(MobilePager::class, ['orderCode' => 'A-0202'])
            ->assertSee('Berulang · Tahap 2')
            ->assertSee('Aktifkan Notifikasi &amp; Getar HP', false);

        // Kasir menandai siap diambil
        $order->update([
            'status' => 'ready',
            'call_count' => 2,
            'last_notified_at' => now(),
        ]);

        $pager->call('refreshOrder')
            ->assertDispatched('pager-alert', status: 'ready', round: 2, callCount: 2);

        // Kasir memanggil ulang (call_count naik saat status tetap ready)
        $order->update([
            'call_count' => 3,
            'last_notified_at' => now(),
        ]);

        $pager->call('refreshOrder')
            ->assertDispatched('pager-alert', status: 'ready', round: 2, callCount: 3);
    }
}

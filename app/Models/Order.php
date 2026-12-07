<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_code',
        'customer_name',
        'total_price',
        'status',
        'is_recurring_pickup',
        'pickup_count',
        'call_count',
        'last_notified_at',
        'customer_wa_number',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_recurring_pickup' => 'boolean',
            'pickup_count' => 'integer',
            'call_count' => 'integer',
            'last_notified_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<OrderItem, $this> */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** @return HasMany<OrderItem, $this> */
    public function items(): HasMany
    {
        return $this->orderItems();
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('is_recurring_pickup')->default(false)->after('status');
            $table->unsignedInteger('pickup_count')->default(0)->after('is_recurring_pickup');
            $table->unsignedInteger('call_count')->default(0)->after('pickup_count');
            $table->timestamp('last_notified_at')->nullable()->after('call_count');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'is_recurring_pickup',
                'pickup_count',
                'call_count',
                'last_notified_at',
            ]);
        });
    }
};

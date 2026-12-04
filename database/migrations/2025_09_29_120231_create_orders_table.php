<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); 
            $table->uuid('uuid')->unique();
            $table->string('order_number', 50)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('address_id')->nullable()->constrained('addresses')->nullOnDelete();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0.00);
            $table->decimal('shipping_price', 10, 2)->default(0.00);
            $table->decimal('total', 10, 2);
            $table->enum('shipping_status', ['pending', 'processing', 'shipped', 'delivered', 'canceled'])
                ->default('pending');
            $table->enum('payment_status', ['unpaid', 'paid', 'failed', 'refunded'])
                ->default('unpaid');
            $table->string('payment_method')->nullable();
            $table->string('tracking_number')->nullable();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['user_id', 'shipping_status']);
            $table->index('order_number');
            $table->index('uuid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

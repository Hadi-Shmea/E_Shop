<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title', 50);
            $table->string('receiver_name')->nullable();
            $table->string('receiver_phone')->nullable();
            $table->string('country');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->text('address_line_1');
            $table->text('address_line_2')->nullable();
            $table->enum('type', ['shipping', 'billing', 'both'])->default('shipping');
            $table->boolean('is_default')->default(false);
            $table->softDeletes();
            $table->timestamps();
            $table->index('is_default');
            $table->index(['user_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};

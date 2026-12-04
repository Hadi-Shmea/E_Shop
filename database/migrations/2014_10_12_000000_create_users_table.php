<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name', 50);
                $table->string('email')->unique();
                $table->string('password');
                $table->timestamp('email_verified_at')->nullable();
                $table->string('phone')->unique()->nullable();
                $table->enum('role', ['customer', 'admin', 'vendor'])->default('customer');
                $table->string('address')->nullable();
                $table->string('shipping_address')->nullable();
                $table->rememberToken();
                $table->softDeletes();
                $table->timestamps();
                $table->index('role');
            });}
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
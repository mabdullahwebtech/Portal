<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // User who reserved
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Product being reserved
            $table->string('order_image'); // Image uploaded by user
            $table->enum('status', ['Ordered', 'Reviewed', 'Delivered', 'Refunded'])->default('Ordered'); // Order status
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

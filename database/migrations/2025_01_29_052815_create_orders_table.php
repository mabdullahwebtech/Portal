<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pm_id')->constrained('users')->onDelete('cascade'); // PM who created order
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); // Ordered product
            $table->string('order_number')->unique();
            $table->string('email');
            $table->string('order_image')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};

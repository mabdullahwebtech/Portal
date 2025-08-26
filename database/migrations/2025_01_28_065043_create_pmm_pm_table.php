<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('pmm_pm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pmm_id')->constrained('users')->onDelete('cascade'); // PMM ID
            $table->foreignId('pm_id')->constrained('users')->onDelete('cascade');  // PM ID
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pmm_pm');
    }
};

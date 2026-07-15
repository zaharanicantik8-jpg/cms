<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('CARTS', function ($table) {
        $table->id();
        $table->unsignedBigInteger('USER_ID');
        $table->unsignedBigInteger('PRODUCT_ID');
        $table->string('NAME');
        $table->decimal('PRICE', 15, 2);
        $table->integer('QUANTITY');
        $table->string('IMAGE_URL')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};

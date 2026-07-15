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
    Schema::create('pesanan', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // Untuk tahu siapa yang beli
        $table->unsignedBigInteger('product_id'); // Untuk tahu barang apa
        $table->string('payment_method');
        $table->string('shipping_method');
        $table->string('status')->default('Pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};

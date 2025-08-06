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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
              $table->string('customer_name');
        $table->string('phone');
        $table->string('wilaya');
        $table->string('address')->nullable();

        $table->unsignedBigInteger('product_id');
        $table->integer('quantity')->default(1);
        $table->decimal('total_price', 8, 2)->default(0); // Total price = product + delivery
        $table->string('delivery_method')->nullable();

        $table->enum('status', [
            'en attente',   // default
            'confirmé',
            'en livraison',
            'livré',
            'retour',
        ])->default('en attente');

       

        $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

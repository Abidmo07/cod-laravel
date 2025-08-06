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
        Schema::create('wilayas', function (Blueprint $table) {
            $table->id();
              $table->string('name'); // Wilaya name (e.g., Alger)
        $table->decimal('home_delivery_price', 8, 2)->nullable(); // Livraison à domicile
        $table->decimal('desk_delivery_price', 8, 2)->nullable(); // Livraison à l'agence (bureau)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wilayas');
    }
};

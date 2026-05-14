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
        Schema::create('pos_variant_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pos_product_id')->constrained('pos_products')->onDelete('cascade');
            $table->string('name', 100); // "Ukuran", "Warna"
            $table->integer('position'); // 1 untuk varian pertama, 2 untuk varian kedua
            $table->timestamps();
            
            // Unique constraint untuk product_id dan position
            $table->unique(['pos_product_id', 'position'], 'unique_product_position');
            
            // Index untuk pencarian
            $table->index(['pos_product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_variant_types');
    }
};
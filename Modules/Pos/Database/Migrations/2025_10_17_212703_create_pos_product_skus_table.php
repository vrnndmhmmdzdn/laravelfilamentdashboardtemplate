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
        Schema::create('pos_product_skus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pos_product_id')->constrained('pos_products')->onDelete('cascade');
            $table->string('sku', 100)->unique();
            $table->foreignId('pos_variant_option_1_id')->nullable()->constrained('pos_variant_options')->onDelete('set null'); // ID opsi varian pertama
            $table->foreignId('pos_variant_option_2_id')->nullable()->constrained('pos_variant_options')->onDelete('set null'); // ID opsi varian kedua
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Index untuk pencarian
            $table->index(['pos_product_id']);
            $table->index(['sku']);
            $table->index(['pos_variant_option_1_id', 'pos_variant_option_2_id'], 'idx_pos_variant_combo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_product_skus');
    }
};
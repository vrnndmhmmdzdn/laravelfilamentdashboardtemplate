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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->uuid('uuid')->unique();
            $table->enum('package', ['silver', 'gold', 'platinum'])->default('silver');
            $table->integer('total_meetings')->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            // Index untuk pencarian
            $table->index(['uuid']);
            $table->index(['total_meetings']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
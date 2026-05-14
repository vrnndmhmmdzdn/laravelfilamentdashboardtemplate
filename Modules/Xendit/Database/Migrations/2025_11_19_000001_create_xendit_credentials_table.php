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
        Schema::create('xendit_credentials', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Default');
            $table->enum('environment', ['sandbox', 'production'])->default('sandbox');
            $table->text('api_key')->nullable(); // Will be encrypted
            $table->text('public_key')->nullable(); // Will be encrypted
            $table->text('webhook_token')->nullable(); // Will be encrypted
            $table->string('callback_url')->nullable();
            $table->string('success_redirect_url')->nullable();
            $table->string('failure_redirect_url')->nullable();
            $table->boolean('is_active')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('environment');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xendit_credentials');
    }
};

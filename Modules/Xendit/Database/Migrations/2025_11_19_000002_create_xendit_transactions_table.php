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
        Schema::create('xendit_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('xendit_credential_id')->constrained('xendit_credentials')->onDelete('cascade');
            $table->string('external_id')->unique();
            $table->string('invoice_id')->nullable();
            $table->text('invoice_url')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('payment_method')->nullable();
            $table->string('payment_channel')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('customer_details')->nullable();
            $table->json('item_details')->nullable();
            $table->json('metadata')->nullable();
            $table->text('raw_response')->nullable();
            $table->timestamps();

            // Index
            $table->index('external_id');
            $table->index('invoice_id');
            $table->index('status');
            $table->index('xendit_credential_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xendit_transactions');
    }
};

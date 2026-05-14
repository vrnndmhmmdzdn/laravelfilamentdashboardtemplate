<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invitation_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug');
            $table->unsignedInteger('open_count')->default(0);
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('last_opened_at')->nullable();
            $table->string('last_opened_ip', 45)->nullable();
            $table->timestamps();

            $table->unique(['invitation_id', 'slug']);
            $table->index(['invitation_id', 'opened_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_recipients');
    }
};


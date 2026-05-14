<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invitation_guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('phone')->nullable();
            $table->integer('number_of_guests')->default(1);
            $table->enum('rsvp_status', ['pending', 'attending', 'not_attending', 'maybe'])->default('pending');
            $table->text('message')->nullable();
            $table->dateTime('rsvp_at')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();

            $table->index('invitation_id');
            $table->index('rsvp_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_guests');
    }
};

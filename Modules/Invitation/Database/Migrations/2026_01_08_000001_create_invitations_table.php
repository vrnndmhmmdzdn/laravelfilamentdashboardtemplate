<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('groom_name')->nullable();
            $table->string('groom_photo')->nullable();
            $table->string('bride_name')->nullable();
            $table->string('bride_photo')->nullable();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('theme')->default('elegant');
            $table->dateTime('wedding_date')->nullable();
            $table->time('wedding_time')->nullable();
            $table->time('wedding_end_time')->nullable();
            $table->string('wedding_venue_name')->nullable();
            $table->text('wedding_venue_address')->nullable();
            $table->dateTime('reception_date')->nullable();
            $table->time('reception_time')->nullable();
            $table->time('reception_end_time')->nullable();
            $table->string('venue_name')->nullable();
            $table->text('venue_address')->nullable();
            $table->text('venue_map_url')->nullable();
            $table->decimal('venue_latitude', 10, 8)->nullable();
            $table->decimal('venue_longitude', 11, 8)->nullable();
            $table->text('dress_code')->nullable();
            $table->text('additional_info')->nullable();
            $table->string('background_music')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('enable_rsvp')->default(true);
            $table->boolean('enable_gallery')->default(true);
            $table->boolean('enable_music')->default(true);
            $table->dateTime('rsvp_deadline')->nullable();
            $table->integer('view_count')->default(0);
            $table->integer('rsvp_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index('wedding_date');
            $table->index('reception_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};

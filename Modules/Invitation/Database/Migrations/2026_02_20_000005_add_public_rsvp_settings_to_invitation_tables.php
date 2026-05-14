<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->boolean('show_rsvp_public')->default(false)->after('enable_rsvp');
        });

        Schema::table('invitation_guests', function (Blueprint $table) {
            $table->boolean('is_published')->default(true)->after('message');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn('show_rsvp_public');
        });

        Schema::table('invitation_guests', function (Blueprint $table) {
            $table->dropColumn('is_published');
        });
    }
};


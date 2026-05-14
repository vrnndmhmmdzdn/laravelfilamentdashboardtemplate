<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kosans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kota');
            $table->text('alamat');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->bigInteger('harga');
            $table->integer('jumlah_kamar');
            $table->string('whatsapp');
            $table->timestamps();
            $table->softDeletes();
            
            // Index untuk pencarian
            $table->index(['kota']);
            $table->index(['harga']);
            $table->index(['latitude', 'longitude']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kosans');
    }
};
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
        schema::create('pelatihan', function (Blueprint $table) {
            $table->id();
            $table->string('image_pelatihan');
            $table->string('pelatihan');
            $table->string('deskripsi_pelatihan');
            $table->json('fitur');
            $table->decimal('harga', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
    }
};

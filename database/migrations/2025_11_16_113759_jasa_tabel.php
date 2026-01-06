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
        Schema::create('jasa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jasa');
            $table->string('nama_paket');
            $table->text('deskripsi_jasa')->nullable();
            $table->text('detail_paket');
            $table->json('fitur');
            $table->json('bonus')->nullable();
            $table->string('image_jasa');
            $table->decimal('harga_jasa', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jasa');
    }
};

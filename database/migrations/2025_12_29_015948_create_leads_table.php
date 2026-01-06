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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('kategori', ['magang', 'layanan']);

            // isi bebas (gabungan field frontend)
            $table->text('deskripsi');
            $table->text('pesan');

            // status internal admin
            $table->enum('status', ['baru', 'diproses', 'selesai'])
                  ->default('baru');

            // info tambahan (opsional, tapi berguna)
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};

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
         Schema::table('visitors', function (Blueprint $table) {

            if (!Schema::hasColumn('visitors', 'created_at')) {
                $table->timestamp('created_at')->useCurrent()->nullable(false);
            }
            if (!Schema::hasColumn('visitors', 'updated_at')) {
                $table->timestamp('updated_at')->useCurrent()->nullable(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visitors', function (Blueprint $table) {
            //
        });
    }
};

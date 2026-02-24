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
        Schema::table('webhook_logs', function (Blueprint $table) {
            // Mengubah kolom sent_with_ssl menjadi nullable dan default false
            $table->boolean('sent_with_ssl')->nullable()->default(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('webhook_logs', function (Blueprint $table) {
            // Mengubah kolom sent_with_ssl kembali menjadi not nullable
            $table->boolean('sent_with_ssl')->default(false)->change();
        });
    }
};

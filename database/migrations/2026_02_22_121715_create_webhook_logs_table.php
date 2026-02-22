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
        Schema::create('webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('message_id')->nullable();
            $table->string('token')->nullable();
            $table->string('direction')->nullable();
            $table->string('message_id_full')->nullable();
            $table->string('to')->nullable();
            $table->string('from')->nullable();
            $table->string('subject')->nullable();
            $table->string('status')->nullable();
            $table->text('details')->nullable();
            $table->text('output')->nullable();
            $table->boolean('sent_with_ssl')->default(false);
            $table->float('time')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_logs');
    }
};

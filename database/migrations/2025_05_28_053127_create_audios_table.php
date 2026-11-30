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
        Schema::create('audios', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('link', 255)->nullable();
            $table->string('file', 255)->nullable();
            $table->integer('guru_id')->nullable();
            $table->string('audio_type', 255)->nullable();
            $table->integer('category_id')->nullable();
            $table->integer('language_id')->nullable();
            $table->integer('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audios');
    }
};

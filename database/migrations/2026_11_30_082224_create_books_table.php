
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            $table->string('book_code')->nullable();
            $table->string('book_name');
            $table->string('book_cover')->nullable();
            $table->string('book_file')->nullable();

            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('guru_id')->nullable();
            $table->unsignedBigInteger('language_id')->nullable();

            $table->integer('status')->default(1);

            $table->timestamps();

            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->nullOnDelete();

            $table->foreign('guru_id')
                ->references('id')
                ->on('gurus')
                ->nullOnDelete();

            $table->foreign('language_id')
                ->references('id')
                ->on('languages')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};

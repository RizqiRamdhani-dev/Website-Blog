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
        Schema::create('articles', function (Blueprint $table) {
            $table->id('id_article');
            $table->string('title');
            $table->longText('content');

            // Foreign key ke categories (id_category)
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')
                ->references('id_category')
                ->on('categories')
                ->onDelete('cascade');

            // Thumbnail file
            $table->string('thumbnail')->nullable();

            // draft / published / scheduled
            $table->enum('status', ['draft', 'published', 'scheduled'])
                ->default('draft');

            // Foreign key ke users (id_user)
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};

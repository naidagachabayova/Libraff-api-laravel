<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->string('publisher')->nullable();
            $table->string('language')->default('AZE')->nullable();
            $table->string('cover')->default('Yumşaq')->nullable();
            $table->integer('pageCount')->default(0);
            $table->integer('minimumAge')->nullable();
            $table->integer('rate')->default(0);
            $table->string('imageSource')->nullable();
            $table->string('uniqueCode')->unique()->nullable();
            $table->string('authorName')->nullable();
            $table->unsignedBigInteger('authorId')->nullable();
            $table->string('categoryCode')->nullable();
            $table->integer('discountPercentage')->default(0);
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('discountedPrice', 10, 2)->nullable();
            $table->integer('search_count')->default(0);
            $table->integer('view_count')->default(0);
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
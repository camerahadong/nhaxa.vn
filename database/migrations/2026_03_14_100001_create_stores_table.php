<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('since_year');
            $table->string('generation')->nullable();
            $table->string('specialty');
            $table->string('color')->default('#6B7C5E');
            $table->json('badges')->nullable();
            $table->integer('products_count')->default(0);
            $table->integer('reviews_count')->default(0);
            $table->decimal('rating', 2, 1)->default(4.5);
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('active');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};

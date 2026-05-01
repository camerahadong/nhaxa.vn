<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('price'); // Vietnamese dong formatted
            $table->string('old_price')->nullable();
            $table->string('image')->nullable();
            $table->string('category')->default('Lụa tơ tằm');
            $table->string('store_name')->nullable();
            $table->string('tag')->nullable(); // e.g. "Mới", "Hot"
            $table->string('tag_color')->nullable();
            $table->string('badge')->nullable(); // e.g. "Bán chạy"
            $table->decimal('rating', 2, 1)->default(4.5);
            $table->integer('reviews_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_flash_sale')->default(false);
            $table->string('discount_percent')->nullable();
            $table->string('status')->default('active');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

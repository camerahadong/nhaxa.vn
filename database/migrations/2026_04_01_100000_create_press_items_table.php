<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('press_items', function (Blueprint $table) {
            $table->id();
            $table->string('source');
            $table->string('logo')->nullable();
            $table->string('url', 500);
            $table->string('title', 500);
            $table->text('description')->nullable();
            $table->enum('group', ['main', 'other'])->default('main');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('press_items');
    }
};

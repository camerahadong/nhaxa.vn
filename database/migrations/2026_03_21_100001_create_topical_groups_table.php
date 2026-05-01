<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topical_groups', function (Blueprint $table) {
            $table->id();
            $table->string('keyword')->unique(); // pillar keyword
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('brand', 100)->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topical_groups');
    }
};

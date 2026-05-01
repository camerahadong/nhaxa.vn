<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('meta_title', 255)->nullable()->after('image');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->string('focus_keyword', 255)->nullable()->after('meta_description');
            $table->string('role', 20)->default('standalone')->after('focus_keyword'); // pillar, supporting, standalone
            $table->string('pillar_keyword', 255)->nullable()->after('role'); // links supporting → pillar
            $table->string('brand', 100)->nullable()->after('pillar_keyword');
            $table->index('role');
            $table->index('pillar_keyword');
            $table->index('brand');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['pillar_keyword']);
            $table->dropIndex(['brand']);
            $table->dropColumn(['meta_title', 'meta_description', 'focus_keyword', 'role', 'pillar_keyword', 'brand']);
        });
    }
};

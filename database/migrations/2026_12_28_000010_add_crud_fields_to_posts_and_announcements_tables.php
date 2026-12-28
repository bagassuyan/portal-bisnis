<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('is_published')->default(true)->index()->after('published_at');
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->string('image')->nullable()->after('summary');
            $table->string('image_alt')->nullable()->after('image');
            $table->longText('content')->nullable()->after('image_alt');
            $table->boolean('is_published')->default(true)->index()->after('published_at');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['is_published']);
            $table->dropColumn('is_published');
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->dropIndex(['is_published']);
            $table->dropColumn(['is_published', 'image', 'image_alt', 'content']);
        });
    }
};

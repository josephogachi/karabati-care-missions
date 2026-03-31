<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            // Adding all missing columns if they don't exist
            if (!Schema::hasColumn('news', 'slug')) {
                $table->string('slug')->unique()->after('title');
            }
            if (!Schema::hasColumn('news', 'excerpt')) {
                $table->text('excerpt')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('news', 'content')) {
                $table->longText('content')->nullable()->after('excerpt');
            }
            if (!Schema::hasColumn('news', 'image')) {
                $table->string('image')->nullable()->after('content');
            }
            if (!Schema::hasColumn('news', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('image');
            }
            if (!Schema::hasColumn('news', 'is_published')) {
                $table->boolean('is_published')->default(true)->after('published_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['slug', 'excerpt', 'content', 'image', 'published_at', 'is_published']);
        });
    }
};
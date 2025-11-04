<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->string('image')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            // $table->unsignedBigInteger('likes_count')->default(0);
            $table->integer('reading_time')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes for common query patterns
            $table->index(['user_id']);
            $table->index(['status', 'published_at']);
            $table->index('created_at');
            $table->index(['status', 'published_at', 'id']);
        });

        Schema::create('category_post', function (Blueprint $table) {
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->primary(['post_id', 'category_id']);
            $table->index(['category_id', 'post_id']);
        });

        // Fulltext index (MySQL/Percona/Compatible)
        // if (Schema::getConnection()->getDoctrineSchemaManager()->getDatabasePlatform()->getName() === 'mysql') {
        //     DB::statement('ALTER TABLE posts ADD FULLTEXT fulltext_title_content (title, content)');
        // }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};

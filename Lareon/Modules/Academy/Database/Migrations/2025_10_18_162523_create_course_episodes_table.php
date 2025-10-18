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
        Schema::create('course_episodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('chapter_id')->nullable()->constrained('course_chapters')->nullOnDelete()->cascadeOnUpdate();
            $table->integer('order')->default('1');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->text('body')->nullable();
            $table->string('featured_image')->nullable();
            $table->text('m3u8')->nullable();
            $table->text('mp4')->nullable();;
            $table->text('file')->nullable();
            $table->string('duration')->default(0);
            $table->string('type');
            $table->string('status')->default('published');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_episodes');
    }
};

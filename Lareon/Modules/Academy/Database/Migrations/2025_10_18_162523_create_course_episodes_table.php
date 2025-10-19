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
        Schema::create('academy_episodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained('academy_courses')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('chapter_id')->nullable()->constrained('academy_course_chapters')->nullOnDelete()->cascadeOnUpdate();
            $table->integer('order')->default('1');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->text('body')->nullable();
            $table->string('featured_image')->nullable();
            $table->text('m3u8')->nullable();
            $table->text('mp4')->nullable();;
            $table->text('file')->nullable();
            $table->json('clips')->nullable();
            $table->string('duration')->default(0);
            $table->tinyInteger('type')->default(1);
            $table->tinyInteger('publish_status')->default(1);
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
        Schema::dropIfExists('academy_episodes');
    }
};

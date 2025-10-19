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
        Schema::create('academy_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->nullable()->constrained('academy_groups')->cascadeOnUpdate()->nullOnDelete();
            $table->integer('order')->default(1);
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('body')->nullable();
            $table->text('excerpt')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('video')->nullable();
            $table->string('duration')->default(0);
            $table->string('mentor')->nullable();
            $table->tinyInteger('type')->default(1);
            $table->boolean('is_completed')->default(false);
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
        Schema::dropIfExists('academy_courses');
    }
};

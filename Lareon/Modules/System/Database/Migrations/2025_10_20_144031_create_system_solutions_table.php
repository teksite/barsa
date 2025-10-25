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
        Schema::create('system_solutions', function (Blueprint $table) {
            $table->id();
            $table->integer('order')->nullable();
            $table->string('motto')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->text('introduction')->nullable();
            $table->text('body')->nullable();

            $table->string('featured_image')->nullable();
            $table->string('icon')->nullable();
            $table->json('gallery')->nullable();
            $table->string('video')->nullable();

            $table->foreignId('catalog_id')->nullable()->constrained('catalogs')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('blog_categories')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('annotation_id')->nullable()->constrained('blog_annotations')->cascadeOnUpdate()->nullOnDelete();

            $table->json('advantages')->nullable();
            $table->json('benefits')->nullable();
            $table->json('properties')->nullable();
            $table->json('faq')->nullable();

            $table->string('template')->nullable();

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
        Schema::dropIfExists('system_solutions');
    }
};

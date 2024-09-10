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
        Schema::create('software', function (Blueprint $table) {
            $table->id();
            $table->integer('order')->nullable();
            $table->foreignId('solution_id')->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('group_id')->nullable()->constrained('software_groups')->nullOnDelete()->cascadeOnUpdate();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('motto')->nullable();
            $table->text('excerpt')->nullable();
            $table->text('introduction')->nullable();
            $table->text('body')->nullable();

            $table->string('video')->nullable();
            $table->string('banner')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('icon')->nullable();

            $table->foreignId('category_id')->nullable()->constrained('categories')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('article_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();

            $table->text('features')->nullable();
            $table->text('benefits')->nullable();
            $table->text('properties')->nullable();
            $table->text('faq')->nullable();

            $table->string('template')->nullable();

            $table->string('status')->default('published');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('software');
    }
};

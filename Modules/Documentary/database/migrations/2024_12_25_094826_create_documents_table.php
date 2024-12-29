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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('document_categories')->cascadeOnDelete()->cascadeOnDelete();
            $table->foreignId('order')->default(1);
            $table->string('title')->unique();
            $table->text('body')->nullable();
            $table->text('slug')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('link_text')->nullable();
            $table->string('link_url')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};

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
        Schema::create('academy_course_relatives', function (Blueprint $table) {
            $table->foreignId('course_id')->constrained('academy_courses')->cascadeOnUpdate()->cascadeOnDelete();
            $table->morphs('model');
            $table->unique(['course_id','model_type','model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academy_course_relatives');
    }
};

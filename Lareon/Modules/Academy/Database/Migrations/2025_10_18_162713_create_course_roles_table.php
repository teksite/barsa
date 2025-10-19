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
        Schema::create('academy_course_role', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('auth_roles')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('academy_courses')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unique(['role_id','course_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academy_course_role');
    }
};

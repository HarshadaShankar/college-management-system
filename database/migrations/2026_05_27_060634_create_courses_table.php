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
    Schema::create('courses', function (Blueprint $table) {

        $table->id();

        $table->string('course_code')->unique();

        $table->string('course_name');

        $table->foreignId('department_id')->constrained()->onDelete('cascade');

        $table->integer('semester');

        $table->integer('credits');

        $table->foreignId('staff_id')->constrained()->onDelete('cascade');

        $table->text('description')->nullable();

        $table->string('status');

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};

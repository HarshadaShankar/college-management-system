<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {

            $table->id();

            $table->string('student_code')->unique();

            $table->string('register_number')->unique();

            $table->string('name');

            $table->string('email')->unique();

            $table->string('phone');

            $table->string('gender');

            $table->date('dob');

            $table->text('address');

            $table->unsignedBigInteger('department_id');

            $table->integer('year');

            $table->integer('semester');

            $table->string('section');

            $table->date('admission_date');

            $table->string('status');

            $table->string('role')->default('student');

            $table->timestamps();

            $table->foreign('department_id')
                ->references('id')
                ->on('departments')
                ->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

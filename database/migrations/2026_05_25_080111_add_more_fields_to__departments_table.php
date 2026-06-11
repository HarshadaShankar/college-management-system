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
        Schema::table('departments', function (Blueprint $table) {

            $table->string('department_type');

            $table->integer('intake_capacity');

            $table->year('established_year');

            $table->string('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {

            $table->dropColumn([
                'hod_name',
                'hod_email',
                'hod_phone',
                'department_type',
                'total_staff',
                'total_students',
                'intake_capacity',
                'established_year',
                'status'
            ]);

        });
    }
};

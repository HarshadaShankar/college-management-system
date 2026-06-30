<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Schema::table('permissions', function (Blueprint $table) {

        //     $table->unique([
        //         'role',
        //         'management_role',
        //         'designation_id',
        //         'module_id'
        //     ]);
        // });
    }

    /**
     * Reverse the migrations.
     */
   public function down()
{
    Schema::table('permissions', function (Blueprint $table) {

        $table->dropUnique([
            'role',
            'management_role',
            'designation_id',
            'module_id'
        ]);

    });
}
};

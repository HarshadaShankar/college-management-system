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
        Schema::create('permissions', function (Blueprint $table) {

            $table->id();

            $table->string('role');

            $table->foreignId('module_id')
                ->constrained('modules')
                ->cascadeOnDelete();


            $table->boolean('read')->default(0);

            $table->boolean('write')->default(0);

            $table->boolean('update')->default(0);

            $table->boolean('delete')->default(0);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};

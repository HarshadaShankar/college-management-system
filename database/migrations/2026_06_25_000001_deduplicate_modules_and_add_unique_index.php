<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicates = DB::table('modules')
            ->select('name', DB::raw('MIN(id) as keep_id'), DB::raw('COUNT(*) as total'))
            ->groupBy('name')
            ->having('total', '>', 1)
            ->get();

        foreach ($duplicates as $duplicate) {
            $moduleIds = DB::table('modules')
                ->where('name', $duplicate->name)
                ->orderBy('id')
                ->pluck('id')
                ->all();

            $duplicateIds = array_values(array_filter(
                $moduleIds,
                fn ($moduleId) => $moduleId != $duplicate->keep_id
            ));

            if (!empty($duplicateIds)) {
                DB::table('permissions')
                    ->whereIn('module_id', $duplicateIds)
                    ->update(['module_id' => $duplicate->keep_id]);

                DB::table('modules')
                    ->whereIn('id', $duplicateIds)
                    ->delete();
            }
        }

        Schema::table('modules', function (Blueprint $table) {
            $table->unique('name');
        });
    }

    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->dropUnique(['name']);
        });
    }
};

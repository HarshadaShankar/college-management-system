<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;

class ModuleSeeder extends Seeder
{
    public function run()
    {
        $modules = [

            [
                'code' => 'DASH',
                'name' => 'Dashboard'
            ],

            [
                'code' => 'DEPT',
                'name' => 'Departments'
            ],

            [
                'code' => 'DESG',
                'name' => 'Designations'
            ],

            [
                'code' => 'STUDENT',
                'name' => 'Students'
            ],

            [
                'code' => 'ATT',
                'name' => 'Attendance'
            ],

            [
                'code' => 'COURSE',
                'name' => 'Courses'
            ],

            [
                'code' => 'STAFF',
                'name' => 'Staff'
            ],

            [
                'code' => 'RESULT',
                'name' => 'Results'
            ],

            [
                'code' => 'MARK',
                'name' => 'Marks'
            ],

            [
                'code' => 'ACCESS',
                'name' => 'Access Control'
            ],

            [
                'code' => 'PROFILE',
                'name' => 'My Profile'
            ],

            [
                'code' => 'AVAILABLE_COURSE',
                'name' => 'Available Courses'
            ],

            [
                'code' => 'REGISTERED_COURSE',
                'name' => 'My Registered Courses'
            ],

            [
                'code' => 'MY_ATTENDANCE',
                'name' => 'My Attendance'
            ],

            [
                'code' => 'MY_MARKS',
                'name' => 'My Marks'
            ],

        ];


        foreach ($modules as $module) {
            Module::updateOrCreate(
                [
                    'name' => $module['name']
                ],
                [
                    'code' => $module['code']
                ]
            );
        }
    }
}

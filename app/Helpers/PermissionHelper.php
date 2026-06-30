<?php

use App\Models\Permission;
use App\Models\Staff;
use Illuminate\Support\Facades\Auth;

if (!function_exists('hasPermission')) {

    function hasPermission($moduleName, $action)
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }


        // Management admin full access
        if (
            $user->role === 'management' &&
            strtolower(trim($user->management_role)) === 'admin'
        ) {
            return true;
        }


        $query = Permission::where('role', $user->role)
            ->whereHas('module', function ($q) use ($moduleName) {

                $q->where('code', strtoupper($moduleName));

            });


        // Management permission
        if ($user->role === 'management') {

            $role = strtolower(
                str_replace(
                    [' ', '-'],
                    '',
                    $user->management_role
                )
            );


            $query->whereRaw(
                "LOWER(REPLACE(REPLACE(management_role,'-',''),' ','')) = ?",
                [$role]
            );
        }


        // Staff permission
        if ($user->role === 'staff') {


            $staff = Staff::where(
                'email',
                $user->email
            )->first();


            if(!$staff){
                return false;
            }


            $query->where(
                'designation_id',
                $staff->designation_id
            );
        }


      $permission = $query->latest()->first();


        if(!$permission){
            return false;
        }


        return (bool)$permission->{$action};
    }
}
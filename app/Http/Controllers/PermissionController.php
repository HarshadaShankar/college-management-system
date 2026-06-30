<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\Permission;
use App\Models\Designation;
use App\Models\ManagementRole;

class PermissionController extends Controller
{
    public function index()
    {
        $role = request('role');
        $managementRole = request('management_role');
        if ($managementRole) {
            $managementRole = strtolower(str_replace('-', '_', $managementRole));
        }
        $designationId = request('designation_id');


        $modules = Module::all();
        $designations = Designation::all();
        $managementRoles = ManagementRole::all();

        $moduleGroups = [
            'management' => $modules->whereIn('name', [
                'Dashboard',
                'Departments',
                'Designations',
                'Staff',
                'Students',
                'Courses',
                'Attendance',
                'Results',
                'Access Control',
            ])->values(),
            'staff' => $modules->whereIn('name', [
                'Dashboard',
                'Students',
                'Attendance',
                'Courses',
                'Marks',
            ])->values(),
            'student' => $modules->whereIn('name', [
                'Dashboard',
                'My Profile',
                'Available Courses',
                'My Registered Courses',
                'My Attendance',
                'My Marks',
            ])->values(),
        ];

        $selectedPermissions = collect();

        if ($role) {
            $selectedPermissions = Permission::where('role', $role)
                ->when(
                    $role == 'management' && $managementRole,
                    function ($query) use ($managementRole) {
                        $query->where(
                            'management_role',
                            $managementRole
                        );
                    }
                )
                ->when(
                    $role == 'staff' && $designationId,
                    function ($query) use ($designationId) {

                        $query->where(
                            'designation_id',
                            $designationId
                        );
                    }
                )
                ->get()
                ->keyBy('module_id');
        }

        if ($managementRole == 'sub_admin') {
            $moduleGroups['management'] =
                $moduleGroups['management']
                ->where('name', '!=', 'Access Control')
                ->values();
        }

        return view('management.permissions', compact(
            'modules',
            'designations',
            'managementRoles',
            'moduleGroups',
            'selectedPermissions',
            'role',
            'managementRole',
            'designationId'
        ));
    }

    public function save(Request $request)
    {

        $request->validate([
            'role' => 'required'
        ]);


        if ($request->role == 'management') {
            $request->validate([
                'management_role' => 'required'
            ]);
        }


        $modules = Module::all();


        foreach ($modules as $module) {

            $permission = $request->permission[$module->id] ?? [];

            Permission::where('role', $request->role)
                ->where(
                    'management_role',
                    $request->role == 'management'
                        ? strtolower(str_replace('-', '_', $request->management_role))
                        : null
                )
                ->where(
                    'designation_id',
                    $request->role == 'staff'
                        ? $request->designation_id
                        : null
                )
                ->where('module_id', $module->id)
                ->delete();

            Permission::create([

                'role' => $request->role,

                'management_role' => $request->role == 'management'
                    ? strtolower(str_replace('-', '_', $request->management_role))
                    : null,

                'designation_id' => $request->role == 'staff'
                    ? $request->designation_id
                    : null,

                'module_id' => $module->id,
                'read' => (int)($permission['read'] ?? 0),

                'write' => (int)($permission['write'] ?? 0),

                'update' => (int)($permission['update'] ?? 0),

                'delete' => (int)($permission['delete'] ?? 0),

            ]);
        }


        return back()->with('success', 'Permission Updated');
    }
}

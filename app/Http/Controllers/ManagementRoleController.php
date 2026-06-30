<?php

namespace App\Http\Controllers;

use App\Models\ManagementRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class ManagementRoleController extends Controller
{
    public function index()
    {
        $managementRoles = ManagementRole::latest()->get();

        return view('management.management-roles.index', compact('managementRoles'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|unique:management_roles,name',
            ]);

            ManagementRole::create([
                'name' => $request->name,
            ]);

            return redirect('/management-roles')->with('success', 'Management role added successfully');
        } catch (Throwable $e) {
            Log::error($e->getMessage());

            return redirect('/management-roles')->with('error', 'Something went wrong');
        }
    }

    public function edit($id)
    {
        $managementRole = ManagementRole::findOrFail($id);

        return view('management.management-roles.edit', compact('managementRole'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|unique:management_roles,name,' . $id,
            ]);

            $managementRole = ManagementRole::findOrFail($id);
            $managementRole->update([
                'name' => $request->name,
            ]);

            return redirect('/management-roles')->with('update', 'Management role updated successfully');
        } catch (Throwable $e) {
            Log::error($e->getMessage());

            return redirect('/management-roles')->with('error', 'Something went wrong');
        }
    }

    public function destroy($id)
    {
        try {
            $managementRole = ManagementRole::findOrFail($id);
            $managementRole->delete();

            return redirect('/management-roles')->with('delete', 'Management role deleted successfully');
        } catch (Throwable $e) {
            Log::error($e->getMessage());

            return redirect('/management-roles')->with('error', 'Something went wrong');
        }
    }
}

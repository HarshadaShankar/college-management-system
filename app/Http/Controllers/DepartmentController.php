<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('management.departments.index');
    }

    public function getDepartments()
    {
        $departments = Department::query();

        return DataTables::of($departments)

            ->addIndexColumn()

            ->addColumn('status_badge', function ($department) {

                if ($department->status == 'Active') {

                    return '<span class="status-active">Active</span>';
                }

                return '<span class="status-inactive">Inactive</span>';
            })

            ->addColumn('action', function ($department) {

                $buttons = '<div class="action-btns">';


                // only show actions if user has read
                if (hasPermission('DEPT', 'read')) {

                    // Edit
                    if (hasPermission('DEPT', 'update')) {
                        $buttons .= '
            <a href="/departments/' . $department->id . '/edit"
            class="edit-btn">
            Edit
            </a>';
                    }


                    // Delete
                    if (hasPermission('DEPT', 'delete')) {
                        $buttons .= '
            <button class="delete-btn">
            Delete
            </button>';
                    }


                    // only read permission
                    if (
                        !hasPermission('DEPT', 'update') &&
                        !hasPermission('DEPT', 'delete')
                    ) {
                        $buttons .= '
            <span style="color:#64748b">
            View Only
            </span>';
                    }
                }


                $buttons .= '</div>';

                return $buttons;
            })

            ->rawColumns([
                'status_badge',
                'action'
            ])

            ->make(true);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('management.departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $request->validate([

                'department_name' => 'required',

                'department_code' => 'required|unique:departments',

                'department_type' => 'required',

                'intake_capacity' => 'required|integer',

                'established_year' => 'required|digits:4',

                'status' => 'required'

            ]);

            Department::create([

                'department_name' => $request->department_name,

                'department_code' => $request->department_code,

                'department_type' => $request->department_type,

                'intake_capacity' => $request->intake_capacity,

                'established_year' => $request->established_year,

                'status' => $request->status


            ]);

            return redirect('/departments')
                ->with('success', 'Department Added Successfully');
        } catch (ValidationException $e) {

            return redirect('/departments/create')
                ->withErrors($e->errors())
                ->withInput();
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/departments')
                ->with('error', 'Something went wrong');
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {

            $department = Department::findOrFail($id);

            return view('management.departments.edit', compact('department'));
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/departments')->with(['error' => "Something went wrong"]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {

            $request->validate([
                'department_name' => 'required',
                'department_code' => 'required|unique:departments,department_code,' . $id . ',id',
                'department_type' => 'required',
                'intake_capacity' => 'required|integer|min:1',
                'established_year' => 'required|digits:4',
                'status' => 'required'
            ]);

            $department = Department::findOrFail($id);

            $department->update([

                'department_name' => $request->department_name,
                'department_code' => $request->department_code,
                'department_type' => $request->department_type,
                'intake_capacity' => $request->intake_capacity,
                'established_year' => $request->established_year,
                'status' => $request->status

            ]);

            return redirect('/departments')
                ->with('update', 'Department Updated Successfully');
        } catch (ValidationException $e) {

            return redirect("/departments/{$id}/edit")
                ->withErrors($e->errors())
                ->withInput();
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/departments')
                ->with('error', 'Something went wrong');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($departmentId)
    {
        try {

            $department = Department::findOrFail($departmentId);

            $department->delete();
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/departments')->with(['error' => "Something went wrong"]);
        }

        return redirect('/departments')->with('delete', 'Department Deleted Successfully');
    }
}

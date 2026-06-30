<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class StaffController extends Controller
{
    public function index()
    {
        return view('management.staffs.index');
    }

    public function getStaffs()
    {
        $staffs = Staff::with(['department', 'designation']);

        return DataTables::of($staffs)

            ->addIndexColumn()

            ->addColumn('department_name', function ($staff) {
                return $staff->department->department_name ?? '-';
            })

            ->addColumn('designation_name', function ($staff) {
                return $staff->designation->designation_name ?? '-';
            })

            ->addColumn('status_badge', function ($staff) {

                if ($staff->status == 'Active') {
                    return '<span class="status-active">Active</span>';
                }

                return '<span class="status-inactive">Inactive</span>';
            })

            ->addColumn('action', function ($staff) {

                $buttons = '<div class="action-btns">';

                if (hasPermission('STAFF', 'read')) {

                    if (hasPermission('STAFF', 'update')) {
                        $buttons .= '
                <a href="/staff/' . $staff->id . '/edit"
                   class="edit-btn">
                   Edit
                </a>';
                    }

                    if (hasPermission('STAFF', 'delete')) {
                        $buttons .= '
                 <button class="delete-btn">
                   Delete
                </button>';
                    }

                    if (
                        !hasPermission('STAFF', 'update')
                        &&
                        !hasPermission('STAFF', 'delete')
                    ) {
                        $buttons .= '
            <span style="color:#64748b;">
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
    public function create()
    {
        $departments = Department::all();

        $designations = Designation::all();

        return view('management.staffs.create', compact('departments', 'designations'));
    }

    public function store(Request $request)
    {
        try {

            $request->validate([

                'name' => 'required',

                'email' => 'required|email|unique:staff',

                'phone' => 'required',

                'gender' => 'required',

                'dob' => 'required',

                'department_id' => 'required',

                'designation_id' => 'required',

                'qualification' => 'required',

                'experience_years' => 'required|integer',

                'join_date' => 'required',

                'status' => 'required'

            ]);

            $lastStaff = Staff::latest()->first();

            if ($lastStaff) {
                $lastNumber = (int) substr($lastStaff->staff_code, 3);
                $newCode = 'STF' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $newCode = 'STF001';
            }

            Staff::create([

                'staff_code' => $newCode,

                'name' => $request->name,

                'email' => $request->email,

                'phone' => $request->phone,

                'gender' => $request->gender,

                'dob' => $request->dob,

                'department_id' => $request->department_id,

                'designation_id' => $request->designation_id,

                'qualification' => $request->qualification,

                'experience_years' => $request->experience_years,

                'join_date' => $request->join_date,

                'status' => $request->status,

                'role' => 'staff'

            ]);

            return redirect('/staff')
                ->with('success', 'Staff Added Successfully');
        } catch (ValidationException $e) {

            return redirect('/staff/create')
                ->withErrors($e->errors())
                ->withInput();
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/staffs')
                ->with('error', 'Something went wrong');
        }
    }

    public function edit($id)
    {
        try {

            $staff = Staff::findOrFail($id);

            $departments = Department::all();

            $designations = Designation::all();

            return view('management.staffs.edit', compact('staff', 'departments', 'designations'));
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/staff')
                ->with('error', 'Something went wrong');
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $request->validate([

                'staff_code' => 'required|unique:staff,staff_code,' . $id,

                'name' => 'required',

                'email' => 'required|email|unique:staff,email,' . $id,

                'phone' => 'required',

                'gender' => 'required',

                'dob' => 'required',

                'department_id' => 'required',

                'designation_id' => 'required|exists:designations,id',

                'qualification' => 'required',

                'experience_years' => 'required|integer',

                'join_date' => 'required',

                'status' => 'required'

            ]);

            $staff = Staff::findOrFail($id);

            $staff->update([

                'staff_code' => $request->staff_code,

                'name' => $request->name,

                'email' => $request->email,

                'phone' => $request->phone,

                'gender' => $request->gender,

                'dob' => $request->dob,

                'department_id' => $request->department_id,

                'designation_id' => $request->designation_id,

                'qualification' => $request->qualification,

                'experience_years' => $request->experience_years,

                'join_date' => $request->join_date,

                'status' => $request->status

            ]);

            return redirect('/staff')
                ->with('update', 'Staff Updated Successfully');
        } catch (ValidationException $e) {

            return redirect("/staff/{$id}/edit")
                ->withErrors($e->errors())
                ->withInput();
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/staff')
                ->with('error', 'Something went wrong');
        }
    }

    public function destroy($id)
    {
        try {

            $staff = Staff::findOrFail($id);

            $staff->delete();

            return redirect('/staff')
                ->with('delete', 'Staff Deleted Successfully');
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/staff')
                ->with('error', 'Something went wrong');
        }
    }
}

<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Department;
use Illuminate\Validation\ValidationException;
use Throwable;
use App\Models\Course;
use App\Models\Attendance;
use App\Models\Mark;
use Illuminate\Support\Facades\Log;
use App\Models\Permission;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index()
    {

        return view('management.students.index');
    }

    public function getStudents()
    {
        $students = Student::with('department');


        return DataTables::of($students)

            ->addIndexColumn()


            ->addColumn('department_name', function ($student) {
                return $student->department->department_name ?? '-';
            })


            ->addColumn('status_badge', function ($student) {

                if ($student->status == 'Active') {
                    return '<span class="status-active">Active</span>';
                }

                return '<span class="status-inactive">Inactive</span>';
            })


            ->addColumn('action', function ($student) {

                $buttons = '<div class="action-btns">';


                // If user can read -> show action column
                if (hasPermission('STUDENT', 'read')) {


                    if (hasPermission('STUDENT', 'update')) {
                        $buttons .= '
            <a href="/students/' . $student->id . '/edit"
            class="edit-btn">
            Edit
            </a>';
                    }



                    if (hasPermission('STUDENT', 'delete')) {
                        $buttons .= '
            <button class="delete-btn">
            Delete
            </button>';
                    }



                    // if only read permission
                    if (
                        !hasPermission('STUDENT', 'update')
                        &&
                        !hasPermission('STUDENT', 'delete')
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

        return view('management.students.create', compact('departments'));
    }

    public function store(Request $request)
    {
        try {

            $request->validate([

                'register_number' => 'required|unique:students',

                'name' => 'required',

                'email' => 'required|email|unique:students',

                'phone' => 'required',

                'gender' => 'required',

                'dob' => 'required',

                'address' => 'required',

                'department_id' => 'required',

                'year' => 'required|integer',

                'semester' => 'required|integer',

                'section' => 'required',

                'admission_date' => 'required',

                'status' => 'required'

            ]);

            $lastStudent = Student::latest()->first();

            if ($lastStudent) {
                $lastNumber = (int) substr($lastStudent->student_code, 3);
                $newCode = 'STD' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $newCode = 'STD001';
            }

            Student::create([

                'student_code' => $newCode,

                'register_number' => $request->register_number,

                'name' => $request->name,

                'email' => $request->email,

                'phone' => $request->phone,

                'gender' => $request->gender,

                'dob' => $request->dob,

                'address' => $request->address,

                'department_id' => $request->department_id,

                'year' => $request->year,

                'semester' => $request->semester,

                'section' => $request->section,

                'admission_date' => $request->admission_date,

                'status' => $request->status,

                'role' => 'student'

            ]);

            return redirect('/students')
                ->with('success', 'Student Added Successfully');
        } catch (ValidationException $e) {

            return redirect('/students/create')

                ->withErrors($e->errors())
                ->withInput();
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/students')
                ->with('error', 'Something went wrong');
        }
    }

    public function edit($id)
    {
        try {

            $student = Student::findOrFail($id);

            $departments = Department::all();

            return view('management.students.edit', compact('student', 'departments'));
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/students')
                ->with('error', 'Something went wrong');
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $request->validate([

                'student_code' => 'required|unique:students,student_code,' . $id,

                'register_number' => 'required|unique:students,register_number,' . $id,

                'name' => 'required',

                'email' => 'required|email|unique:students,email,' . $id,

                'phone' => 'required',

                'gender' => 'required',

                'dob' => 'required',

                'address' => 'required',

                'department_id' => 'required',

                'year' => 'required|integer',

                'semester' => 'required|integer',

                'section' => 'required',

                'admission_date' => 'required',

                'status' => 'required'

            ]);

            $student = Student::findOrFail($id);

            $student->update([

                'student_code' => $request->student_code,

                'register_number' => $request->register_number,

                'name' => $request->name,

                'email' => $request->email,

                'phone' => $request->phone,

                'gender' => $request->gender,

                'dob' => $request->dob,

                'address' => $request->address,

                'department_id' => $request->department_id,

                'year' => $request->year,

                'semester' => $request->semester,

                'section' => $request->section,

                'admission_date' => $request->admission_date,

                'status' => $request->status

            ]);

            return redirect('/students')
                ->with('update', 'Student Updated Successfully');
        } catch (ValidationException $e) {

            return redirect("/students/{$id}/edit")
                ->withErrors($e->errors())
                ->withInput();
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/students')
                ->with('error', 'Something went wrong');
        }
    }

    public function destroy($id)
    {
        try {

            $student = Student::findOrFail($id);

            $student->delete();

            return redirect('/students')
                ->with('delete', 'Student Deleted Successfully');
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/students')
                ->with('error', 'Something went wrong');
        }
    }
}

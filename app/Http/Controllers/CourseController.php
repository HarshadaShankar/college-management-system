<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Department;
use App\Models\Staff;
use Illuminate\Validation\ValidationException;
use Throwable;

class CourseController extends Controller
{
    // public function index()
    // {
    //     return view('staff.courses.index');
    // }

    public function index()
    {
        if (auth()->user()->role == 'management') {
            $courses = Course::with('department')->get();
        } else {
            $staff = $this->getLoggedInStaff();

            $courses = Course::where(
                'department_id',
                $staff->department_id
            )->get();
        }

        return view('staff.courses.index', compact('courses'));
    }

    private function getLoggedInStaff()
    {
        return Staff::where(
            'email',
            auth()->user()->email
        )->first();
    }

    public function getCourses()
    {
        if (auth()->user()->role == 'management') {
            $courses = Course::with('department', 'staff');
        } else {
            $staff = $this->getLoggedInStaff();

            $courses = Course::with('department', 'staff')
                ->where('department_id', $staff->department_id);
        }

        return DataTables::of($courses)

            ->addIndexColumn()

            ->addColumn('department_name', function ($course) {
                return $course->department->department_name ?? '-';
            })

            ->addColumn('faculty_name', function ($course) {
                return $course->staff->name ?? '-';
            })

            ->addColumn('status_badge', function ($course) {

                if ($course->status == 'Active') {
                    return '<span class="status-active">Active</span>';
                }

                return '<span class="status-inactive">Inactive</span>';
            })

            ->addColumn('action', function ($course) {

                return '
            <div class="action-btns">

                <a href="/courses/' . $course->id . '/edit"
                   class="edit-btn">
                   Edit
                </a>
                
                <button class="delete-btn">
                   Delete
                </button>

            </div>
            ';
            })

            ->rawColumns([
                'status_badge',
                'action'
            ])

            ->make(true);
    }

    public function create()
    {
        
        if (auth()->user()->role == 'management') {
            $departments = Department::all();
            $staffs = Staff::all();
        } else {
            $staff = $this->getLoggedInStaff();

            $departments = Department::where(
                'id',
                $staff->department_id
            )->get();

            $staffs = Staff::where(
                'department_id',
                $staff->department_id
            )->get();
        }

        return view('staff.courses.create', compact('departments', 'staffs'));
    }

    public function store(Request $request)
    {
        try {

            $request->validate([

                'course_code' => 'required|unique:courses',

                'course_name' => 'required',

                'department_id' => 'required',

                'semester' => 'required',

                'credits' => 'required|integer',

                'staff_id' => 'required',

                'course_type' => 'required',

                'description' => 'required',

                'status' => 'required'

            ]);

            Course::create([

                'course_code' => $request->course_code,

                'course_name' => $request->course_name,

                'department_id' => $request->department_id,

                'semester' => $request->semester,

                'credits' => $request->credits,

                'staff_id' => $request->staff_id,

                'course_type' => $request->course_type,

                'description' => $request->description,

                'status' => $request->status

            ]);

            return redirect('/courses')
                ->with('success', 'Course Added Successfully');

        } catch (ValidationException $e) {

            return redirect('/courses/create')
                ->withErrors($e->errors())
                ->withInput();

        } catch (Throwable $e) {

            \Log::error($e->getMessage());

            return redirect('/courses')
                ->with('error', 'Something went wrong');
        }
    }

    public function edit($id)
    {
        try {

            $course = Course::findOrFail($id);

            $departments = Department::all();

            $staffs = Staff::all();

            return view('staff.courses.edit', compact('course', 'departments', 'staffs'));

        } catch (Throwable $e) {

            \Log::error($e->getMessage());

            return redirect('/courses')
                ->with('error', 'Something went wrong');
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $request->validate([

                'course_code' => 'required|unique:courses,course_code,' . $id,

                'course_name' => 'required',

                'department_id' => 'required',

                'semester' => 'required',

                'credits' => 'required|integer',

                'staff_id' => 'required',

                'course_type' => 'required',

                'description' => 'required',

                'status' => 'required'

            ]);

            $course = Course::findOrFail($id);

            $course->update([

                'course_code' => $request->course_code,

                'course_name' => $request->course_name,

                'department_id' => $request->department_id,

                'semester' => $request->semester,

                'credits' => $request->credits,

                'staff_id' => $request->staff_id,

                'course_type' => $request->course_type,

                'description' => $request->description,

                'status' => $request->status

            ]);

            return redirect('/courses')
                ->with('update', 'Course Updated Successfully');

        } catch (ValidationException $e) {

            return redirect("/courses/{$id}/edit")
                ->withErrors($e->errors())
                ->withInput();

        } catch (Throwable $e) {

            \Log::error($e->getMessage());

            return redirect('/courses')
                ->with('error', 'Something went wrong');
        }
    }

    public function destroy($id)
    {
        try {

            $course = Course::findOrFail($id);

            $course->delete();

            return redirect('/courses')
                ->with('delete', 'Course Deleted Successfully');

        } catch (Throwable $e) {

            \Log::error($e->getMessage());

            return redirect('/courses')
                ->with('error', 'Something went wrong');
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Student;
use App\Models\Mark;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class MarkController extends Controller
{

    private function getLoggedInStaff()
    {
        return Staff::where(
            'email',
            Auth::user()->email
        )->first();
    }


    public function index($id)
    {

        if (!hasPermission('MARK', 'read')) {
            abort(403);
        }

        $student = Student::findOrFail($id);

        if (Auth::user()->role == 'staff') {

            $staff = $this->getLoggedInStaff();

            if ($student->department_id != $staff->department_id) {
                abort(403);
            }
        }

        if (Auth::user()->role == 'management') {

            $courses = Course::all();
        } else {

            $staff = $this->getLoggedInStaff();

            $courses = Course::where(
                'department_id',
                $staff->department_id
            )->get();
        }

        $marks = Mark::where('student_id', $id)
            ->with('course')
            ->latest()
            ->paginate(5);

        $editMark = null;

        if (request()->has('edit')) {
            $editMark = Mark::find(request('edit'));
        }
        return view('staff.marks.index', compact(
            'student',
            'courses',
            'marks',
            'editMark',
        ));
    }

    public function marksHistoryData($id)
    {

        $marks = Mark::with('course')
            ->where('student_id', $id);

        return DataTables::of($marks)

            ->addColumn('course_name', function ($mark) {
                return $mark->course->course_name ?? 'N/A';
            })

            ->addColumn('percentage', function ($mark) {

                if ($mark->total_marks > 0) {
                    return round(($mark->marks / $mark->total_marks) * 100, 2) . '%';
                }

                return '0%';
            })

            ->addColumn('action', function ($mark) {

                $buttons = '<div class="action-btns">';


                if (hasPermission('MARK', 'update')) {

                    $buttons .= '
        <a href="?edit=' . $mark->id . '" class="edit-btn">
        Edit
        </a>';
                }


                if (hasPermission('MARK', 'delete')) {

                    $buttons .= '
        <form action="/marks/' . $mark->id . '" method="POST">
        ' . csrf_field() . '
        ' . method_field('DELETE') . '

        <button class="delete-btn">
        Delete
        </button>

        </form>';
                }


                $buttons .= '</div>';

                return $buttons;
            })

            ->rawColumns(['action'])

            ->make(true);
    }

    public function store(Request $request, $id)
    {
        if (!hasPermission('MARK', 'write')) {
            abort(403);
        }

        try {
            $request->validate([
                'student_id' => 'required',
                'course_id' => 'required|exists:courses,id',
                'exam_type' => 'required',
                'marks' => 'required|numeric',
                'total_marks' => 'required|numeric',
            ]);

            Mark::create([
                'student_id' => $id,
                'course_id' => $request->course_id,
                'exam_type' => $request->exam_type,
                'marks' => $request->marks,
                'total_marks' => $request->total_marks,
                'remarks' => $request->remarks ?? null
            ]);

            return redirect()->back()
                ->with('success', 'Mark added successfully');
        } catch (ValidationException $e) {

            return back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect('/staff/students')
                ->with('error', 'Something went wrong');
        }
    }


    public function update(Request $request, $id)
    {
        if (!hasPermission('MARK', 'update')) {
            abort(403);
        }

        try {

            $request->validate([
                'course_id' => 'required',
                'exam_type' => 'required',
                'marks' => 'required|numeric',
                'total_marks' => 'required|numeric',
            ]);

            $staff = $this->getLoggedInStaff();

            $mark = Mark::findOrFail($id);

            $student = Student::findOrFail($mark->student_id);

            if (Auth::user()->role == 'staff') {
                if ($student->department_id != $staff->department_id) {
                    abort(403);
                }
            }

            $mark->update([
                'course_id' => $request->course_id,
                'exam_type' => $request->exam_type,
                'marks' => $request->marks,
                'total_marks' => $request->total_marks,
                'remarks' => $request->remarks,
            ]);

            return redirect('/staff/students/' . $mark->student_id . '/marks')
                ->with('update', 'Mark updated successfully');
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect()->back()
                ->with('error', 'Something went wrong');
        }
    }

    public function destroy($id)
    {
        if (!hasPermission('MARK', 'delete')) {
            abort(403);
        }

        try {

            $staff = $this->getLoggedInStaff();

            $mark = Mark::findOrFail($id);

            $student = Student::findOrFail($mark->student_id);

            if (Auth::user()->role == 'staff') {
                if ($student->department_id != $staff->department_id) {
                    abort(403);
                }
            }

            $mark->delete();

            return redirect()
                ->back()
                ->with('delete', 'Mark deleted successfully');
        } catch (Throwable $e) {

            Log::error($e->getMessage());

            return redirect()->back()
                ->with('error', 'Unable to delete mark');
        }
    }
    public function dashboard()
    {
        if (!hasPermission('MARK', 'read')) {
            abort(403);
        }

        if (Auth::user()->role == 'management') {

            $totalStudents = Student::count();
        } else {

            $staff = Staff::where(
                'email',
                Auth::user()->email
            )->first();

            $totalStudents = Student::where(
                'department_id',
                $staff->department_id
            )->count();
        }

        return view('staff.marks.dashboard', compact('totalStudents'));
    }


    public function marksData()
    {
        if (!hasPermission('MARK', 'read')) {
            abort(403);
        }

        $students = Student::with('department')->withCount('marks');

        if (Auth::user()->role != 'management') {

            $staff = $this->getLoggedInStaff();

            $students->where('department_id', $staff->department_id);
        }

        return DataTables::of($students)

            ->addColumn('department_name', function ($student) {
                return $student->department->department_name ?? '-';
            })

            ->addColumn('action', function ($student) {
                return '<a href="/staff/students/' . $student->id . '/marks" class="btn">Manage Marks</a>';
            })

            ->rawColumns(['action'])

            ->make(true);
    }
}

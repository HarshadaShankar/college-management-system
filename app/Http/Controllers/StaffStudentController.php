<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Staff;

class StaffStudentController extends Controller
{
    public function index()
    {
        $userEmail = auth()->user()->email;

        $staff = Staff::where('email', $userEmail)->first();

        $students = Student::with('department')
            ->where('department_id', $staff->department_id)
            ->paginate(10);

        return view('staff.students.index', compact('students'));
    }

    public function getStudents()
    {
        $userEmail = auth()->user()->email;

        $staff = Staff::where('email', $userEmail)->first();

        $students = Student::with('department')
            ->where('department_id', $staff->department_id);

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

                return '
            <div class="action-btns">

                <a href="/staff/students/' . $student->id . '" class="view-btn">
                    View
                </a>

                <a href="/staff/students/' . $student->id . '/attendance" class="attendance-btn">
                    Attendance
                </a>

                <a href="/staff/students/' . $student->id . '/attendance/history" class="history-btn">
                    View Attendance
                </a>

                <a href="/staff/students/' . $student->id . '/marks" class="marks-btn">
                    Marks
                </a>

            </div>
            ';
            })

            ->rawColumns([
                'status_badge',
                'action'
            ])

            ->make(true);
    }
    public function show($id)
    {
        $student = Student::with('department')
            ->findOrFail($id);

        return view('staff.students.show', compact('student'));
    }
}
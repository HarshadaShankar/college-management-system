<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Student;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

class StaffStudentController extends Controller
{
    private function getLoggedInStaff()
    {
        return Staff::where('email', Auth::user()->email)->first();
    }

    public function index()
    {
        if (!hasPermission('STUDENT', 'read')) {
            abort(403);
        }

        $staff = $this->getLoggedInStaff();

        $students = Student::with('department')
            ->where('department_id', $staff->department_id)
            ->paginate(10);

        return view('staff.students.index', compact('students'));
    }

    public function getStudents()
    {
        if (!hasPermission('STUDENT', 'read')) {
            abort(403);
        }

        $staff = $this->getLoggedInStaff();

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

                $buttons = '<div class="action-btns">';

                // View
                if (hasPermission('STUDENT', 'read')) {
                    $buttons .= '
        <a href="/staff/students/' . $student->id . '"
           class="view-btn">
           View
        </a>';
                }

                // Attendance Entry
                if (hasPermission('ATT', 'write')) {
                    $buttons .= '
        <a href="/staff/students/' . $student->id . '/attendance"
           class="attendance-btn">
           Attendance
        </a>';
                }

                // Attendance History
                if (hasPermission('ATT', 'read')) {
                    $buttons .= '
        <a href="/staff/students/' . $student->id . '/attendance/history"
           class="history-btn">
           View Attendance
        </a>';
                }

                // Marks
                if (hasPermission('MARK', 'read')) {
                    $buttons .= '
        <a href="/staff/students/' . $student->id . '/marks"
           class="marks-btn">
           Marks
        </a>';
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

    public function show($id)
    {
        if (!hasPermission('STUDENT', 'read')) {
            abort(403);
        }

        $staff = $this->getLoggedInStaff();

        $student = Student::with('department')->findOrFail($id);

        if ($student->department_id != $staff->department_id) {
            abort(403);
        }

        return view('staff.students.show', compact('student'));
    }
}

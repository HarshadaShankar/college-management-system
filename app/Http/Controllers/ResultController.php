<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use App\Models\Result;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Mark;
class ResultController extends Controller
{

    public function index(Request $request)
    {

        $query = Student::with([
            'department',
            'marks'
        ]);

        if ($request->department_id) {

            $query->where(
                'department_id',
                $request->department_id
            );
        }

        $students = $query->get();

        $departments = Department::all();

        return view(
            'management.results.index',
            compact(
                'students',
                'departments'
            )
        );
    }

    public function resultData(Request $request)
    {
        $students = Student::with(['department', 'marks']);

        if ($request->department_id) {
            $students->where('department_id', $request->department_id);
        }

        return DataTables::of($students)

            ->addColumn('department_name', function ($student) {
                return $student->department->department_name ?? '-';
            })

            ->addColumn('total_marks', function ($student) {
                return $student->marks->sum('marks');
            })

            ->addColumn('percentage', function ($student) {

                $totalMarks = $student->marks->sum('marks');
                $totalPossible = $student->marks->sum('total_marks');

                return $totalPossible > 0
                    ? round(($totalMarks / $totalPossible) * 100, 2) . '%'
                    : '0%';
            })

            ->addColumn('grade', function ($student) {

                $totalMarks = $student->marks->sum('marks');
                $totalPossible = $student->marks->sum('total_marks');

                $percentage = $totalPossible > 0
                    ? ($totalMarks / $totalPossible) * 100
                    : 0;

                if ($percentage >= 90)
                    return 'A+';
                if ($percentage >= 80)
                    return 'A';
                if ($percentage >= 70)
                    return 'B';
                if ($percentage >= 60)
                    return 'C';

                return 'F';
            })

            ->addColumn('status_badge', function ($student) {

                $totalMarks = $student->marks->sum('marks');
                $totalPossible = $student->marks->sum('total_marks');

                $percentage = $totalPossible > 0
                    ? ($totalMarks / $totalPossible) * 100
                    : 0;

                return $percentage >= 40
                    ? '<span class="pass">Pass</span>'
                    : '<span class="fail">Fail</span>';
            })

            ->addColumn('action', function ($student) {

                return '<a href="/management/results/' . $student->id . '" class="view-btn">View</a>';
            })

            ->rawColumns(['status_badge', 'action'])

            ->make(true);
    }
    public function show($id)
    {
        $student = Student::with([
            'department',
            'marks.course'
        ])->findOrFail($id);

        $totalMarks = $student->marks->sum('marks');

        $totalPossible = $student->marks->sum('total_marks');

        $percentage = $totalPossible > 0
            ? ($totalMarks / $totalPossible) * 100
            : 0;

        $grade = 'F';

        if ($percentage >= 90) {
            $grade = 'A+';
        } elseif ($percentage >= 80) {
            $grade = 'A';
        } elseif ($percentage >= 70) {
            $grade = 'B';
        } elseif ($percentage >= 60) {
            $grade = 'C';
        }

        $status = $percentage >= 40 ? 'Pass' : 'Fail';

        $presentCount = Attendance::where('student_id', $id)
            ->where('status', 'Present')
            ->count();

        $absentCount = Attendance::where('student_id', $id)
            ->where('status', 'Absent')
            ->count();

        $attendancePercentage =
            ($presentCount + $absentCount) > 0
            ? round(
                ($presentCount / ($presentCount + $absentCount)) * 100,
                2
            )
            : 0;

        return view(
            'management.results.show',
            compact(
                'student',
                'totalMarks',
                'percentage',
                'grade',
                'status',
                'presentCount',
                'absentCount',
                'attendancePercentage'
            )
        );
    }

    public function marksData($studentId)
    {
        $marks = Mark::with('course')
            ->where('student_id', $studentId);

        return DataTables::of($marks)

            ->addColumn('course_name', function ($mark) {
                return $mark->course->course_name ?? '-';
            })

            ->addColumn('percentage', function ($mark) {
                return round(($mark->marks / $mark->total_marks) * 100, 2) . '%';
            })

            ->make(true);
    }
}

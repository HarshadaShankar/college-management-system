<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Department;
use App\Models\Student;
use App\Models\Staff;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class AttendanceController extends Controller
{

    private function getLoggedInStaff()
    {
        return Staff::where(
            'email',
            auth()->user()->email
        )->first();
    }
    public function create($id)
    {
        $student = Student::findOrFail($id);

        if (auth()->user()->role == 'management') {
            $courses = Course::all();
        } else {
            $staff = $this->getLoggedInStaff();

            $courses = Course::where(
                'department_id',
                $staff->department_id
            )->get();
        }

        return view('staff.attendance.create', compact('student', 'courses'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([

                'student_id' => 'required',
                'course_id' => 'required',
                'attendance_date' => 'required',
                'status' => 'required',

            ]);

            Attendance::create([
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'attendance_date' => $request->attendance_date,
                'status' => $request->status,
                'remarks' => $request->remarks
            ]);

            return redirect('/staff/attendance')
                ->with('success', 'Attendance Marked Successfully');

        } catch (ValidationException $e) {

            return back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (Throwable $e) {

            \Log::error($e->getMessage());

            return redirect('/staff/attendance')
                ->with('error', 'Something went wrong');
        }
    }

    public function history($id)
    {
        $student = Student::findOrFail($id);

        if (auth()->user()->role == 'staff') {
            $staff = $this->getLoggedInStaff();

            if ($student->department_id != $staff->department_id) {
                abort(403);
            }
        }

        $attendances = Attendance::where('student_id', $id)
            ->with('course')
            ->latest()
            ->paginate(10);

        $totalClasses = Attendance::where('student_id', $id)->count();

        $totalPresent = Attendance::where('student_id', $id)
            ->where('status', 'Present')
            ->count();

        $percentage = 0;

        if ($totalClasses > 0) {

            $percentage = ($totalPresent / $totalClasses) * 100;
        }

        return view(
            'staff.attendance.history',
            compact(
                'student',
                'attendances',
                'totalClasses',
                'totalPresent',
                'percentage'
            )
        );
    }


    public function attendanceHistoryData($id)
    {
        $attendances = Attendance::with('course')
            ->where('student_id', $id);

        return DataTables::of($attendances)

            ->addIndexColumn()

            ->addColumn('course_name', function ($attendance) {
                return $attendance->course->course_name ?? 'N/A';
            })

            ->addColumn('status_badge', function ($attendance) {

                if ($attendance->status == 'Present') {
                    return '<span class="present">Present</span>';
                }

                if ($attendance->status == 'Absent') {
                    return '<span class="absent">Absent</span>';
                }

                return '<span class="late">Late</span>';
            })

            ->editColumn('remarks', function ($attendance) {
                return $attendance->remarks ?: '---';
            })

            ->rawColumns(['status_badge'])

            ->make(true);
    }

    public function dashboard()
    {
        if (auth()->user()->role == 'management') {

            $totalStudents = Student::count();

        } else {

            $staff = Staff::where(
                'email',
                auth()->user()->email
            )->first();

            $totalStudents = Student::where(
                'department_id',
                $staff->department_id
            )->count();
        }

        return view(
            'staff.attendance.dashboard',
            compact('totalStudents')
        );
    }

    public function attendanceData()
    {
        if (auth()->user()->role == 'management') {
            $students = Student::with('department');
        } else {
            $staff = $this->getLoggedInStaff();

            $students = Student::with('department')
                ->where('department_id', $staff->department_id);
        }

        return DataTables::of($students)

            ->addColumn('department_name', function ($student) {
                return $student->department->department_name ?? '-';
            })

            ->addColumn('action', function ($student) {

                return '
                <div class="action-btns">

                    <a href="/staff/students/' . $student->id . '/attendance"
                       class="attendance-btn">
                       Mark
                    </a>

                    <a href="/staff/students/' . $student->id . '/attendance/history"
                       class="history-btn">
                       View History
                    </a>

                </div>
            ';
            })

            ->rawColumns(['action'])

            ->make(true);
    }
    public function report()
    {
        $totalStudents = Student::count();

        $presentToday = Attendance::where('status', 'Present')->count();

        $absentToday = Attendance::where('status', 'Absent')->count();

        $attendancePercentage = ($presentToday + $absentToday) > 0
            ? round(($presentToday / ($presentToday + $absentToday)) * 100, 2)
            : 0;

        return view('management.attendance.index', compact(
            'totalStudents',
            'presentToday',
            'absentToday',
            'attendancePercentage'
        ));
    }
    public function departmentAttendanceData()
    {
        $departments = Department::with('students')->get();

        foreach ($departments as $department) {

            $studentIds = $department->students->pluck('id');

            $present = Attendance::whereIn('student_id', $studentIds)
                ->where('status', 'Present')
                ->count();

            $absent = Attendance::whereIn('student_id', $studentIds)
                ->where('status', 'Absent')
                ->count();

            $total = $department->students->count();

            $rate = ($present + $absent) > 0
                ? round(($present / ($present + $absent)) * 100, 2)
                : 0;

            $department->present_count = $present;
            $department->absent_count = $absent;
            $department->total_students = $total;
            $department->attendance_rate = $rate . '%';
        }

        return DataTables::of($departments)->make(true);
    }
    public function lowAttendanceData()
    {
        $students = Student::with('department')
            ->get()
            ->map(function ($student) {

                $total = Attendance::where('student_id', $student->id)->count();

                $present = Attendance::where('student_id', $student->id)
                    ->where('status', 'Present')
                    ->count();

                $student->attendance_percentage =
                    $total > 0 ? round(($present / $total) * 100, 2) : 0;

                $student->department_name =
                    $student->department->department_name ?? '-';

                $student->status_badge =
                    '<span style="color:red;font-weight:bold;">Warning</span>';

                return $student;
            })
            ->filter(function ($student) {
                return $student->attendance_percentage < 75;
            });

        return DataTables::of($students)
            ->rawColumns(['status_badge'])
            ->make(true);
    }

    public function recentAttendanceData()
    {
        $activities = Attendance::with('student')
            ->latest()
            ->get();

        return DataTables::of($activities)

            ->addColumn('name', function ($attendance) {
                return $attendance->student->name ?? '-';
            })

            ->addColumn('status_badge', function ($attendance) {

                if ($attendance->status == 'Present') {
                    return '<span class="present">Present</span>';
                }

                if ($attendance->status == 'Absent') {
                    return '<span class="absent">Absent</span>';
                }

                return '<span class="late">Late</span>';
            })

            ->rawColumns(['status_badge'])

            ->make(true);
    }
}


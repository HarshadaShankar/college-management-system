<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Attendance;
use App\Models\Mark;
use App\Models\Student;
use App\Models\CourseRegistration;
use Illuminate\Support\Facades\Auth;
class StudentDashboardController extends Controller
{

    public function dashboard()
    {
        $user = auth()->user();

        $student = Student::where('email', $user->email)->first();

        if (!$student) {
            abort(404, 'Student not found');
        }

        // Courses (temporary - if no relation exists)
        $courses = Course::all();

        // Attendance
        $totalAttendance = Attendance::where('student_id', $student->id)->count();

        $presentCount = Attendance::where('student_id', $student->id)
            ->where('status', 'Present')
            ->count();

        $absentCount = Attendance::where('student_id', $student->id)
            ->where('status', 'Absent')
            ->count();

        $attendancePercentage = $totalAttendance > 0
            ? round(($presentCount / $totalAttendance) * 100, 2)
            : 0;

        // Marks
        $averageMarks = Mark::where('student_id', $student->id)->avg('marks') ?? 0;


        $pendingTasks = 0;

        return view('student.dashboard', compact(
            'student',
            'courses',
            'attendancePercentage',
            'averageMarks',
            'presentCount',
            'absentCount',
            'pendingTasks'
        ));
    }
    public function courseView($id)
    {
        $course = Course::findOrFail($id);

        $user = auth()->user();

        $student = Student::where('email', $user->email)->first();


        if (!$student) {
            abort(404, 'Student not found');
        }

        $attendance = Attendance::where('student_id', $student->id)
            ->where('course_id', $id)
            ->get();

        $marks = Mark::where('student_id', $student->id)
            ->where('course_id', $id)
            ->get();

        return view('student.courses.view', compact(
            'course',
            'attendance',
            'marks',
        ));
    }

    public function courseData()
    {
        $courses = Course::query();

        return DataTables::of($courses)
            ->addColumn('action', function ($course) {
                return '
                <a href="/student/course/' . $course->id . '" class="btn">
                    View
                </a>
            ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function profile()
    {
        $user = auth()->user();

        $student = Student::where('email', $user->email)->first();

        $totalAttendance = Attendance::where('student_id', $student->id)->count();

        $presentCount = Attendance::where('student_id', $student->id)
            ->where('status', 'Present')
            ->count();

        $absentCount = Attendance::where('student_id', $student->id)
            ->where('status', 'Absent')
            ->count();
        $attendancePercentage = $totalAttendance > 0
            ? round(($presentCount / $totalAttendance) * 100, 2)
            : 0;
        $averageMarks = Mark::where('student_id', $student->id)->avg('marks') ?? 0;

        $totalCourses = Course::where('department_id', $student->department_id)->count();

        if (!$student) {
            abort(404, 'Student not found');
        }

        return view('student.profile.index', compact('student', 'attendancePercentage', 'averageMarks', 'totalCourses'));
    }

    public function courses()
    {
        $student = Student::where(
            'email',
            auth()->user()->email
        )->first();

        $courses = Course::where(
            'department_id',
            $student->department_id
        )->get();

        return view(
            'student.courses.index',
            compact('courses')
        );
    }

    public function availableCourseData()
    {
        $courses = Course::query();

        return DataTables::of($courses)
            ->addColumn('action', function ($course) {
                return '
                <form action="/student/register-course/' . $course->id . '" method="POST">
                    ' . csrf_field() . '
                    <button type="submit" class="btn">
                        Register
                    </button>
                </form>
            ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function registerCourse($id)
    {
        $user = auth()->user();

        $student = Student::where(
            'email',
            $user->email
        )->first();

        if (!$student) {
            return back()->with('error', 'Student not found');
        }

        $alreadyRegistered = CourseRegistration::where(
            'student_id',
            $student->id
        )
            ->where('course_id', $id)
            ->exists();

        if ($alreadyRegistered) {

            return redirect('/student/courses')
                ->with('error', 'Already Registered');
        }

        CourseRegistration::create([

            'student_id' => $student->id,

            'course_id' => $id

        ]);

        return redirect('/student/courses')
            ->with('success', 'Course Registered Successfully!');
    }

    public function courseAttendanceData($id)
    {
        $user = auth()->user();

        $student = Student::where(
            'email',
            $user->email
        )->first();

        $attendance = Attendance::where(
            'student_id',
            $student->id
        )
            ->where(
                'course_id',
                $id
            );

        return DataTables::of($attendance)

            ->addColumn('status_badge', function ($row) {

                if ($row->status == 'Present') {
                    return '<span class="present">Present</span>';
                }

                return '<span class="absent">Absent</span>';
            })

            ->rawColumns(['status_badge'])

            ->make(true);
    }

    public function courseMarksData($id)
    {
        $user = auth()->user();

        $student = Student::where('email', $user->email)->first();

        $marks = Mark::where('student_id', $student->id)
            ->where('course_id', $id);

        return DataTables::of($marks)

            ->addColumn('percentage', function ($mark) {

                return $mark->total_marks > 0
                    ? round(
                        ($mark->marks / $mark->total_marks) * 100,
                        2
                    ) . '%'
                    : '0%';
            })

            ->make(true);
    }
    public function registeredCourse()
    {
        $user = auth()->user();

        $student = Student::where('email', $user->email)->first();

        $registeredCourses = CourseRegistration::join('courses', 'course_registrations.course_id', '=', 'courses.id')
            ->where('course_registrations.student_id', $student->id)
            ->select('courses.*', 'course_registrations.created_at as registered_on')
            ->get();


        return view(
            'student.registered-course.index',
            compact('registeredCourses')
        );
    }


    public function registeredCourseData()
    {
        $student = Student::where('email', auth()->user()->email)->first();

        $courses = CourseRegistration::join(
            'courses',
            'course_registrations.course_id',
            '=',
            'courses.id'
        )
            ->where('course_registrations.student_id', $student->id)
            ->select(
                'courses.id',
                'courses.course_code',
                'courses.course_name',
                'course_registrations.created_at as registered_on'
            );

        return DataTables::of($courses)

            ->addColumn('registered_date', function ($course) {
                return \Carbon\Carbon::parse(
                    $course->registered_on
                )->format('d M Y');
            })

            ->addColumn('action', function ($course) {
                return '
                <a href="/student/course/' . $course->id . '" class="btn">
                    View
                </a>
            ';
            })

            ->rawColumns(['action'])

            ->make(true);
    }

    public function attendance()
    {
        $user = auth()->user();

        $student = Student::where('email', $user->email)->first();

        $attendance = Attendance::where('student_id', $student->id)->get();

        $totalClasses = $attendance->count();

        $presentCount = $attendance->where('status', 'Present')->count();

        $absentCount = $attendance->where('status', 'Absent')->count();

        $attendancePercentage = $totalClasses > 0
            ? round(($presentCount / $totalClasses) * 100, 2)
            : 0;

        return view('student.attendance.index', compact('attendance', 'totalClasses', 'attendancePercentage', 'presentCount', 'absentCount'));
    }

    public function attendanceData()
    {
        $student = Student::where(
            'email',
            auth()->user()->email
        )->first();

        $attendance = Attendance::with('course')
            ->where('student_id', $student->id);

        return DataTables::of($attendance)

            ->addColumn('course_name', function ($row) {
                return $row->course->course_name ?? '-';
            })

            ->addColumn('status_badge', function ($row) {

                if ($row->status == 'Present') {
                    return '<span class="present">Present</span>';
                }

                if ($row->status == 'Absent') {
                    return '<span class="absent">Absent</span>';
                }

                return '<span class="late">Late</span>';
            })

            ->rawColumns(['status_badge'])

            ->make(true);
    }

    public function marks()
    {
        $user = auth()->user();

        $student = Student::where('email', $user->email)->first();

        $marks = Mark::where('student_id', $student->id)->get();

        $totalExams = $marks->count();

        $averageMarks = $totalExams > 0 ? round($marks->avg('marks'), 2) : 0;

        $highestMarks = $marks->max('marks');

        $lowestMarks = $marks->min('marks');

        return view('student.marks.index', compact('marks', 'totalExams', 'averageMarks', 'highestMarks', 'lowestMarks'));
    }


    public function marksData()
    {
        $user = auth()->user();

        $student = Student::where('email', $user->email)->first();

        $marks = Mark::with('course')
            ->where('student_id', $student->id);

        return DataTables::of($marks)

            ->addColumn('course_name', function ($mark) {
                return $mark->course->course_name ?? 'N/A';
            })

            ->addColumn('status_badge', function ($mark) {

                $percentage = $mark->total_marks > 0
                    ? round(($mark->marks / $mark->total_marks) * 100, 2)
                    : 0;

                return '<span class="badge">' . $percentage . '%</span>';
            })

            ->rawColumns(['status_badge'])

            ->make(true);
    }
}

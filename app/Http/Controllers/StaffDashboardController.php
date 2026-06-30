<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Staff;
use Illuminate\Support\Facades\Auth;

class StaffDashboardController extends Controller
{

    public function index()
    {
        $userEmail = Auth::user()->email;

        $staff = Staff::where('email', $userEmail)->first();

        $studentCount = Student::where(
            'department_id',
            $staff->department_id
        )->count();

        $courseCount = Course::where(
            'department_id',
            $staff->department_id
        )->count();

        $attendancePending = 12;

        $subjectCount = $courseCount;

        return view('staff.dashboard', compact(
            'courseCount',
            'studentCount',
            'attendancePending',
            'subjectCount',
            'staff'
        ));
    }

    public function myCourses()
    {
        $staff = Staff::where(
            'email',
            Auth::user()->email
        )->first();

        $courses = Course::where(
            'department_id',
            $staff->department_id
        )->get();

        return view(
            'staff.my-courses',
            compact('courses')
        );
    }
}

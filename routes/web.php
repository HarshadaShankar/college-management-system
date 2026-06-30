<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StaffStudentController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\ManagementRoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use LDAP\Result;



Route::get('/', function () {
    return view('auth.login');
});

Route::get('/', function () {
    return view('auth.home');
})->name('home');

Route::get('/admin/login', function () {
    return view('auth.admin-login');
})->name('admin.login');

Route::post('/admin/login', [AuthenticatedSessionController::class, 'store']);

Route::get('/staff/login', function () {
    return view('auth.staff-login');
})->name('staff.login');

Route::post('/staff/login', [AuthenticatedSessionController::class, 'store']);

Route::get('/student/login', function () {
    return view('auth.student-login');
})->name('student.login');

Route::post('/student/login', [AuthenticatedSessionController::class, 'store']);

// Route::get('/student/register', [RegisteredUserController::class, 'create'])
//     ->name('student.register');
Route::get('/student/register', function () {
    return view('auth.student-register');
})->name('student.register');

Route::post('/student/register', [RegisteredUserController::class, 'store']);


Route::get('/test-email', function () {
    return view('emails.gmailTemplate');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:management'])->group(function () {

    Route::get('/management/dashboard', function () {

        $departmentCount = \App\Models\Department::count();

        $staffCount = \App\Models\Staff::count();

        $studentCount = \App\Models\Student::count();

        $courseCount = \App\Models\Course::count();

        return view('management.dashboard', compact(
            'departmentCount',
            'staffCount',
            'studentCount',
            'courseCount'
        ));
    });

    Route::get('/departments', [DepartmentController::class, 'index']);
    Route::get('/departments/data', [DepartmentController::class, 'getDepartments']);

    Route::get('/departments/create', [DepartmentController::class, 'create']);
    Route::post('/departments', [DepartmentController::class, 'store']);
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit']);
    Route::put('/departments/{department}', [DepartmentController::class, 'update']);
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy']);

    Route::get('/designations', [DesignationController::class, 'index']);
    Route::post('/designations', [DesignationController::class, 'store']);
    Route::delete('/designations/{id}', [DesignationController::class, 'destroy']);
    Route::get('/designations/{id}/edit', [DesignationController::class, 'edit']);
    Route::put('/designations/{id}', [DesignationController::class, 'update']);

    Route::get('/management-roles', [ManagementRoleController::class, 'index']);
    Route::post('/management-roles', [ManagementRoleController::class, 'store']);
    Route::get('/management-roles/{id}/edit', [ManagementRoleController::class, 'edit']);
    Route::put('/management-roles/{id}', [ManagementRoleController::class, 'update']);
    Route::delete('/management-roles/{id}', [ManagementRoleController::class, 'destroy']);


    Route::get('/staff', [StaffController::class, 'index']);
    Route::get('/staffs/data', [StaffController::class, 'getStaffs']);

    Route::get('/staff/create', [StaffController::class, 'create']);
    Route::post('/staff', [StaffController::class, 'store']);
    Route::get('/staff/{id}/edit', [StaffController::class, 'edit']);
    Route::put('/staff/{id}', [StaffController::class, 'update']);
    Route::delete('/staff/{id}', [StaffController::class, 'destroy']);

    Route::get('/students', [StudentController::class, 'index']);
    Route::get('/students/data', [StudentController::class, 'getStudents']);

    Route::get('/students/create', [StudentController::class, 'create']);
    Route::post('/students', [StudentController::class, 'store']);
    Route::get('/students/{id}/edit', [StudentController::class, 'edit']);
    Route::put('/students/{id}', [StudentController::class, 'update']);
    Route::delete('/students/{id}', [StudentController::class, 'destroy']);

    Route::get('/management/attendance', [AttendanceController::class, 'report']);
    Route::get('/attendance/departments/data', [AttendanceController::class, 'departmentAttendanceData']);
    Route::get('/attendance/low-students/data', [AttendanceController::class, 'lowAttendanceData']);
    Route::get('/attendance/recent-activities/data', [AttendanceController::class, 'recentAttendanceData']);

    Route::get('/management/results', [ResultController::class, 'index']);
    Route::get('/results/data', [ResultController::class, 'resultData']);
    Route::get('/management/results/{id}', [ResultController::class, 'show']);
    Route::get('/results/{student}/marks/data', [ResultController::class, 'marksData']);
    // Route::get('/management/results/report', [ResultController::class, 'report']);

    Route::get('/permissions', [PermissionController::class, 'index']);
    Route::post('/permissions/save', [PermissionController::class, 'save']);

    Route::get('/management/users/create', [UserController::class, 'createManagementUser']);
    Route::post('/management/users', [UserController::class, 'storeManagementUser']);
    
});

// Route::middleware(['auth', 'role:management,staff'])->group(function () {

//     Route::get('/staff/dashboard', function () {
//         return view('staff.dashboard');
//     });

Route::middleware(['auth', 'role:staff'])->group(function () {

    Route::get('/staff/dashboard', [StaffDashboardController::class, 'index']);

    Route::get('/staff/students', [StaffStudentController::class, 'index']);
    Route::get('/staff/students/data', [StaffStudentController::class, 'getStudents']);

    Route::get('/staff/students/{id}', [StaffStudentController::class, 'show']);

    //Attendance
    Route::get('/staff/students/{id}/attendance', [AttendanceController::class, 'create']);
    Route::post('/attendance/store', [AttendanceController::class, 'store']);

    Route::get('/staff/students/{id}/attendance/history', [AttendanceController::class, 'history']);
    Route::get('/staff/students/{id}/attendance/history/data', [AttendanceController::class, 'attendanceHistoryData']);

    Route::get('/staff/attendance', [AttendanceController::class, 'dashboard']);
    Route::get('/staff/attendance/data', [AttendanceController::class, 'attendanceData']);
    Route::post('/staff/attendance/save-single', [AttendanceController::class, 'saveSingleAttendance']);

    // Marks
    Route::get('/staff/students/{id}/marks', [MarkController::class, 'index']);
    Route::get('/staff/students/{id}/marks/data/', [MarkController::class, 'marksHistoryData']);
    Route::post('/staff/students/{id}/marks/store', [MarkController::class, 'store']);
    Route::put('/marks/{id}', [MarkController::class, 'update']);
    Route::delete('/marks/{id}', [MarkController::class, 'destroy']);

    Route::get('/staff/marks', [MarkController::class, 'dashboard']);
    Route::get('/staff/marks/data', [MarkController::class, 'marksData']);

    Route::get('/staff/my-courses', [StaffDashboardController::class, 'myCourses']);
});


Route::middleware(['auth', 'role:management,staff'])->group(function () {


    // Courses
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/data', [CourseController::class, 'getCourses']);
    Route::get('/courses/create', [CourseController::class, 'create']);
    Route::post('/courses', [CourseController::class, 'store']);
    Route::get('/courses/{id}/edit', [CourseController::class, 'edit']);
    Route::put('/courses/{id}', [CourseController::class, 'update']);
    Route::delete('/courses/{id}', [CourseController::class, 'destroy']);
});

Route::middleware(['auth', 'role:student'])->group(function () {

    Route::get('/student/dashboard', [StudentDashboardController::class, 'dashboard']);

    Route::get('/student/course/data', [StudentDashboardController::class, 'courseData']);
    Route::get('/student/course/{id}', [StudentDashboardController::class, 'courseView']);

    Route::get('/student/profile', [StudentDashboardController::class, 'profile']);

    Route::get('/student/courses', [StudentDashboardController::class, 'courses']);
    Route::get('/student/courses/data', [StudentDashboardController::class, 'availableCourseData']);

    Route::get('/student/registered-course', [StudentDashboardController::class, 'registeredCourse']);
    Route::get('/student/registered-course/data', [StudentDashboardController::class, 'registeredCourseData']);

    Route::post('/student/register-course/{id}', [StudentDashboardController::class, 'registerCourse']);

    Route::get('/student/attendance', [StudentDashboardController::class, 'attendance']);
    Route::get('/student/attendance/data', [StudentDashboardController::class, 'attendanceData']);
    Route::get('/student/course/{id}/attendance/data', [StudentDashboardController::class, 'courseAttendanceData']);


    Route::get('/student/marks', [StudentDashboardController::class, 'marks']);
    Route::get('/student/marks/data', [StudentDashboardController::class, 'marksData']);
    Route::get('/student/course/{id}/marks/data', [StudentDashboardController::class, 'courseMarksData']);
});


require __DIR__ . '/auth.php';

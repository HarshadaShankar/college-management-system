<?php

namespace App\Models;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [

        'student_id',
        'course_id',
        'attendance_date',
        'status',
        'remarks'
    ];

    public function student()
    {

        return $this->belongsTo(Student::class);

    }

    public function course()
    {

        return $this->belongsTo(Course::class);

    }
}

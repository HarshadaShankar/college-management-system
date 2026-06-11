<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    protected $fillable = [

        'student_id',
        'course_id',
        'exam_type',
        'marks',
        'total_marks',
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

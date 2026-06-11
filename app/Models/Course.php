<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [

        'course_code',
        'course_name',
        'department_id',
        'semester',
        'credits',
        'course_type',
        'staff_id',
        'description',
        'status'

    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}

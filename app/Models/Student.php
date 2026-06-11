<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{

    protected $fillable = [

        'student_code',
        'register_number',
        'name',
        'email',
        'phone',
        'gender',
        'dob',
        'address',
        'department_id',
        'year',
        'semester',
        'section',
        'admission_date',
        'status',
        'role'
    ];
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }
}

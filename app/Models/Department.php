<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'department_name',

        'department_code',

        'department_type',

        'intake_capacity',

        'established_year',

        'status'
    ];

    public function staffs()
    {
        return $this->hasMany(Staff::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
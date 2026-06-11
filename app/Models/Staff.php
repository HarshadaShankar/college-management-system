<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    // protected $fillable = [
    //     'staff_code',
    //     'name',
    //     'email',
    //     'phone',
    //     'gender',
    //     'dob',
    //     'department_id',
    //     'designation_id',
    //     'qualification',
    //     'experience_years',
    //     'join_date',
    //     'status',
    //     'role',
    //     'user_id',
    // ];

    protected $guarded = [];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

}
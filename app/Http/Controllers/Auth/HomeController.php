<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\Staff;
use App\Models\Student;

class HomeController extends Controller
{
    public function index()
    {
        return view('auth.home');
    }

}
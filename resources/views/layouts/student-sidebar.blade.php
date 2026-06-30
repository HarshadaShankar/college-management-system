@php

$permissions = \App\Models\Permission::where(
'role',
'student'
)->get()->keyBy('module_id');

@endphp

<style>
    /* SIDEBAR */

    .sidebar {
        width: 260px;
        height: 100vh;
        background: #0f172a;
        color: white;
        position: fixed;
        padding: 25px 20px;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 40px;
        font-size: 28px;
    }

    .menu {
        list-style: none;
    }

    .menu li {
        margin: 18px 0;
    }

    .menu a {
        color: white;
        text-decoration: none;
        display: block;
        padding: 12px 15px;
        border-radius: 8px;
        transition: 0.3s;
    }

    .menu a:hover {
        background: #1e293b;
    }

    .logout-form {
        margin-top: 10px;
    }

    .logout-btn {
        width: 100%;
        text-align: left;
        background: none;
        border: none;
        color: #f87171;
        padding: 12px;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .logout-btn:hover {
        background: #1e293b;
        color: #ef4444;
    }
</style>



<!-- SIDEBAR -->

<div class="sidebar">

    <h2>Student Panel</h2>

    <div class="menu">

        @if(isset($permissions[1]) && $permissions[1]->read)
        <a href="/student/dashboard">Dashboard</a>
        @endif

        @if(isset($permissions[17]) && $permissions[17]->read)
        <a href="/student/profile">My Profile</a>
        @endif

        @if(isset($permissions[18]) && $permissions[18]->read)
        <a href="/student/courses">Available Courses</a>
        @endif

        @if(isset($permissions[19]) && $permissions[19]->read)
        <a href="/student/registered-course">My Registered Courses</a>
        @endif

        @if(isset($permissions[20]) && $permissions[20]->read)
        <a href="/student/attendance">My Attendance</a>
        @endif

        @if(isset($permissions[21]) && $permissions[21]->read)
        <a href="/student/marks">My Marks</a>
        @endif

        <form method="POST" action="/logout" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>

    </div>

</div>
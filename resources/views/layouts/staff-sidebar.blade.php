@php

$user = auth()->user();

$staff = \App\Models\Staff::where('user_id', $user->id)->first();

$permissions = collect();

if($staff) {
    $permissions = \App\Models\Permission::where(
        'role',
        'staff'
        )
        ->where(
            'designation_id',
            $staff->designation_id
            )
            ->get()
            ->keyBy('module_id');
        }
        @endphp
<style>
    /* * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            display: flex;
            background: #f1f5f9;
        } */

    .sidebar {
        width: 250px;
        height: 100vh;
        background: #0f172a;
        color: white;
        position: fixed;
        padding: 20px;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 30px;
    }

    .menu a {
        display: block;
        color: white;
        text-decoration: none;
        padding: 12px;
        margin-bottom: 10px;
        border-radius: 6px;
    }

    .menu a:hover {
        background: #1e293b;
    }

    .main {
        margin-left: 250px;
        padding: 30px;
        width: 100%;
    }

    .logout-form {
        margin-top: 15px;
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



<div class="sidebar">

    <h2>Staff Panel</h2>

    <div class="menu">

        @if(isset($permissions[1]) && $permissions[1]->read)
        <a href="/staff/dashboard">Dashboard</a>
        @endif

        @if(isset($permissions[2]) && $permissions[2]->read)
        <a href="/staff/students">Students</a>
        @endif

        @if(isset($permissions[4]) && $permissions[4]->read)
        <a href="/courses">Courses</a>
        @endif

        @if(isset($permissions[3]) && $permissions[3]->read)
        <a href="/staff/attendance">Attendance</a>
        @endif

        @if(isset($permissions[6]) && $permissions[6]->read)
        <a href="/staff/marks">Marks</a>
        @endif

        <form method="POST" action="/logout" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>
    </div>

</div>
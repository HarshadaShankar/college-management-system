@php

$user = auth()->user();

$modules = \App\Models\Module::all()->keyBy('id');

$permissions = collect();

if($user && $user->role == 'management') {

    // ADMIN = FULL ACCESS

    if($user->management_role == 'admin') {

        $permissions = $modules->mapWithKeys(function($module){
            return [
            $module->id => (object)[
            'read'=>1,
            'write'=>1,
            'update'=>1,
            'delete'=>1
            ]
          ];

        });

    } else {
        // SUB ADMIN / OTHER ROLES

        $permissions = \App\Models\Permission::where('role','management')
        ->where('management_role',$user->management_role)
        ->get()
        ->keyBy('module_id');
        
        // ADD EMPTY PERMISSIONS FOR MISSING MODULES

        foreach($modules as $module) {

            if(!isset($permissions[$module->id])) {
                $permissions[$module->id]=(object)[
                'read'=>0,
                'write'=>0,
                'update'=>0,
                'delete'=>0
                ];
            }
        }
    }
}
                
@endphp

<style>
    /* SIDEBAR */

    /* .sidebar {
        width: 260px;
        height: 100vh;
        background: #0f172a;
        color: white;
        position: fixed;
        padding: 25px 20px;
    } */

    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 260px;
        height: 100vh;
        background: #1e293b;
        color: white;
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

    .submenu {
        display: none;
        list-style: none;
        margin-left: 15px;
        margin-top: 8px;
    }

    .submenu li {
        margin: 8px 0;
    }

    .submenu a {
        font-size: 14px;
        color: #cbd5e1;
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



<!-- SIDEBAR -->

<div class="sidebar"
    style="width:260px; height:100vh; background:#0f172a; color:white; position:fixed; left:0; top:0; padding:20px;">

    <h2>College Portal</h2>

    <ul class="menu">


        @if($user && $user->role=='management')


        @foreach($modules as $id=>$module)


        @php

            $permission = $permissions[$id];

        @endphp



        @if($permission->read == 1)



        @if($module->name == 'Dashboard')

        <li>
            <a href="/management/dashboard">
                Dashboard
            </a>
        </li>

        @endif




        @if($module->name == 'Departments')

        <li>
            <a href="/departments">
                Departments
            </a>
        </li>

        @endif




        @if($module->name == 'Designations')

        <li>
            <a href="/designations">
                Designations
            </a>
        </li>

        @endif




        @if($module->name == 'Staff')

        <li>
            <a href="/staff">
                Staff
            </a>
        </li>

        @endif




        @if($module->name == 'Students')

        <li>
            <a href="/students">
                Students
            </a>
        </li>

        @endif




        @if($module->name == 'Courses')

        <li>
            <a href="/courses">
                Courses
            </a>
        </li>

        @endif




        @if($module->name == 'Attendance')

        <li>
            <a href="/management/attendance">
                Attendance
            </a>
        </li>

        @endif




        @if($module->name == 'Results')

        <li>
            <a href="/management/results">
                Results
            </a>
        </li>

        @endif

        @endif
        @endforeach
        @endif


        @php
        $role = strtolower(str_replace('-', '_', $user->management_role ?? ''));
        @endphp

        @if($role === 'admin')

        <li class="dropdown">

            <a href="#" id="settingsToggle">
                ⚙️ Settings
            </a>

            <ul id="settingsMenu" class="submenu">
                <li><a href="/permissions">Access Control</a></li>
                <li><a href="/management-roles">Management Roles</a></li>
                <li><a href="/management/users/create">Create Management User</a></li>
            </ul>

        </li>

        @endif

        <form method="POST" action="/logout" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>

    </ul>

</div>

<script>
    document.getElementById('settingsToggle')
        .addEventListener('click', function(e) {

            e.preventDefault();

            let menu =
                document.getElementById('settingsMenu');

            if (menu.style.display === 'block') {
                menu.style.display = 'none';
            } else {
                menu.style.display = 'block';
            }

        });
</script>
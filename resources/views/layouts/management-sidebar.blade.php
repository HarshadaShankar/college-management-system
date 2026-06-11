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

        <li>
            <a href="/management/dashboard">
                Dashboard
            </a>
        </li>

        <li>
            <a href="/departments">
                Departments
            </a>
        </li>

        <li>

            <a href="/designations">
                Designations
            </a>

        </li>

        <li>
            <a href="/staff">
                Staff
            </a>
        </li>

        <li>
            <a href="/students">
                Students
            </a>
        </li>

        <li>
            <a href="/courses">
                Courses
            </a>
        </li>

        <li>
            <a href="/management/attendance">
                Attendance
            </a>
        </li>

        <li>
            <a href="/management/results">
                Results
            </a>
        </li>

        <form method="POST" action="/logout" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>

    </ul>

</div>
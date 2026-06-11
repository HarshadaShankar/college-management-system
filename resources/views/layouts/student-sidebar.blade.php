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

        <a href="/student/dashboard">Dashboard</a>

        <a href="/student/profile">My Profile</a>

        <a href="/student/courses">Available Courses</a>

        <a href="/student/registered-course">My Registered Courses</a>

        <a href="/student/attendance">My Attendance</a>

        <a href="/student/marks">My Marks</a>

        <form method="POST" action="/logout" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>
    </div>

</div>
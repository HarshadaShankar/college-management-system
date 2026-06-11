@extends('layouts.management-master')

@section('title')
    Management Dashboard
@endsection

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body {
        display: flex;
        background: #f1f5f9;
    }


    /* MAIN */

    .main {
        margin-left: 260px;
        width: 100%;
        padding: 30px;
    }

    /* TOPBAR */

    .topbar {
        background: white;
        padding: 20px;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }

    .topbar h1 {
        color: #0f172a;
    }

    .admin {
        font-weight: bold;
        color: #2563eb;
    }

    /* CARDS */

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
    }

    .card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .card h2 {
        color: #1e293b;
        margin-bottom: 15px;
        font-size: 20px;
    }

    .card p {
        color: #64748b;
        margin-bottom: 20px;
    }

    .card a {
        text-decoration: none;
        background: #2563eb;
        color: white;
        padding: 10px 16px;
        border-radius: 6px;
        display: inline-block;
    }

    .card a:hover {
        background: #1d4ed8;
    }

    /* STATS */

    .stats {
        margin-top: 35px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .stat-box {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .stat-box h3 {
        color: #64748b;
        margin-bottom: 10px;
    }

    .stat-box h1 {
        color: #2563eb;
        font-size: 40px;
    }
</style>

@section('content')

        <!-- TOPBAR -->

        <div class="topbar">

            <h1>Management Dashboard</h1>

            <div class="admin">
                Welcome Admin
            </div>

        </div>

        <!-- MODULE CARDS -->

        <div class="cards">

            <div class="card">

                <h2>Department Management</h2>

                <p>
                    Add, edit and manage department details.
                </p>

                <a href="/departments">
                    Open Module
                </a>

            </div>

            <div class="card">

                <h2>Staff Management</h2>

                <p>
                    Manage teaching and non-teaching staff.
                </p>

                <a href="/staff">
                    Open Module
                </a>

            </div>

            <div class="card">

                <h2>Student Management</h2>

                <p>
                    Manage all student academic records.
                </p>

                <a href="/students">
                    Open Module
                </a>

            </div>

        </div>

        <!-- STATS -->

        <div class="stats">

            <div class="stat-box">

                <h3>Total Departments</h3>

                <h1>{{ $departmentCount }}</h1>

            </div>

            <div class="stat-box">

                <h3>Total Staff</h3>

                <h1>{{ $staffCount }}</h1>

            </div>

            <div class="stat-box">

                <h3>Total Students</h3>

                <h1>{{ $studentCount }}</h1>

            </div>

            <div class="stat-box">

                <h3>Active Courses</h3>

                <h1>{{ $courseCount }}</h1>

            </div>

        </div>


@endsection
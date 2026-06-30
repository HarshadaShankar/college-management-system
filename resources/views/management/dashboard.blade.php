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
        padding: 30px;
    }


    /* HEADER */

    .dashboard-header {

        background: #0f172a;
        color: white;
        padding: 30px;
        border-radius: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;

    }


    .dashboard-header h1 {
        margin: 0;
        font-size: 32px;
    }


    .dashboard-header p {
        opacity: .8;
    }


    .admin-badge {

        background: #2563eb;
        padding: 12px 20px;
        border-radius: 30px;
        font-weight: 600;

    }



    /* STAT CARDS */


    .stats {

        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;

    }



    .stat-card {

        background: white;
        padding: 25px;
        border-radius: 18px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        transition: .3s;
        position: relative;

    }


    .stat-card:hover {

        transform: translateY(-5px);

    }


    .stat-card h4 {

        color: #64748b;
        margin-bottom: 15px;

    }


    .stat-card h1 {

        font-size: 42px;
        color: #2563eb;

    }



    .icon {

        position: absolute;
        right: 25px;
        top: 25px;
        font-size: 35px;

    }




    /* CONTENT */


    .dashboard-grid {

        margin-top: 35px;

        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 25px;

    }



    .panel {

        background: white;
        padding: 25px;
        border-radius: 18px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, .08);

    }


    .panel h2 {

        color: #0f172a;
        margin-bottom: 20px;

    }



    .activity {

        display: flex;
        justify-content: space-between;
        padding: 15px;
        border-bottom: 1px solid #e2e8f0;

    }


    .activity:last-child {
        border: none;
    }




    .status {

        padding: 8px 15px;
        border-radius: 20px;
        background: #dcfce7;
        color: #166534;
        font-size: 13px;

    }




    .quick {

        display: grid;
        gap: 15px;

    }


    .quick-item {

        background: #eff6ff;
        padding: 18px;
        border-radius: 12px;
        color: #1e40af;
        font-weight: 600;

    }

    .card-link {
        text-decoration: none;
        color: inherit;
    }

    .card-link .stat-card {
        cursor: pointer;
    }

    .card-link:hover .stat-card {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.15);
    }
</style>


@section('content')



<div class="dashboard-header">


    <div>

        <h1>
            Management Dashboard
        </h1>

        <p>
            Monitor college activities and system overview
        </p>

    </div>


    <div class="admin-badge">

        Admin

    </div>


</div>





<!-- STATISTICS -->


<div class="stats">

    <a href="/departments" class="card-link">
        <div class="stat-card">

            <div class="icon">🏢</div>

            <h4>
                Departments
            </h4>

            <h1>
                {{ $departmentCount }}
            </h1>

        </div>
    </a>


    <a href="/staff" class="card-link">
        <div class="stat-card">

            <div class="icon">👨‍🏫</div>

            <h4>
                Staff Members
            </h4>

            <h1>
                {{ $staffCount }}
            </h1>

        </div>
    </a>


    <a href="/students" class="card-link">
        <div class="stat-card">

            <div class="icon">🎓</div>

            <h4>
                Students
            </h4>

            <h1>
                {{ $studentCount }}
            </h1>

        </div>
    </a>



    <a href="/courses" class="card-link">
        <div class="stat-card">

            <div class="icon">📚</div>

            <h4>
                Courses
            </h4>

            <h1>
                {{ $courseCount }}
            </h1>

        </div>
    </a>


</div>






<div class="dashboard-grid">



    <!-- RECENT ACTIVITY -->

    <div class="panel">


        <h2>
            Recent Activity
        </h2>


        <div class="activity">

            <span>
                Staff Management
            </span>

            <span class="status">
                Active
            </span>

        </div>



        <div class="activity">

            <span>
                Student Records
            </span>

            <span class="status">
                Active
            </span>

        </div>



        <div class="activity">

            <span>
                Course Management
            </span>

            <span class="status">
                Active
            </span>

        </div>



        <div class="activity">

            <span>
                Attendance System
            </span>

            <span class="status">
                Active
            </span>

        </div>


    </div>







    <!-- QUICK INFO -->

    <div class="panel">


        <h2>
            System Overview
        </h2>


        <div class="quick">


            <div class="quick-item">

                🔐 Role Permission

            </div>


            <div class="quick-item">

                👥 User Management

            </div>


            <div class="quick-item">

                📊 Reports

            </div>


            <div class="quick-item">

                ⚙ Settings

            </div>


        </div>


    </div>



</div>



@endsection
@extends('layouts.staff-master')
@section('title')
Staff Dashboard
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

    /* MAIN CONTENT */
    .main {
        margin-left: 250px;
        padding: 30px;
        width: 100%;
    }

    .top h1 {
        color: #0f172a;
        font-size: 32px;
        margin-bottom: 25px;
    }

    /* CARDS */
    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .card h2 {
        font-size: 38px;
        color: #2563eb;
        margin-bottom: 10px;
    }

    .card p {
        color: #475569;
        font-weight: bold;
    }

    @media(max-width:768px) {
        .main-content {
            margin-left: 0;
        }
    }

    .card-link {
        text-decoration: none;
        color: inherit;
    }

    .card-link .card {
        cursor: pointer;
    }

    .card-link:hover .card {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.15);
    }



    .card-link {
        text-decoration: none;
        color: inherit;
    }

    .subject-card {
        position: relative;
        overflow: hidden;
    }

    .card-icon {
        font-size: 40px;
        margin-bottom: 10px;
    }

    .subject-card small {
        color: #64748b;
        display: block;
        margin-top: 8px;
    }

    .card-link:hover .card {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(37, 99, 235, .15);
    }
</style>

@section('content')

<div class="top">

    <h1>Staff Dashboard</h1>

</div>

<div class="cards">

    <a href="/courses" class="card-link">
        <div class="card">
            <div class="card-icon">📖</div>
            <h2>{{ $courseCount }}</h2>
            <p>Total Courses</p>
        </div>
    </a>

    <a href="/staff/students" class="card-link">
        <div class="card">
            <div class="card-icon">👨‍🎓</div>
            <h2>{{ $studentCount }}</h2>
            <p>Total Students</p>
        </div>
    </a>

    <a href="/staff/attendance" class="card-link">
        <div class="card">
            <div class="card-icon">📅</div>
            <h2>{{ $attendancePending }}</h2>
            <p>Attendance Pending</p>
        </div>
    </a>

    <a href="/staff/my-courses" class="card-link">
        <div class="card subject-card">
            <div class="card-icon">📚</div>
            <h2>{{ $subjectCount }}</h2>
            <p>My Courses</p>
        </div>
    </a>

</div>

@endsection
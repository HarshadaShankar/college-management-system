@extends('layouts.student-master')
@section('title', 'My Profile')
@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            font-family: Arial;
            background: #f1f5f9;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .title {
            margin-bottom: 25px;
            color: #1e293b;
            text-align: center;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .card h3 {
            margin-bottom: 15px;
            color: #2563eb;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 25px 0;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .stat-card h2 {
            color: #2563eb;
            margin-bottom: 8px;
        }

        .info-row {
            margin-bottom: 12px;
        }

        .label {
            font-weight: bold;
            color: #334155;
        }
    </style>


    <div class="container">
        <h1 class="title">My Profile</h1>

        <!-- Profile + Academic -->
        <div class="profile-grid">

            <div class="card">
                <h3>👤 Profile Information</h3>

                <div class="info-row">
                    <span class="label">Name:</span>
                    {{ $student->name }}
                </div>

                <div class="info-row">
                    <span class="label">Register Number:</span>
                    {{ $student->register_number }}
                </div>

                <div class="info-row">
                    <span class="label">Student Code:</span>
                    {{ $student->student_code }}
                </div>
            </div>

            <div class="card">
                <h3>🎓 Academic Details</h3>

                <div class="info-row">
                    <span class="label">Department:</span>
                    {{ $student->department->department_name }}
                </div>

                <div class="info-row">
                    <span class="label">Year:</span>
                    {{ $student->year }}
                </div>

                <div class="info-row">
                    <span class="label">Semester:</span>
                    {{ $student->semester }}
                </div>

                <div class="info-row">
                    <span class="label">Section:</span>
                    {{ $student->section }}
                </div>
            </div>

        </div>

        <!-- Statistics -->
        <div class="stats">

            <div class="stat-card">
                <h2>{{ $attendancePercentage }}%</h2>
                <p>Attendance</p>
            </div>

            <div class="stat-card">
                <h2>{{ round($averageMarks, 2) }}</h2>
                <p>Average Marks</p>
            </div>

            <div class="stat-card">
                <h2>{{ $totalCourses }}</h2>
                <p>Courses</p>
            </div>

        </div>

        <div class="card">

            <h3>📞 Contact Information</h3>

            <div class="info-row">
                <span class="label">Email:</span>
                {{ $student->email }}
            </div>

            <div class="info-row">
                <span class="label">Phone:</span>
                {{ $student->phone }}
            </div>

            <div class="info-row">
                <span class="label">Address:</span>
                {{ $student->address }}
            </div>

        </div>

@endsection
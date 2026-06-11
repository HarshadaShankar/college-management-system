@extends('layouts.student-master')
@section('title', 'Student Dashboard')
@section('content')

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6f9;
        }


        .main {
            margin-left: 260px;
            padding: 30px;
        }


        .container {
            max-width: 1200px;
            margin: auto;
        }


        h1 {
            font-size: 26px;
            color: #1e293b;
            margin-bottom: 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            transition: 0.3s;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h2 {
            font-size: 28px;
            color: #2563eb;
            margin-bottom: 5px;
        }

        .card p {
            color: #64748b;
        }


        .section {
            margin-top: 30px;
            background: white;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .section h3 {
            margin-bottom: 15px;
            color: #1e293b;
        }


        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e293b;
            color: white;
            padding: 12px;
            font-size: 14px;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:hover {
            background: #f9fafb;
        }


        .btn {
            background: #2563eb;
            color: white;
            padding: 7px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #1d4ed8;
        }


        .present {
            color: green;
            font-weight: bold;
        }

        .absent {
            color: red;
            font-weight: bold;
        }

        .late {
            color: orange;
            font-weight: bold;
        }

    </style>


    <div class="container">

        <h1>Welcome, {{ $student->name }} 👋</h1>

        <!-- CARDS -->
        <div class="cards">

            <div class="card">
                <h2>{{ $courses->count() }}</h2>
                <p>My Courses</p>
            </div>

            <div class="card">
                <h2>{{ $attendancePercentage }}%</h2>
                <p>Attendance</p>
            </div>

            <div class="card">
                <h2>{{ $averageMarks }}</h2>
                <p>Average Marks</p>
            </div>

            <div class="card">
                <h2>{{ $pendingTasks ?? 0 }}</h2>
                <p>Pending Tasks</p>
            </div>

        </div>

        <!-- COURSES -->
        <div class="section">

            <h3 style="text-align:center">My Courses</h3>

            <table border="1" cellpadding="10" id="courseTable">

                <thead>

                    <tr>
                        <th>Course</th>
                        <th>Code</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                </tbody>


            </table>

        </div>

        <!-- ATTENDANCE -->
        <div class="section">

            <h3>Attendance Summary</h3>

            <p>Present: <span class="present">{{ $presentCount }}</span></p>
            <p>Absent: <span class="absent">{{ $absentCount }}</span></p>

        </div>

    </div>

@endsection

@section('scripts')


    <script>

        $(document).ready(function () {

            $('#courseTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/student/course/data',

                columns: [

                    { data: 'course_name' },
                    { data: 'course_code' },
                    { data: 'action' },
                ]
            })
        })

    </script>
@endsection


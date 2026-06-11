@extends('layouts.student-master')
@section('title', 'My Attendance')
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

        .txt {
            color: #1e293b;
            margin-bottom: 20px;
            font-size: 26px;
            text-align: center;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h2 {
            color: #2563eb;
        }

        .section {
            margin-top: 20px;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e293b;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .present {
            background: #dcfce7;
            color: #166534;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .absent {
            background: #fee2e2;
            color: #991b1b;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .late {
            background: #fef3c7;
            color: #92400e;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

    </style>

    <div class="container">

        <h2 class="txt">My Attendance</h2>


        <div class="cards">

            <div class="card">
                <h2>{{ $totalClasses }}</h2>
                <p>Total Classes</p>
            </div>

            <div class="card">
                <h2>{{ $presentCount }}</h2>
                <p>Present</p>
            </div>

            <div class="card">
                <h2>{{ $absentCount }}</h2>
                <p>Absent</p>
            </div>

            <div class="card">
                <h2>{{ $attendancePercentage }}%</h2>
                <p>Attendance</p>
            </div>

        </div>


        <div class="section">

            <table border="1" cellpadding="10" id="attendanceTable">

                <thead>

                    <tr>
                        <th>Date</th>
                        <th>Course</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                </tbody>

            </table>

        </div>

    </div>

@endsection

@section('scripts')

    <script>

        $(document).ready(function () {

            $('#attendanceTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '/student/attendance/data',
                columns: [
                    { data: 'attendance_date' },
                    { data: 'course_name' },
                    { data: 'status_badge', orderable: false, searchable: false }
                ]
            });
        })

    </script>

@endsection

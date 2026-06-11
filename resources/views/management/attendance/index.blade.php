@extends('layouts.management-master')
@section('title', 'Attendance Reports')
@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            background: #f1f5f9;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .title {
            margin-bottom: 20px;
            text-align: center;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .card h2 {
            color: #2563eb;
            margin-bottom: 10px;
        }

        .table-box {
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
            border-bottom: 1px solid #ddd;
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

    <h1 class="title">Attendance Reports</h1>

    <div class="cards">

        <div class="card">
            <h2>{{ $totalStudents }}</h2>
            <p>Total Students</p>
        </div>

        <div class="card">
            <h2>{{ $presentToday }}</h2>
            <p>Present Today</p>
        </div>

        <div class="card">
            <h2>{{ $absentToday }}</h2>
            <p>Absent Today</p>
        </div>

        <div class="card">
            <h2>{{ $attendancePercentage }}%</h2>
            <p>Attendance Rate</p>
        </div>

    </div>

    <div class="table-box">

        <h2 style="margin-bottom:15px; text-align:center;">
            Department-wise Students
        </h2>

        <table border="1" cellpadding="10" id="departmentTable">

            <thead>

                <tr>
                    <th>Department</th>
                    <th>Present</th>
                    <th>Absent</th>
                    <th>Total Students</th>
                    <th>Attendance Rate</th>
                </tr>

            </thead>

            <tbody>

            </tbody>

        </table>

    </div>


    <div class="table-box" style="margin-top:30px; text-align:center;">

        <h2 style="margin-bottom:15px;">
            Low Attendance Students
        </h2>

        <table border="1" cellpadding="10" id="lowAttendanceTable">

            <thead>

                <tr>
                    <th>Student Name</th>
                    <th>Department</th>
                    <th>Attendance %</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

            </tbody>

        </table>

    </div>


    <div class="table-box" style="margin-top:30px;">

        <h2 style="margin-bottom:15px; text-align:center;">
            Recent Attendance Activity
        </h2>

        <table border="1" cellpadding="10" id="recentActivityTable">
            <thead>

                <tr>
                    <th>Student</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

            </tbody>

        </table>
    </div>

@endsection


@section('scripts')

    <script>

        $(document).ready(function () {

            $('#departmentTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/attendance/departments/data',

                columns: [

                    { data: 'department_name' },
                    { data: 'present_count' },
                    { data: 'absent_count' },
                    { data: 'total_students' },
                    { data: 'attendance_rate' },

                ]
            })
        })

        $(document).ready(function () {

            $('#lowAttendanceTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/attendance/low-students/data',

                columns: [

                    { data: 'name' },
                    { data: 'department_name' },
                    { data: 'attendance_percentage' },
                    { data: 'status_badge' },

                ]
            })
        })

        $(document).ready(function () {

            $('#recentActivityTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/attendance/recent-activities/data',

                columns: [

                    { data: 'name' },
                    { data: 'attendance_date' },
                    { data: 'status_badge' },

                ]
            })
        })
    </script>

@endsection
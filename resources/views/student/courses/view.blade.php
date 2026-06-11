@extends('layouts.student-master')
@section('title', 'Course Details')
@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .header {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .header h2 {
            color: #1e293b;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .card h2 {
            color: #2563eb;
            margin-bottom: 8px;
        }

        .section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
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
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:hover {
            background: #f8fafc;
        }

        .back-btn {
            display: inline-block;
            margin-top: 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 6px;
        }

        .back-btn:hover {
            background: #1d4ed8;
        }

    </style>

    <div class="header">
        <h2>{{ $course->course_name }}</h2>
        <p>Course Code: {{ $course->course_code }}</p>

        <a href="javascript:history.back()" class="back-btn">
            ← Back
        </a>

    </div>

    <div class="cards">

        <div class="card">
            <h2>
                {{ $attendance->count() > 0 ? round(($attendance->where('status', 'Present')->count() / $attendance->count()) * 100, 2) : 0 }}%
            </h2>
            <p>Attendance %</p>
        </div>

        <div class="card">
            <h2>{{ round($marks->avg('marks') ?? 0, 2) }}</h2>
            <p>Average Marks</p>
        </div>

        <div class="card">
            <h2>{{ $marks->count() }}</h2>
            <p>Total Exams</p>
        </div>

        <div class="card">
            <h2>{{ $attendance->where('status', 'Present')->count() }}</h2>
            <p>Present Classes</p>
        </div>

    </div>

    <div class="section">

        <h3>Attendance History</h3>

        <table border="1" cellpadding="10" id="attendanceHistoryTable">

            <thead>

                <tr>
                    <th>Date</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

            </tbody>


        </table>

    </div>

    <div class="section">

        <h3>Marks History</h3>

        <table border="1" cellpadding="10" id="marksHistoryTable">

            <thead>

                <tr>
                    <th>Exam</th>
                    <th>Marks</th>
                    <th>Total</th>
                    <th>Percentage</th>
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

            $('#attendanceHistoryTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/student/course/{{ $course->id }}/attendance/data',

                columns: [

                    { data: 'attendance_date' },
                    { data: 'status_badge' },
                ]
            })
        })

        $(document).ready(function () {

            $('#marksHistoryTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/student/course/{{ $course->id }}/marks/data',

                columns: [

                    { data: 'exam_type' },
                    { data: 'marks' },
                    { data: 'total_marks' },
                    { data: 'percentage' },

                ]
            })
        })

    </script>
@endsection

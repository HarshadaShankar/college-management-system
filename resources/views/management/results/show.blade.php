@extends('layouts.management-master')
@section('title', 'Student Result')
@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #1e293b;
        }

        .back-btn {
            background: #2563eb;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
        }

        .info-card,
        .table-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .student-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .student-info p {
            font-size: 15px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .summary-card h2 {
            color: #2563eb;
            margin-bottom: 10px;
        }

        .pass {
            color: green;
            font-weight: bold;
        }

        .fail {
            color: red;
            font-weight: bold;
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

        h3 {
            margin-bottom: 15px;
            color: #1e293b;
        }

        
    </style>


    <div class="header">
        <h1>Student Result Details</h1>

        <a href="/management/results" class="back-btn">
            Back to Results
        </a>
    </div>

    <div class="info-card">

        <h3>Student Information</h3>

        <div class="student-info">

            <p><strong>Name:</strong> {{ $student->name }}</p>

            <p><strong>Register No:</strong> {{ $student->register_number }}</p>

            <p><strong>Department:</strong>
                {{ $student->department->department_name }}
            </p>

            <p><strong>Email:</strong> {{ $student->email }}</p>

        </div>

    </div>

    <div class="summary-grid">

        <div class="summary-card">
            <h2>{{ $totalMarks }}</h2>
            <p>Total Marks</p>
        </div>

        <div class="summary-card">
            <h2>{{ number_format($percentage, 2) }}%</h2>
            <p>Percentage</p>
        </div>

        <div class="summary-card">
            <h2>{{ $grade }}</h2>
            <p>Grade</p>
        </div>

        <div class="summary-card">
            <h2 class="{{ $status == 'Pass' ? 'pass' : 'fail' }}">
                {{ $status }}
            </h2>
            <p>Result Status</p>
        </div>

    </div>

    <div class="table-card">

        <h3 style="text-align:center;">Subject-wise Marks</h3>

        <table border="1" cellpadding="10" id="subjectTable">

            <thead>

                <tr>
                    <th>Course</th>
                    <th>Exam Type</th>
                    <th>Marks</th>
                    <th>Total Marks</th>
                    <th>Percentage</th>
                </tr>

            </thead>

            <tbody>

            </tbody>

        </table>

    </div>

    <div class="table-card">

        <h3 style="text-align:center;">Attendance Summary</h3>

        <table border="1" cellpadding="10">


            <tr>
                <th>Present Classes</th>
                <th>Absent Classes</th>
                <th>Attendance %</th>
            </tr>


            <tr>
                <td>{{ $presentCount }}</td>
                <td>{{ $absentCount }}</td>
                <td>{{ $attendancePercentage }}%</td>
            </tr>

        </table>

    </div>

@endsection

@section('scripts')

    <script>

        $(document).ready(function () {

            $('#subjectTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/results/{{ $student->id }}/marks/data',

                columns: [

                    { data: 'course_name' },
                    { data: 'exam_type' },
                    { data: 'marks' },
                    { data: 'total_marks' },
                    { data: 'percentage' },

                ]
            })
        })

    </script>

@endsection
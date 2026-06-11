@extends('layouts.staff-master')
@section('title', 'Attendance History')
@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f1f5f9;
        }

        .main-content {
            margin-left: 260px;
            padding: 40px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .top h1 {
            color: #0f172a;
            font-size: 32px;
        }

        .back-btn {
            text-decoration: none;
            background: #334155;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #0f172a;
        }

        .student-name {
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #1e293b;
        }

        .attendance-summary {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .summary-card {
            flex: 1;
            min-width: 180px;
            background: #eff6ff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .summary-card h3 {
            color: #1e293b;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .summary-card p {
            color: #2563eb;
            font-size: 28px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        thead {
            background: #1e293b;
            color: white;
        }

        th {
            padding: 14px;
            text-transform: uppercase;
            font-size: 14px;
        }

        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f8fafc;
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

        @media(max-width:768px) {

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .top {
                flex-direction: column;
                gap: 15px;
            }

            .top h1 {
                font-size: 24px;
            }

        }

    </style>


    <div class="container">

        <div class="top">

            <h1>Attendance History</h1>

            <a href="javascript:history.back()" class="back-btn">
                ← Back
            </a>

        </div>

        <div class="student-name">

            Student :
            {{ $student->name }}

        </div>

        <div class="attendance-summary">

            <div class="summary-card">

                <h3>Total Classes</h3>

                <p>{{ $totalClasses }}</p>

            </div>

            <div class="summary-card">

                <h3>Present</h3>

                <p>{{ $totalPresent }}</p>

            </div>

            <div class="summary-card">

                <h3>Attendance %</h3>

                <p>{{ number_format($percentage, 1) }}%</p>

            </div>

        </div>

        <table border="1" cellpadding="10" id="historyTable">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Course</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Remarks</th>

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

            $('#historyTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/staff/students/{{ $student->id }}/attendance/history/data',
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    { data: 'course_name' },
                    { data: 'attendance_date' },
                    { data: 'status_badge' },
                    { data: 'remarks' }
                ]
            })
        })

    </script>
@endsection
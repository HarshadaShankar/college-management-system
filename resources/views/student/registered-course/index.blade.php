@extends('layouts.student-master')
@section('title', 'My Registered Courses')
@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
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

        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .header h2 {
            color: #1e293b;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e293b;
            color: white;
            padding: 14px;
            font-size: 14px;
        }

        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f8fafc;
        }

        .badge {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .btn {
            background: #2563eb;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: gray;
        }
    </style>

    <div class="container">

        <div class="header">
            <h2>My Registered Courses</h2><br>
            <p>All courses you have enrolled in</p>
        </div>

        <div class="card">

            @if($registeredCourses->count() > 0)

                <table border="1" cellpadding="10" id="registeredTable">

                <thead>

                    <tr>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Registered On</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                </tbody>

                </table>

            @else
                <div class="empty">
                    No courses registered yet
                </div>
            @endif

        </div>

    </div>

@endsection

@section('scripts')

    <script>

        $(document).ready(function () {

            $('#registeredTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/student/registered-course/data',

                columns: [

                    { data: 'course_code' },
                    { data: 'course_name' },
                    { data: 'registered_date'},
                    { data: 'action',
                        orderable: false,
                        searchable: false
                     },
                ]
            })
        })

    </script>

@endsection
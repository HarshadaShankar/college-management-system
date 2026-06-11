@extends('layouts.student-master')
@section('title', 'Available Courses')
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

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #1e293b;
            text-align: center;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e293b;
            color: white;
            padding: 14px;
        }

        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:hover {
            background: #f8fafc;
        }

        .btn {
            background: #2563eb;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 6px;
            display: inline-block;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .badge {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: green;
            color: white;
            padding: 15px 25px;
            border-radius: 5px;
            box-shadow: 0px 0px 10px gray;
            animation: fadeOut 4s forwards;
        }

        .success-toast {
            background: green;
        }

        .delete-toast {
            background: red;
        }

        @keyframes fadeOut {

            0% {
                opacity: 1;
            }

            80% {
                opacity: 1;
            }

            100% {
                opacity: 0;
                visibility: hidden;
            }
        }

    </style>

    <div class="container">
        <div class="header">
            <h1>Available Courses</h1>
        </div>

        @if (session('success'))

            <div class="toast success-toast">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))

            <div class="toast delete-toast">
                {{ session('error') }}
            </div>

        @endif


        <div class="table-box">

            <table id="availableCourseTable" border="1" cellpadding="10">

                <thead>

                    <tr>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Action</th>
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

            $('#availableCourseTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/student/courses/data',

                columns: [

                    { data: 'course_code' },
                    { data: 'course_name' },
                    { data: 'action' },
                ]
            })
        })

    </script>

@endsection
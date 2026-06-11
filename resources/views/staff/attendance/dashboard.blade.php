@extends('layouts.staff-master')
@section('title', 'Attendance Dashboard')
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
                margin: 0;
            }

            .main {
                margin-left: 250px;
                padding: 30px;
            }

            .container {
                max-width: 1200px;
                /* margin: auto; */
            }

            h1 {
                color: #0f172a;
                font-size: 34px;
                margin-bottom: 25px;
                text-align: center;
            }

            .card {
                background: white;
                padding: 25px;
                border-radius: 12px;
                width: 250px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
                margin-bottom: 25px;
            }

            .card p {
                font-weight: bold;
                text-align: center;
            }

            .card h2 {
                color: #2563eb;
                text-align: center;
            }

            .table-wrapper {
                background: white;
                border-radius: 12px;
                padding: 20px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            }

            table {
                width: 100%;
                border-collapse: collapse;
                background: white;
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

            /* .btn {
                    background: #2563eb;
                    color: white;
                    padding: 8px 15px;
                    text-decoration: none;
                    border-radius: 6px;
                } */
            .action-btns {
                display: flex;
                justify-content: center;
                gap: 8px;
                flex-wrap: wrap;
            }

            .attendance-btn {
                background: #059669;
                color: white;
                text-decoration: none;
                padding: 8px 14px;
                border-radius: 6px;
                font-size: 13px;
                transition: 0.3s;
            }

            .attendance-btn:hover {
                background: #047857;
            }

            .history-btn {
                background: #7c3aed;
                color: white;
                text-decoration: none;
                padding: 8px 14px;
                border-radius: 6px;
                font-size: 13px;
                transition: 0.3s;
            }

            .history-btn:hover {
                background: #6d28d9;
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

        <h1>Attendance Dashboard</h1>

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

        <div class="card">
            <p>Total Students</p>
            <h2>{{ $totalStudents }}</h2>
        </div>


        <div class="table-wrapper">

            <table border="1" cellpadding="10" id="attendanceTable">

                <thead>

                    <tr>
                        <th>Student Name</th>
                        <th>Department</th>
                        <th>Actions</th>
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
                ajax: '/staff/attendance/data',

                columns: [

                    { data: 'name' },
                    { data: 'department_name' },
                    { data: 'action' },
                ]
            })
        })

    </script>
@endsection
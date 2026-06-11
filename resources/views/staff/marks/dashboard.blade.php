@extends('layouts.staff-master')
@section('title', 'Marks Dashboard')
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

    .btn {
        background: #2563eb;
        color: white;
        padding: 8px 15px;
        text-decoration: none;
        border-radius: 6px;
    }

</style>

<div class="container">

    <h1>Mark Dashboard</h1>

    <div class="card">
        <p>Total Students</p>
        <h2>{{ $totalStudents }}</h2>
    </div>


    <div class="table-wrapper">

        <table border="1" cellpadding="10" id="marksTable">

            <thead>

                <tr>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Marks Records</th>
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

            $('#marksTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/staff/marks/data',

                columns: [

                    { data: 'name' },
                    { data: 'department_name' },
                    { data: 'marks_count' },
                    { data: 'action' },

                ]
            })
        })

    </script>

@endsection
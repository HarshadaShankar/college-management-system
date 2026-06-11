@extends('layouts.management-master')
@section('title', 'Staff Management')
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

        .main-content {
            margin-left: 260px;
            padding: 40px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        .top {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 25px;
        }

        .top h1 {
            color: #0f172a;
            font-size: 34px;
            font-weight: bold;
            text-align: center;
        }

        .add-btn {
            position: absolute;
            right: 0;
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }

        .add-btn:hover {
            background: #1d4ed8;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1400px;
        }

        thead {
            background: #1e293b;
            color: white;
        }

        th {
            padding: 14px;
            font-size: 14px;
            text-transform: uppercase;
        }

        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #e2e8f0;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .action-btns {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .edit-btn {
            background: #2563eb;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 6px;
            /* transition: 0.3s; */
            display: inline-block;
            min-width: 70px;
            text-align: center;
        }

        .edit-btn:hover {
            background: #1d4ed8;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            /* transition: 0.3s; */
            min-width: 70px;
            font-size: 14px;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        @media(max-width:768px) {

            body {
                padding: 15px;
            }

            .top {
                flex-direction: column;
                gap: 15px;
            }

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

        <div class="top">

            <h1>Staff Management</h1>

            <a href="/staff/create" class="add-btn">
                + Add Staff
            </a>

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

        @if (session('update'))

            <div class="toast success-toast">
                {{ session('update') }}
            </div>

        @endif

        @if (session('delete'))

            <div class="toast delete-toast">
                {{ session('delete') }}
            </div>

        @endif

        <table border="1" cellpadding="10" id="staffTable">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Staff Code</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Experience</th>
                    <th>Status</th>
                    <th>Actions</th>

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

            $('#staffTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/staffs/data',

                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    { data: 'staff_code' },
                    { data: 'name' },
                    { data: 'department_name' },
                    { data: 'designation_name' },
                    { data: 'email' },
                    { data: 'phone' },
                    { data: 'experience_years' },
                    { data: 'status_badge' },
                    { data: 'action' }
                ]
            })
        })
    </script>

@endsection
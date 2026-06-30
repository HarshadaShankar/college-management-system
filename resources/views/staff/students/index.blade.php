@extends('layouts.staff-master')
@section('title', 'Students')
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

    .main {
        width: 100%;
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
        justify-content: center;
        align-items: center;
        margin-bottom: 30px;
    }

    .top h1 {
        color: #0f172a;
        font-size: 32px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1200px;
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

    .status-active {
        background: #dcfce7;
        color: #166534;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
    }

    .action-btns {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .view-btn,
    .attendance-btn,
    .marks-btn {
        color: white;
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 13px;
        transition: 0.3s;
    }

    .view-btn {
        background: #2563eb;
    }

    .view-btn:hover {
        background: #1d4ed8;
    }

    .attendance-btn {
        background: #059669;
    }

    .attendance-btn:hover {
        background: #047857;
    }

    .marks-btn {
        background: #ea580c;
    }

    .marks-btn:hover {
        background: #c2410c;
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

    @media(max-width:768px) {

        .main-content {
            margin-left: 0;
            padding: 20px;
        }

        .top h1 {
            font-size: 24px;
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



<div class="container">

    <div class="top">

        <h1>Students Management</h1>

    </div>

    <table border="1" cellpadding="10" id="studentTable">

        <thead>

            <tr>

                <th>ID</th>
                <th>Student Code</th>
                <th>Name</th>
                <th>Department</th>
                <th>Year</th>
                <th>Semester</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Actions</th>

            </tr>

        </thead>

        <tbody>

            @foreach($students as $student)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $student->student_code }}</td>

                <td>{{ $student->name }}</td>

                <td>{{ $student->department->department_name }}</td>

                <td>{{ $student->year }}</td>

                <td>{{ $student->semester }}</td>

                <td>{{ $student->email }}</td>

                <td>{{ $student->phone }}</td>

                <td>

                    @if($student->status == 'Active')

                    <span class="status-active">
                        Active
                    </span>

                    @else

                    <span class="status-inactive">
                        Inactive
                    </span>

                    @endif

                </td>

                <td>

                    <div class="action-btns">


                        @if(hasPermission('students','view'))

                        <a href="/staff/students/{{ $student->id }}" class="view-btn">
                            View
                        </a>

                        @endif



                        @if(hasPermission('attendance','create'))

                        <a href="/staff/students/{{ $student->id }}/attendance"
                            class="attendance-btn">

                            Attendance

                        </a>

                        @endif



                        @if(hasPermission('attendance','view'))

                        <a href="/staff/students/{{ $student->id }}/attendance/history"
                            class="history-btn">

                            View Attendance

                        </a>

                        @endif



                        @if(hasPermission('marks','view'))

                        <a href="/staff/students/{{ $student->id }}/marks"
                            class="marks-btn">

                            Marks

                        </a>

                        @endif


                    </div>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection



@section('scripts')
<script>
    $(document).ready(function() {

        $('#studentTable').DataTable({

            processing: true,
            serverSide: true,
            ajax: '/staff/students/data',

            columns: [

                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'student_code'
                },
                {
                    data: 'name'
                },
                {
                    data: 'department_name'
                },
                {
                    data: 'year'
                },
                {
                    data: 'semester'
                },
                {
                    data: 'email'
                },
                {
                    data: 'phone'
                },
                {
                    data: 'status_badge'
                },
                {
                    data: 'action'
                },
            ]
        })
    })
</script>

@endsection
@extends('layouts.management-master')
@section('title', 'Course Management')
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
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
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
        padding: 8px 14px;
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
        padding: 8px 14px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        /* transition: 0.3s; */
        min-width: 70px;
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


@if(auth()->user()->role == 'management')

@include('layouts.management-sidebar')

@else

@include('layouts.staff-sidebar')

@endif


<div class="container">

    <div class="top">

        <h1>Course Management</h1>

        @if(hasPermission('COURSE','write'))
        <a href="/courses/create" class="add-btn">
            + Add Course
        </a>
        @endif

    </div>

    @if(session('success'))

    <div class="toast success-toast">
        {{ session('success') }}
    </div>

    @endif

    @if(session('update'))

    <div class="toast success-toast">
        {{ session('update') }}
    </div>

    @endif

    @if(session('delete'))

    <div class="toast delete-toast">
        {{ session('delete') }}
    </div>

    @endif

    @if(session('error'))

    <div class="toast delete-toast">
        {{ session('error') }}
    </div>

    @endif

    <table border="1" cellpadding="10" id="courseTable">

        <thead>

            <tr>

                <th>ID</th>
                <th>Course Code</th>
                <th>Course Name</th>
                <th>Department</th>
                <th>Semester</th>
                <th>Credits</th>
                <th>Faculty</th>
                <th>Course Type</th>
                <th>Status</th>
                @if(hasPermission('COURSE','update') || hasPermission('COURSE','delete'))
                <th>Action</th>
                @endif

            </tr>

        </thead>

        <tbody>

        </tbody>

    </table>
    @php
        $canManageCourse = hasPermission('COURSE', 'update') || hasPermission('COURSE', 'delete');
    @endphp
</div>

@endsection

@section('scripts')

<!-- <script>
    $(document).ready(function() {

        $('#courseTable').DataTable({

            processing: true,
            serverSide: true,
            ajax: '/courses/data',

            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'course_code'
                },
                {
                    data: 'course_name'
                },
                {
                    data: 'department_name'
                },
                {
                    data: 'semester'
                },
                {
                    data: 'credits'
                },
                {
                    data: 'faculty_name'
                },
                {
                    data: 'course_type'
                },
                {
                    data: 'status_badge'
                }
                if(hasPermission('COURSE', 'update') || hasPermission('COURSE', 'delete')),
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
                endif
            ]
        })
    })
</script> -->

<script>
    $(document).ready(function() {

        let columns = [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'course_code'
            },
            {
                data: 'course_name'
            },
            {
                data: 'department_name'
            },
            {
                data: 'semester'
            },
            {
                data: 'credits'
            },
            {
                data: 'faculty_name'
            },
            {
                data: 'course_type'
            },
            {
                data: 'status_badge'
            }
        ];

        @if($canManageCourse)
        columns.push({
            data: 'action',
            name: 'action',
            orderable: false,
            searchable: false
        });
        @endif

        $('#courseTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/courses/data',
            columns: columns
        });

    });
</script>

@endsection
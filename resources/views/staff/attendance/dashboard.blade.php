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

    .present-badge {
        background: #dcfce7;
        color: #166534;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
    }

    .absent-badge {
        background: #fee2e2;
        color: #991b1b;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
    }

    .pending-badge {
        background: #fef3c7;
        color: #92400e;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
    }

    .present-btn {
        background: #059669;
        color: white;
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 6px;
        transition: .3s;
    }

    .present-btn:hover {
        background: #047857;
    }

    .history-btn {
        background: #7c3aed;
        color: white;
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 6px;
        transition: .3s;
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

    .attendance-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
        align-items: center;
    }

    .attendance-select {
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        min-width: 120px;
    }

    .save-btn {
        background: #2563eb;
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: 6px;
        cursor: pointer;
    }

    .save-btn:hover {
        background: #1d4ed8;
    }

    .attendance-select {
        width: 140px;
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #1e293b;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        outline: none;
        transition: all 0.3s ease;
    }

    .attendance-select:hover {
        border-color: #2563eb;
    }

    .attendance-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .attendance-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .present-option {
        color: #16a34a;
        font-weight: 600;
    }

    .absent-option {
        color: #dc2626;
        font-weight: 600;
    }

    .attendance-filter {
        background: #ffffff;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 25px;
        display: flex;
        gap: 20px;
        align-items: end;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        border: 1px solid #e2e8f0;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .filter-group label {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .filter-group select,
    .filter-group input {
        height: 48px;
        padding: 0 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
        color: #0f172a;
        font-size: 14px;
        font-weight: 500;
        outline: none;
        transition: .3s;
    }

    .filter-group select:hover,
    .filter-group input:hover {
        border-color: #2563eb;
    }

    .filter-group select:focus,
    .filter-group input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .15);
    }

    .attendance-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #dc2626;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        display: none;
        z-index: 9999;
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


    <div class="attendance-filter">

        <div class="filter-group">
            <label>Course</label>

            <select id="course_id">
                <option value="">Select Course</option>

                @foreach($courses as $course)
                <option value="{{ $course->id }}">
                    {{ $course->course_name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="filter-group">
            <label>Date</label>

            <input
                type="date"
                id="attendance_date"
                value="{{ date('Y-m-d') }}">
        </div>

    </div>

    <div class="table-wrapper">


        <table border="1" cellpadding="10" id="attendanceTable">

            <thead>

                <tr>
                    <th>Student Name</th>
                    <th>Department</th>
                    <th>Mark Attendance</th>
                    <th>History</th>
                </tr>

            </thead>

            <tbody>

            </tbody>


        </table>

        <div id="attendanceToast" class="attendance-toast"></div>

    </div>

</div>
@endsection

@section('scripts')


<script>
    $(document).ready(function() {

        $('#attendanceTable').DataTable({

            processing: true,
            serverSide: true,
            ajax: '/staff/attendance/data',

            columns: [{
                    data: 'name'
                },
                {
                    data: 'department_name'
                },
                {
                    data: 'attendance'
                },
                {
                    data: 'history'
                }
            ]
        })
    })
</script>
<script>
    function showToast(message, color = '#dc2626') {
        let toast = document.getElementById('attendanceToast');

        toast.innerHTML = message;
        toast.style.background = color;
        toast.style.display = 'block';

        setTimeout(function() {
            toast.style.display = 'none';
        }, 3000);
    }

    function saveAttendance(studentId) {
        let status = $('#attendance_' + studentId).val();

        let courseId = $('#course_id').val();

        let attendanceDate = $('#attendance_date').val();

        if (status == '') {
            return;
        }

        $.ajax({
            url: '/staff/attendance/save-single',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                student_id: studentId,
                course_id: courseId,
                attendance_date: attendanceDate,
                status: status
            },
            success: function(response) {
                $('#attendanceTable')
                    .DataTable()
                    .ajax
                    .reload(null, false);
            }
        });

    }
</script>
@endsection
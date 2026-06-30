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

    .attendance-dashboard {
        padding: 18px;
        background: #f8fafc;
        min-height: 100vh;
    }


    /* HEADER */
    .hero-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .hero-left h1 {
        font-size: 28px;
        color: #111827;
        margin-bottom: 5px;
    }

    .hero-left p {
        color: #6b7280;
        font-size: 14px;
    }


    /* TOTAL STUDENT CARD */

    .stat-card {
        width: 180px;
        padding: 18px;
        border-radius: 16px;
        color: white;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .12);
    }


    .students {
        background: linear-gradient(135deg, #2563eb, #3b82f6);
    }


    .stat-card h2 {
        font-size: 30px;
        margin-bottom: 5px;
    }



    /* FILTER */

    .filter-panel {

        background: white;
        padding: 18px;
        border-radius: 16px;

        display: flex;
        gap: 18px;

        margin-bottom: 20px;

        box-shadow: 0 5px 20px rgba(0, 0, 0, .06);

    }


    .filter-box {
        flex: 1;
    }


    .filter-box label {

        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        display: block;

    }


    .filter-box select,
    .filter-box input {

        width: 90%;
        height: 42px;

        border-radius: 10px;
        border: 1px solid #d1d5db;

        padding: 0 12px;

        background: #fff;
        color: #111827;

        font-size: 14px;

        outline: none;

    }


    .filter-box select:focus,
    .filter-box input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
    }



    /* STUDENT LIST */


    .students-container {

        display: flex;
        flex-direction: column;
        gap: 12px;

    }


    .student-card {

        background: white;

        padding: 14px 18px;

        border-radius: 14px;

        display: flex;
        justify-content: center;
        align-items: center;

        box-shadow: 0 5px 18px rgba(0, 0, 0, .06);

        border: 1px solid #e5e7eb;

        transition: .2s;

    }


    .student-card:hover {

        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .1);

    }



    /* PROFILE */


    .student-profile {

        display: flex;
        align-items: center;
        gap: 12px;

    }


    .avatar {

        width: 42px;
        height: 42px;

        border-radius: 50%;

        background: #dbeafe;
        color: #2563eb;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 17px;
        font-weight: bold;

    }


    .student-profile h3 {

        font-size: 16px;
        color: #111827;
        margin-bottom: 2px;

    }


    .student-profile p {

        font-size: 13px;
        color: #6b7280;

    }



    /* ACTION */


    .student-actions {

        display: flex;
        align-items: center;
        gap: 8px;
        margin-left: auto;

    }


    .attendance-select {

        width: 110px;

        height: 36px;

        border-radius: 8px;

        border: 1px solid #d1d5db;

        background: white;

        padding: 0 8px;

        font-size: 13px;

        cursor: pointer;

    }


    .save-btn {

        height: 36px;

        background: #2563eb;

        color: white;

        border: none;

        padding: 0 14px;

        border-radius: 8px;

        cursor: pointer;

        font-size: 13px;

    }


    .save-btn:hover {

        background: #1d4ed8;

    }



    .history-btn {

        height: 36px;

        display: flex;
        align-items: center;

        background: #374151;

        color: white;

        text-decoration: none;

        padding: 0 14px;

        border-radius: 8px;

        font-size: 13px;

    }


    .history-btn:hover {

        background: #111827;

    }



    /* TOAST */

    #custom-toast {

        animation: slide .3s ease;

    }


    @keyframes slide {

        from {
            transform: translateX(100px);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }

    }



    @media(max-width:768px) {

        .hero-section,
        .filter-panel,
        .student-card {

            flex-direction: column;
            align-items: stretch;

        }


        .student-actions {

            justify-content: flex-start;
            flex-wrap: wrap;

        }

    }
</style>

<div class="attendance-dashboard">

    <div class="hero-section">
        <div class="hero-left">
            <h1>Attendance Dashboard</h1>
        </div>

        <div class="hero-right">
            <div class="stat-card students">
                <h2>{{ $totalStudents }}</h2>
                <span>Total Students</span>
            </div>
        </div>
    </div>

    <div class="filter-panel">

        <div class="filter-box">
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

        <div class="filter-box">
            <label>Date</label>

            <input type="date"
                id="attendance_date"
                value="{{ date('Y-m-d') }}">
        </div>

    </div>

    <div class="students-container">

        @foreach($students as $student)

        <div class="student-card">

            <div class="student-profile">

                <div class="avatar">
                    {{ strtoupper(substr($student->name,0,1)) }}
                </div>

                <div>
                    <h3>{{ $student->name }}</h3>
                    <p>{{ $student->department_name }}</p>
                </div>

            </div>

            <div class="student-actions">

                <select
                    id="attendance_{{ $student->id }}"
                    class="attendance-select">

                    <option value="">Status</option>
                    <option value="Present">Present</option>
                    <option value="Absent">Absent</option>

                </select>

                @if($permission && $permission->write)

                <button
                    class="save-btn"
                    onclick="saveAttendance({{ $student->id }})">
                    Save
                </button>

                @endif

                @if($permission?->read)

                <a
                    href="/staff/students/{{ $student->id }}/attendance/history"
                    class="history-btn">
                    History
                </a>

                @endif

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection

@section('scripts')

<script>
    function showToast(message, type = 'success') {

        let oldToast = document.getElementById('custom-toast');

        if (oldToast) {
            oldToast.remove();
        }

        let toast = document.createElement('div');

        toast.id = 'custom-toast';

        toast.innerHTML = message;

        toast.style.position = 'fixed';
        toast.style.top = '20px';
        toast.style.right = '20px';
        toast.style.padding = '14px 20px';
        toast.style.color = '#fff';
        toast.style.borderRadius = '10px';
        toast.style.zIndex = '9999';
        toast.style.fontWeight = '600';

        toast.style.background =
            type === 'success' ?
            '#16a34a' :
            '#dc2626';

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 3000);
    }


    function saveAttendance(studentId) {
        let status = $('#attendance_' + studentId).val();

        let courseId = $('#course_id').val();

        let attendanceDate = $('#attendance_date').val();

        if (courseId === '') {
            showToast('Please select course', 'error');
            return;
        }

        if (status === '') {
            showToast('Please select attendance status', 'error');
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

                showToast(response.message, 'success');

            },

            error: function() {

                showToast('Something went wrong', 'error');

            }

        });
    }
</script>

@endsection
@extends('layouts.staff-master')

@section('title','My Courses')

@section('content')

<style>
    .page-header {
        margin-bottom: 20px;
        margin-left: 50px;
        text-align: center;
    }

    .page-header h1 {
        font-size: 32px;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .page-header p {
        color: #64748b;
    }

    .course-card {
        width: 50%;
        margin-left: 350px;
        align-items: center;
        background: #fff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .table th {
        background: #1e293b;
        color: white;
        padding: 14px;
        text-align: left;
    }

    .table td {
        padding: 14px;
        border-bottom: 1px solid #e5e7eb;
    }

    .table tr:hover {
        background: #f8fafc;
    }

    .course-badge {
        background: #dbeafe;
        color: #2563eb;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #64748b;
    }
</style>

<div class="page-header">
    <h1>📚 My Courses</h1>
    <p>View all courses assigned to you.</p>
</div>

<div class="course-card">

    @if($courses->count() > 0)

    <table class="table">

        <thead>
            <tr>
                <th>SI.NO</th>
                <th>Course Name</th>
            </tr>
        </thead>

        <tbody>
            @foreach($courses as $course)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    <span class="course-badge">
                        {{ $course->course_name }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

    @else

    <div class="empty-state">
        <h3>No Courses Assigned</h3>
        <p>Courses assigned to you will appear here.</p>
    </div>

    @endif

</div>

@endsection
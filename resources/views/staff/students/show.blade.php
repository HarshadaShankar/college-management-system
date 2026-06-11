@extends('layouts.staff-master')
@section('title', 'Student Details')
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

        .main-content {
            margin-left: 260px;
            padding: 40px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .top h1 {
            color: #0f172a;
        }

        .back-btn {
            background: #334155;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .back-btn:hover {
            background: #0f172a;
        }

        .profile-card {
            display: flex;
            align-items: center;
            gap: 25px;
            background: #eff6ff;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 35px;
        }

        .profile-image {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: bold;
        }

        .profile-right h2 {
            color: #0f172a;
            margin-bottom: 8px;
        }

        .profile-right p {
            color: #475569;
            margin-bottom: 12px;
        }

        .status-active {
            background: #dcfce7;
            color: #166534 !important;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b !important;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .details-section {
            margin-top: 30px;
        }

        .details-section h2 {
            margin-bottom: 20px;
            color: #1e293b;
            font-size: 24px;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail-box {
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
        }

        .detail-box h3 {
            color: #64748b;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .detail-box p {
            color: #0f172a;
            font-size: 17px;
            font-weight: bold;
        }

        }
    </style>


    <div class="container">

        <div class="top">

            <h1>Student Details</h1>

            <a href="/staff/students" class="back-btn">
                ← Back
            </a>

        </div>

        <div class="profile-card">

            <div class="profile-left">

                <div class="profile-image">

                    {{ strtoupper(substr($student->name, 0, 1)) }}

                </div>

            </div>

            <div class="profile-right">

                <h2>{{ $student->name }}</h2>

                <p>{{ $student->department->department_name }}</p>

                <span class="{{ strtolower(trim($student->status)) == 'active' ? 'status-active' : 'status-inactive' }}">

                    {{ $student->status }}

                </span>

            </div>

        </div>


        <div class="details-section">

            <h2>Academic Details</h2>

            <div class="details">

                <div class="detail-box">
                    <h3>Student Code</h3>
                    <p>{{ $student->student_code }}</p>
                </div>

                <div class="detail-box">
                    <h3>Department</h3>
                    <p>{{ $student->department->department_name }}</p>
                </div>

                <div class="detail-box">
                    <h3>Year</h3>
                    <p>{{ $student->year }}</p>
                </div>

                <div class="detail-box">
                    <h3>Semester</h3>
                    <p>{{ $student->semester }}</p>
                </div>

            </div>

        </div>


        <div class="details-section">

            <h2>Contact Details</h2>

            <div class="details">

                <div class="detail-box">
                    <h3>Email</h3>
                    <p>{{ $student->email }}</p>
                </div>

                <div class="detail-box">
                    <h3>Phone</h3>
                    <p>{{ $student->phone }}</p>
                </div>

            </div>

        </div>

    </div>

@endsection
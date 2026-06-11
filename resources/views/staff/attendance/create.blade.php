@extends('layouts.staff-master')
@section('title', 'Mark Attendance')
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
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .top {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
        }

        .top h1 {
            color: #1e293b;
            font-size: 32px;
        }

        .back-btn {
            position: absolute;
            left: 0;
            text-decoration: none;
            background: #334155;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .back-btn:hover {
            background: #0f172a;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }

        label {
            margin-bottom: 8px;
            font-weight: bold;
            color: #334155;
        }

        input,
        select,
        textarea {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            outline: none;
            font-size: 15px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            resize: none;
            height: 120px;
        }

        .submit-btn {
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #1d4ed8;
        }

        .error {
            color: red;
            margin-top: 5px;
            font-size: 14px;
        }

        @media(max-width:768px) {

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .container {
                padding: 20px;
            }

        }
    </style>



    <div class="container">

        <div class="top">

            <h1>Mark Attendannce</h1>

            <a href="javascript:history.back()" class="back-btn">
                ← Back
            </a>
        </div>

        <form action="/attendance/store" method="POST">

            @csrf


            <input type="hidden" name="student_id" value="{{ $student->id }}">


            <div class="form-group">

                <label>Student Name</label>

                <input type="text" value="{{ $student->name }}" readonly>

            </div>


            <div class="form-group">
                <label>Course</label>

                <select name="course_id">

                    <option value="">Select Course</option>

                    @foreach($courses as $course)

                        <option value="{{ $course->id }}">
                            {{ $course->course_name }}
                        </option>

                    @endforeach

                </select>

                @error('course_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>


            <div class="form-group">

                <label>Date</label>

                <input type="date" name="attendance_date">

                @error('attendance_date')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>


            <div class="form-group">
                <label>Status</label>

                <select name="status">

                    <option value="">Select Status</option>

                    <option value="Present">Present</option>

                    <option value="Absent">Absent</option>

                    <option value="Late">Late</option>

                </select>

                @error('status')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>


            <div class="form-group">

                <label>Remarks</label>

                <textarea name="remarks"></textarea>

                @error('remarks')
                    <p class="error">{{ $message }}</p>
                @enderror

            </div>

            <button type="submit" class="submit-btn">
                Submit
            </button>

        </form>
    </div>
@endsection
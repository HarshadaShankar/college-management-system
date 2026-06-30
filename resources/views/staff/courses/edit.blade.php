@extends(auth()->user()->role == 'management'
    ? 'layouts.management-master'
    : 'layouts.staff-master')
@section('title', 'Edit Course')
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
            margin-left: 260px;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin-bottom: 30px;
        }

        .top h1 {
            flex: 1;
            text-align: center;
            color: #1e293b;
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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .full-width {
            grid-column: span 2;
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

         select {
            background-color: #fff;
            color: #0f172a;
            appearance: auto;
            -webkit-appearance: auto;
            -moz-appearance: auto;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
        }

        .error {
            color: red;
            margin-top: 5px;
            font-size: 14px;
        }

        .submit-btn {
            margin-top: 30px;
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        .submit-btn:hover {
            background: #1d4ed8;
        }

        @media(max-width:768px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: span 1;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

        }
    </style>


    <div class="container">

        <div class="top">

            <h1>Edit Course</h1>

            <a href="/courses" class="back-btn">
                ← Back
            </a>

        </div>

        <form action="/courses/{{ $course->id }}" method="POST">

            @csrf

            @method('PUT')

            <div class="form-grid">

                <div class="form-group">

                    <label>Course Code</label>

                    <input type="text" name="course_code" value="{{ old('course_code') ?? $course->course_code }}">

                    @error('course_code')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Course Name</label>

                    <input type="text" name="course_name" value="{{ old('course_name') ?? $course->course_name }}">

                    @error('course_name')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Department</label>

                    <select name="department_id">

                        <option value="">Select Department</option>

                        @foreach($departments as $department)

                            <option value="{{ $department->id }}" @selected(old('department_id', $course->department_id) == $department->id)> {{ $department->department_name }} </option>

                        @endforeach

                    </select>

                    @error('department_id')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Semester</label>

                    <select name="semester">

                        <option value="">Select Semester</option>

                        <option value="1" @selected(old('semester', $course->semester) == 1)>
                            Semester 1
                        </option>

                        <option value="2" @selected(old('semester', $course->semester) == 2)>
                            Semester 2
                        </option>

                        <option value="3" @selected(old('semester', $course->semester) == 3)>
                            Semester 3
                        </option>

                        <option value="4" @selected(old('semester', $course->semester) == 4)>
                            Semester 4
                        </option>

                    </select>

                    @error('semester')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Credits</label>

                    <input type="number" name="credits" value="{{ old('credits') ?? $course->credits }}">

                    @error('credits')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Faculty</label>

                    <select name="staff_id">

                        <option value="">Select Faculty</option>

                        @foreach($staffs as $staff)

                            <option value="{{ $staff->id }}" {{ old('staff_id', $course->staff_id) == $staff->id ? 'selected' : '' }}> {{ $staff->name }} </option>

                        @endforeach

                    </select>

                    @error('staff_id')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Course Type</label>

                    <select name="course_type">

                        <option value="">Select Type</option>

                        <option value="Theory" @selected(old('course_type', $course->course_type) == 'Theory')>
                            Theory
                        </option>

                        <option value="Practical" @selected(old('course_type', $course->course_type) == 'Practical')>
                            Practical
                        </option>

                        <option value="Elective" @selected(old('course_type', $course->course_type) == 'Elective')>
                            Elective
                        </option>

                    </select>

                    @error('course_type')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Status</label>

                    <select name="status">

                        <option value="">Select Status</option>

                        <option value="Active" @selected(old('status', $course->status) == 'Active')>
                            Active
                        </option>

                        <option value="Inactive" @selected(old('status', $course->status) == 'Inactive')>
                            Inactive
                        </option>

                    </select>

                    @error('status')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group full-width">

                    <label>Description</label>

                    <textarea name="description" rows="5">{{ old('description') ?? $course->description }}</textarea>

                    @error('description')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            <button type="submit" class="submit-btn">
                Update Course
            </button>

        </form>

    </div>

@endsection
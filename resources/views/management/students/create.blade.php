@extends('layouts.management-master')
@section('title', 'Add Student')
@section('content')

    <title>Add Student</title>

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
            max-width: 950px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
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
            transition: 0.3s;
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
            background: #2563eb;
            color: white;
            padding: 14px;
            border: none;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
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

        }
    </style>

    <div class="container">

        <div class="top">

            <h1>Add Student</h1>

            <a href="/students" class="back-btn">
                ← Back
            </a>

        </div>

        <form action="/students" method="POST">

            @csrf

            <div class="form-grid">

                <div class="form-group">

                    <label>Student Code</label>

                    <input type="text" value="Auto Generated" readonly>

                    @error('student_code')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Register Number</label>

                    <input type="text" name="register_number" value="{{ old('register_number') }}"
                        placeholder="Enter Register Number">

                    @error('register_number')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Student Name</label>

                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter Student Name">

                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Email</label>

                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter Student Email">

                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Phone</label>

                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Enter Phone Number">

                    @error('phone')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Gender</label>

                    <select name="gender">

                        <option value="">Select Gender</option>

                        <option value="Male">Male</option>

                        <option value="Female">Female</option>

                    </select>

                    @error('gender')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Date Of Birth</label>

                    <input type="date" name="dob" value="{{ old('dob') }}">

                    @error('dob')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Department</label>

                    <select name="department_id">

                        <option value="">Select Department</option>

                        @foreach($departments as $department)

                            <option value="{{ $department->id }}">

                                {{ $department->department_name }}

                            </option>

                        @endforeach

                    </select>

                    @error('department_id')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Year</label>

                    <select name="year">

                        <option value="">Select Year</option>

                        <option value="1">1st Year</option>

                        <option value="2">2nd Year</option>

                        <option value="3">3rd Year</option>

                        <option value="4">4th Year</option>

                    </select>

                    @error('year')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Semester</label>

                    <select name="semester">

                        <option value="">Select Semester</option>

                        <option value="1">Semester 1</option>

                        <option value="2">Semester 2</option>

                        <option value="3">Semester 3</option>

                        <option value="4">Semester 4</option>

                        <option value="5">Semester 5</option>

                        <option value="6">Semester 6</option>

                        <option value="7">Semester 7</option>

                        <option value="8">Semester 8</option>

                    </select>

                    @error('semester')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Section</label>

                    <input type="text" name="section" value="{{ old('section') }}" placeholder="Enter Section">

                    @error('section')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Admission Date</label>

                    <input type="date" name="admission_date" value="{{ old('admission_date') }}">

                    @error('admission_date')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group full-width">

                    <label>Address</label>

                    <textarea name="address" rows="4" placeholder="Enter Address">{{ old('address') }}</textarea>

                    @error('address')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group full-width">

                    <label>Status</label>

                    <select name="status">

                        <option value="">Select Status</option>

                        <option value="Active">Active</option>

                        <option value="Inactive">Inactive</option>

                    </select>

                    @error('status')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            <button type="submit" class="submit-btn">
                Save Student
            </button>

        </form>

    </div>

@endsection
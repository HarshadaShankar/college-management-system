@extends('layouts.management-master')
@section('title', 'Edit Staff')
@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f7fb;
            margin: 0;
        }

        .main-content {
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
            margin-bottom: 30px;
            position: relative;
        }

        .top h1 {
            color: #1e293b;
            text-align: center;
            flex: 1;
        }

        .back-btn {
            position: absolute;
            left: 0;
        }

        .back-btn {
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

            <h1>Edit Staff</h1>

            <a href="/staff" class="back-btn">
                ← Back
            </a>
        </div>

        <form action="/staff/{{ $staff->id }}" method="POST" novalidate>

            @csrf

            @method('PUT')

            <div class="form-grid">

                <div class="form-group">

                    <label>Staff Code</label>

                    <input type="text" name="staff_code" value="{{ old('staff_code') ?? $staff->staff_code }}">

                    @error('staff_code')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>



                <div class="form-group">

                    <label>Name</label>

                    <input type="text" name="name" value="{{ old('name') ?? $staff->name }}">

                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>



                <div class="form-group">

                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') ?? $staff->email }}">

                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Phone</label>

                    <input type="text" name="phone" value="{{ old('phone') ?? $staff->phone }}">

                    @error('phone')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">
                    <label>Gender</label>

                    <select name="gender">

                        <option value="">Select Gender</option>

                        <option value="Male" {{ $staff->gender == 'Male' ? 'selected' : '' }}>
                            Male
                        </option>

                        <option value="Female" {{ $staff->gender == 'Female' ? 'selected' : '' }}>
                            Female
                        </option>

                    </select>

                    @error('gender')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>



                <div class="form-group">

                    <label>Date Of Birth</label>
                    <input type="date" name="dob" value="{{ old('dob') ?? $staff->dob }}">

                    @error('dob')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>


                <div class="form-group">

                    <label>Department</label>

                    <select name="department_id">

                        <option value="">Select Department</option>

                        @foreach($departments as $department)

                            <option value="{{ $department->id }}" {{ $staff->department_id == $department->id ? 'selected' : '' }}> {{ $department->department_name }} </option>

                        @endforeach

                    </select>

                    @error('department_id')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>


                <div class="form-group">

                    <label>Designation</label>

                    <select name="designation_id">

                        <option value="">Select Designation</option>

                        @foreach ($designations as $designation)

                            <option value="{{ $designation->id }}" {{ $staff->designation_id == $designation->id ? 'selected' : '' }}> {{ $designation->designation_name }}</option>

                        @endforeach

                    </select>

                    @error('designation_id')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>


                <div class="form-group">

                    <label>Qualification</label>
                    <input type="text" name="qualification" value="{{ old('qualification') ?? $staff->qualification }}">

                    @error('qualification')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>


                <div class="form-group">

                    <label>Experience</label>
                    <input type="number" name="experience_years"
                        value="{{ old('experience_years') ?? $staff->experience_years }}">

                    @error('experience_years')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>


                <div class="form-group">

                    <label>Join Date</label>
                    <input type="date" name="join_date" value="{{ old('join_date') ?? $staff->join_date }}">

                    @error('join_date')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>


                <div class="form-group">
                    <label>Status</label>

                    <select name="status">
                        <option value="">Select Status</option>

                        <option value="Active" {{ $staff->status == 'Active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="Inactive" {{ $staff->status == 'Inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                    @error('status')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>


            </div>

            <button type="submit" class="submit-btn">
                Update
            </button>

        </form>

    </div>

@endsection

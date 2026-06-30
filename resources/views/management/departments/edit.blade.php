@extends('layouts.management-master')
@section('title', 'Edit Department')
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
            max-width: 650px;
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
                <h1>Edit Department</h1>

                <a href="/departments" class="back-btn">
                    ← Back
                </a>
            </div>

            <form action="/departments/{{ $department->id }}" method="POST" novalidate>

                @csrf

                @method('PUT')

                <div class="form-grid">

                    <div class="form-group">
                        <label>Department Name</label>

                        <input type="text" name="department_name"
                            value="{{ old('department_name') ?? $department->department_name }}">

                        @error('department_name')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>



                    <div class="form-group">
                        <label>Department Code</label>

                        <input type="text" name="department_code"
                            value="{{ old('department_code') ?? $department->department_code }}">

                        @error('department_code')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label>Department Type</label>

                        <select name="department_type">

                            <option value="">Select Type</option>

                            <option value="UG" {{ old('department_type', $department->department_type) == 'UG' ? 'selected' : '' }}>
                                UG
                            </option>

                            <option value="PG" {{ old('department_type', $department->department_type) == 'PG' ? 'selected' : '' }}>
                                PG
                            </option>

                        </select>

                        @error('department_type')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label>Intake Capacity</label>

                        <input type="number" name="intake_capacity"
                            value="{{ old('intake_capacity') ?? $department->intake_capacity }}">

                        @error('intake_capacity')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>



                    <div class="form-group">
                        <label>Established Year</label>

                        <input type="number" name="established_year"
                            value="{{ old('established_year') ?? $department->established_year }}">

                        @error('established_year')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>



                    <div class="form-group">

                        <label>Status</label>

                        <select name="status">

                            <option value="">Select Status</option>

                            <option value="Active" @selected(old('status', $department->status) == 'Active')>Active</option>

                            <option value="Inactive" @selected(old('status', $department->status) == 'Inactive')>Inactive</option>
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

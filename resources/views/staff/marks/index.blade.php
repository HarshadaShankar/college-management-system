@extends('layouts.staff-master')
@section('title', 'Marks Management')
@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            background: #f1f5f9;
        }

        /* layout */
        .main {
            margin-left: 260px;
            padding: 25px;
        }

        /* container */
        .container {
            max-width: 1100px;
            margin: auto;
        }

        /* header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #0f172a;
        }

        .back-btn {
            background: #334155;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
        }

        /* student card */
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .avatar {
            width: 60px;
            height: 60px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            font-weight: bold;
        }

        /* grid cards */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-box {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-box h2 {
            color: #2563eb;
        }

        /* form */
        .form-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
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

        label {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
        }

        input,
        select,
        textarea {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            /* width: 100%; */
            font-size: 15px;
        }

        textarea {
            grid-column: span 2;
            margin-bottom: 10px;
        }

        .btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
            width: 50%;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }


        .table-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e293b;
            color: white;
            padding: 12px;
        }

        td {
            text-align: center;
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            color: white;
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
            transition: 0.3s;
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
            transition: 0.3s;
        }

        .delete-btn:hover {
            background: #b91c1c;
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

        .error {
            color: red;
            margin-top: 5px;
            font-size: 14px;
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

        .action-btns {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .action-btns form {
            margin: 0;
        }
    </style>


    <div class="container">


        <div class="header">
            <h1>Marks Management</h1>
            <a href="javascript:history.back()" class="back-btn">← Back</a>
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

        <div class="card">

            <div class="profile">
                <div class="avatar">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>

                <div>
                    <h3>{{ $student->name }}</h3>
                    <p>{{ $student->department->department_name }}</p>
                </div>
            </div>

        </div>


        <div class="stats">

            <div class="stat-box">
                <h2>{{ $marks->count() }}</h2>
                <p>Total Exams</p>
            </div>

            <div class="stat-box">
                <h2>
                    {{ $marks->count() > 0 ? round($marks->avg('marks'), 1) : 0 }}
                </h2>
                <p>Average Marks</p>
            </div>

            <div class="stat-box">
                <h2>{{ $marks->sum('marks') }}</h2>
                <p>Total Marks</p>
            </div>

        </div>


        <div class="form-box">

            @if(hasPermission('MARK','write'))

                @if($editMark)

                <form action="/marks/{{ $editMark->id }}" method="POST">
                    @csrf
                    @method('PUT')

                @else

                    <form action="/staff/students/{{ $student->id }}/marks/store" method="POST">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">

                @endif

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Course</label>
                            <select name="course_id">
                                <option value="">Select Course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ (isset($editMark) && $editMark->course_id == $course->id) ? 'selected' : '' }}>
                                        {{ $course->course_name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('course_id')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Exam Type</label>
                            <select name="exam_type">
                                <option value="">Select Type</option>
                                <option value="Internal 1" {{ (isset($editMark) && $editMark->exam_type == 'Internal 1') ? 'selected' : '' }}>Internal 1</option>
                                <option value="Internal 2" {{ (isset($editMark) && $editMark->exam_type == 'Internal 2') ? 'selected' : '' }}>Internal 2</option>
                                <option value="Model Exam" {{ (isset($editMark) && $editMark->exam_type == 'Model Exam') ? 'selected' : '' }}>Model Exam</option>
                                <option value="Semester Exam" {{ (isset($editMark) && $editMark->exam_type == 'Semester Exam') ? 'selected' : '' }}>Semester Exam</option>
                            </select>

                            @error('exam_type')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Marks</label>
                            <input type="number" name="marks" value="{{ $editMark->marks ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label>Total Marks</label>
                            <input type="number" name="total_marks" value="{{ $editMark->total_marks ?? '' }}">
                        </div>

                        <textarea name="remarks" placeholder="Remarks...">{{ $editMark->remarks ?? '' }}</textarea>

                    </div>

                    <div style="display:flex; justify-content:center; margin-top:15px;">
                        <button class="btn">
                            {{ isset($editMark) ? 'Update Marks' : 'Save Marks' }}
                        </button>
                    </div>

                </form>

            @else
                <p style="text-align:center; color:#475569; font-weight:600;">
                    You have read-only access for marks. Create and update options are hidden.
                </p>
            @endif

        </div>

        <!-- HISTORY -->
        <div class="table-box">

            <h3 style="margin-bottom:10px; text-align: center;">Marks History</h3>

            <table border="1" cellpadding="10" id="markHistoryTable">

                <thead>

                    <tr>
                        <th>Course</th>
                        <th>Exam</th>
                        <th>Marks</th>
                        <th>Total</th>
                        <th>%</th>
                        <th>Remarks</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody id="marks-table">

                </tbody>

            </table>



        </div>

    </div>

@endsection

@section('scripts')

    <script>

        $(document).ready(function () {

            $('#markHistoryTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/staff/students/{{ $student->id }}/marks/data',

                columns: [

                    { data: 'course_name' },
                    { data: 'exam_type' },
                    { data: 'marks' },
                    { data: 'total_marks' },
                    { data: 'percentage' },
                    { data: 'remarks' },
                    { data: 'action' },
                ]
            })
        })

    </script>

    <!-- <script>

        fetch("/marks/store", {
            method: "POST",
            body: formData,
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            }
        })
            .then(async response => {

                if (response.status === 422) {
                    const data = await response.json();

                    console.log(data.errors);

                    return;
                }

                if (response.ok) {
                    location.reload();
                }

            })
            .catch(error => {
                console.log(error);
            });
    </script> -->

   
@endsection

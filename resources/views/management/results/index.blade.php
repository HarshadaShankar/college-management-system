@extends('layouts.management-master')
@section('title', 'Student Results')
@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #1e293b;
        }

        .filter-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);

            display: inline-flex;
            align-items: center;
            gap: 15px;
        }

        .filter-box label {
            font-weight: bold;
            color: #1e293b;
        }

        .filter-box select {
            padding: 10px 14px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            min-width: 220px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        .filter-box select:focus {
            border-color: #2563eb;
        }

        .filter-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .filter-btn:hover {
            background: #1d4ed8;
        }

        .clear-btn {
            background: #64748b;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .clear-btn:hover {
            background: #475569;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e293b;
            color: white;
            padding: 14px;
        }

        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:hover {
            background: #f8fafc;
        }

        .pass {
            background: #dcfce7;
            color: green;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .fail {
            background: #fee2e2;
            color: red;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .view-btn {
            background: #2563eb;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 6px;
        }

        .view-btn:hover {
            background: #1d4ed8;
        }

        .grade {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: bold;
        }

        
    </style>


    <div class="page-header">
        <h1 style="text-align:center;">Student Results</h1>
    </div>

        <div class="filter-box">

        <form method="GET" id="resultFilterForm">

            <label>Department</label>

            <select name="department_id">

                <option value="">All Departments</option>

                @foreach($departments as $department)

                    <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                        {{ $department->department_name }}
                    </option>

                @endforeach

            </select>

            <button type="submit" class="filter-btn">
                Filter
            </button>

            <a href="/management/results" class="clear-btn">
                Reset
            </a>

        </form>

    </div>
    <div class="table-container">

        <table id="resultTable" border="1" cellpadding="10" id="resultTable">

            <thead>

                <tr>
                    <th>Student Name</th>
                    <th>Register No</th>
                    <th>Department</th>
                    <th>Total Marks</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

            </tbody>


        </table>

    </div>

@endsection


@section('scripts')
        <script>

        $(document).ready(function () {

            const table = $('#resultTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: {
                    url: '/results/data',
                    data: function (data) {
                        data.department_id = $('#resultFilterForm select[name="department_id"]').val();
                    }
                },

                columns: [

                    { data: 'name' },
                    { data: 'register_number' },
                    { data: 'department_name' },
                    { data: 'total_marks' },
                    { data: 'percentage' },
                    { data: 'grade' },
                    { data: 'status_badge' },
                    { data: 'action' },

                ]
            });

            $('#resultFilterForm').on('submit', function (event) {
                event.preventDefault();
                table.ajax.reload();
            });
        })
    </script>

@endsection

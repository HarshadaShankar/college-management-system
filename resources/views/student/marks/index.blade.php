@extends('layouts.student-master')
@section('title', 'My Marks')
@section('content')

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .txt {
            color: #1e293b;
            margin-bottom: 20px;
            font-size: 26px;
            text-align: center;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h2 {
            color: #2563eb;
        }

        .section {
            margin-top: 20px;
            background: white;
            padding: 20px;
            border-radius: 10px;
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
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: bold;
        }

    </style>

    <div class="container">


        <h2 class="txt">My Marks</h2>

        <!-- SUMMARY CARDS -->
        <div class="cards">

            <div class="card">
                <h2>{{ $totalExams }}</h2>
                <p>Total Exams</p>
            </div>

            <div class="card">
                <h2>{{ $averageMarks }}</h2>
                <p>Average Marks</p>
            </div>

            <div class="card">
                <h2>{{ $highestMarks }}</h2>
                <p>Highest Marks</p>
            </div>

            <div class="card">
                <h2>{{ $lowestMarks }}</h2>
                <p>Lowest Marks</p>
            </div>

        </div>

        <!-- MARKS TABLE -->
        <div class="section">

            <table border="1" cellpadding="10" id="marksTable">

                <thead>

                    <tr>
                        <th>Course</th>
                        <th>Exam Type</th>
                        <th>Marks</th>
                        <th>Total</th>
                        <th>Percentage</th>
                    </tr>

                </thead>

                <tbody>

                </tbody>


            </table>

        </div>

    </div>

@endsection

@section('scripts')

    <script>

        $(document).ready(function () {

            $('#marksTable').DataTable({

                processing: true,
                serverSide: true,
                ajax: '/student/marks/data',

                columns: [
                    { data: 'course_name' },
                    { data: 'exam_type' },
                    { data: 'marks' },
                    { data: 'total_marks' },
                    { data: 'status_badge', orderable: false, searchable: false }
                ]
            });

        });

    </script>

@endsection

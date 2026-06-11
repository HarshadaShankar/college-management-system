@extends('layouts.management-master')

@section('title', 'Designations')

@section('content')


    <style>
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .designation-container {
            width: 100%;
            padding: 20px;
        }

        .page-header {
            background: #fff;
            padding: 20px 25px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .page-header h2 {
            margin: 0;
            font-size: 24px;
        }

        .add-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        .add-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .card-box {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .table-header {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-header h3 {
            margin: 0;
            color: #1e293b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #1e293b;
        }

        th {
            color: white;
            padding: 15px;
            text-align: center;
        }

        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            background: #dbeafe;
            color: #2563eb;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .action-group {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            transition: .3s;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .6);
            z-index: 9999;
        }

        .modal-box {
            width: 500px;
            background: white;
            border-radius: 15px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .25);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            color: #1e293b;
        }

        .close-btn {
            font-size: 30px;
            cursor: pointer;
        }

        .modal-body label {
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .modal-body input {
            width: 90%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        .modal-footer {
            margin-top: 20px;
            text-align: right;
        }

        .save-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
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
    </style>

    <div class="designation-container">


        <!-- HEADER -->
        <div class="page-header">
            <h2>Designations</h2>

            <button class="add-btn" onclick="openModal()">
                + Add Designation
            </button>
        </div>

        @if (session('success'))

            <div class="toast success-toast">
                {{ session('success') }}
            </div>

        @endif

        @if (session('error'))

            <div class="toast delete-toast">
                {{ session('error') }}
            </div>

        @endif

        @if (session('delete'))

            <div class="toast delete-toast">
                {{ session('delete') }}
            </div>

        @endif

        <!-- TABLE -->
        <div class="card-box">

            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>SI.NO</th>
                        <th>Designation Name</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($designations as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge">

                                    {{ $d->designation_name }}

                                </span>
                            </td>

                            <td>
                                <form action="/designations/{{ $d->id }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>


        <div id="addModal" class="modal">

            <div class="modal-box">

                <div class="modal-header">
                    <h3>Add Designation</h3>

                    <span class="close-btn" onclick="closeModal()">
                        &times;
                    </span>
                </div>

                <form method="POST" action="/designations">

                    @csrf

                    <div class="modal-body">

                        <label>Designation Name</label>

                        <input type="text" name="designation_name" placeholder="Enter designation name">

                    </div>

                    <div class="modal-footer">

                        <button type="submit" class="save-btn">
                            Save
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection

@section('scripts')

    <script>

        function openModal() {
            document.getElementById('addModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('addModal').style.display = 'none';
        }

        window.onclick = function (event) {

            let modal = document.getElementById('addModal');

            if (event.target == modal) {
                modal.style.display = 'none';
            }

        }

    </script>

@endsection
@extends('layouts.management-master')

@section('title', 'Edit Designation')

@section('content')

<style>
    .edit-container {
        max-width: 600px;
        margin: 30px auto;
    }

    .edit-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .edit-card h2 {
        margin-bottom: 20px;
        color: #1e293b;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .form-group input {
        width: 95%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
    }

    .update-btn {
        background: #2563eb;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        cursor: pointer;
    }

    .update-btn:hover {
        background: #1d4ed8;
    }

    .back-btn {
        background: #64748b;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        margin-left: 10px;
    }
</style>

<div class="edit-container">

    <div class="edit-card">

        <h2>Edit Designation</h2>

        <form action="/designations/{{ $designation->id }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Designation Name</label>

                <input type="text"
                       name="designation_name"
                       value="{{ $designation->designation_name }}"
                       required>

            </div>

            <button type="submit" class="update-btn">
                Update
            </button>

            <a href="/designations" class="back-btn">
                Back
            </a>

        </form>

    </div>

</div>

@endsection
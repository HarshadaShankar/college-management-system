@extends('layouts.management-master')
@section('title', 'Create Management User')
@section('content')

<style>
    .user-form-wrap {
        max-width: 720px;
        margin: 30px auto;
        background: white;
        padding: 28px;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }

    .user-form-wrap h2 {
        margin-bottom: 20px;
        color: #0f172a;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        margin-bottom: 8px;
        font-weight: 600;
        color: #334155;
    }

    .form-group input,
    .form-group select {
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        color: #0f172a;
    }

    .full-width {
        grid-column: span 2;
    }

    .submit-btn {
        margin-top: 22px;
        background: #2563eb;
        color: white;
        border: none;
        padding: 13px 18px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .error {
        color: #dc2626;
        margin-top: 6px;
        font-size: 14px;
    }
</style>

<div class="user-form-wrap">
    <h2>Create Management User</h2>

    <form method="POST" action="/management/users">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter name">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter email">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password">
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Confirm password">
            </div>

            <div class="form-group full-width">
                <label>Management Role</label>
                <select name="management_role">
                    <option value="">Select Management Role</option>

                    @foreach($managementRoles as $role)
                    <option
                        value="{{ $role->name }}"
                        @selected(old('management_role')==$role->name)>
                        {{ ucfirst($role->name) }}
                    </option>
                    @endforeach

                </select>
                @error('management_role') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <button type="submit" class="submit-btn">Create User</button>
    </form>
</div>

@endsection
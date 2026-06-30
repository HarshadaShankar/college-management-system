@extends('layouts.management-master')
@section('title', 'Edit Management Role')
@section('content')

<div style="max-width:600px;margin:30px auto;background:#fff;padding:25px;border-radius:12px;">
    <h2 style="margin-bottom:20px;">Edit Management Role</h2>

    <form action="/management-roles/{{ $managementRole->id }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $managementRole->name }}" style="width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;">

        <div style="margin-top:20px;">
            <button type="submit" style="padding:12px 18px;background:#2563eb;color:#fff;border:none;border-radius:8px;">Update</button>
            <a href="/management-roles" style="margin-left:10px;">Back</a>
        </div>
    </form>
</div>

@endsection

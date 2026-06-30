@extends('layouts.auth-layout')

@section('title','Login')

@section('content')

<div class="form-box">

<h2>Welcome Back</h2>

<form method="POST" action="{{ route('login') }}">

@csrf

<div class="input-group">

<i class="fas fa-envelope"></i>

<input
type="email"
name="email"
placeholder="Email Address"
value="{{ old('email') }}"
required>

@error('email')

<div class="error">{{ $message }}</div>

@enderror

</div>

<div class="input-group">

<i class="fas fa-lock"></i>

<input
type="password"
name="password"
placeholder="Password"
required>

@error('password')

<div class="error">{{ $message }}</div>

@enderror

</div>

<button class="btn">

Login

</button>

<div class="bottom">

<a href="{{ route('password.request') }}">

Forgot Password?

</a>

</div>

<div class="bottom">

New Student?

<a href="{{ route('register') }}">

Register

</a>

</div>

</form>

</div>

@endsection
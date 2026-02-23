@extends('auth.layouts.app')

@section('title', 'Login')

@section('content')
<h2>Welcome Back</h2>

@if ($errors->any())
<div class="error">
    {{ $errors->first() }}
</div>
@endif

@if (session('status'))
<div class="success">
    {{ session('status') }}
</div>
@endif


<form method="POST" action="/login">
    @csrf

    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Login</button>
</form>

<div class="link">
    <a href="/forgot-password">Forgot password?</a>
</div>

<div class="link">
    Don’t have an account?
    <a href="/register">Register</a>
</div>
@endsection
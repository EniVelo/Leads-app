@extends('auth.layouts.app')

@section('title', 'Forgot Password')

@section('content')
<h2>Reset Password</h2>

@if (session('status'))
<div class="success">
    {{ session('status') }}
</div>
@endif

<form method="POST" action="/forgot-password">
    @csrf

    <input type="email" name="email" placeholder="Your Email Address" required>

    <button type="submit">Send Reset Link</button>
</form>

<div class="link">
    <a href="/login">Back to Login</a>
</div>
@endsection
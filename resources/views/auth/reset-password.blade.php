@extends('auth.layouts.app')

@section('title', 'Reset Password')

@section('content')
<h2>Set New Password</h2>

@if ($errors->any())
<div class="error">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="/reset-password">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ request('email') }}">

    <input type="password" name="password" placeholder="New Password" required>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

    <button type="submit">Reset Password</button>
</form>
@endsection
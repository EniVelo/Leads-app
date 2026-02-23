@extends('auth.layouts.app')

@section('title', 'Register')

@section('content')
<h2>Create Account</h2>

@if ($errors->any())
<div class="error">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="/register">
    @csrf

    <input
        type="text"
        name="name"
        placeholder="Full Name"
        value="{{ old('name') }}"
        required>

    <input
        type="email"
        name="email"
        placeholder="Email Address"
        value="{{ old('email') }}"
        required>

    <input
        type="password"
        name="password"
        placeholder="Password"
        required>

    <input
        type="password"
        name="password_confirmation"
        placeholder="Confirm Password"
        required>

    {{-- <!-- Role dropdown -->
    <label for="role">Select Role</label>
    <select name="role" id="role" required>
        <option value="agent" {{ old('role')=='agent' ? 'selected' : '' }}>Agent</option>
        <option value="manager" {{ old('role')=='manager' ? 'selected' : '' }}>Manager</option>
        <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
    </select> --}}

    <button type="submit">Register</button>
</form>

<div class="link">
    Already have an account?
    <a href="/login">Login</a>
</div>
@endsection

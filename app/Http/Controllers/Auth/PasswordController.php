<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function request()
    {
        return view('auth.forgot-password');
    }

    public function email(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        Password::sendResetLink($request->only('email'));

        return back()->with('status', 'Reset link sent!');
    }

    public function reset($token)
    {
        return view('auth.reset-password', compact('token'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            fn ($user, $password) =>
                $user->update(['password' => Hash::make($password)])
        );
        
return $status === \Illuminate\Support\Facades\Password::PASSWORD_RESET
    ? redirect('/login')->with('status', 'Password updated successfully. You can now log in.')
    : back()->withErrors(['email' => 'Failed to reset password. Please try again.']);

    }
}

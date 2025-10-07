<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    // Signup method
    public function signup(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
            ],
            [
                'name.required' => 'Please enter your full name.',
                'email.required' => 'We need your email address.',
                'email.email' => 'Enter a valid email format.',
                'email.unique' => 'This email is already registered.',
                'password.required' => 'Please set a password.',
                'password.min' => 'Password must be at least 6 characters.',
            ]
        );

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Hash::make($validated['password']),
        ]);

        auth()->login($user);

        return redirect()->route('dashboard')->with('success', 'Account created successfully!');
    }

    // Login method
    public function login(Request $request)
    {
        $credentials = $request->validate(
            [
                'email' => 'required|email',
                'password' => 'required|min:6',
            ],
            [
                'email.required' => 'Email is required.',
                'email.email' => 'Please enter a valid email address.',
                'password.required' => 'Password is required.',
                'password.min' => 'Password must be at least 6 characters.',
            ]
        );

        if (auth()->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('dashboard')
                ->with('success', 'You are now logged in!');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials. Please check your email or password.',
        ])->withInput($request->only('email'));
    }

    // Logout method
    public function logout()
    {
        auth()->logout();
        return redirect('/')->with('error', 'Logged out successfully!');
    }
}

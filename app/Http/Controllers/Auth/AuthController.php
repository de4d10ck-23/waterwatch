<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'role'     => 'required|in:resident,admin',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->role !== $request->role) {
            return back()->withErrors(['email' => 'No account found with that role.'])->withInput();
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Incorrect password.'])->withInput();
        }

        Auth::login($user, $request->boolean('remember'));

        ActivityLog::log('User Logged In', 'blue', $user->first_name ?? $user->name, $user->role . ' account logged in');

        return match($user->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            default   => redirect()->route('resident.dashboard'),
        };
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'barangay'   => 'required|string|max:255',
            'password'   => 'required|min:8|confirmed',
            'terms'      => 'accepted',
        ], [
            'email.unique'       => 'That email is already registered.',
            'password.confirmed' => 'Passwords do not match.',
            'terms.accepted'     => 'You must accept the terms.',
        ]);

        $user = User::create([
            'name'       => $request->first_name . ' ' . $request->last_name,
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'barangay'   => $request->barangay,
            'password'   => Hash::make($request->password),
            'role'       => 'resident',
        ]);

        Auth::login($user);

        ActivityLog::log('New Resident Registered', 'green', $user->first_name, $user->name . ' registered from ' . $user->barangay);

        return redirect()->route('resident.dashboard');
    }

    public function logout(Request $request)
    {
        $name = Auth::user()->first_name ?? Auth::user()->name;
        ActivityLog::log('User Logged Out', 'gray', $name, $name . ' logged out');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
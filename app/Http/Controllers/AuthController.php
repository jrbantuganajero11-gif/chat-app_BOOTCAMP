<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function registerForm()
    {
        return view('register');
    }

    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            if (!$user->approved && $user->role != 'admin') {
                return back()->with('error', 'Waiting for admin approval.');
            }

            session(['user' => $user]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid login');
    }

    public function register(Request $request)
    {
        try {
            User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => 'user',
                'approved' => false
            ]);

            return back()->with('success', 'Registered! Wait for admin approval.');
        } catch (\Exception $e) {
            return back()->with('error', 'Username already exists.');
        }
    }

    public function logout()
    {
        session()->forget('user');
        return redirect('/');
    }

public function superLoginForm()
{
    return view('superlogin');
}

public function superRegisterForm()
{
    return view('superregister');
}

public function superLogin(Request $request)
{
    $user = User::where('username', $request->username)
                ->where('role', 'admin')
                ->first();

    if ($user && Hash::check($request->password, $user->password)) {
        session(['user' => $user]);
        return redirect('/dashboard');
    }

    return back()->with('error', 'Invalid admin login');
}

public function superRegister(Request $request)
{
    try {
        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'approved' => true
        ]);

        return back()->with('success', 'Admin registered successfully!');
    } catch (\Exception $e) {
        return back()->with('error', 'Username already exists.');
    }
}





}

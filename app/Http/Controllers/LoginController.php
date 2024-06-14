<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
public function login(Request $request)
{
    // Validate the form data
    $credentials = $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    // Attempt to authenticate the user
    if (Auth::attempt($credentials)) {
        // Authentication passed, redirect to intended URL or default /dashboard
        return redirect()->intended('/user/dashboard');
    } else {
        // Authentication failed, redirect back with error message
        return redirect()->back()->withInput()->withErrors(['error' => 'Invalid credentials']);
    }
}
}

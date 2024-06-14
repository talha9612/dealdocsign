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
    $credentials = $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);


    if (Auth::attempt($credentials)) {

        return redirect()->intended('/user/dashboard');
    } else {

        return redirect()->back()->with('error' , 'Invalid credentials');
    }
}
}

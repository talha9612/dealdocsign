<?php

namespace App\Http\Controllers;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class RegisterController extends Controller
{

public function register(Request $request)
{
    try {
        $validatedData = $request->validate([
            'username' => 'required|string|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'username' => $validatedData['username'],
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
            'password_decrypt' => $validatedData['password'],
        ]);

        return redirect()->back()->with('success' , 'Account register successfully!');

        return redirect()->back();
    } catch (ValidationException $e) {
        $errorMessages = $e->validator->getMessageBag()->all();
        $errorMessage = implode(', ', $errorMessages);
        return redirect()->back()->with('error', $errorMessage);
    }
}
}
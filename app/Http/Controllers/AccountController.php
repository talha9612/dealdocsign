<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Hash;

class AccountController extends Controller
{
    public function account(){
        return view('account');
    }


    public function accountUpdate(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'profile_pic' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->username = $request->input('username');
        $user->email = $request->input('email');

        if ($request->hasFile('profile_pic')) {
            $profilePic = $request->file('profile_pic');
            $filename = time() . '.' . $profilePic->getClientOriginalExtension();
            $profilePic->storeAs('public/profile_pics', $filename);
            $user->profile_pic = $filename;
        }

        $user->save();

        return redirect()->back()->with('success', 'Your profile has been updated successfully!');
    }


    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'The old password does not match our records.']);
        }

        $user->password = Hash::make($request->password);
        $user->password_decrypt = $request->input('password_confirmation');
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }
}


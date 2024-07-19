<?php

namespace App\Http\Controllers;

use Mail;
use App\Models\Provider;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Mail\SocialLoginMail;

class ProviderController extends Controller
{
    public function redirect($provider){
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        try {
            $socailUser = Socialite::driver($provider)->user();

            if ($socailUser) {
                $existingUser = User::where('email', $socailUser->getEmail())->first();

                if (!$existingUser) {
                    $password = Str::random(12);
                    $hashedPassword = Hash::make($password);
                    $user = User::create([
                        'username' => $socailUser->nickname ?? $socailUser->name,
                        'email' => $socailUser->email,
                        'password' => $hashedPassword,
                        'password_decrypt' => $password,
                        'email_verified_at' => now(),
                    ]);

                    $providerData = [
                        'user_id' => $user->id,
                        'provider' => $provider,
                        'provider_id' => $socailUser->id,
                        'provider_token' => $socailUser->token,
                    ];

                    Provider::create($providerData);
                    Mail::to($user->email)->send(new SocialLoginMail($user, $password));
                } else {
                    $providerData = [
                        'user_id' => $existingUser->id,
                        'provider' => $provider,
                        'provider_id' => $socailUser->id,
                        'provider_token' => $socailUser->token,
                    ];

                    Provider::updateOrCreate(['user_id' => $existingUser->id, 'provider' => $provider], $providerData);
                }

                Auth::login($existingUser ?? $user);
                return redirect('user/dashboard');
            } else {
                return redirect()->back();
            }

        } catch (\Exception $e) {
            return redirect()->back();
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        $googleData = Socialite::driver('google')->user();

        $firstName = '';
        $lastName = '';

        if ($googleData->user['given_name'] !== null) {
            $firstName = $googleData->user['given_name'];
        }

        if ($googleData->user['family_name'] !== null) {
            $lastName = $googleData->user['family_name'];
        }

        $user = User::updateOrCreate(
            [
                'email' => $googleData->user['email'],
            ],
            [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $googleData->user['email'],
                'google_id' => $googleData->id,
                'password' => bcrypt(Str::random(32))
            ]);

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }

    public function handleFacebookCallback(Request $request)
    {
        $facebookData = Socialite::driver('facebook')->user();

        dd($facebookData);

        $user = User::updateOrCreate(
            [
                'email' => $googleData->user['email'],
            ],
            [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $googleData->user['email'],
                'google_id' => $googleData->id,
                'password' => bcrypt(Str::random(32))
            ]);

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }

}

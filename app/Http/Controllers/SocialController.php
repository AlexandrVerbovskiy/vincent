<?php

namespace App\Http\Controllers;

use App\Jobs\Mail\SendMailJob;
use App\Mail\SendPassword;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        $googleData = Socialite::driver('google')->user();

        $firstName = '';
        $lastName = '';

        if ($googleData->user['given_name'] !== null) {
            $firstName = $googleData->user['given_name'];
        }

        if (array_key_exists('family_name',$googleData->user) && $googleData->user['family_name'] !== null) {
            $lastName = $googleData->user['family_name'];
        }

        $password = Str::random(32);

        $user = User::firstOrCreate(
            [
                'email' => $googleData->user['email'],
            ],
            [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $googleData->user['email'],
                'email_verified_at' => Carbon::now(),
                'google_id' => $googleData->id,
                'password' => bcrypt($password),
                'token_approve' => Hash::make($googleData->user['email']),
            ]);

        if ($user->wasRecentlyCreated) {
            event(new Verified($user));
            SendMailJob::dispatch(new SendPassword($user, $password));
        } else {
            $user->first_name = $firstName;
            $user->last_name = $lastName;
        }

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }

}

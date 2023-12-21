<?php

namespace App\Http\Controllers;

use App\Jobs\Mail\MailToUserJob;
use App\Jobs\Mail\SendMailJob;
use App\Mail\SendPassword;
use App\Models\Role;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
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

        if (array_key_exists('family_name', $googleData->user) && $googleData->user['family_name'] !== null) {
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
                'password' => Hash::make($password),
                'token_approve' => Hash::make($googleData->user['email']),
            ]);

        if ($user->wasRecentlyCreated) {
            Auth::login($user);
            MailToUserJob::dispatch(new SendPassword($user, $password));

            return Inertia::render('Auth/ChooseRole', [
                'roles' => Role::all(),
                'user' => $user,
            ]);
        } else {
            $user->first_name = $firstName;
            $user->last_name = $lastName;
        }

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }

    public function selectRole(Request $request, User $user)
    {
        $user->role_id = $request->input('role_id');
        $user->save();

        event(new Verified($user));

        return redirect()->route('profile.edit');
    }

}

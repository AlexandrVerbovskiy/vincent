<?php

namespace App\Listeners;

use App\Jobs\Mail\SendMailJob;
use App\Mail\UserRegisterConfirmation;
use Illuminate\Auth\Events\Verified;

class VerifiedUser
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Verified $event): void
    {
        $user = $event->user;
        $token = $user->token_approve;
        $link = config('app.url') . "/users/approve?token=$token";

        $appEmail = config('mail.app');

        SendMailJob::dispatch(new UserRegisterConfirmation($user, $link),$appEmail);
    }
}

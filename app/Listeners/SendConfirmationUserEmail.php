<?php

namespace App\Listeners;

use App\Events\Registered;
use App\Jobs\Mail\SendMailJob;
use App\Mail\ConfirmationUserRegisterMail;
use App\Mail\UserEmailConfirmation;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendConfirmationUserEmail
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
    public function handle(Registered $event): void
    {
        $user = $event->user;
        $token = $user->token_email;
        $link = config('app.url') . "users/email/approve?token=$token";

        SendMailJob::dispatch(new UserEmailConfirmation($link));
    }
}

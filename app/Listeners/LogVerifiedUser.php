<?php

namespace App\Listeners;

use App\Mail\ConfirmationUserRegisterMail;
use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class LogVerifiedUser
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
        $link = config('app.url') . "users/approve?token=$token";

        Mail::to(config('mail.app'))->send(new ConfirmationUserRegisterMail($link));
    }
}

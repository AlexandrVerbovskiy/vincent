<?php

namespace App\Listeners;

use App\Events\Registered;
use App\Mail\ConfirmationUserRegisterMail;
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
        $token = $user->token_approve;
        $link = config('app.url') . "users/approve?token=$token";

        Mail::to(config('mail.app'))->send(new ConfirmationUserRegisterMail($link));
    }
}

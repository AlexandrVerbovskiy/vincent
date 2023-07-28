<?php

namespace App\Http\Controllers;

use App\Http\Requests\Mail\SendInvitationRequest;
use App\Jobs\Mail\MailToUserJob;
use App\Jobs\Mail\SendMailJob;
use App\Mail\InvitationForUserMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MailController extends Controller
{
    public function sendInvitationForUsers(SendInvitationRequest $request)
    {
        foreach ($request->input('users') as $user){
            $user = User::find($user['id']);
            MailToUserJob::dispatch(new InvitationForUserMail($user));
        }

        return redirect()->back()->with('message',__('mails.sent'));
    }
}

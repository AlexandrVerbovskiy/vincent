<?php

namespace App\Http\Controllers;

use App\Http\Requests\Mail\SendInvitationRequest;
use App\Http\Requests\Mail\ShareCertificatesRequest;
use App\Jobs\Mail\MailToUserJob;
use App\Mail\CertificateSharingMail;
use App\Mail\InvitationForUserMail;
use App\Models\Certificates\CommercialInvoiceCertificate;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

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

    public function shareCertificates(ShareCertificatesRequest $request)
    {
        $certificateIds = $request->validated('certificate_ids');

        $certificates = CommercialInvoiceCertificate::whereIn('id', $certificateIds)->get();

        Mail::to($request->validated('email'))->send(new CertificateSharingMail(auth()->user(),$certificates->toArray()));

        return redirect()->back()->with('message',__('mail.sent'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Events\Registered;
use App\Http\Requests\User\ApproveRequest;
use App\Http\Requests\User\EmailApproveRequest;
use App\Http\Requests\User\RoleUpdateRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class UserController extends Controller
{
    public function approve(ApproveRequest $request)
    {
        $user = User::where('token_approve' ,$request->input('token'))->firstOrFail();
        $user->token_approve = null;
        $user->approved = true;
        $user->save();

        return Inertia::render('Welcome', [
            'status' => 'User has been approved',
        ]);
    }
    public function userActivation(User $user)
    {
        $user->token_approve = null;
        $user->approved = true;
        $user->save();

        return redirect()->back()->with('message', 'user status has been changed to active');
    }

    public function userDeactivation(User $user)
    {
        $user->approved = false;
        $user->save();

        return redirect()->back()->with('message', 'user status has been changed to not active');
    }

    public function emailApprove(EmailApproveRequest $request)
    {
        $user = User::where('token_email' ,$request->input('token'))->firstOrFail();
        $user->token_email = null;
        $user->email_verified_at = Carbon::now();;
        $user->save();

        auth()->login($user);
        event(new Verified($user));

        return Inertia::render('Welcome', [
            'status' => 'Your mail has been confirmed',
            'user' => $request->user(),
        ]);
    }

    public function delete(User $user)
    {
        $user->delete();

        return redirect()->back()->with('message', 'user has been deleted');
    }

    public function chooseRole(Request $request, User $user)
    {
        $user->role_id = $request->role_id;
        $user->save();

        return redirect()->back()->with('message', 'role has been updated');
    }


}

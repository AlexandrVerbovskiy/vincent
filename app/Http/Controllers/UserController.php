<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\ApproveRequest;
use App\Models\User;
use Illuminate\Http\Request;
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
}

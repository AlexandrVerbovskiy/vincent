<?php

namespace App\Http\Controllers\Auth;

use App\Events\Registered;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\RegistrationRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/RegisterNifty',[
            'roles' => Role::all(),
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(RegistrationRequest $request)
    {
        $user = User::create([
            'first_name' => $request->validated('first_name'),
            'last_name' => $request->validated('last_name'),
            'email' => $request->validated('email'),
            'role_id' => $request->validated('role_id'),
            'password' => Hash::make($request->validated('password')),
            'token_approve' => Hash::make($request->validated('email')),
            'token_email' => Hash::make($request->validated('email')),
        ]);

        event(new Registered($user));

        return Inertia::render('Auth/RegisterNifty', [
            'status' => 'The confirmation email was sent to your box',
            'roles' => Role::all(),
        ]);
    }
}

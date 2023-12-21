<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\CreateUserRequest;
use App\Http\Requests\Admin\GetUserRequest;
use App\Http\Requests\Admin\IndexRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Jobs\Mail\SendMailJob;
use App\Mail\SendPassword;
use App\Models\Country;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index(IndexRequest $request)
    {
        return Inertia::render('Admin/AdminPanel', [
            'roles' => Role::all(),
        ]);
    }

    public function get(GetUserRequest $request)
    {

        $limit  = $request->validated('rowsPerPage');
        $page  = $request->validated('page');

        $users = User::getAllWithFilter($request->validated())->paginate($limit, ["*"], 'page', $page);

        return response()->json($users);
    }

    public function getUsers(IndexRequest $request)
    {
        return Inertia::render('Admin/Tabs/User/UsersTable', [
            'roles' => Role::all(),
            'countries' => Country::all(),
        ]);
    }

    public function createUser(CreateUserRequest $request)
    {
        $password = Str::random(32);

        $user = User::create([
            'first_name' => $request->validated('first_name'),
            'last_name' => $request->validated('last_name'),
            'email' => $request->validated('email'),
            'role_id' => $request->validated('role_id'),
            'password' => Hash::make($password),
            'approved' => true,
            'email_verified_at' => Carbon::now(),
        ]);

        if ($user) {
            SendMailJob::dispatch(new SendPassword($user, $password),$user->email);
            return redirect()->back()->with('message', __('user.create'));
        }
    }

    public function updateUser(UpdateUserRequest $request, User $user)
    {
        $validatedData = $request->validate([
            'first_name' => ['string', 'max:255'],
            'last_name' => ['string', 'max:255'],
            'role_id' => ['integer'],
            'email' => [
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        $user->update($validatedData);
        $user->save();

        return redirect()->back()->with('message', __('user.update'));
    }

    public function userRoleUpdate(Request $request, User $user)
    {
        $user->role_id = $request->role_id;
        $user->save();

        return redirect()->back()->with('message', 'role has been updated');
    }
}

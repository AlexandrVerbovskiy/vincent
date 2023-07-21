<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\CreateUserRequest;
use App\Http\Requests\Admin\IndexRequest;
use App\Jobs\Mail\SendMailJob;
use App\Mail\SendPassword;
use App\Models\Country;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index(IndexRequest $request)
    {
        return Inertia::render('Admin/AdminPanel',[
            'roles' => Role::all(),
        ]);
    }

    public function get(Request $request)
    {
        $page = $request->input('page');
        $limit = $request->input('rowsPerPage');
        $sortBy =  $request->input('sortBy');
        $sortType =  $request->input('sortType');
        $searchValue = $request->input('searchValue');

        $query = User::with('role');

        if ($searchValue){
            foreach ($searchValue as $key => $value) {
                $query->where($key, 'like', '%' . $value . '%');
            }
        }

        $parties = $query->orderBy($sortBy, $sortType)->paginate($limit, ['*'], 'page', $page);

        return response()->json($parties);
    }

    public function getUsers(IndexRequest $request)
    {
        return Inertia::render('Admin/Tables/UsersTableTest',[
            'roles' => Role::all(),
            'countries' => Country::all(),
        ]);
    }

    public function createUser(CreateUserRequest $request)
    {
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'password' => Hash::make($request->password),
            'approved' => true,
            'email_verified_at' => Carbon::now(),
        ]);

        if ($user){
            SendMailJob::dispatch(new SendPassword($user, $request->password));
            return redirect()->back()->with('message', 'user has been created');
        }
    }

    public function userRoleUpdate(Request $request, User $user)
    {
        $user->role_id = $request->role_id;
        $user->save();

        return redirect()->back()->with('message', 'role has been updated');
    }
}

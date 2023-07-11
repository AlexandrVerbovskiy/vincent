<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\IndexRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function index(IndexRequest $request)
    {
        return Inertia::render('Admin/AdminPanel',[
            'users' => User::with('role')->get(),
        ]);
    }

    public function getUsers(IndexRequest $request)
    {
        return Inertia::render('Admin/Tables/UsersTable',[
            'users' => User::with('role')->get(),
        ]);
    }
}

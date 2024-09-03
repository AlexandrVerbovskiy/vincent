<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class RedirectUserWithoutRole
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && !$request->user()->role_id) {
            return Inertia::render('Auth/ChooseRole', [
                'roles' => Role::all(),
                'user' => $request->user(),
            ]);
        }

        return $next($request);
    }
}

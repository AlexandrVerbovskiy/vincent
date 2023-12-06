<?php

namespace App\Http\Controllers;

use App\Models\Port;
use Illuminate\Http\Request;

class PortController extends Controller
{
    public function get(Request $request)
    {
        $like = $request->input('like');

        $query = Port::query()->with('country')->skip($request->input('offset'))->take($request->input('limit'));

        if ($like) {
            $query
                ->orWhere('name','LIKE',"%$like%")
                ->orWhere('un_code','LIKE',"%$like%");
        }

        return response()->json($query->get());
    }
}

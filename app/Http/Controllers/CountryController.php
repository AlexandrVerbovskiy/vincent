<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CountryController extends Controller
{
    public function get(Request $request)
    {
        $like = $request->input('like');

        $query = Country::query()->skip($request->input('offset'))->take($request->input('limit'));

        if ($like) {
            $query
                ->orWhere('name','LIKE',"%$like%")
                ->orWhere('code','LIKE',"%$like%");
        }

        return response()->json($query->get());
    }
}

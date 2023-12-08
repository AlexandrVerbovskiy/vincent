<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index(Request $request)
    {
        if ($request->input('country_id')){
            $cities = City::select('id','name')->where('country_id',$request->input('country_id'))->get()->toArray();
            return response()->json($cities);
        }
    }

    public function get(Request $request)
    {
        $like = $request->input('like');

        $query = City::query()->skip($request->input('offset'))->take($request->input('limit'));

        if ($like) {
            $query
                ->orWhere('name','LIKE',"%$like%");
        }

        return response()->json($query->get());
    }
}

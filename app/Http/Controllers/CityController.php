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
}

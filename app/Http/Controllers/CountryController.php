<?php

namespace App\Http\Controllers;

use App\Models\Country;

class CountryController extends Controller
{
    public function get()
    {
        $countries = Country::all();

        return response()->json($countries);
    }
}

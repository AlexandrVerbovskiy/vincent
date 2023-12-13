<?php

namespace App\Http\Controllers;

use App\Models\Currency;

class CurrencyController extends Controller
{
    public function get()
    {
        $countries = Currency::all();

        return response()->json($countries);
    }
}

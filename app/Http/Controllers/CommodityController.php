<?php

namespace App\Http\Controllers;

use App\Models\Commodity;
use Illuminate\Http\Request;

class CommodityController extends Controller
{
    public function get()
    {
        $commodities = Commodity::all();

        return response()->json($commodities);
    }
}

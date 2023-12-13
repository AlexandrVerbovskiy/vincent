<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function index(Request $request)
    {
        $types = Type::whereIn('title',explode(',',$request->input('types')))->get();

        return response()->json($types);
    }
}

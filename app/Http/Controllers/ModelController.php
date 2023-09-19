<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ModelController extends Controller
{
    public function getByTables(Request $request)
    {
        $modelNames = explode(',',$request->input('names'));

        $models = [];
        $result = [];

        foreach ($modelNames as $modelName){
            $models[] = (new $modelName)->getTable();
        }

        foreach ($models as $model){
            $data = DB::table($model)->get();
            $result[$model] = $data;
        }

        return response()->json($result);
    }
}

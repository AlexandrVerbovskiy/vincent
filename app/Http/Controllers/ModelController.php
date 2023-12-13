<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ModelController extends Controller
{
    public function get(Request $request)
    {
        $modelNames = explode(',',$request->input('names'));

        $result = [];

        foreach ($modelNames as $modelName){
            $model = app($modelName);
//            $result[$model->getTable()] = $model->limit(30)->get();
            $result[$model->getTable()] = $model->all();
        }

        return response()->json($result);
    }
}

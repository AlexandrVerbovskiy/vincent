<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Commodity\DeleteRequest;
use App\Http\Requests\API\Commodity\StoreRequest;
use App\Http\Requests\API\Commodity\UpdateRequest;
use App\Models\Commodity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommodityController extends Controller
{
    public function get()
    {
        $commodities = Commodity::all();

        return response()->json($commodities);
    }

    public function store(StoreRequest $request)
    {
        $commodity = Commodity::create($request->validated());

        return redirect()->back()->with([
            'message' => __('commodity.created'),
            'data' => $commodity,
        ]);
    }

    public function update(UpdateRequest $request, Commodity $commodity)
    {
        $commodity->update([
            'name' => $request->validated('name'),
        ]);

        return redirect()->back()->with([
            'message' => __('commodity.updated'),
            'data' => $commodity,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $contractTerm = Commodity::find($id);
                if ($contractTerm){
                    $contractTerm->delete();
                }
            }

            return redirect()->back()->with('message', __('commodity.deleted'));
        });
    }
}

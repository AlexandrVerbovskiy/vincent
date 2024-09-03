<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\v1\TypeOfCommodity\DeleteRequest;
use App\Http\Requests\API\v1\TypeOfCommodity\StoreRequest;
use App\Http\Requests\API\v1\TypeOfCommodity\UpdateRequest;
use App\Models\TypeOfCommodity;
use Illuminate\Support\Facades\DB;

class TypeOfCommodityController extends Controller
{
    public function get()
    {
        $typeOfCommodity = TypeOfCommodity::all();

        return response()->json($typeOfCommodity);
    }

    public function store(StoreRequest $request)
    {
        $typeOfCommodity = TypeOfCommodity::create($request->validated());

        return redirect()->back()->with([
            'message' => __('commodity.created'),
            'data' => $typeOfCommodity,
        ]);
    }

    public function update(UpdateRequest $request, TypeOfCommodity $typeOfCommodity)
    {
        $typeOfCommodity->update([
            'name' => $request->validated('name'),
        ]);

        return redirect()->back()->with([
            'message' => __('commodity.updated'),
            'data' => $typeOfCommodity,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $typeOfCommodity = TypeOfCommodity::find($id);
                if ($typeOfCommodity){
                    $typeOfCommodity->delete();
                }
            }

            return redirect()->back()->with('message', __('commodity.deleted'));
        });
    }
}

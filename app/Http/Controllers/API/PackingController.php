<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\v1\Packing\DeleteRequest;
use App\Http\Requests\API\v1\Packing\StoreRequest;
use App\Http\Requests\API\v1\Packing\UpdateRequest;
use App\Models\Packing;
use Illuminate\Support\Facades\DB;

class PackingController extends Controller
{
    public function store(StoreRequest $request)
    {
        $packing = Packing::create($request->validated());

        return redirect()->back()->with([
            'message' => __('packing.created'),
            'data' => $packing,
        ]);
    }

    public function update(UpdateRequest $request, Packing $packing)
    {
        $packing->update($request->validated());

        return redirect()->back()->with([
            'message' => __('packing.updated'),
            'data' => $packing,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $packing = Packing::find($id);
                if ($packing){
                    $packing->delete();
                }
            }

            return redirect()->back()->with('message', __('packing.deleted'));
        });
    }
}

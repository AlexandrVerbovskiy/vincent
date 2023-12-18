<?php

namespace App\Http\Controllers\Snippets;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Vessel\DeleteRequest;
use App\Http\Requests\Api\v1\Vessel\StoreRequest;
use App\Http\Requests\Api\v1\Vessel\UpdateRequest;
use App\Models\VesselCodeLiner;
use Illuminate\Support\Facades\DB;

class VesselController extends Controller
{
    public function store(StoreRequest $request)
    {
        $vessel = VesselCodeLiner::create($request->validated());

        return redirect()->back()->with([
            'message' => __('vessel.created'),
            'data' => $vessel,
        ]);
    }

    public function update(UpdateRequest $request, VesselCodeLiner $vesselCodeLiner)
    {
        $vesselCodeLiner->update([
            'code' => $request->validated('code'),
            'name' => $request->validated('name'),
            'imo' => $request->validated('imo'),
        ]);

        return redirect()->back()->with([
            'message' => __('vessel.updated'),
            'data' => $vesselCodeLiner,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $vessel = VesselCodeLiner::find($id);
                $vessel->delete();
            }

            return redirect()->back()->with('message', __('vessel.deleted'));
        });
    }
}

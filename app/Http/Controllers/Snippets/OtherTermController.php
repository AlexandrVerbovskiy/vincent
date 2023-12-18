<?php

namespace App\Http\Controllers\Snippets;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\OtherTerm\DeleteRequest;
use App\Http\Requests\Api\v1\OtherTerm\StoreRequest;
use App\Http\Requests\Api\v1\OtherTerm\UpdateRequest;
use App\Models\OtherTerm;
use Illuminate\Support\Facades\DB;

class OtherTermController extends Controller
{
    public function store(StoreRequest $request)
    {
        $otherTerm = OtherTerm::create($request->validated());

        return redirect()->back()->with([
            'message' => __('otherTerm.created'),
            'data' => $otherTerm,
        ]);
    }

    public function update(UpdateRequest $request, OtherTerm $otherTerm)
    {
        $otherTerm->update([
            'code' => $request->validated('code'),
            'name' => $request->validated('name'),
            'imo' => $request->validated('imo'),
        ]);

        return redirect()->back()->with([
            'message' => __('otherTerm.updated'),
            'data' => $otherTerm,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            $deletedCount = 0;

            foreach ($request->validated('items_id') as $id) {
                $otherTerm = OtherTerm::find($id);
                $otherTerm->delete();
                $deletedCount++;
            }

            return redirect()->back()->with('message', __('otherTerm.deleted', ['count' => $deletedCount]));
        });
    }
}

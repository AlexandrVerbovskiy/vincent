<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\v1\ContractTerm\DeleteRequest;
use App\Http\Requests\API\v1\ContractTerm\StoreRequest;
use App\Http\Requests\API\v1\ContractTerm\UpdateRequest;
use App\Models\ContractTerm;
use Illuminate\Support\Facades\DB;

class ContractTermController extends Controller
{
    public function store(StoreRequest $request)
    {
        $contractTerm = ContractTerm::create($request->validated());

        return redirect()->back()->with([
            'message' => __('contractTerm.created'),
            'data' => $contractTerm,
        ]);
    }

    public function update(UpdateRequest $request, ContractTerm $contractTerm)
    {
        $contractTerm->update([
            'term' => $request->validated('term'),
        ]);

        return redirect()->back()->with([
            'message' => __('contractTerm.updated'),
            'data' => $contractTerm,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            $deletedCount = 0;

            foreach ($request->validated('items_id') as $id) {
                $contractTerm = ContractTerm::find($id);
                if ($contractTerm){
                    $contractTerm->delete();
                    $deletedCount++;
                }
            }

            return redirect()->back()->with('message', __('contractTerm.deleted', ['count' => $deletedCount]));
        });
    }
}

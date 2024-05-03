<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\v1\Incoterm\DeleteRequest;
use App\Http\Requests\API\v1\Incoterm\StoreRequest;
use App\Http\Requests\API\v1\Incoterm\UpdateRequest;
use App\Models\Incoterm;
use Illuminate\Support\Facades\DB;

class IncotermController extends Controller
{
    public function store(StoreRequest $request)
    {
        $incoterm = Incoterm::create($request->validated());

        return redirect()->back()->with([
            'message' => __('incoterm.created'),
            'data' => $incoterm,
        ]);
    }

    public function update(UpdateRequest $request, Incoterm $incoterm)
    {
        $incoterm->update([
            'code' => $request->validated('code'),
            'title' => $request->validated('title'),
            'description' => $request->validated('description'),
        ]);

        return redirect()->back()->with([
            'message' => __('incoterm.updated'),
            'data' => $incoterm,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $incoterm = Incoterm::find($id);
                if ($incoterm){
                    $incoterm->delete();
                }
            }

            return redirect()->back()->with('message', __('incoterm.deleted'));
        });
    }
}

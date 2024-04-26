<?php

namespace App\Http\Controllers\API\Certificates\NoRadiation;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Certificates\NoRadiationTitle\DeleteRequest;
use App\Http\Requests\Api\v1\Certificates\NoRadiationTitle\StoreRequest;
use App\Http\Requests\Api\v1\Certificates\NoRadiationTitle\UpdateRequest;
use App\Models\Certificates\NoRadiation\NoRadiationTitle;
use Illuminate\Support\Facades\DB;

class NoRadiationTitleController extends Controller
{
    public function store(StoreRequest $request)
    {
        $noRadiationTitle = NoRadiationTitle::create($request->validated());

        return redirect()->back()->with([
            'message' => __('certificates/noRadiationTitle.created'),
            'data' => $noRadiationTitle,
        ]);
    }

    public function update(UpdateRequest $request, NoRadiationTitle $noRadiationTitle)
    {
        $noRadiationTitle->update($request->validated());

        return redirect()->back()->with([
            'message' => __('certificates/noRadiationTitle.updated'),
            'data' => $noRadiationTitle,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $noRadiationTitle = NoRadiationTitle::find($id);
                if ($noRadiationTitle){
                    $noRadiationTitle->delete();
                }
            }

            return redirect()->back()->with('message', __('certificates/noRadiationTitle.deleted'));
        });
    }
}

<?php

namespace App\Http\Controllers\API\Certificates\NoRadiation;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Certificates\NoRadiationContent\DeleteRequest;
use App\Http\Requests\Api\v1\Certificates\NoRadiationContent\StoreRequest;
use App\Http\Requests\Api\v1\Certificates\NoRadiationContent\UpdateRequest;
use App\Models\Certificates\NoRadiation\NoRadiationContent;
use Illuminate\Support\Facades\DB;

class NoRadiationContentController extends Controller
{
    public function store(StoreRequest $request)
    {
        $noRadiationContent = NoRadiationContent::create($request->validated());

        return redirect()->back()->with([
            'message' => __('certificates/noRadiationContent.created'),
            'data' => $noRadiationContent,
        ]);
    }

    public function update(UpdateRequest $request, NoRadiationContent $noRadiationContent)
    {
        $noRadiationContent->update($request->validated());

        return redirect()->back()->with([
            'message' => __('certificates/noRadiationContent.updated'),
            'data' => $noRadiationContent,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('items_id') as $id) {
                $noRadiationContent = NoRadiationContent::find($id);
                if ($noRadiationContent){
                    $noRadiationContent->delete();
                }
            }

            return redirect()->back()->with('message', __('certificates/noRadiationContent.deleted'));
        });
    }
}

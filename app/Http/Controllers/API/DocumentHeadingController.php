<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\v1\DocumentHeading\DeleteRequest;
use App\Http\Requests\API\v1\DocumentHeading\StoreRequest;
use App\Http\Requests\API\v1\DocumentHeading\UpdateRequest;
use App\Models\DocumentTitle;
use Illuminate\Support\Facades\DB;

class DocumentHeadingController extends Controller
{
    public function store(StoreRequest $request)
    {
        $documentTitle = DocumentTitle::create($request->validated('heading'));

        return redirect()->back()->with(
            [
                'message' => __('heading.created'),
                'data' => $documentTitle,
            ]
        );
    }

    public function update(UpdateRequest $request, DocumentTitle $documentTitle)
    {
        $documentTitle->update($request->validated('heading'));

        return redirect()->back()->with([
            'message' => __('heading.updated'),
            'data' => $documentTitle,
        ]);
    }

    public function delete(DeleteRequest $request)
    {
        DB::transaction(function () use ($request) {
            $deletedCount = 0;

            foreach ($request->validated('items_id') as $id) {
                $document = DocumentTitle::find($id);
                if ($document){
                    $document->delete();
                    $deletedCount++;
                }
            }

            return redirect()->back()->with('message', __('heading.deleted', ['count' => $deletedCount]));
        });
    }
}
